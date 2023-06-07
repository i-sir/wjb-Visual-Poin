<?php
// +----------------------------------------------------------------------
// | ThinkCMF [ WE CAN DO IT MORE SIMPLE ]
// +----------------------------------------------------------------------
// | Copyright (c) 2013-2017 http://www.thinkcmf.com All rights reserved.
// +----------------------------------------------------------------------
// | Author: Dean <zxxjjforever@163.com>
// +----------------------------------------------------------------------
namespace api\wxapp\controller;

use cmf\controller\RestBaseController;
use wxapp\aes\WXBizDataCrypt;
use think\facade\Db;

use OpenApi\Annotations as OA;
use think\Validate;
use think\facade\Cache;
use api\common\model\MemberModel;

//引入会员模型

error_reporting(0);

class LevelController extends RestBaseController
{
    protected function initialize()
    {

        $openid        = $this->request->header('openid');
        $nickname      = urldecode($this->request->header('nickname'));
        $avatar        = $this->request->header('avatar');
        $wxfans        = array(
            "openid"   => $openid,
            "nickname" => $nickname,
            "avatar"   => $avatar,
        );
        $this->wxfans  = $wxfans;
        $this->user_id = Db::name('member')->where('openid', $openid)->value('id');
        $this->member  = Db::name('member')->where('openid', $openid)->find();

        $this->memberModel = new MemberModel();

    }


}