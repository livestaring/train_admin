<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/12/26
 * Time: 11:12
 */

class MeetingModel
{
    public function liveListsAction($firm,$page,$number=PAGE_NUMBER)
    {
        $data['lists']  = Db::name('meeting')
            ->field('m.id as mid,m.name,left(m.play_time, 16) as play_time,if(m.password,1,0) as password,m.click,ud.nickname,ud.avatar')->alias('m')
            ->join('users_detail ud','m.udid = ud.id')
            ->where(['m.firm'=>$firm,'m.status'=>1])
            ->page($page,$number)
            ->order('m.id desc')
            ->select();
        $data['page'] = $page;
        $data['count'] = Db::name('meeting')->where(['firm'=>$firm,'status'=>1])->count();
        return $data;
    }

    public function liveAction($user,$mid)
    {
        $data = Db::name('meeting')
            ->field('m.id as mid,m.name,left(m.play_time, 16) as play_time,m.channel,m.click,ud.nickname,ud.avatar')->alias('m')
            ->join('users_detail ud','m.udid = ud.id')
            ->where(['m.firm'=>$user['firm'],'m.status'=>1,'m.id'=>$mid])
            ->order('m.id desc')
            ->find();
        if($data) {
            $play = Db::name('meeting')
                ->field('SEC_TO_TIME(TIMESTAMPDIFF(SECOND,play_time,NOW())) as play')
                ->where(['id' => $data['mid'], 'firm' => $user['firm']])
                ->find();
            $data['play'] = $play['play'];
        }
        return $data;
    }

    public function backListsAction($firm,$page,$number=PAGE_NUMBER)
    {
        $data['lists']  = Db::name('meeting')
            ->field('m.id as mid,m.name,left(m.play_time, 16) as play_time,if(m.password,1,0) as password,m.click,ud.nickname,ud.avatar')->alias('m')
            ->join('users_detail ud','m.udid = ud.id')
            ->where(['m.firm'=>$firm,'m.status'=>9])
            ->page($page,$number)
            ->order('m.id desc')
            ->select();
        $data['page'] = $page;
        $data['count'] = Db::name('meeting')->where(['firm'=>$firm,'status'=>9])->count();
        return $data;
    }

    public function backAction($user,$mid)
    {
        $data = Db::name('meeting')
            ->field('m.id as mid,m.name,left(m.play_time, 16) as play_time,m.channel,m.viewing,m.video,ud.nickname,ud.avatar')->alias('m')
            ->join('users_detail ud','m.udid = ud.id')
            ->where(['m.firm'=>$user['firm'],'m.status'=>9,'m.id'=>$mid])
            ->order('m.id desc')
            ->find();
        return $data;
    }

    public function passwordAction($content,$user)
    {
        $data = Db::name('meeting')
            ->where(['id'=>$content['mid'],'password'=>$content['password'],'firm'=>$user['firm']])
            ->find();
        return $data;
    }

    public function addWatchAction($mid,$firm,$status)
    {
        if($status == 1){
            Db::name('meeting')->where(['id'=>$mid,'firm'=>$firm,'status'=>1])->inc('click')->setInc('viewing');
        }
        if($status == 9){
            Db::name('meeting')->where(['id'=>$mid,'firm'=>$firm,'status'=>9])->setInc('viewing');
        }
    }

    public function delAction($user,$mid)
    {
        $where['id'] =$mid;
        $where['firm'] =$user['firm'];
        $where['status'] =9;
        if(!$user['type']){
            $where['udid'] =$user['id'];
        }
        $del = Db::name('meeting')->where($where)->update(['status'=>0]);
        if($del){
            $msg['message'] = '会议删除成功';
        }else{
            $msg['message'] = '会议删除失败';
            $msg['code'] = 400;
        }
        return $msg;
    }
}

