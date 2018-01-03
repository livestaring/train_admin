<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/12/26
 * Time: 11:27
 */

class PriorModel
{
    public function myAction($user,$page,$number=PAGE_NUMBER)
    {
        $data['lists'] = Db::name('live_list')
            ->field('id as llid,name,date,left(start_time,5) as start_time,left(end_time,5) as end_time,volume,enrol')
            ->where(['firm'=>$user['firm'],'udid'=>$user['id'],'status'=>['in','1,3']])
            ->page($page,$number)
            ->order('id desc')
            ->select();
        $data['page'] = $page;
        $data['count'] = Db::name('live_list')->where(['firm'=>$user['firm'],'udid'=>$user['id'],'status'=>['in','1,3']])->count();
        return $data;
    }

    public function issueAction($user,$page,$number=PAGE_NUMBER)
    {
        $data['lists'] = Db::name('live_list')
            ->field('ll.id as llid,ll.name,ll.date,left(ll.start_time,5) as start_time,left(ll.end_time,5) as end_time,if(ll.password,1,0) as password,ll.volume,ll.viewing,ll.enrol,ll.status,ud.nickname,ud.avatar')->alias('ll')
            ->join('users_detail ud','ll.udid = ud.id')
            ->where(['ll.firm'=>$user['firm'],'ll.udid'=>$user['id'],'ll.status'=>['in','9']])
            ->page($page,$number)
            ->order('ll.id desc')
            ->select();
        $data['page'] = $page;
        $data['count'] = Db::name('live_list')->where(['firm'=>$user['firm'],'udid'=>$user['id'],'status'=>['in','1,9']])->count();
        return $data;
    }

    public function waitAction($user,$page,$number=PAGE_NUMBER)
    {
        $data['lists'] = Db::name('live_list')
            ->field('ll.id as llid,ll.name,ll.date,left(ll.start_time,5) as start_time,left(ll.end_time,5) as end_time,ll.status,ll.volume,ll.click,ll.enrol,ud.nickname,ud.avatar')->alias('ll')
            ->join('users_detail ud','ll.udid = ud.id')
            ->join('enroll e','ll.id = e.follow AND e.status = 1 AND e.udid = '.$user['id'])
            ->where(['ll.firm'=>$user['firm'],'ll.status'=>['in','1,2']])
            ->page($page,$number)
            ->order('ll.id desc')
            ->select();
        $data['page'] = $page;
        $data['count'] = Db::name('live_list')->alias('ll')
            ->join('enroll e','ll.id = e.follow AND e.status = 1 AND e.udid = '.$user['id'])
            ->where(['ll.firm'=>$user['firm'],'ll.status'=>['in','1,2']])
            ->count();
        return $data;
    }

    public function endAction($user,$page,$number=PAGE_NUMBER)
    {
        $data['lists'] = Db::name('live_list')
            ->field('ll.id as llid,ll.name,ll.date,left(ll.start_time,5) as start_time,left(ll.end_time,5) as end_time,ll.password,ll.volume,ll.viewing,100 as score,ud.nickname,ud.avatar')->alias('ll')
            ->join('users_detail ud','ll.udid = ud.id')
            ->join('enroll e','ll.id = e.follow AND e.status = 1 AND e.udid = '.$user['id'])
            ->where(['ll.firm'=>$user['firm'],'ll.status'=>9])
            ->page($page,$number)
            ->order('ll.id desc')
            ->select();
        $data['page'] = $page;
        $data['count'] = Db::name('live_list')->alias('ll')
            ->join('enroll e','ll.id = e.follow AND e.status = 1 AND e.udid = '.$user['id'])
            ->where(['ll.firm'=>$user['firm'],'ll.status'=>9])
            ->count();
        return $data;
    }

