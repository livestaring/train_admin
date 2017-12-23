<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/10/17
 * Time: 17:24
 */

Yaf_Loader::import(EXTEND_PATH.'/jpush/Client.php');

class ModelModel
{

    public function meetingAction($firm,$page,$number=PAGE_NUMBER)
    {
        $data['lists']  = Db::name('meeting')
            ->field('m.id as mid,left(right(m.play_time, 17), 14) as play_time,if(m.password,1,0) as password,m.click,CONCAT(ud.nickname,"的视频会议") as name,ud.avatar')->alias('m')
            ->join('users_detail ud','m.udid = ud.id')
            ->where(['m.firm'=>$firm,'m.status'=>1])
            ->page($page,$number)
            ->order('m.id desc')
            ->select();
        $data['page'] = $page;
        $data['count'] = Db::name('meeting')->where(['firm'=>$firm,'status'=>1])->count();
        return $data;
    }

    public function playAction($user,$llid)
    {
        $data = Db::name('live_list')
            ->field('ll.id as llid,ll.name,ll.view,ll.share,ll.volume,ll.annex,ll.channel,ll.status,ll.video,ll.date,left(ll.start_time,5) as start_time,left(ll.end_time,5) as end_time,ll.click,ll.introduction,ud.nickname,ud.avatar')->alias('ll')
            ->join('users_detail ud','ll.udid = ud.id')
            ->where(['ll.id'=>$llid,'ll.firm'=>$user['firm'],'ll.status'=>2])
            ->order('ll.id desc')
            ->find();
        $play = Db::name('live_list')
            ->field('SEC_TO_TIME(TIMESTAMPDIFF(SECOND,play_time,NOW())) as play')
            ->where(['id'=>$llid,'firm'=>$user['firm']])
            ->find();
        $data['play'] = $play['play'];
        if($data['view']){
            $data['annex'] = json_decode($data['annex'],true);
        }else{
            $data['annex'] = [];
        }
        return $data;
    }
    public function backAction($user,$llid)
    {
        $data = Db::name('live_list')
            ->field('ll.id as llid,ll.name,ll.view,ll.share,ll.date,left(ll.start_time,5) as start_time,left(ll.end_time,5) as end_time,ll.volume,ll.introduction,ll.status,ll.channel,ll.viewing,ll.score,ll.annex,ll.image,ll.video,ud.nickname,ud.avatar')->alias('ll')
            ->join('users_detail ud','ll.udid = ud.id')
            ->where(['ll.id'=>$llid,'ll.firm'=>$user['firm'],'ll.status'=>9])
            ->order('ll.id desc')
            ->find();
        if($data['view']){
            $data['annex'] = json_decode($data['annex'],true);
        }else{
            $data['annex'] = [];
        }
        $data['rate'] = $this->rateAction($user['firm'],$llid);
        return $data;
    }
    public function addWatchAction($llid,$firm,$status)
    {
        if($status == 2){
            Db::name('live_list')->where(['id'=>$llid,'firm'=>$firm,'status'=>2])->inc('click')->setInc('viewing');
        }
        if($status == 9){
            Db::name('live_list')->where(['id'=>$llid,'firm'=>$firm,'status'=>9])->setInc('viewing');
        }
    }
    public function liveAction($user)
    {
        $data = Db::name('live_list')
            ->field('ll.id as llid,ll.name,ll.view,ll.share,ll.volume,ll.annex,ll.channel,ll.status,ll.date,left(ll.start_time,5) as start_time,left(ll.end_time,5) as end_time,ll.click,ll.introduction,ud.nickname,ud.avatar')->alias('ll')
            ->join('users_detail ud','ll.udid = ud.id')
            ->where(['ll.firm'=>$user['firm'],'ll.password'=>0,'ll.status'=>2])
            ->order('ll.id desc')
            ->find();
        if($data) {
            $play = Db::name('live_list')
                ->field('SEC_TO_TIME(TIMESTAMPDIFF(SECOND,play_time,NOW())) as play')
                ->where(['id' => $data['llid'], 'firm' => $user['firm']])
                ->find();
            $data['play'] = $play['play'];
            if($data['view']){
                $data['annex'] = json_decode($data['annex'],true);
            }else{
                $data['annex'] = [];
            }
        }
        return $data;
    }

