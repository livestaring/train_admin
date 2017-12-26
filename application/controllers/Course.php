<?php

Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');

class CourseController extends Controller
{
    public function init()
    {
        $this->authentication = $this->authentication();
        if(!$this->authentication)
        {
            $this->redirect('/');
            exit;
        }
        $this->course = new CourseModel();
        $this->getView()->assign("user", $this->authentication['data']);
    }

    public function priorAction()
    {
        $page=$this->getRequest()->get("page");
        $user = $this->authentication['data'];
        $prior = $this->course->priorListsAction($user,$page);
        $this->getView()->assign("prior", $prior);
        $this->getView()->assign("title", '预告');
    }

    public function liveAction()
    {
        $page=$this->getRequest()->get("page");
        $user = $this->authentication['data'];
        $live = $this->course->liveListsAction($user,$page);
        $this->getView()->assign("live", $live);
        $this->getView()->assign("title", '直播');
    }

    public function backAction()
    {
        $page=$this->getRequest()->get("page");
        $user = $this->authentication['data'];
        $back = $this->course->backListsAction($user,$page);
        $this->getView()->assign("back", $back);
        $this->getView()->assign("title", '回放');
    }

    public function enrollAction()
    {
        if($this->getRequest()->isPost()){
            $content = $this->getRequest()->getPost();
            $validate = new Validate([
                'llid' => 'require|number|egt:1|exist:live_list,id',
            ]);
            $validate->message([
                'llid.require' => '课程不能为空',
                'llid.number' => '课程类型错误',
                'llid.egt' => '课程错误',
                'llid.exist' => '课程不存在',
            ]);
            if ($validate->check($content)) {
                $user = $this->authentication['data'];
                $data = $this->course->enrollAction($content['llid'],$user);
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
