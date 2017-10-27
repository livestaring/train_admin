<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-9-28
 * Time: 19:31
 */

Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');
Yaf_Loader::import(EXTEND_PATH.'/qmessage/Messages.php');
Yaf_Loader::import(EXTEND_PATH.'/qvideo/Videos.php');

class ShareController extends Controller
{
    public function liveAction()
    {
        $llid=$this->getRequest()->get("llid");
        $info = Db::name('live_list')
            ->field('ll.id as llid,ll.name,ll.play,ll.click,ll.viewing,ll.channel,ll.status,ll.video,ud.nickname,ud.avatar')->alias('ll')
            ->join('users_detail ud','ll.udid = ud.id')
            ->where(['ll.id'=>$llid])
            ->find();
        $user['sdkAppID'] = 1400043256;
        $user['accountType'] = 17845;
        $user['nickname'] = '学员';
        $user['udid'] = mt_rand(100000000, 999999999);
        if($info['status'] == 2){
            Db::name('live_list')->where(['id'=>$info['llid']])->inc('click')->setInc('viewing');
            $url = $this->getPlayUrl($info['channel']);
            $message = new Messages();
            $user['tim'] = $message->usrsig($user['udid']);
            $message->account_import([(string)$user['udid'],$user['nickname']]);
        }elseif ($info['status'] == 9){
            $video = new Videos();
            $url = $video->getVideoInfo($info['video']);
        }else{
            $url = [];
        }
        $this->getView()->assign("url", $url);
        $this->getView()->assign("user", $user);
        $this->getView()->assign("info", $info);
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