    public function rateAction($firm,$llid)
    {
        $rate = Db::name('score')
            ->field('ifnull(FORMAT(sum(score)/count(udid),0), 100) as score')
            ->where(['firm'=>$firm,'llid'=>$llid,'status'=>1])
            ->group('llid')
            ->select();
        if(empty($rate)){
            $rate = 100;
        }else{
            $rate = $rate[0]['score'];
        }
        return $rate;
    }

    public function liveListsAction($user,$page,$number=PAGE_NUMBER)
    {
        $data['lists'] = Db::name('live_list')
            ->field('ll.id as llid,ll.name,ll.date,left(ll.start_time,5) as start_time,left(ll.end_time,5) as end_time,if(ll.password,1,0) as password,ll.click,ud.nickname,ud.avatar')->alias('ll')
            ->join('users_detail ud','ll.udid = ud.id')
            ->where(['ll.firm'=>$user['firm'],'ll.status'=>2])
            ->page($page,$number)
            ->order('ll.id desc')
            ->select();
        $data['page'] = $page;
        $data['count'] = Db::name('live_list')->where(['firm'=>$user['firm'],'status'=>2])->count();
        return $data;
    }

    public function priorListsAction($user,$page,$number=PAGE_NUMBER)
    {
        $data['lists'] = Db::name('live_list')
            ->field('ll.id as llid,ll.name,ll.date,left(ll.start_time,5) as start_time,left(ll.end_time,5) as end_time,ll.enrol,ud.nickname,ud.avatar,ifnull(e.status, 2) as booked')->alias('ll')
            ->join('users_detail ud','ll.udid = ud.id')
            ->join('enroll e','ll.id = e.follow AND e.udid = '.$user['id'],'LEFT')
            ->where(['ll.firm'=>$user['firm'],'ll.status'=>['in','1,3']])
            ->page($page,$number)
            ->order('ll.id desc')
            ->select();
        $data['page'] = $page;
        $data['count'] = Db::name('live_list')->where(['firm'=>$user['firm'],'status'=>['in','1,3']])->count();
        return $data;
    }

    public function backListsAction($user,$page,$number=PAGE_NUMBER)
    {
        $data['lists'] = Db::name('live_list')
            ->field('ll.id as llid,ll.name,left(ll.play_time,10) as play_time,left(ll.play,5) as play,if(ll.password,1,0) as password,ll.viewing,ud.nickname,ud.avatar')->alias('ll')
            ->join('users_detail ud','ll.udid = ud.id')
            ->where(['ll.firm'=>$user['firm'],'ll.status'=>9])
            ->page($page,$number)
            ->order('ll.play_time desc')
            ->select();
        $data['page'] = $page;
        $data['count'] = Db::name('live_list')->where(['firm'=>$user['firm'],'status'=>9])->count();
        return $data;
    }

    public function passwordAction($content,$user)
    {
        $data = Db::name('live_list')
            ->where(['id'=>$content['llid'],'password'=>$content['password'],'firm'=>$user['firm'],'status'=>['in','2,9']])
            ->find();
        return $data;
    }

    public function excellentAction($firm,$page,$number=PAGE_NUMBER)
    {
        $data['top'] = Db::name('ranking')
            ->field('sum(r.total) as total,sum(r.correct) as correct,ud.nickname,ud.section,ud.avatar')->alias('r')
            ->join('users_detail ud','r.udid = ud.id')
            ->where(['r.firm'=>$firm])
            ->group('r.udid')
            ->page($page,$number)
            ->order('correct desc , correct/total desc')
            ->select();
        $data['page'] = $page;
        $data['count'] = Db::name('ranking')->where(['firm'=>$firm])->count();
        return $data;
    }

