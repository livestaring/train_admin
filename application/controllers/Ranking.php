<?php

Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');

class RankingController extends Controller
{
    public function init()
    {
        $this->authentication = $this->authentication();
        if(!$this->authentication)
        {
            $this->redirect(HTTP_LIVESTAR);
            exit;
        }
        $this->model = new ModelModel();
        $this->getView()->assign("user", $this->authentication['data']);
    }

    public function indexAction()
    {
        $page=$this->getRequest()->get("page");
        $excellent = $this->model->excellentAction($this->authentication['data']['firm'],$page);
        $myRanking = $this->model->myRankingAction($this->authentication['data']);
        $this->getView()->assign("excellent", $excellent['top']);
        $this->getView()->assign("myRanking", $myRanking);
        $this->getView()->assign("title", '学员');
    }

}
