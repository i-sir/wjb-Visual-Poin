<?php

namespace api\wxapp\controller;

use api\common\model\MemberModel;
use cmf\controller\RestBaseController;
use think\db\Query;
use think\facade\Db;

error_reporting(0);

/**
 * 测试接口
 */
class TestController extends RestBaseController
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


    /**
     * 获取 配置 参数
     * @return void
     */
    public function get_config_test()
    {
        $wx_image = cmf_config('wx_image');
        dump($wx_image);
    }

}