    public function myRankingAction($data)
    {
        $Ranking = Db::name('ranking')
            ->field('sum(r.total) as total,sum(r.correct) as correct,count(r.llid) as number,ud.nickname,ud.section,ud.avatar')->alias('r')
            ->join('users_detail ud','r.udid = ud.id')
            ->where(['r.firm'=>$data['firm'],'r.udid'=>$data['id']])
            ->group('r.udid')
            ->order('correct desc , total desc')
            ->find();
        $Ranking['ranking'] = $this->rankingAction($data['firm'],$data['id']);
        $Ranking['record'] = Db::name('ranking')
            ->field('ll.id,ll.name')->alias('r')
            ->join('live_list ll','r.llid = ll.id')
            ->where(['r.firm'=>$data['firm'],'r.udid'=>$data['id']])
            ->group('r.llid')
            ->order('correct desc , total desc')
            ->select();
        return $Ranking;
    }

    public function rankingAction($firm,$udid)
    {
        $redis = Yaf_Registry::get('redis');
        $lists = json_decode($redis->get('Ranking-'.$firm),true);
        if(empty($lists)){
            $lists = Db::name('ranking')
                ->field('sum(total) as total,sum(correct) as correct,count(llid) as number,udid')
                ->where(['firm'=>$firm])
                ->group('udid')
                ->order('correct desc , correct/total desc')
                ->select();
            $redis->set('Ranking-'.$firm, json_encode($lists));
        }
        foreach ($lists as $k=>$v) {
            if($v['udid'] == $udid){
                $data['ranking'] = $k+1;
                break;
            }
        }
        if(empty($data['ranking'])){
            $data['ranking'] = '暂无排名';
        }

        $data['count'] = Db::name('question')->where(['firm'=>$firm])->count();
        return $data;
    }

    public function enrollAction($llid,$user)
    {
        $enroll = Db::name('enroll');
        $where['udid'] = $user['id'];
        $where['firm'] = $user['firm'];
        $where['follow'] = $llid;
        $enrollDb = $enroll->where($where)->find();
        $status = 0;
        if($enrollDb){
            $status = $enrollDb['status'];
        }
        switch ($status){
            case 1:
                $msg['message'] = '您已取消关注';
                $msg['status'] = '2';
                $enroll->where($where)->setField('status', 2);
                $liveList = Db::name('live_list');
                $liveList->where('id',$llid)->setDec('enrol');
                break;
            case 2:
                $msg['message'] = '关注成功';
                $msg['status'] = '1';
                $enroll->where($where)->setField('status', 1);
                $liveList = Db::name('live_list');
                $liveList->where('id',$llid)->setInc('enrol');
                break;
            default:
                $msg['message'] = '关注成功';
                $msg['status'] = '1';
                $where['status'] = 1;
                $enroll->insert($where);
                $liveList = Db::name('live_list');
                $liveList->where('id',$llid)->setInc('enrol');
                break;
        }
        $liveListDb = $liveList->where('id',$llid)->find();
        $msg['llid'] = $llid;
        $msg['number'] = $liveListDb['enrol'];
        return $msg;
    }

    /**
     * 图片上传
     */
    public function uploadAction($file)
    {
        $root = IMG_LIVESTAR.VERSION_LIVESTAR.'/Default/';
        $pathName = $this->pathName();
        $path = $root.$pathName['path'];
        $this->checkPath($path);
        $type = pathinfo($file["name"]);
        $info = move_uploaded_file($file["tmp_name"],$path.$pathName['name'].'.'.$type['extension']);
        if($info){
            $data['path'] = $pathName['path'];
            $data['file'] = $pathName['name'].'.'.$type['extension'];
        }else{
            $data['code'] = 400;
            $data['error'] = '上传错误';
        }
        return $data;
    }

    public function pathName()
    {
        $data['path'] = date('Y/m/');
        $data['name'] = dechex(microtime (true)*10000);
        return $data;
    }

