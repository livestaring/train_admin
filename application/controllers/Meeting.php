<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/12/20
 * Time: 16:21
 */

Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');

class MeetingController extends Controller
{
    public function init()
    {
        $this->authentication = $this->authentication();
        if(!$this->authentication)
        {
            $this->redirect('/');
            exit;
        }
        $this->model = new ModelModel();
        $this->getView()->assign("user", $this->authentication['data']);
    }

    public function indexAction()
    {
        $page=$this->getRequest()->get("page");
        $user = $this->authentication['data'];
        $meeting = $this->model->meetingAction($user['firm'],$page);
        $this->getView()->assign("meeting", $meeting);
        $this->getView()->assign("title", '会议列表');
    }

    public function liveAction()
    {
        $mid=$this->getRequest()->get("mid");
//        $backMeeting = $this->model->backMeetingAction($this->authentication['data'],$mid);
//        $this->getView()->assign("backMeeting", $backMeeting);
        $this->getView()->assign("title", '观看会议');
    }
}