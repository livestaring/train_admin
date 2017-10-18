<?php

Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');
Yaf_Loader::import(EXTEND_PATH.'/qvideo/Videos.php');
Yaf_Loader::import(EXTEND_PATH.'/qmessage/Messages.php');

class HomeController extends Controller
{
    public function init()
    {
        $this->authentication = $this->authentication();
        if(!$this->authentication)
        {
            $this->redirect(HTTP_LIVESTAR);
            exit;
        }
        $this->course = new CourseModel();
        $this->getView()->assign("user", $this->authentication['data']);
    }

    public function indexAction()
    {
        $video['sdkAppID'] = 1400043256;
        $video['accountType'] = 17845;


        $play = $this->course->liveAction($this->authentication['data']);
        $videos = new Videos();
        $video['url'] = $videos->getPlayUrl($play['channel']);
        $messages = new Messages();
        $message = $messages->
        $prior = $this->course->priorListsAction($this->authentication['data'],1,4);
        $live = $this->course->liveListsAction($this->authentication['data'],1,4);
        $back = $this->course->backListsAction($this->authentication['data'],1,4);
        $excellent = $this->course->excellentAction($this->authentication['data']['firm']);
        $this->getView()->assign("play", $play);
        $this->getView()->assign("prior", $prior['lists']);
        $this->getView()->assign("live", $live['lists']);
        $this->getView()->assign("back", $back['lists']);
        $this->getView()->assign("excellent", $excellent['top']);
    }

}
