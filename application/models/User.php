<?php
/**
 * Created by PhpStorm.
 * User: Administrator
 * Date: 17/12/26
 * Time: 11:28
 */

class UserModel
{

    public function signInAction($data,$ip)
    {
        $database =  Db::name('users_detail')
            ->field('id,phone,avatar,nickname,firm,sex,status,type,section,duties')
            ->where('phone',$data['phone'])
            ->find();
        if(empty($database)){
            $nickname = '新用户'.mb_substr($data['phone'],7,4);
            $user['phone'] = $data['phone'];
            $user['nickname'] = $nickname;
            $user['firm'] = $data['firm'];
            $user['sex'] = 0;
            $user['status'] = 1;
            $user['type'] = 0;
            $user['createip'] = $ip;
            $user['lastip'] = $ip;
            $udid = Db::name('users_detail')->insertGetId($user);

            $database['id'] = $udid;
            $database['phone'] = $user['phone'];
            $database['avatar'] ='';
            $database['nickname'] =$nickname;
            $database['firm'] = $data['firm'];
            $database['sex'] = 0;
            $database['status'] = 1;
            $database['type'] = 0;
            $database['section'] = '未填写';
            $database['duties'] = '未填写';
        }else{
            if(empty($database['firm'])){
                $updata['firm'] = $data['firm'];
                $database['firm'] =$data['firm'];
            }
            $updata['lastip'] =$ip;
            Db::name('users_detail')->where(['phone'=>$data['phone'],'status'=>1])->update($updata);
        }
        $database['ranking'] = $this->rankingAction($database['firm'],$database['id']);
        return $database;
    }

    public function shareAction($firm)
    {
        $data = Db::name('firm')
            ->field('title,content,image')
            ->where(['code'=>$firm])
            ->find();
        return $data;
    }

    public function rankingAction($firm,$udid)
    {
        $redis = Yaf_Registry::get('redis');
        $lists = json_decode($redis->hget('Ranking',$firm),true);
        if(empty($lists)){
            $lists = Db::name('ranking')
                ->field('sum(total) as total,sum(correct) as correct,count(llid) as number,udid')
                ->where(['firm'=>$firm])
                ->group('udid')
                ->order('correct desc , correct/total desc')
                ->select();
            $redis->hset('Ranking',$firm, json_encode($lists));
        }
        foreach ($lists as $k=>$v) {
            if($v['udid'] == $udid){
                $data['ranking'] = '第 '. ($k + 1) .' 名';
                break;
            }
        }
        if(empty($data['ranking'])){
            $data['ranking'] = '暂无排名';
        }

        $data['count'] = Db::name('question')->where(['firm'=>$firm])->count();
        return $data;
    }

    public function editAction($data,$udid,$path,$file)
    {
        if($path && $file){
            $avatar = Db::name('users_detail')->field('avatar')->where('id',$udid)->find();
            $imgUrl = parse_url($avatar['avatar']);
            $hostUrl = parse_url(HTTP_WEB);
            $model = new ModelModel();
            if(!empty($imgUrl['host']) && !empty($hostUrl['host']) && ($imgUrl['host'] == $hostUrl['host'])){
                $model->deleteImg($imgUrl['path']);
            }
            $data['avatar'] = $model->moveImg($path,$file,1);
        }
        Db::name('users_detail')->where('id',$udid)->update($data);
        $msg['data'] =  Db::name('users_detail')
            ->field('id,phone,avatar,nickname,firm,sex,type,section,duties')
            ->where('id',$udid)
            ->find();
        $msg['data']['ranking'] = $this->rankingAction($msg['data']['firm'],$udid);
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