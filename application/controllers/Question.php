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
        $llid=$this->getRequest()->get("llid");
        $results = $this->model->resultsAction($llid,$this->authentication['data']);
        if($results['lists'])
        {
            $this->redirect('/question/results?llid='.$llid);
            exit;
        }
        $answer = $this->model->answerAction($llid,$this->authentication['data']);
        $this->getView()->assign("title", '考试');
        $this->getView()->assign("answer", $answer);
    }

    public function resultsAction()
    {
        $llid=$this->getRequest()->get("llid");
        $results = $this->model->resultsAction($llid,$this->authentication['data']);
        $this->getView()->assign("title", '结果');
        $this->getView()->assign("results", $results);
    }

    public function answerPostAction()
    {
        if($this->getRequest()->isPost()){
            $content = $this->getRequest()->getPost();
            $validate = new Validate([
                'llid' => 'require|number|egt:1|exist:live_list,id',
                'result' => 'require',
            ]);
            $validate->message([
                'llid.require' => '课程不能为空',
                'llid.number' => '课程类型错误',
                'llid.egt' => '课程错误',
                'llid.exist' => '课程不存在',
                'result.require' => '答题结果不能为空',
            ]);
            if ($validate->check($content)) {
                    $data = $this->model->answerPostAction($content,$this->authentication['data']);
                    $code = 200;
            }else{
                $code = 400;
                $data['message'] = $validate->getError();
            }
        }else{
            $code = 500;
            $data['message'] = '请求错误';
            $content = $this->getRequest()->getRequest();
        }
        $this->returnApi($data,$code,$content);
    }
}