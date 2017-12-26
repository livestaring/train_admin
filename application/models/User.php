<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/12/26
 * Time: 11:28
 */

class UserModel
{
    public function editAction($data,$udid,$path,$file)
    {
        if($path && $file){
            $avatar = Db::name('users_detail')->field('avatar')->where('id',$udid)->find();
            $imgUrl = parse_url($avatar['avatar']);
            $hostUrl = parse_url(HTTP_WEB);
            if(!empty($imgUrl['host']) && !empty($hostUrl['host']) && ($imgUrl['host'] == $hostUrl['host'])){
                $this->deleteImg($imgUrl['path']);
            }
            $data['avatar'] = $this->moveImg($path,$file,1);
        }
        Db::name('users_detail')->where('id',$udid)->update($data);
        $msg['data'] =  Db::name('users_detail')
            ->field('id,phone,avatar,nickname,firm,sex,type,section,duties')
            ->where('id',$udid)
            ->find();
        $model = new ModelModel();
        $msg['data']['ranking'] = $model->rankingAction($msg['data']['firm'],$udid);
        $msg['message'] = '资料修改成功';
        return $msg;
    }

    public function recordAction($udid,$page,$number=PAGE_NUMBER)
    {
        $data['lists'] = Db::name('order')
            ->field('o.number,FORMAT(o.money /100,2) as money,o.lasttime,o.type,o.status,c.name')->alias('o')
            ->join('config c','c.id = o.cid')
            ->where('udid',$udid)
            ->page($page,$number)
            ->order('o.id desc')
            ->select();
        $data['page'] = $page;
        $data['count'] = Db::name('order')->where('udid',$udid)->count();
        return $data;
    }
}