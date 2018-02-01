<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/12/20
 * Time: 16:21
 */

Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');
Yaf_Loader::import(EXTEND_PATH.'/qvideo/Videos.php');

class MeetingController extends Controller
{
    protected $sdkAppID = 1400043256;
    protected $accountType = 17845;

    public function init()
    {
        $this->authentication = $this->authentication();
        if(!$this->authentication)
        {
            $this->redirect('/');
            exit;
        }
        $this->meeting = new MeetingModel();
        $this->getView()->assign("user", $this->authentication['data']);
    }

    public function liveListsAction()
    {
        $page=$this->getRequest()->get("page");
        $user = $this->authentication['data'];
        $meeting = $this->meeting->liveListsAction($user['firm'],$page);
        $this->getView()->assign("meeting", $meeting);
        $this->getView()->assign("title", '会议列表');
    }

    public function liveAction()
    {
        $mid=$this->getRequest()->get("mid");
        $live = $this->meeting->liveAction($this->authentication['data'],$mid);
        $videos = new Videos();
        $video['url'] = $videos->getPlayUrl($live['channel']);
        $video['sdkAppID'] = $this->sdkAppID;
        $video['accountType'] = $this->accountType;
        $video['nickname'] = $this->authentication['data']['nickname'];
        $video['udid'] = $this->authentication['data']['id'];
        $video['avatar'] = $this->authentication['data']['avatar'];
        $video['tim'] = $this->authentication['tim'];
        $video['channel'] = $live['channel'];
        $this->meeting->addWatchAction($mid,$this->authentication['data']['firm'],1);
        $this->getView()->assign("video", $video);
        $this->getView()->assign("live", $live);
        $this->getView()->assign("title", '观看会议');
    }

    public function backListsAction()
    {
        $page=$this->getRequest()->get("page");
        $user = $this->authentication['data'];
        $back = $this->meeting->backListsAction($user['firm'],$page);
        $this->getView()->assign("back", $back);
        $this->getView()->assign("title", '往期培训');
    }

    public function backAction()
    {
        $mid=$this->getRequest()->get("mid");
        $play = $this->meeting->backAction($this->authentication['data'],$mid);
        $videos = new Videos();
        $video['url'] = $videos->getVideoInfo($play['video']);
        $video['sdkAppID'] = $this->sdkAppID;
        $video['accountType'] = $this->accountType;
        $video['nickname'] = $this->authentication['data']['nickname'];
        $video['udid'] = $this->authentication['data']['id'];
        $video['avatar'] = $this->authentication['data']['avatar'];
        $video['tim'] = $this->authentication['tim'];
        $video['channel'] = $play['channel'];
        $this->meeting->addWatchAction($mid,$this->authentication['data']['firm'],9);
        $this->getView()->assign("video", $video);
        $this->getView()->assign("play", $play);
        $this->getView()->assign("title", '回放');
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
                'mid.require' => '会议不能为空',
                'mid.number' => '会议类型错误',
                'mid.egt' => '会议错误',
                'mid.exist' => '会议不存在',
                'password.require' => '密码不能为空',
                'password.number' => '密码错误',
                'password.length' => '密码错误',
                'password.between' => '密码错误',
            ]);
            if ($validate->check($content)) {
                if($this->meeting->passwordAction($content,$this->authentication['data'])){
                    $code = 200;
                    $data['message'] = '验证通过';
                }else{
                    $code = 400;
                    $data['message'] = '密码错误';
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

    public function delAction()
    {
        if($this->getRequest()->isPost()){
            $content = $this->getRequest()->getPost();
            $validate = new Validate([
                'mid' => 'require|number|egt:1|exist:meeting,id',
            ]);
            $validate->message([
                'token.require' => 'token不能为空',
                'mid.require' => '培训不能为空',
                'mid.number' => '培训类型错误',
                'mid.egt' => '培训错误',
                'mid.exist' => '培训不存在',
            ]);
            if ($validate->check($content)) {
                $user = $this->authentication($content['token']);
                if($user){
                    $meeting = new MeetingModel();
                    $mid = $content['mid'];
                    $data = $meeting->delAction($user,$mid);
                    if(empty($data['code'])){
                        $code = 200;
                    }else{
                        $code = 400;
                        unset($data['code']);
                    }
                }else{
                    $code = 300;
                    $data['message'] = '您的账户已在其他设备上登录';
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
}