    public function addPostAction($data,$user)
    {
        $data['udid']=$user['id'];
        $data['firm']=$user['firm'];
        $data['channel']=$user['firm'].'-'.dechex(strtotime($data['date'].' '.$data['start_time']));
        $data['status']=1;

        $filePath = [];
        if(!empty($data['path']) && !empty($data['file'])){
            $path = $data['path'];
            $file = $data['file'];
            if($path && $file) {
                $path = explode(',',$path);
                $file = explode(',',$file);
                if (count($path) && count($file)) {
                    foreach ($path as $k => $v) {
                        $filePath[$k] = $this->moveImg($v, $file[$k], 3);
                    }
                }
            }
        }
        unset($data['path']);
        unset($data['file']);
        $data['annex'] = json_encode($filePath);
        $llid = Db::name('live_list')->insertGetId($data);

        $userId = explode(',',$data['notify']);
        $inc = count($userId);
        if($inc){
            $add = [];
            foreach ($userId as $k => $v){
                $add[$k]['udid'] = $v;
                $add[$k]['firm'] = $user['firm'];
                $add[$k]['follow'] = $llid;
                $add[$k]['status'] = 1;
            }
            Db::name('enroll')->insertAll($add);
            $time = strtotime($data['date'].' '.$data['start_time']) - 1800;
            $redis = Yaf_Registry::get('redis');
            $redis->set('Push-'.$time, json_encode(['users'=>$data['notify'],'llid'=>$llid]),$time - strtotime(date('Y-m-d h:i')));
        }
        $msg['content'] ='Live training新培训通知！ 培训名称：'.$data['name'].'；培训时间：'.$data['date'].' '.substr($data['start_time'],0,5).'-'.substr($data['end_time'],0,5).'；请您准时参加！';
        $msg['llid'] = $llid;
        $msg['message'] = '课程创建成功';
        return $msg;
    }

    public function editAction($llid,$user)
    {
        $data['live'] = Db::name('live_list')
            ->field('id as llid,name,date,left(start_time,5) as start_time,left(end_time,5) as end_time,password,section,notify,phone,number,share,view,volume,introduction,annex')
            ->where(['id'=>$llid,'udid'=>$user['id'],'status'=>['in','1,3']])
            ->find();
        $data['live']['annex']=json_decode($data['live']['annex'],true);
        $data['users'] = Db::name('users_detail')
            ->field('id as udid,nickname,phone')
            ->where(['id'=>['in',$data['live']['notify']]])
            ->select();
        $data['phones'] = Db::name('phones')
            ->field('id as pid,phone')
            ->where(['id'=>['in',$data['live']['phone']]])
            ->select();
        $data['question'] = Db::name('question')
            ->where(['udid'=>$user['id'],'firm'=>$user['firm'],'llid'=>$llid,'status'=>1])
            ->count();
        return $data;
    }

