<?php

Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');
Yaf_Loader::import(EXTEND_PATH.'/qvideo/Videos.php');
Yaf_Loader::import(EXTEND_PATH.'/qmessage/Messages.php');

class HomeController extends Controller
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
        $this->model = new ModelModel();
        $this->meeting = new MeetingModel();
        $this->question = new QuestionModel();
        $this->getView()->assign("user", $this->authentication['data']);
    }

    public function indexAction()
    {
        $play = $this->model->liveAction($this->authentication['data']);
        if($play){
            $video['sdkAppID'] = $this->sdkAppID;
            $video['accountType'] = $this->accountType;
            $video['nickname'] = $this->authentication['data']['nickname'];
            $video['udid'] = $this->authentication['data']['id'];
            $video['avatar'] = $this->authentication['data']['avatar'];
            $videos = new Videos();
            $video['url'] = $videos->getPlayUrl($play['channel']);
            $video['tim'] = $this->authentication['tim'];
            $video['channel'] = $play['channel'];
            $this->getView()->assign("video", $video);
        }
        $meeting = $this->meeting->listsAction($this->authentication['data']['firm'],1,4);
        $prior = $this->model->priorListsAction($this->authentication['data'],1,4);
        $live = $this->model->liveListsAction($this->authentication['data'],1,4);
        $back = $this->model->backListsAction($this->authentication['data'],1,4);
        $excellent = $this->question->excellentAction($this->authentication['data']['firm'],1);
        $gift = $this->model->giftListsAction();
        $this->getView()->assign("meeting", $meeting['lists']);
        $this->getView()->assign("play", $play);
        $this->getView()->assign("prior", $prior['lists']);
        $this->getView()->assign("live", $live['lists']);
        $this->getView()->assign("back", $back['lists']);
        $this->getView()->assign("excellent", $excellent['top']);
        $this->getView()->assign("gift", $gift);
        $this->getView()->assign("title", '首页');
    }

    public function liveAction()
    {
        $llid=$this->getRequest()->get("llid");
        $play = $this->model->playAction($this->authentication['data'],$llid);
        if($play){
            $videos = new Videos();
            $video['url'] = $videos->getPlayUrl($play['channel']);
            $video['sdkAppID'] = $this->sdkAppID;
            $video['accountType'] = $this->accountType;
            $video['nickname'] = $this->authentication['data']['nickname'];
            $video['udid'] = $this->authentication['data']['id'];
            $video['avatar'] = $this->authentication['data']['avatar'];
            $video['tim'] = $this->authentication['tim'];
            $video['channel'] = $play['channel'];
            $this->model->addWatchAction($llid,$this->authentication['data']['firm'],2);
            $this->getView()->assign("video", $video);
        }
        $gift = $this->model->giftListsAction();
        $this->getView()->assign("play", $play);
        $this->getView()->assign("gift", $gift);
        $this->getView()->assign("title", '直播');
    }

    public function backAction()
    {
        $llid=$this->getRequest()->get("llid");
        $play = $this->model->backAction($this->authentication['data'],$llid);
        if($play){
            $videos = new Videos();
            $video['url'] = $videos->getVideoInfo($play['video']);
            $video['sdkAppID'] = $this->sdkAppID;
            $video['accountType'] = $this->accountType;
            $video['nickname'] = $this->authentication['data']['nickname'];
            $video['udid'] = $this->authentication['data']['id'];
            $video['avatar'] = $this->authentication['data']['avatar'];
            $video['tim'] = $this->authentication['tim'];
            $video['channel'] = $play['channel'];
            $this->model->addWatchAction($llid,$this->authentication['data']['firm'],9);
            $this->getView()->assign("video", $video);
        }
        $this->getView()->assign("play", $play);
        $this->getView()->assign("title", '回放');
    }

    public function enrollAction()
    {
        if($this->getRequest()->isPost()){
            $content = $this->getRequest()->getPost();
            $validate = new Validate([
                'llid' => 'require|number|egt:1|exist:live_list,id',
            ]);
            $validate->message([
                'llid.require' => '课程不能为空',
                'llid.number' => '课程类型错误',
                'llid.egt' => '课程错误',
                'llid.exist' => '课程不存在',
            ]);
            if ($validate->check($content)) {
                $data = $this->model->enrollAction($content['llid'],$this->authentication['data']);
                $code = 200;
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

    public function passwordAction()
    {
        if($this->getRequest()->isPost()){
            $content = $this->getRequest()->getPost();
            $validate = new Validate([
                'llid' => 'require|number|egt:1|exist:live_list,id',
                'password' => 'require|number|length:6|between:100000,999999',
            ]);
            $validate->message([
                'llid.require' => '课程不能为空',
                'llid.number' => '课程类型错误',
                'llid.egt' => '课程错误',
                'llid.exist' => '课程不存在',
                'password.require' => '密码不能为空',
                'password.number' => '密码错误',
                'password.length' => '密码错误',
                'password.between' => '密码错误',
            ]);
            if ($validate->check($content)) {
                $data = $this->model->passwordAction($content,$this->authentication['data']);
                if(!$data){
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
}