    public function moveImg($path,$file,$type)
    {
        $root = IMG_LIVESTAR.VERSION_LIVESTAR;
        $original = $root.'/Default/'.$path.$file;
        switch ($type){
            case 1:
                $address = $root.'/User/'.$path;
                $filePath = HTTP_WEB.VERSION_LIVESTAR.'/User/'.$path.$file;
                break;
            case 2:
                $address = $root.'/Society/'.$path;
                $filePath = HTTP_WEB.VERSION_LIVESTAR.'/Society/'.$path.$file;
                break;
            case 3:
                $address = $root.'/Live/'.$path;
                $filePath = HTTP_WEB.VERSION_LIVESTAR.'/Live/'.$path.$file;
                break;
            default:
                $address = $root.'/Default/'.$path;
                $filePath = HTTP_WEB.VERSION_LIVESTAR.'/Default/'.$path.$file;
                break;
        }
        $this->checkPath($address);
        $new = $address.$file;
        rename($original, $new);
        return $filePath;
    }

    public function deleteImg($pathFile)
    {
        $root = IMG_LIVESTAR.$pathFile;
        @unlink($root);
    }

    protected function checkPath($path)
    {
        if (is_dir($path)) {
            return true;
        }
        if (mkdir($path, 0755, true)) {
            return true;
        } else {
            $error = "目录 {$path} 创建失败！";
            return false;
        }
    }

    public function signInAction($data,$ip)
    {
        $database =  Db::name('users_detail')
            ->field('id,phone,avatar,nickname,firm,sex,status,type,section,duties')
            ->where('phone',$data['phone'])
            ->find();
        if(empty($database)){
            $nickname = '新用户'.mb_substr($data['phone'],7,4);
            $user['phone'] = $data['phone'];
            $user['nickname'] = $nickname;
            $user['firm'] = $data['firm'];
            $user['sex'] = 0;
            $user['status'] = 1;
            $user['type'] = 0;
            $user['createip'] = $ip;
            $user['lastip'] = $ip;
            $udid = Db::name('users_detail')->insertGetId($user);

            $database['id'] = $udid;
            $database['phone'] = $user['phone'];
            $database['avatar'] ='';
            $database['nickname'] =$nickname;
            $database['firm'] = $data['firm'];
            $database['sex'] = 0;
            $database['status'] = 1;
            $database['type'] = 0;
            $database['section'] = '未填写';
            $database['duties'] = '未填写';
        }else{
            if(empty($database['firm'])){
                $updata['firm'] = $data['firm'];
                $database['firm'] =$data['firm'];
            }
            $updata['lastip'] =$ip;
            Db::name('users_detail')->where(['phone'=>$data['phone'],'status'=>1])->update($updata);
        }
        $database['ranking'] = $this->rankingAction($database['firm'],$database['id']);
        return $database;
    }

    public function editUserAction($data,$udid,$path,$file)
    {
        if($path && $file){
            $avatar = Db::name('users_detail')->field('avatar')->where('id',$udid)->find();
            $imgUrl = parse_url($avatar['avatar']);
            $hostUrl = parse_url(HTTP_WEB);
            if(!empty($imgUrl['host']) && !empty($hostUrl['host']) && ($imgUrl['host'] == $hostUrl['host'])){
                $this->deleteImg($imgUrl['path']);
            }
            $data['avatar'] = $this->moveImg($path,$file,1);
        }
        Db::name('users_detail')->where('id',$udid)->update($data);
        $msg['data'] =  Db::name('users_detail')
            ->field('id,phone,avatar,nickname,firm,sex,type,section,duties')
            ->where('id',$udid)
            ->find();
        $msg['data']['ranking'] = $this->rankingAction($msg['data']['firm'],$udid);
        $msg['message'] = '资料修改成功';
        return $msg;
    }

    public function recordAction($udid,$page,$number=PAGE_NUMBER)
    {
        $data['lists'] = Db::name('order')
            ->field('o.number,FORMAT(o.money /100,2) as money,o.lasttime,o.type,o.status,c.name')->alias('o')
            ->join('config c','c.id = o.cid')
            ->where('udid',$udid)
            ->page($page,$number)
            ->order('o.id desc')
            ->select();
        $data['page'] = $page;
        $data['count'] = Db::name('order')->where('udid',$udid)->count();
        return $data;
    }

