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
        $this->home = new HomeModel();
        $this->getView()->assign("user", $this->authentication['data']);
    }

    public function liveAction()
    {
        $live = $this->home->liveListsAction($this->authentication['data'],1,4);
        $this->getView()->assign("live", $live['lists']);
    }

    public function priorAction()
    {
        $prior = $this->home->priorListsAction($this->authentication['data'],1,4);
        $this->getView()->assign("prior", $prior['lists']);
    }

    public function backAction()
    {
        $back = $this->home->backListsAction($this->authentication['data'],1,4);
        $this->getView()->assign("back", $back['lists']);
    }

}
