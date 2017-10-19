<?php

Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');

class CourseController extends Controller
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

    public function priorAction()
    {
        $page=$this->getRequest()->get("page");
        $user = $this->authentication['data'];
        $prior = $this->course->priorListsAction($user,$page);
        $this->getView()->assign("prior", $prior);
        $this->getView()->assign("title", '预告');
    }

    public function liveAction()
    {
        $page=$this->getRequest()->get("page");
        $user = $this->authentication['data'];
        $live = $this->course->liveListsAction($user,$page);
        $this->getView()->assign("live", $live);
        $this->getView()->assign("title", '直播');
    }

    public function backAction()
    {
        $page=$this->getRequest()->get("page");
        $user = $this->authentication['data'];
        $back = $this->course->backListsAction($user,$page);
        $this->getView()->assign("back", $back);
        $this->getView()->assign("title", '回放');
    }
}