    public function societyListsAction($firm,$page,$number=PAGE_NUMBER)
    {
        $data['lists'] = Db::name('society')
            ->field('s.id as sid,s.title,left(s.content,96) as content,s.images,s.comment,s.createtime,ud.nickname,ud.avatar')->alias('s')
            ->join('users_detail ud','s.udid = ud.id')
            ->where(['s.firm'=>$firm,'s.status'=>1])
            ->page($page,$number)
            ->order('s.id desc')
            ->select();
        $data['page'] = $page;
        $data['count'] = Db::name('society')->where(['firm'=>$firm,'status'=>1])->count();
        return $data;
    }

    public function detailedAction($firm,$sid,$number=PAGE_NUMBER)
    {
        $data['society'] = Db::name('society')
            ->field('s.id as sid,s.title,s.images,s.content,s.createtime,s.comment,ud.nickname,ud.avatar,ud.section')->alias('s')
            ->join('users_detail ud','s.udid = ud.id')
            ->where(['s.id'=>$sid,'s.firm'=>$firm,'s.status'=>1])
            ->find();
        $data['comment'] = Db::name('comment')
            ->field('c.content,c.createtime,ud.nickname,ud.avatar')->alias('c')
            ->join('users_detail ud','c.udid = ud.id')
            ->where(['c.sid'=>$sid,'c.firm'=>$firm,'c.status'=>1])
            ->order('c.id desc')
            ->page(1,$number)
            ->select();
        $data['page'] = 1;
        $data['count'] = Db::name('comment')->where(['sid'=>$sid,'firm'=>$firm,'status'=>1])->count();
        return $data;
    }

    public function commentListsAction($firm,$content,$number=PAGE_NUMBER)
    {
        $data['lists'] = Db::name('comment')
            ->field('c.content,c.createtime,ud.nickname,ud.avatar')->alias('c')
            ->join('users_detail ud','c.udid = ud.id')
            ->where(['c.sid'=>$content['sid'],'c.firm'=>$firm,'c.status'=>1])
            ->order('c.id desc')
            ->page($content['page'],$number)
            ->select();
        $data['page'] = $content['page'];
        $data['count'] = Db::name('comment')->where(['sid'=>$content['sid'],'firm'=>$firm,'status'=>1])->count();
        return $data;
    }

    public function commentPostAction($user,$content)
    {
        $data['sid'] = $content['sid'];
        $data['content'] = $content['content'];
        $data['udid'] = $user['id'];
        $data['firm'] = $user['firm'];
        $data['status'] = 1;
        Db::name('comment')->insert($data);
        Db::name('society')->where(['id'=>$data['sid'],'firm'=>$user['firm']])->setInc('comment');
        $msg['message'] = '评论发布成功';
        return $msg;
    }

    public function postsAction($user,$page,$number=PAGE_NUMBER)
    {
        $data['lists'] = Db::name('society')
            ->field('s.id as sid,s.title,left(s.content,96) as content,s.images,s.comment,s.createtime,ud.nickname,ud.avatar')->alias('s')
            ->join('users_detail ud','s.udid = ud.id')
            ->where(['s.firm'=>$user['firm'],'s.udid'=>$user['id'],'s.status'=>1])
            ->page($page,$number)
            ->order('s.id desc')
            ->select();
        $data['page'] = $page;
        $data['count'] = Db::name('society')->where(['firm'=>$user['firm'],'udid'=>$user['id'],'status'=>1])->count();
        return $data;
    }

    public function myPostsAction($user)
    {
        $data['lists'] = Db::name('society')
            ->field('id as sid,title')
            ->where(['firm'=>$user['firm'],'udid'=>$user['id'],'status'=>1])
            ->order('id desc')
            ->select();
        $data['count'] = Db::name('society')->where(['firm'=>$user['firm'],'udid'=>$user['id'],'status'=>1])->count();
        return $data;
    }

    public function sendPostAction($user,$content)
    {
        $data['udid'] = $user['id'];
        $data['firm'] = $user['firm'];
        $data['title'] = $content['title'];
        $data['content'] = $content['content'];
        $data['status'] = 1;
        $path = $content['path'];
        $file = $content['file'];
        unset($content['path']);
        unset($content['file']);
        if($path && $file){
            $path = explode(',',$path);
            $file = explode(',',$file);
            if(count($path) && count($file)){
                $filePath = [];
                foreach ($path as $k => $v){
                    $filePath[$k] = $this->moveImg($v,$file[$k],2);
                }
                $data['images'] = implode(',',$filePath);
            }
        }
        Db::name('society')->insert($data);
        $msg['message'] = '帖子发布成功';
        return $msg;
    }

