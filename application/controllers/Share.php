<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-9-28
 * Time: 19:31
 */

Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');

class ShareController extends Controller
{
    public function liveAction()
    {
        $token = $this->getRequest()->get("token");
        $user =$this->authentication($token);
        if($user){
            $llid=$this->getRequest()->get("llid");
            $info = Db::name('live_list')
                ->field('ll.id as llid,ll.name,ll.play,ll.click,ll.viewing,ll.channel,ll.status,ud.nickname,ud.avatar')->alias('ll')
                ->join('users_detail ud','ll.udid = ud.id')
                ->where(['ll.id'=>$llid,'ll.firm'=>$user['data']['firm']])
                ->find();
            $url = $this->getPlayUrl($info['channel']);
            $tim = $user['tim'];
            $user = $user['data'];
        }else{
            $info='登录超时、请重新登录';
            $url ='分享链接已超时';
            $tim ='用户登录失效';
            $user ='用户信息失效';
        }
        $this->getView()->assign("url", $url);
        $this->getView()->assign("tim", $tim);
        $this->getView()->assign("info", $info);
        $this->getView()->assign("user", $user);
    }
    /**
     * 获取播放地址
     * @param int $bizId 您在腾讯云分配到的bizid
     * @param String $streamId 您用来区别不通推流地址的唯一id
     * @return String url
     */
    public function getPlayUrl($streamId,$bizId =5853)
    {
        $livecode = $bizId.'_'.$streamId; //直播码
        $url = [
            'rtmp://'.$bizId.'.liveplay.myqcloud.com/live/'.$livecode,
            'http://'.$bizId.'.liveplay.myqcloud.com/live/'.$livecode.'.flv',
            'http://'.$bizId.'.liveplay.myqcloud.com/live/'.$livecode.'.m3u8'
        ];
        return $url;
    }
}