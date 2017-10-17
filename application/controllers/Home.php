<?php

Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');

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
        $this->home = new HomeModel();
    }

    public function indexAction()
    {
        $user = $this->authentication['data'];
        $prior = $this->home->priorListsAction($user,1,4);
        $live = $this->home->liveListsAction($user,1,4);
        $back = $this->home->backListsAction($user,1,4);
        $excellent = $this->home->excellentAction($user['firm'],1);
        $this->getView()->assign("prior", $prior);
        $this->getView()->assign("live", $live);
        $this->getView()->assign("back", $back);
        $this->getView()->assign("excellent", $excellent);
    }

    public function priorAction()
    {
        $page=$this->getRequest()->get("page");
        $user = $this->authentication['data'];
        $prior = $this->home->priorListsAction($user,$page);
        $this->getView()->assign("prior", $prior);
    }

    public function liveAction()
    {
        $page=$this->getRequest()->get("page");
        $user = $this->authentication['data'];
        $live = $this->home->liveListsAction($user,$page);
        $this->getView()->assign("live", $live);
    }

    public function backAction()
    {
        $page=$this->getRequest()->get("page");
        $user = $this->authentication['data'];
        $back = $this->home->backListsAction($user,$page);
        $this->getView()->assign("back", $back);
    }

    public function excellentAction()
    {
        $page=$this->getRequest()->get("page");
        $user = $this->authentication['data'];
        $excellent = $this->home->excellentAction($user['firm'],$page);
        $this->getView()->assign("excellent", $excellent);
    }
}
