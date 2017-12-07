<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/10/27
 * Time: 13:55
 */

Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');

class QuestionController extends Controller
{
    public function answerAction()
    {
        $this->getView()->assign("title", '试卷预览');
    }
    public function editAction()
    {
        $this->getView()->assign("title", '试卷编辑');
    }
    public function excellentAction()
    {
        $this->getView()->assign("title", '优秀学员');
    }
    public function rankingAction()
    {
        $this->getView()->assign("title", '成绩排名');
    }
    public function resultAction()
    {
        $this->getView()->assign("title", '成绩卡');
    }
    public function reviewAction()
    {
        $this->getView()->assign("title", '考题回顾');
    }
    public function previewAction()
    {
        $this->getView()->assign("title", '试卷预览');
    }

    public function reeditAction()
    {
        $this->getView()->assign("title", '试卷修改');
    }
}