    public function editPostAction($data,$user)
    {
        $llid = $data['llid'];
        unset($data['llid']);
        $live = Db::name('live_list')
            ->field('notify,phone,annex')
            ->where(['id'=>$llid,'udid'=>$user['id'],'status'=>['in','1,3']])
            ->find();
        $userDec = explode(',',$live['notify']);
        $dec = count($userDec);
        $livePhone = explode(',',$live['phone']);
        $phone = count($livePhone);
        Db::name('live_list')
            ->where('id',$llid)
            ->setDec('enrol',$dec+$phone);
        if($dec){
            $where['udid'] = ['in',$live['notify']];
            $where['firm'] = $user['firm'];
            $where['follow'] = $llid;
            Db::name('enroll')
                ->where($where)
                ->setField('status', 2);
        }
        $dataAnnex = $data['annex'];
        $liveAnnex = json_decode($live['annex'],true);
        if(!$dataAnnex){
            $dataAnnex = [];
        }
        if(!$liveAnnex){
            $liveAnnex = [];
        }
        $del = array_diff($liveAnnex,$dataAnnex);

        if(!empty($del)){
            foreach ($del as $v){
                $url = parse_url($v);
                $this->deleteImg($url['path']);
            }
        }
        $filePath = array_intersect($liveAnnex,$dataAnnex);
        if(!empty($data['path']) && !empty($data['file'])){
            $path = $data['path'];
            $file = $data['file'];
            $path = explode(',',$path);
            $file = explode(',',$file);
            if(count($path) && count($file)){
                foreach ($path as $k => $v){
                    $filePath[] = $this->moveImg($v,$file[$k],3);
                }
            }
        }
        unset($data['path']);
        unset($data['file']);
        $data['annex'] = json_encode(array_merge($filePath));

        Db::name('live_list')
            ->where(['id'=>$llid,'udid'=>$user['id'],'status'=>['in','1,3']])
            ->update($data);
        $userInc = explode(',',$data['notify']);
        $inc = count($userInc);
        $phone = count(explode(',',$data['phone']));
        Db::name('live_list')
            ->where('id',$llid)
            ->setInc('enrol',$inc+$phone);

        if($inc){
            $notify = implode(',',array_intersect($userDec,$userInc));
            $where['udid'] = ['in',$notify];
            $where['firm'] = $user['firm'];
            $where['follow'] = $llid;
            Db::name('enroll')
                ->where($where)
                ->setField('status', 1);
            $add = [];
            $diff = array_diff($userInc,$userDec);
            foreach ($diff as $k => $v){
                $add[$k]['udid'] = $v;
                $add[$k]['firm'] = $user['firm'];
                $add[$k]['follow'] = $llid;
                $add[$k]['status'] = 1;
            }
            Db::name('enroll')->insertAll($add);
            $msg['content'] ='Live training新培训通知！ 培训名称：'.$data['name'].'；培训时间：'.$data['date'].' '.substr($data['start_time'],0,5).'-'.substr($data['end_time'],0,5).'；请您准时参加！';
            $time = strtotime($data['date'].' '.$data['start_time']) - 1800;
            $redis = Yaf_Registry::get('redis');
            $redis->set('Push-'.$time, json_encode(['users'=>$data['notify'],'llid'=>$llid]),$time - strtotime(date('Y-m-d h:i')));
        }
        $msg['message'] = '课程修改成功';
        return $msg;
    }

    public function delAction($user,$llid)
    {
        $where['id'] =$llid;
        $where['firm'] =$user['firm'];
        $where['status'] =['in','1,9'];
        if(!$user['type']){
            $where['udid'] =$user['id'];
        }
        Db::name('live_list')->where($where)->update(['status'=>0]);
        $msg['message'] = '课程删除成功';
        return$msg;
    }

    public function phoneListsAction($firm)
    {
        $data['phone'] = Db::name('phones')
            ->field('id as pid,phone')
            ->where(['firm'=>$firm,'status'=>1])
            ->order('id desc')
            ->select();
        $data['user'] = Db::name('users_detail')
            ->field('id as udid,phone,nickname,section,duties')
            ->where(['firm'=>$firm,'status'=>1])
            ->order('id desc')
            ->select();
        return $data;
    }

    public function sendSmsAction($content)
    {
        $live = Db::name('live_list')
            ->field('notify,phone')
            ->where(['id'=>$content['llid'],'status'=>['in','1,3']])
            ->find();
        $phone = [];
        if($live['notify']){
            $userPhones = Db::name('users_detail')
                ->field('phone')
                ->where(['id'=>['in',$live['notify']],'status'=>['in','1,3']])
                ->select();
            foreach ($userPhones as $v){
                $phone[] = $v['phone'];
            }
        }
        if($live['phone']){
            $addphones = Db::name('phones')
                ->field('phone')
                ->where(['id'=>['in',$live['phone']],'status'=>1])
                ->select();
            foreach ($addphones as $v){
                $phone[] = $v['phone'];
            }
        }
        $data['push']['phone'] = implode(',',$phone);
        $data['push']['content'] = $content['content'];
        $data['message'] = '短信已下发';
        return $data;
    }

    public function addPhoneAction($user,$data)
    {
        $where['udid'] = $user['id'];
        $where['firm'] =$user['firm'];
        $where['phone'] = $data['phone'];
        $phone = Db::name('phones')->field('id as pid,phone')->where($where)->find();
        if($phone){
            $msg['phone'] = $phone;
            $msg['message'] = '手机号已存在';
        }else{
            $where['status'] = 1;
            $pid = Db::name('phones')->insertGetId($where);
            $msg['phone'] = ['pid'=>$pid,'phone'=>$where['phone']];
            $msg['message'] = '手机号加入成功';
        }
        return $msg;
    }
}