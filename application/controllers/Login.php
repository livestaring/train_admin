<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/10/17
 * Time: 15:41
 */

Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');

class LoginController extends Controller
{
    public function init()
    {
        $this->authentication = $this->authentication();
        if($this->authentication)
        {
            $this->redirect(HTTP_LIVESTAR.'Home/index');
            exit;
        }
        $this->model = new ModelModel();
        $this->session = Yaf_Session::getInstance();
    }

    public function indexAction()
    {
    }


    public function codeAction()
    {
        if($this->getRequest()->isPost()){
            $content = $_POST;
            $validate = new Validate([
                'phone' => 'require|number|length:11',
            ]);
            $validate->message([
                'phone.require' => '手机号不能为空',
                'phone.number' => '手机号只能是数字',
                'phone.length' => '手机号长度错误',
            ]);
            if ($validate->check($content)) {
                if($this->verifyCode($content['phone'])){
                    $code = 200;
                    $data['message'] = '验证码已下发,请注意查收';
                }else{
                    $code = 400;
                    $data['message'] = '验证码下发失败,请稍后重试';
                }
            }else{
                $code = 400;
                $data['message'] = $validate->getError();
            }
        }else{
            $code = 500;
            $data['message'] = '请求错误';
            $content = $_REQUEST;
        }
        $this->returnApi($data,$code,$content);
    }

    public function signInAction()
    {
        if($this->getRequest()->isPost()){
            $content = $_POST;
            $validate = new Validate([
                'phone' => 'require|number|length:11',
                'code' => 'require|number|length:4',
                'firm' => 'require|alphaNum|length:6|exist:firm,code',
            ]);
            $validate->message([
                'phone.require' => '手机号不能为空',
                'phone.number' => '手机号只能是数字',
                'phone.length' => '手机号长度错误',
                'code.require' => '验证码不能为空',
                'code.number' => '验证码只能是数字',
                'code.length' => '验证码长度错误',
                'firm.require' => '企业码不能为空',
                'firm.alphaNum' => '企业码只能是字母和数字',
                'firm.length' => '企业码长度错误',
                'firm.exist' => '企业码不存在',
            ]);
            $redis = Yaf_Registry::get('redis');
            $vCode = $redis->get('Code-'.$content['phone']);
            if ($validate->check($content) && $vCode == $content['code']){
                $redis->del('Code-'.$content['phone']);
                $code = 200;
                $ip = $this->ip(1,true);
                $data['data'] = $this->model->signInAction($content,$ip);
                $data['share'] =  $this->model->shareAction($data['data']['firm']);
                if(!empty($data['data'])){
                    $message = new Messages();
                    $message->account_import([(string)$data['data']['id'],$data['data']['nickname'],$data['data']['avatar']]);
                    $data['tim'] = $message->usrsig($data['data']['id']);
                    $data['token'] = $this->tokenProduce($data['data']['phone'],$data);
                    $this->session->token = $data['token'];
                    $data['udid'] = $data['data']['id'];
                    unset($data['data']['id']);
                }

            }elseif($vCode != $content['code']){
                $code = 400;
                $data['message'] = '验证码错误';
            }else{
                $code = 400;
                $data['message'] = $validate->getError();
            }
        }else{
            $code = 500;
            $data['message'] = '请求错误';
            $content = $_REQUEST;
        }
        $this->returnApi($data,$code,$content);
    }

    public function signOutAction()
    {
        if($this->getRequest()->isPost()){
            $content = $_POST;
            $code = 200;
            $data['message'] = '成功退出登录';
            $redis = Yaf_Registry::get('redis');
            $redis->del('User-'.$this->authentication['data']['phone']);
            $this->session->del('token');
        }else{
            $code = 500;
            $data['message'] = '请求错误';
            $content = $_REQUEST;
        }
        $this->returnApi($data,$code,$content);
    }
}