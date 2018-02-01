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

class MeetingController extends Controller
{
    public function init()
    {
        $this->session = Yaf_Session::getInstance();
    }

    public function indexAction()
    {
        $mid=$this->getRequest()->get("mid");
        $info = Db::name('meeting')
            ->field('m.id as mid,if(m.password,1,0) as password,m.status,m.play,m.viewing,CONCAT(ud.nickname,"的即时培训") as name,ud.avatar')->alias('m')
            ->join('users_detail ud','m.udid = ud.id')
            ->where(['m.id'=>$mid])
            ->find();
        if($info['status'] == 1){
            $this->redirect('live?mid='.$mid);
            exit;
        }
        if($info['status'] == 9){
            $this->redirect('back?mid='.$mid);
            exit;
        }
        $this->getView()->assign("info", $info);
    }

    public function backAction()
    {
        $mid=$this->getRequest()->get("mid");
        $info = Db::name('meeting')
            ->field('m.id as mid,if(m.password,1,0) as password,m.status,m.play,m.viewing,m.click,m.channel,m.status,CONCAT(ud.nickname,"的即时培训") as name,ud.avatar')->alias('m')
            ->join('users_detail ud','m.udid = ud.id')
            ->where(['m.id'=>$mid])
            ->find();
        Db::name('live_list')->where(['id'=>$mid])->setInc('viewing');
        if($info['status'] != 9){
            $this->redirect('index?mid='.$mid);
            exit;
        }
        $video = new Videos();
        $url = $video->getVideoInfo($info['video']);
        $this->getView()->assign("url", $url);
        $this->getView()->assign("info", $info);
    }

    public function liveAction()
    {
        $mid=$this->getRequest()->get("mid");
        $info = Db::name('meeting')
            ->field('m.id as mid,if(m.password,1,0) as password,m.status,m.play,m.viewing,m.click,m.channel,m.status,CONCAT(ud.nickname,"的即时培训") as name,ud.avatar')->alias('m')
            ->join('users_detail ud','m.udid = ud.id')
            ->where(['m.id'=>$mid])
            ->find();
        if($info['status'] != 1){
            $this->redirect('index?mid='.$mid);
            exit;
        }
        $play = Db::name('meeting')->field('SEC_TO_TIME(TIMESTAMPDIFF(SECOND,play_time,NOW())) as play')->where(['id' => $mid])->find();
        $info['play'] = $play['play'];
        $url = $this->getPlayUrl($info['channel']);
        if(!$this->session->user){
            Db::name('meeting')->where(['id'=>$info['mid']])->inc('click')->setInc('viewing');
            $user['sdkAppID'] = 1400043256;
            $user['accountType'] = 17845;
            $udid = mt_rand(100000000, 999999999);
            $user['nickname'] = '会议人员'.substr($udid,-4);
            $user['udid'] = $udid;
            $user['avatar'] = 'http://train.img.livestaring.com/log.png';
            $message = new Messages();
            $user['tim'] = $message->usrsig($user['udid']);
            $message->account_import([(string)$user['udid'],$user['nickname'],$user['avatar']]);
            $this->session->user=$user;
        }else{
            $user = $this->session->user;
        }

        $this->getView()->assign("url", $url);
        $this->getView()->assign("user", $user);
        $this->getView()->assign("info", $info);
    }

    public function passwordAction()
    {
        if($this->getRequest()->isPost()){
            $content = $this->getRequest()->getPost();
            $validate = new Validate([
                'mid' => 'require|number|egt:1|exist:meeting,id',
                'password' => 'require|number|length:6|between:100000,999999',
            ]);
            $validate->message([
                'mid.require' => '课程不能为空',
                'mid.number' => '课程类型错误',
                'mid.egt' => '课程错误',
                'mid.exist' => '课程不存在',
                'password.require' => '密码不能为空',
                'password.number' => '密码错误',
                'password.length' => '密码错误',
                'password.between' => '密码错误',
            ]);
            if ($validate->check($content)) {
                if(!Db::name('meeting')->where(['id'=>$content['mid'],'password'=>$content['password'],'status'=>1])->find()){
                    $code = 400;
                    $data['message'] = '密码错误';
                }else{
                    $code = 200;
                    $data['message'] = '验证通过';
                }
            }else{
                $code = 400;
                $data['message'] = $validate->getError();
            }
        }else{
            $code = 500;
            $data['message'] = '请求错误';
            $content = $this->getRequest()->getRequest();
        }
        $this->returnApi($data,$code,$content);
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
            'https://'.$bizId.'.liveplay.myqcloud.com/live/'.$livecode.'.flv',
            'https://'.$bizId.'.liveplay.myqcloud.com/live/'.$livecode.'.m3u8'
        ];
        return $url;
    }

}
