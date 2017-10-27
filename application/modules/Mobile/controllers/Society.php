<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-9-28
 * Time: 19:43
 */

Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');

class SocietyController extends Controller
{
    public function addAction()
    {
        $this->getView()->assign("title", '论坛发帖');
    }
    public function demandAction()
    {
        $this->getView()->assign("title", '需求发布');
    }
    public function detailAction()
    {
        $this->getView()->assign("title", '帖子详情');
    }
    public function homeAction()
    {
        $this->getView()->assign("title", '社区首页');
    }
    public function societyListsAction()
    {
        $this->getView()->assign("title", '帖子列表');
    }

}