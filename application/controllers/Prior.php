<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/11/16
 * Time: 15:08
 */

Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');

class PriorController extends Controller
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
        $this->getView()->assign("title", '预播');
    }

    public function addAction()
    {
        $this->getView()->assign("title", '添加');
    }

    public function addPostAction()
    {
        $this->getView()->assign("title", '添加提交');
    }

    public function editAction()
    {
        $this->getView()->assign("title", '修改');
    }

    public function editPostAction()
    {
        $this->getView()->assign("title", '修改提交');
    }

    public function delAction()
    {
        $this->getView()->assign("title", '删除');
    }
}