    public function answerAction($llid,$user)
    {
        $data['lists'] = Db::name('question')
            ->field('id as qid,topic,option_a,option_b,option_c,option_d,type')
            ->where(['firm'=>$user['firm'],'llid'=>$llid,'status'=>1])
            ->order('id desc')
            ->select();
        $name = Db::name('live_list')
            ->field('name')
            ->where(['id'=>$llid])
            ->find();
        $data['name'] = $name['name'];
        return $data;
    }

    public function answerPostAction($content,$user)
    {
        $result = json_decode($content['result'],true);
        $correct=0;
        foreach ($result as $k=>$v){
            $question = Db::name('question')->field('id ,correct')->where(['id'=>$v['qid']])->find();
            $data[$k]['qid'] = $question['id'];
            $data[$k]['udid'] = $user['id'];
            $data[$k]['firm'] = $user['firm'];
            $data[$k]['llid'] = $content['llid'];
            $data[$k]['q_correct'] = $question['correct'];
            $data[$k]['m_correct'] = $v['correct'];
            if($question['correct'] == $v['correct']){
                $correct++;
            }
        }
        if(!empty($data)){
            Db::name('answer')->insertAll($data);
            $ranking['udid'] = $user['id'];
            $ranking['firm'] = $user['firm'];
            $ranking['llid'] = $content['llid'];
            $ranking['total'] = count($result);
            $ranking['correct'] = $correct;
            Db::name('ranking')->insert($ranking);
        }
        $msg['message'] = '试卷提交成功';
        return $msg;
    }

    public function editQuestionAction($llid,$qid,$user)
    {
        $data = Db::name('question')
            ->field('id as qid,llid,topic,option_a,option_b,option_c,option_d,type,correct')
            ->where(['firm'=>$user['firm'],'udid'=>$user['id'],'llid'=>$llid,'id'=>$qid])
            ->find();
        return $data;
    }

    public function editPostAction($content,$user)
    {
        $data['topic']=$content['topic'];
        $data['option_a']=$content['option_a'];
        $data['option_b']=$content['option_b'];
        $data['option_c']=$content['option_c'];
        $data['option_d']=$content['option_d'];
        $data['correct']=$content['correct'];
        $data['type']=$content['type'];
        Db::name('question')
            ->where(['id'=>$content['qid'],'firm'=>$user['firm'],'udid'=>$user['id'],'llid'=>$content['llid'],'status'=>1])
            ->update($data);
        $msg['message'] = '题目修改成功';
        return $msg;
    }

    public function delQuestionAction($content,$user)
    {
        $where['id']=$content['qid'];
        $where['udid']=$user['id'];
        $where['firm']=$user['firm'];
        $where['llid']=$content['llid'];
        $where['type']=$content['type'];
        $where['status']=1;
        Db::name('question')
            ->where($where)
            ->update(['status'=>0]);
        $msg['message'] = '题目删除成功';
        return $msg;
    }
    public function previewAction($llid,$user)
    {
        $data = Db::name('question')
            ->field('id as qid,llid,topic,option_a,option_b,option_c,option_d,type,correct')
            ->where(['firm'=>$user['firm'],'udid'=>$user['id'],'llid'=>$llid,'status'=>1])
            ->order('id asc')
            ->select();
        return $data;
    }

