<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 2017-9-22
 * Time: 17:54
 */
Yaf_Loader::import(CONTROLLERS_PATH.'Controller.php');

class AboutController extends Controller
{
    /**
     * 验证码下发
     */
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
            $content = $this->getRequest()->getParams();
        }
        $this->returnApi($data,$code,$content);
    }
    /**
     * 图片上传
     */
    public function uploadAction()
    {
        if($this->getRequest()->isPost()){
            $content = $_POST;
            $validate = new Validate([
                'token' => 'require',
            ]);
            $validate->message([
                'token.require' => 'token不能为空',
            ]);
            $file = $_FILES['img'];
            $type =pathinfo($file["name"]);
            if($file['size'] > 2097152){
                $code = 400;
                $data['message'] = '图片尺寸不可超过2M';

            }elseif($type['extension'] !=  'png' && $type['extension'] !=  'jpg' && $type['extension'] !=  'jpeg'){
                $code = 400;
                $data['message'] = '只能上传PNG和JPG格式的图片';

            }elseif($file['error']){
                $code = 400;
                $data['message'] = '图片上传失败、请联系管理员';

            }elseif($validate->check($content)) {
                $user = $this->authentication($content['token']);
                if($user){
                    $About = new AboutModel();
                    $data = $About->uploadAction($file);
                    if(!empty($data['code'])){
                        $code = 400;
                    }else{
                        $code = 200;
                    }
                }else{
                    $code = 300;
                    $data['message'] = '登录超时、请重新登录';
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
}