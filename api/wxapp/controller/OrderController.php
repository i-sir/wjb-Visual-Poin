<?php

namespace api\wxapp\controller;


use api\wxapp\model\order\OrderModel;
use think\facade\Db;
use think\facade\Cache;
use cmf\controller\RestBaseController;
use wxapp\aes\WXBizDataCrypt;
use think\Validate;
use cmf\lib\Upload;
use OpenApi\Annotations as OA;
use plugins\weixin\lib\TPweixin as Wechat;

header('Access-Control-Allow-Origin:*');
// 响应类型
header('Access-Control-Allow-Methods:*');
// 响应头设置
header('Access-Control-Allow-Headers:*');
error_reporting(0);

/**
 * 订单管理
 */
class OrderController extends RestBaseController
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
        $this->openid  = $openid;
        $this->wxfans  = $wxfans;
        $this->user_id = Db::name("member")->where("openid", $openid)->value('id');


    }



}