    public function addQuestionPostAction($llid,$content,$user)
    {
        $data = [];
        foreach ($content as $k=>$v){
            $data[$k]['udid']=$user['id'];
            $data[$k]['firm']=$user['firm'];
            $data[$k]['llid']=$llid;
            $data[$k]['topic']=$v['topic'];
            $data[$k]['option_a']=$v['option_a'];
            $data[$k]['option_b']=$v['option_b'];
            $data[$k]['option_c']=$v['option_c'];
            $data[$k]['option_d']=$v['option_d'];
            $data[$k]['correct']=$v['correct'];
            $data[$k]['type']=$v['type'];
            $data[$k]['status']=1;
        }
        if(!empty($data)){
            Db::name('question')->insertAll($data);
            $data['message'] = '试题添加成功并已启用';
        }else{
            $data['message'] = '你未提交试题';
        }
        return $data;
    }
    public function editQuestionPostAction($content,$user)
    {
        $data['topic']=$content['topic'];
        $data['option_a']=$content['option_a'];
        $data['option_b']=$content['option_b'];
        $data['option_c']=$content['option_c'];
        $data['option_d']=$content['option_d'];
        $data['correct']=$content['correct'];
        $data['type']=$content['type'];
        Db::name('question')
            ->where(['id'=>$content['qid'],'firm'=>$user['firm'],'udid'=>$user['id'],'llid'=>$content['llid'],'status'=>1])
            ->update($data);
        $msg['message'] = '题目修改成功';
        return $msg;
    }


    public function resultsAction($llid,$user)
    {
        $data['lists'] = Db::name('answer')
            ->field('q.topic,q.option_a,q.option_b,q.option_c,q.option_d,q.type,a.q_correct,a.m_correct')->alias('a')
            ->join('question q','q.id = a.qid')
            ->where(['a.udid'=>$user['id'],'a.firm'=>$user['firm'],'a.llid'=>$llid])
            ->select();
        $name = Db::name('live_list')
            ->field('name')
            ->where(['id'=>$llid])
            ->find();
        $number = Db::name('ranking')
            ->field('count(llid) as number')
            ->where(['firm'=>$user['firm'],'llid'=>$llid])
            ->find();
        $info = Db::name('ranking')
            ->field('total,correct,udid,createtime')
            ->where(['llid'=>$llid])
            ->group('udid')
            ->order('correct desc , correct/total desc')
            ->select();
        foreach ($info as $k=>$v) {
            if($v['udid'] == $user['id']){
                $data['ranking'] = $k+1;
                $data['total'] =$v['total'];
                $data['correct'] =$v['correct'];
                $data['createtime'] =$v['createtime'];
                break;
            }
        }
        $data['name'] = $name['name'];
        $data['number'] =$number['number'];
        return $data;
    }

    public function scoreAction($content,$user,$number=PAGE_NUMBER)
    {
        $data['myScore'] = Db::name('score')
            ->field('score,comment')
            ->where(['udid'=>$user['id'],'firm'=>$user['firm'],'llid'=>$content['llid'],'status'=>1])
            ->page($content['page'],$number)
            ->find();
        if(empty($data['myScore'])){
            $data['myScore'] =[];
        }
        $rate = Db::name('score')
            ->field('FORMAT(sum(score)/count(udid),0) as score')
            ->where(['firm'=>$user['firm'],'llid'=>$content['llid'],'status'=>1])
            ->group('llid')
            ->select();
        if(empty($rate)){
            $data['rate'] = 100;
        }else{
            $data['rate'] = $rate[0]['score'];
        }
        $data['lists'] = Db::name('score')
            ->field('s.score,s.comment,s.createtime,ud.nickname,ud.avatar,ud.section')->alias('s')
            ->join('users_detail ud','s.udid = ud.id')
            ->where(['s.firm'=>$user['firm'],'s.llid'=>$content['llid'],'s.status'=>1])
            ->page($content['page'],$number)
            ->order('s.id desc')
            ->select();
        $data['page'] = $content['page'];
        $data['count'] = Db::name('score')->where(['firm'=>$user['firm'],'llid'=>$content['llid'],'status'=>1])->count();
        return $data;
    }

    public function addScoreAction($content,$user)
    {
        $data['udid'] = $user['id'];
        $data['firm'] = $user['firm'];
        $data['llid'] = $content['llid'];
        $score = Db::name('score');
        if($score->where($data)->find()){
            $score->where($data)->update(['comment'=>$content['comment'],'score'=>$content['score'],'status'=>1]);
        }else{
            $data['status'] = 1;
            $data['score'] = $content['score'];
            $data['comment'] = $content['comment'];
            $score->insert($data);
        }
        $msg['message'] = '评分成功';
        return $msg;
    }

