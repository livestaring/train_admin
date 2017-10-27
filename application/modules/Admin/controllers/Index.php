<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/10/27
 * Time: 15:44
 */

Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');

class IndexController extends Controller
{
    public function indexAction()
    {
        $this->getView()->assign("title", '管理后台首页');
    }
}