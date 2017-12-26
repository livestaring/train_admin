<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/12/26
 * Time: 11:12
 */

class MeetingModel
{
    public function listsAction($firm,$page,$number=PAGE_NUMBER)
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

    public function liveAction($user,$mid)
    {
        $data = Db::name('meeting')
            ->field('m.id as mid,left(right(m.play_time, 17), 14) as play_time,if(m.password,1,0) as password,m.click,CONCAT(ud.nickname,"的视频会议") as name,ud.avatar')->alias('m')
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

    public function passwordAction($content,$user)
    {
        $data = Db::name('meeting')
            ->where(['id'=>$content['mid'],'password'=>$content['password'],'firm'=>$user['firm'],'status'=>1])
            ->find();
        return $data;
    }
}