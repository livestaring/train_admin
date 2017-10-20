<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/10/20
 * Time: 13:36
 */

Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');
class UserController extends Controller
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

    public function siteAction()
    {

    }

    public function resultAction()
    {

    }

    public function bookedAction()
    {

    }

    public function recordAction()
    {

    }
}