    public function delScoreAction($content,$user)
    {
        $data['udid'] = $user['id'];
        $data['firm'] = $user['firm'];
        $data['llid'] = $content['llid'];
        $data['status'] = 1;
        Db::name('score')->where($data)->update(['status'=>0]);
        $msg['message'] = '删除成功';
        return $msg;
    }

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

    public function waitPriorAction($user,$page,$number=PAGE_NUMBER)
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

    public function endPriorAction($user,$page,$number=PAGE_NUMBER)
    {
        $data['lists'] = Db::name('live_list')
            ->field('ll.id as llid,ll.name,ll.date,left(ll.start_time,5) as start_time,left(ll.end_time,5) as end_time,ll.password,ll.volume,ll.viewing,100 as score,ud.nickname,ud.avatar')->alias('ll')
            ->join('users_detail ud','ll.udid = ud.id')
            ->join('enroll e','ll.id = e.follow AND e.status = 1 AND e.udid = '.$user['id'])
//            ->join('score s','ll.id = s.llid AND s.firm ='.$user['firm'],'LEFT')//批量计算评分暂时不可用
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

    public function addPriorPostAction($data,$user)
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

    public function editPriorAction($llid,$user)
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
        return $data;
    }

    public function editPriorPostAction($data,$user)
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

    public function delPriorAction($user,$llid)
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

    public function editPeopleAction($content)
    {
        $live = Db::name('live_list')
            ->field('notify,phone')
            ->where(['id'=>$content['llid'],'status'=>['in','1,3']])
            ->find();
        if($content['notify']){
            $data['notify'] = $content['notify'].','.$live['notify'];
        }
        if($content['phone']){
            $data['phone'] = $content['phone'].','.$live['notify'];
        }
        if($data){
            Db::name('live_list')
                ->where(['id'=>$content['llid'],'status'=>['in','1,3']])
                ->update($data);
            Db::name('live_list')
                ->where('id',$content['llid'])
                ->setInc('number',$content['count']);
        }
        $data['message'] = '修改成功';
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
    public function giftListsAction()
    {
        $where['parent'] = 20;
        $where['type'] = 1;
        $where['enabled'] = 1;
        $data = Db::name('config')->field('id as cid,name,description as image')->where($where)->order('sort asc')->select();
        return $data;
    }

    public function giftSendAction($content,$user)
    {
        $live = Db::name('live_list')->field('id as cid,udid,status')->where('id',$content['llid'])->find();
        if($live['status'] != 2){
            $msg['message'] = '直播已结束';
            $msg['code'] = 400;
        }else{
            $data['udid'] = $user['id'];
            $data['firm'] = $user['firm'];
            $data['llid'] = $content['llid'];
            $data['cid'] = $content['cid'];
            $data['receive'] = $live['udid'];
            $data['description'] = '礼物赠送';
            Db::name('prizes')->insert($data);
            $configDb = Db::name('config')->field('amount')->where('id',$content['cid'])->find();
            Db::name('live_list')->where('id',$content['llid'])->setInc('score',$configDb['amount']);
            $msg['message'] = '已向主播送出礼物';
        }
        return $msg;
    }

    public function giftRecordAction($user,$page,$number=PAGE_NUMBER)
    {
        $data['lists'] = Db::name('prizes')
            ->field('p.llid,p.receive,ud.nickname,ud.avatar,ll.name,count(p.llid) as number')->alias('p')
            ->join('users_detail ud','p.receive = ud.id')
            ->join('live_list ll','p.cid = ll.id')
            ->where(['p.udid'=>$user['id'],'p.firm'=>$user['firm']])
            ->page($page,$number)
            ->group('p.llid')
            ->order('p.id desc')
            ->select();
        $data['page'] = $page;
        $data['count'] = Db::name('prizes')
            ->where(['udid'=>$user['id'],'firm'=>$user['firm']])
            ->group('llid')
            ->count();
        return $data;
    }
}