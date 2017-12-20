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
        $this->getView()->assign("title", '会议列表');
    }

    public function liveAction()
    {
        $this->getView()->assign("title", '观看会议');
    }
}