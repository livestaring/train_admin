<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/11/14
 * Time: 9:46
 */

Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');

class QuestionController extends Controller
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

    public function answerAction()
    {
        $this->getView()->assign("title", '考试');
    }

    public function reviewAction()
    {
        $this->getView()->assign("title", '回顾');
    }

    public function evaluateAction()
    {
        $this->getView()->assign("title", '评价');
    }

    public function answerPostAction()
    {
        $this->getView()->assign("title", '考试提交');
    }
}