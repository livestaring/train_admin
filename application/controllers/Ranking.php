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
        $this->course = new CourseModel();
        $this->getView()->assign("user", $this->authentication['data']);
    }

    public function indexAction()
    {
        $excellent = $this->course->excellentAction($this->authentication['data']['firm'],1);
        $this->getView()->assign("excellent", $excellent['top']);
        $this->getView()->assign("title", '学员');
    }

}
