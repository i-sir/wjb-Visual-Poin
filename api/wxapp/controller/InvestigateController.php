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

/**
 * 设计审查
 */
class InvestigateController extends RestBaseController
{
    protected function initialize()
    {
        $pluginClass       = cmf_get_plugin_class('Oss');
        $this->plugin      = new $pluginClass();
        $this->config      = $this->plugin->getConfig();
        $this->storageRoot = $this->config['protocol'] . '://' . $this->config['domain'] . '/';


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