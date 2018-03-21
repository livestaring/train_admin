<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-9-22
 * Time: 17:54
 */
Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');

class SortController extends Controller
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
    }

    public function indexAction()
        {

            $this->getView()->assign("title", '论坛');
        }

}


