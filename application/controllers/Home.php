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
        $this->getView()->assign("user", $this->authentication['data']);
    }

    public function indexAction()
    {
        $prior = $this->home->priorListsAction($this->authentication['data'],1,4);
        $live = $this->home->liveListsAction($this->authentication['data'],1,4);
        $back = $this->home->backListsAction($this->authentication['data'],1,4);
        $excellent = $this->home->excellentAction($this->authentication['data']['firm'],1);
        $this->getView()->assign("prior", $prior['lists']);
        $this->getView()->assign("live", $live['lists']);
        $this->getView()->assign("back", $back['lists']);
        $this->getView()->assign("excellent", $excellent['top']);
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
