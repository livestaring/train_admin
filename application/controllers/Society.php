<?php

Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');

class SocietyController extends Controller
{
    public function init()
    {
        $this->authentication = $this->authentication();
        if(!$this->authentication)
        {
            $this->redirect(HTTP_LIVESTAR);
            exit;
        }
        $this->getView()->assign("user", $this->authentication['data']);
    }

    public function indexAction()
    {
        $this->getView()->assign("title", '论坛');
    }

    public function detailAction()
    {
        $this->getView()->assign("title", '详细');
    }

    public function sendAction()
    {
        $this->getView()->assign("title", '发布');
    }

}
