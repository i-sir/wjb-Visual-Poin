<?php

// +----------------------------------------------------------------------

// |小程序端公共API接口

// +----------------------------------------------------------------------

// | Copyright (c) 2013-2017 http://www.thinkcmf.com All rights reserved.

// +----------------------------------------------------------------------

// | Author: Dean <zxxjjforever@163.com>

// +----------------------------------------------------------------------

namespace api\wxapp\controller;


use app\admin\model\PluginModel;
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

class PublicController extends RestBaseController
{

    protected function initialize()
    {

        $openid = $this->request->header('openid');
        if (!$openid) {
            $openid = $this->request->param('openid');
        }
        $nickname      = urldecode($this->request->header('nickname'));
        $avatar        = $this->request->header('avatar');
        $wxfans        = array(
            "openid"   => $openid,
            "nickname" => $nickname,
            "avatar"   => $avatar,
        );
        $this->wxfans  = $wxfans;
        $this->user_id = Db::name("member")->where("openid", $openid)->value('id');
    }


    /**
     * 查询系统配置信息
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *     path="/wxapp/public/find_setting",
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_setting()
    {

        $cmf_settings              = cmf_get_option('site_info');
        $cmf_settings['site_logo'] = cmf_get_asset_url($cmf_settings['site_logo']);

        $this->success("请求成功！", $cmf_settings);

    }


    /**
     * 查询导航列表
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *     path="/wxapp/public/find_navs",
     *    @OA\Parameter(
     *         name="nav_id",
     *         in="query",
     *         description="导航ID 默认为1",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_navs()
    {

        $data = $this->request->param();

        if (empty($data['nav_id'])) {
            $data['nav_id'] = 1;
        }

        $list = Db::name("nav_menu")->where("parent_id", $data['nav_id'])->where("parent_id", "<>", 0)->where("status", 1)->select()->each(function ($item, $key) {

            if ($item['icon']) {
                $item['icon'] = cmf_get_asset_url($item['icon']);
            }

            if ($item['active_icon']) {
                $item['active_icon'] = cmf_get_asset_url($item['active_icon']);
            }

            return $item;

        });
        $this->success("请求成功！", $list);
    }


    /**
     * 上传图片
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *     path="/wxapp/public/upload_asset",
     *     @OA\Parameter(
     *         name="file",
     *         in="query",
     *         description="图片",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function upload_asset()
    {

        if ($this->request->isPost()) {

            $uploader = new Upload();

            $result = $uploader->upload();

            if ($result === false) {
                $this->error($uploader->getError());
            } else {
                // TODO  增其它文件的处理
                $result['preview_url'] = cmf_get_image_preview_url($result["filepath"]);
                $result['url']         = cmf_get_image_url($result["filepath"]);
                $result['filename']    = $result["name"];
                $this->success('上传成功!', $result);
            }
        }
    }


    /**
     * 查询幻灯片
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *     path="/wxapp/public/find_slide",
     * 	   @OA\Parameter(
     *         name="slide_id",
     *         in="query",
     *         description="幻灯片分类ID，多个用逗号隔开",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_slide()
    {

        $data = $this->request->param();
        if (empty($data['slide_id'])) {
            $data['slide_id'] = 1;
        }
        $list = Db::name('slide')->field("id,name")->where('id', 'in', $data['slide_id'])->select()->each(function ($item, $key) {
            $list = Db::name('slideItem')->where('slide_id', $item['id'])->where('status', '=', 1)->field('image,url,target,title')->select()->each(function ($item1, $key) {
                $item1['image'] = cmf_get_asset_url($item1['image']);
                return $item1;
            });
            // $item['image'] = cmf_get_asset_url($item['image']);
            $item['item'] = $list;
            return $item;
        });
        $this->success("请求成功!", $list);
    }

    /**
     * 查询首页图标(九宫格导航)
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *     path="/wxapp/public/find_icon",
     * 	   @OA\Parameter(
     *         name="slide_id",
     *         in="query",
     *         description="2 为图标信息",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_icon()
    {
        $data = $this->request->param();
        if (empty($data['slide_id'])) {
            $data['slide_id'] = 1;
        }
        $list = Db::name('slide')->field("id,name")->where('id', 'in', $data['slide_id'])->select()->each(function ($item, $key) {
            $list = Db::name('slideItem')->where('slide_id', $item['id'])->field('image,url,target,title')->select()->each(function ($item1, $key) {
                $item1['image'] = cmf_get_asset_url($item1['image']);
                return $item1;
            });
            // $item['image'] = cmf_get_asset_url($item['image']);
            $item['item'] = $list;
            return $item;
        });
        $this->success("请求成功!", $list);
    }

    /**
     * 获取手机验证码
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *     path="/wxapp/public/send_sms",
     * 	   @OA\Parameter(
     *         name="mobile",
     *         in="query",
     *         description="手机号码",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function send_sms()
    {

        $mobile = $this->request->param('mobile');
        $mobile = trim($mobile);
        if (empty($mobile)) {
            $this->error("手机号不能为空！");
        }
        // //判断该手机号是否存在

        // $member = Db::name("member")->where("mobile",$mobile)->find();

        // if(empty($member)){

        // 	$this->error("该手机号对应的学员不存在！");

        // }

        $ali_sms = cmf_get_plugin_class("AliSms");
        $sms     = new $ali_sms();
        //$mobile = "18703612752";
        $code   = cmf_get_verification_code($mobile);
        $params = array(
            "mobile" => $mobile,
            "code"   => $code
        );
        cmf_verification_code_log($mobile, $code);
        $result = $sms->sendMobileVerificationCode($params);
        if ($result['error'] == 0) {
            $this->success($result['message']);
        } else {
            $this->error($result['message']);
        }
    }


    /**
     * 查询文章分类
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *     path="/wxapp/public/find_newscategory",
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_newscategory()
    {

        $data = $this->request->param();
        $list = Db::name('category')->field("id,name")->select()->each(function ($item, $key) {
            $item['new_total'] = Db::name("Post")->where("cate_id", $item['id'])->count();
            return $item;
        });
        $this->success("请求成功!", $list);
    }


    /**
     * 查询文章列表
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *     path="/wxapp/public/find_news_list",
     * 	   @OA\Parameter(
     *         name="cate_id",
     *         in="query",
     *         description="文章分类分类ID",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_news_list()
    {

        $data      = $this->request->param();
        $page_size = 15;
        $where     = array();
        if ($data['page_size']) {
            $page_size = $data['page_size'];
        }
        if ($data['cate_id']) {
            $where['cate_id'] = $data['cate_id'];
        }
        $list = Db::name("Post")->where($where)->paginate($page_size)->each(function ($item, $key) {
            $item['thumb'] = cmf_get_asset_url($item['thumb']);
            return $item;
        });
        $this->success("请求成功!", $list);
    }


    /**
     * 查询文章详情
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *     path="/wxapp/public/find_newsdetail",
     * 	   @OA\Parameter(
     *         name="id",
     *         in="query",
     *         description="文章ID",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_newsdetail()
    {

        $data = $this->request->param();

        $item              = Db::name("post")->where('id', $data['id'])->find();
        $item['cate_name'] = Db::name("category")->where("id", $item['cate_id'])->value("name");
        $item['post']      = cmf_replace_content_file_url(htmlspecialchars_decode($item['post']));
        $this->success("请求成功!", $item);
    }


    /**
     * 小程序授权获取手机号
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *     path="/wxapp/public/wxapp_decodephone",
     *     @OA\Parameter(
     *         name="code",
     *         in="query",
     *         description="code",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="encrypted_data",
     *         in="query",
     *         description="encrypted_data",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="iv",
     *         in="query",
     *         description="iv",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function wxapp_decodephone()
    {

        $data     = $this->request->param();
        $validate = new Validate([
            'code'           => 'require',
            'encrypted_data' => 'require',
            'iv'             => 'require',
        ]);

        $validate->message([
            'code.require'           => '缺少参数code!',
            'encrypted_data.require' => '缺少参数encrypted_data!',
            'iv.require'             => '缺少参数iv!',
        ]);
        if (!$validate->check($data)) {
            $this->error($validate->getError());
        }
        $code          = $data['code'];
        $wxappSettings = cmf_get_option('wxapp_settings');
        $appId         = $this->request->header('XX-Wxapp-AppId');
        if (empty($appId)) {
            if (empty($wxappSettings['default'])) {
                $this->error('没有设置默认小程序！');
            } else {
                $defaultWxapp = $wxappSettings['default'];
                $appId        = $defaultWxapp['app_id'];
                $appSecret    = $defaultWxapp['app_secret'];
            }
        } else {
            if (empty($wxappSettings['wxapps'][$appId])) {
                $this->error('小程序设置不存在！');
            } else {
                $appId     = $wxappSettings['wxapps'][$appId]['app_id'];
                $appSecret = $wxappSettings['wxapps'][$appId]['app_secret'];
            }
        }
        $response = cmf_curl_get("https://api.weixin.qq.com/sns/jscode2session?appid=$appId&secret=$appSecret&js_code=$code&grant_type=authorization_code");
        $response = json_decode($response, true);
        if (!empty($response['errcode'])) {
            $this->error('操作失败!');
        }
        $openid     = $response['openid'];
        $sessionKey = $response['session_key'];
        $pc         = new WXBizDataCrypt($appId, $sessionKey);
        $errCode    = $pc->decryptData($data['encrypted_data'], $data['iv'], $wxUserData);
        if ($errCode != 0) {
            $this->error('操作失败2!');
        }

        // $findThirdPartyUser = Db::name("member")->where('openid', $openid)->find();
        // $currentTime = time();
        // $ip          = $this->request->ip(0, true);
        // $wxUserData['openid'] = $openid;
        // $wxUserData['sessionKey'] = $sessionKey;
        // $wxUserData['token'] = $openid;
        // unset($wxUserData['watermark']);
        // if(empty($findThirdPartyUser)){
        // 	$spid = Db::name("member")->where('id',$data['pid'])->value('pid');
        // 	$spid = intval($spid);
        // 	$userId = Db::name("member")->insertGetId([
        // 		'pid' => $data['pid'],
        // 		'spid' => $spid,
        // 		'nickname'   => $wxUserData['nickName'],
        // 		'avatar'          => $wxUserData['avatarUrl'],
        // 		'openid' => $openid,
        // 		'createtime' => time()
        // 	]);

        // }
        // $member = Db::name('member')->where('openid', $openid)->find();
        $this->success("登录成功!", $wxUserData);
    }


    /**
     * 小程序授权登录
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *     path="/wxapp/public/wxapplogin",
     *     @OA\Parameter(
     *         name="code",
     *         in="query",
     *         description="code",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="encrypted_data",
     *         in="query",
     *         description="encrypted_data",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="iv",
     *         in="query",
     *         description="iv",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="raw_data",
     *         in="query",
     *         description="raw_data",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="signature",
     *         in="query",
     *         description="signature",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="pid",
     *         in="query",
     *         description="上级id",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function wxapplogin()
    {

        $data     = $this->request->param();
        $validate = new Validate([
            'code'           => 'require',
            'encrypted_data' => 'require',
            'iv'             => 'require',
            'raw_data'       => 'require',
            'signature'      => 'require',
        ]);

        $validate->message([
            'code.require'           => '缺少参数code!',
            'encrypted_data.require' => '缺少参数encrypted_data!',
            'iv.require'             => '缺少参数iv!',
            'raw_data.require'       => '缺少参数raw_data!',
            'signature.require'      => '缺少参数signature!',
        ]);
        if (!$validate->check($data)) {
            $this->error($validate->getError());
        }
        $code          = $data['code'];
        $wxappSettings = cmf_get_option('wxapp_settings');
        $appId         = $this->request->header('XX-Wxapp-AppId');
        if (empty($appId)) {
            if (empty($wxappSettings['default'])) {
                $this->error('没有设置默认小程序！');
            } else {
                $defaultWxapp = $wxappSettings['default'];
                $appId        = $defaultWxapp['app_id'];
                $appSecret    = $defaultWxapp['app_secret'];
            }
        } else {
            if (empty($wxappSettings['wxapps'][$appId])) {
                $this->error('小程序设置不存在！');
            } else {
                $appId     = $wxappSettings['wxapps'][$appId]['app_id'];
                $appSecret = $wxappSettings['wxapps'][$appId]['app_secret'];
            }
        }
        $response = cmf_curl_get("https://api.weixin.qq.com/sns/jscode2session?appid=$appId&secret=$appSecret&js_code=$code&grant_type=authorization_code");
        $response = json_decode($response, true);
        if (!empty($response['errcode'])) {
            $this->error('操作失败1!');
        }
        $openid     = $response['openid'];
        $sessionKey = $response['session_key'];
        $pc         = new WXBizDataCrypt($appId, $sessionKey);
        $errCode    = $pc->decryptData($data['encrypted_data'], $data['iv'], $wxUserData);
        if ($errCode != 0) {
            $this->error('操作失败2!');
        }
        $findThirdPartyUser       = Db::name("member")->where('openid', $openid)->find();
        $currentTime              = time();
        $ip                       = $this->request->ip(0, true);
        $wxUserData['openid']     = $openid;
        $wxUserData['sessionKey'] = $sessionKey;
        $wxUserData['token']      = $openid;
        unset($wxUserData['watermark']);
        if (empty($findThirdPartyUser)) {
            $spid   = Db::name("member")->where('id', $data['pid'])->value('pid');
            $spid   = intval($spid);
            $userId = Db::name("member")->insertGetId([
                'pid'        => $data['pid'],
                'spid'       => $spid,
                'nickname'   => $wxUserData['nickName'],
                'avatar'     => $wxUserData['avatarUrl'],
                'openid'     => $openid,
                'createtime' => time()
            ]);

        }
        $member = Db::name('member')->where('openid', $openid)->find();
        $this->success("登录成功!", $member);
    }


    /**
     * 订单详情二维码
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *     path="/wxapp/public/find_order_qrcode",
     * 	   @OA\Parameter(
     *         name="order_id",
     *         in="query",
     *         description="订单ID",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_order_qrcode()
    {

        $data = $this->request->param();

        if (empty($data['order_id'])) {
            $this->error("order_id不能为空!");
        }

        $path     = "upload/qrcode/goods_" . $data['order_id'] . ".png";
        $rel_path = "qrcode/goods_" . $data['order_id'] . ".png";
        if (!file_exists($path)) {
            $wxappSettings = cmf_get_option('wxapp_settings');
            $defaultWxapp  = $wxappSettings['default'];
            $appId         = $defaultWxapp['app_id'];
            $appSecret     = $defaultWxapp['app_secret'];
            //先获取access_token
            $accesstoken = Cache::get('wxapp_accesstoken');
            if (empty($accesstoken)) {
                $response    = cmf_curl_get("https://api.weixin.qq.com/cgi-bin/token?grant_type=client_credential&appid=$appId&secret=$appSecret");
                $response    = json_decode($response, true);
                $accesstoken = $response['access_token'];
                Cache::set('wxapp_accesstoken', $response['access_token'], $response['expires_in']);
            }
            //调用二维码接口
            $url    = "https://api.weixin.qq.com/wxa/getwxacodeunlimit?access_token=$accesstoken";
            $params = array(
                "is_hyaline" => true,
                "scene"      => $data['order_id'],
                "page"       => "pages/user/index"
            );
            $result = cmf_curl_post($url, $params);
            file_put_contents($path, $result);
        }
        $url = cmf_get_asset_url($rel_path);
        $this->success("请求成功！", array('url' => $url));
    }


    /**
     * 分销小程序二维码
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *     path="/wxapp/public/find_qrcode",
     * 	   @OA\Parameter(
     *         name="user_id",
     *         in="query",
     *         description="user_id",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_qrcode()
    {

        $data = $this->request->param();

        if (empty($data['user_id'])) {
            $this->error("user_id不能为空!");
        }

        $path     = "upload/qrcode/" . $data['user_id'] . ".png";
        $rel_path = "qrcode/" . $data['user_id'] . ".png";
        if (!file_exists($path)) {

            $wxappSettings = cmf_get_option('wxapp_settings');
            $defaultWxapp  = $wxappSettings['default'];
            $appId         = $defaultWxapp['app_id'];
            $appSecret     = $defaultWxapp['app_secret'];
            //先获取access_token
            $accesstoken = Cache::get('wxapp_accesstoken');
            if (empty($accesstoken)) {
                $response    = cmf_curl_get("https://api.weixin.qq.com/cgi-bin/token?grant_type=client_credential&appid=$appId&secret=$appSecret");
                $response    = json_decode($response, true);
                $accesstoken = $response['access_token'];
                Cache::set('wxapp_accesstoken', $response['access_token'], $response['expires_in']);
            }
            //调用二维码接口
            $url    = "https://api.weixin.qq.com/wxa/getwxacodeunlimit?access_token=$accesstoken";
            $params = array(
                "is_hyaline" => true,
                "scene"      => $data['user_id'],
                "page"       => "pages/index/index"
            );
            $result = cmf_curl_post($url, $params);
            file_put_contents($path, $result);
        }
        $url = cmf_get_asset_url($rel_path);
        $this->success("请求成功！", array('url' => $url));
    }


    /**
     * 公众号分享接口
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"公众号模块接口"},
     *     path="/wxapp/public/wx_share",
     * 	   @OA\Parameter(
     *         name="url",
     *         in="query",
     *         description="分享得链接路径",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function wx_share()
    {
        $data = $this->request->param();
        //微信授权初始化
        $pluginClass   = cmf_get_plugin_class('Weixin');
        $this->plugin  = new $pluginClass();
        $this->config  = $this->plugin->getConfig();
        $this->options = array(
            'token'          => $this->config['token'], //填写你设定的key
            'encodingaeskey' => $this->config['encodingaeskey'], //填写加密用的EncodingAESKey
            'appid'          => $this->config['appid'], //填写高级调用功能的app id, 请在微信开发模式后台查询
            'appsecret'      => $this->config['appsecret'], //填写高级调用功能的密钥
        );

        $this->weObj = new Wechat($this->options); //创建实例对象
        //  var_dump($this->weObj);

        $protocol   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
        $share_url1 = urldecode($data['url']);
        //$share_url1 =  "http://dati.97jc.com/h5/index.html";
        $share_data = $this->weObj->getJsSign($share_url1);

        $share_data['share_title'] = "VR公众号";
        $share_data['share_img']   = '';
        $share_data['share_des']   = "VR公众号";

        $this->success("请求成功", $share_data);

    }


    /**
     * 公众号授权登录
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"公众号模块接口"},
     *     path="/wxapp/public/wx_fans",
     *     @OA\Parameter(
     *         name="code",
     *         in="query",
     *         description="code",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function wx_fans()
    {
        //微信授权初始化
        $pluginClass   = cmf_get_plugin_class('Weixin');
        $this->plugin  = new $pluginClass();
        $this->config  = $this->plugin->getConfig();
        $this->options = array(
            'token'          => $this->config['token'], //填写你设定的key
            'encodingaeskey' => $this->config['encodingaeskey'], //填写加密用的EncodingAESKey
            'appid'          => $this->config['appid'], //填写高级调用功能的app id, 请在微信开发模式后台查询
            'appsecret'      => $this->config['appsecret'], //填写高级调用功能的密钥
        );
        $this->weObj   = new Wechat($this->options); //创建实例对象
        $code          = $this->request->param('code');
        $pid           = $this->request->param('pid');

        $state     = $this->request->param('state');
        $state_arr = explode('/', $state);
        $http      = $state_arr[0] . '//';
        $host      = $state_arr[2];
        //file_put_contents("fans.txt",$code,FILE_APPEND);
        if (empty($code)) {
            $this->error('code不能为空！');
        }
        $data = $this->weObj->getOauthAccessToken();
        // file_put_contents("pidtxt.txt",print_r($data,true),FILE_APPEND);
        // file_put_contents("pidtxt.txt",print_r($this->options,true),FILE_APPEND);

        if (empty($data)) {
            $this->error('授权出错，请重新授权！');
        }
        if ($this->weObj->getOauthAuth($data['access_token'], $data['openid'])) {
            $wechatData = $this->weObj->getOauthUserinfo($data['access_token'], $data['openid']);
            $member     = Db::name("member")->where("openid", $data['openid'])->find();
            if (empty($member)) {
                Db::name("member")->insert(["openid" => $data['openid'], "pid" => $pid, "nickname" => $wechatData['nickname'], "avatar" => $wechatData['headimgurl'], 'createtime' => time()]);
            }
            header('Location:' . $http . $host . '/h5/#/pages/public/login?openid=' . $data['openid']);
        } else {
            $this->error('授权出错，请重新授权！');
        }
    }


    /**
     * 省市区联动
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *     path="/wxapp/public/find_area",
     * 	   @OA\Parameter(
     *         name="code",
     *         in="query",
     *         description="code",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_area()
    {

        $code = $this->request->param('code');
        if ($code) {
            $item = Db::name("area")->field('id,name,code')->where('code', $code)->find();
            $list = Db::name("area")->field('name,code')->where(['pid' => $item['id']])->select();
        } else {
            if (isset($code) && $code == 0) {
                $list = Db::name("area")->field('id,name,code')->where(['level' => 0])->select();
            } else {
                if (cache('narea_list')) {
                    $list = cache('narea_list');
                } else {
                    $list = Db::name("area")->field('name,code,id')->where(['level' => 0])->select()->each(function ($item, $key) {
                        $item['children'] = Db::name("area")->field('name,code,id')->where(['pid' => $item['id']])->select()->each(function ($item1, $key) {
                            $item1['children'] = Db::name("area")->field('name,code,id')->where(['pid' => $item1['id']])->select();
                            return $item1;
                        });
                        return $item;
                    });
                    cache("narea_list", $list);
                }
            }
        }
        $this->success('获取成功', $list);
    }


    /**
     * 根据当前区域，返回上级区域的下级区域
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *     path="/wxapp/public/find_child_areas",
     * 	   @OA\Parameter(
     *         name="code",
     *         in="query",
     *         description="code",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_child_areas()
    {

        $code = $this->request->param('code');
        $item = Db::name("area")->field('name,code,id,pid')->where('code', $code)->find();
        $list = Db::name("area")->field('name,code')->where(['pid' => $item['pid']])->select();
        $this->success('获取成功', $list);
    }


    /**
     * 添加、编辑、删除、设置默认收货地址
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *     summary="添加、编辑、删除、设置默认收货地址",
     *     path="/wxapp/public/edit_address",
     *       @OA\Parameter(
     *         name="type",
     *         in="query",
     *         description="add，edit，delete,default",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="id",
     *         in="query",
     *         description="编辑、删除、设置默认时传",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="province",
     *         in="query",
     *         description="省",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="city",
     *         in="query",
     *         description="市",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="county",
     *         in="query",
     *         description="县区",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="province_code",
     *         in="query",
     *         description="省code",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="city_code",
     *         in="query",
     *         description="市code",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="county_code",
     *         in="query",
     *         description="县区code",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="address",
     *         in="query",
     *         description="详细地址",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="username",
     *         in="query",
     *         description="姓名",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="phone",
     *         in="query",
     *         description="电话",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="is_default",
     *         in="query",
     *         description="1默认",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Response(response="200", description="An example resource"),
     *    @OA\Response(response="default", description="An example resource")
     * )
     */
    public function edit_address()
    {

        if ($this->request->isPost()) {
            $data         = $this->request->param();
            $type         = $this->request->param('type');
            $id           = $this->request->param('id');
            $is_default   = $this->request->param('is_default', 0);
            $AddressModel = Db::name('shop_address');
            if ($type == 'add') {
                if ($is_default == 1) {
                    //清除其他的默认
                    Db::name('shop_address')->where(['is_default' => 1, 'user_id' => $this->user_id])->update(['is_default' => 0]);
                }
                $data['create_time'] = time();
                $data['user_id']     = $this->user_id;
                $data['is_default']  = $is_default;
                $res                 = Db::name('shop_address')->strict(false)->save($data);
                if ($res) {
                    $this->success("添加成功!");
                } else {
                    $this->error('添加失败');
                }
            } elseif ($type == 'edit') {

                if ($is_default == 1) {
                    //清除其他的默认
                    Db::name('shop_address')->where(['is_default' => 1, 'user_id' => $this->user_id])->update(['is_default' => 0]);
                }
                $Model = Db::name('shop_address')->where(['id' => $id, 'user_id' => $this->user_id])->find();
                if (empty($Model)) {
                    $this->error('地址不存在');
                } else {
                    $data['update_time'] = time();
                    $data['is_default']  = $is_default;
                    Db::name('shop_address')->where('id', $id)->strict(false)->update($data);
                    //$Model->save($data);
                }
                $this->success("更新成功!");

            } elseif ($type == 'delete') {
                $Model = Db::name('shop_address')->where(['id' => $id, 'user_id' => $this->user_id])->find();
                if (empty($Model)) {
                    $this->error('地址不存在');
                } else {
                    Db::name('shop_address')->where('id', $id)->update(['status' => 0]);
                    // $Model->save(['status'=>0]);

                }
                $this->success("删除成功!");
            } elseif ($type == 'default') {
                $Model = Db::name('shop_address')->where(['id' => $id, 'user_id' => $this->user_id])->find();
                if (empty($Model)) {
                    $this->error('地址不存在');
                } else {
                    Db::name('shop_address')->where(['id' => $id])->update(['is_default' => 1]);
                }
                $this->success("设置成功!");
            }
        } else {
            $this->error('非法传参');
        }
    }


    /**
     * 获取地址信息
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *     summary="获取地址信息",
     *     path="/wxapp/public/find_address",
     *       @OA\Parameter(
     *         name="id",
     *         in="query",
     *         description="传id获取详情 不传获取列表",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *
     *      @OA\Response(response="200", description="An example resource"),
     *    @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_address()
    {

        $id = $this->request->param('id');
        if (empty($id)) {
            $map            = [];
            $map['status']  = 1;
            $map['user_id'] = $this->user_id;
            $data           = Db::name('shop_address')->where($map)->order('is_default desc')->select();
        } else {
            $data = Db::name('shop_address')->where(['id' => $id])->find();
        }
        $this->success('获取成功', $data);
    }


    /**
     * 公众号分享签名
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\db\exception\DbException
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *
     *     path="/wxapp/public/get_js_sign",
     *     @OA\Parameter(
     *         name="url",
     *         in="query",
     *         description="url",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function get_js_sign()
    {
        $wxappSettings = PluginModel::where('name', '=', 'Weixin')->find();
        $wxConfig      = $wxappSettings['config'];
        $wx_config     = json_decode($wxConfig, true);
        //dump($wx_config);exit();
        $url                   = $this->request->param('url');
        $jsapi_ticket          = $this->getJsapiTicket();
        $param['noncestr']     = (string)mt_rand(10000, 99999) . time();
        $param['jsapi_ticket'] = $jsapi_ticket;
        $param['timestamp']    = time();
        $param['url']          = urldecode($url);
        $param['sign']         = strtolower($this->MakeSign($param));
        $param['appid']        = $wx_config['appid'];

        $this->success('获取成功', $param);
    }


    /**
     * 生成签名, $KEY就是支付key
     * @return string
     */
    public function MakeSign($params)
    {
        //签名步骤一：按字典序排序数组参数
        ksort($params);
        $string = $this->ToUrlParams($params); //参数进行拼接key=value&k=v
        //签名步骤二：在string后加入KEY
        // $string = $string . "&key=".$KEY;
        //签名步骤三：MD5加密
        $string = sha1($string);
        //签名步骤四：所有字符转为大写
        return strtoupper($string);
    }

    /**
     * 将参数拼接为url: key=value&key=value
     * @param $params
     * @return string
     */
    public function ToUrlParams($params)
    {
        $string = '';
        if (!empty($params)) {
            $array = array();
            foreach ($params as $key => $value) {
                $array[] = $key . '=' . $value;
            }
            $string = implode("&", $array);
        }
        return $string;
    }

    public function getAccessToken()
    {

        $assess_token = Cache::get('access_token');

        if (empty($assess_token)) {
            $wxappSettings = PluginModel::where('name', '=', 'Weixin')->find();
            $wxConfig      = $wxappSettings['config'];
            $wx_config     = json_decode($wxConfig, true);

            //获取accessToken
            $appid  = $wx_config['appid'];
            $secret = $wx_config['appsecret'];
            $url    = 'https://api.weixin.qq.com/cgi-bin/token?grant_type=client_credential&appid=' . $appid . '&secret=' . $secret;
            $arr    = cmf_curl_get($url);
            $data   = json_decode($arr, true);

            if (isset($data['access_token'])) {
                Cache::set('access_token', $data['access_token'], 3600);

                return $data['access_token'];
            } else {
                return false;
            }
        } else {
            return $assess_token;
        }
    }

    public function getJsapiTicket()
    {

        $jsapi_ticket = Cache::get('jsapi_ticket');

        if (empty($jsapi_ticket)) {
            $assess_token = $this->getAccessToken();

            $url = 'https://api.weixin.qq.com/cgi-bin/ticket/getticket?access_token=' . $assess_token . '&type=jsapi';

            $arr = cmf_curl_get($url);

            $data = json_decode($arr, true);

            if (isset($data['ticket'])) {
                Cache::set('jsapi_ticket', $data['ticket'], 3600);
                return $data['ticket'];
            } else {
                return false;
            }
        } else {
            return $jsapi_ticket;
        }
    }




    /*********************************************************      公共部分       **********************************************************/
    /**
     * 更改活动状态
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"test"},
     *     path="/wxapp/public/update_activity_status",
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function update_activity_status()
    {
        $activity = Db::name('activity')->where('id', '>', 0)->select();

        foreach ($activity as $k => $v) {
            if ($v['begintime'] > time()) {
                //未开始 即将开始
                Db::name('activity')->where('id', '=', $v['id'])->update(['status' => 3]);

            } elseif ($v['begintime'] < time() && $v['endtime'] > time()) {
                //进行中 报名中
                Db::name('activity')->where('id', '=', $v['id'])->update(['status' => 1]);
            } elseif ($v['endtime'] < time()) {
                //已结束 往期活动
                Db::name('activity')->where('id', '=', $v['id'])->update(['status' => 2]);
            }
        }

        $this->success('成功');
    }


    /**
     * 是否为 审核模式
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *     summary="是否为 审核模式",
     *     path="/wxapp/public/find_audit",
     *      @OA\Response(response="200", description="An example resource"),
     *    @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_audit()
    {
        $site_info = cmf_get_option('site_info');
        if ($site_info['audit'] == 2) {
            $this->error('非审核模式');
        }
        if ($site_info['audit'] == 1) {
            $this->success('审核模式');
        }
    }


    /**
     * 联系我们
     * @OA\Post(
     *     tags={"小程序公共模块接口"},
     *     summary="联系我们",
     *     path="/wxapp/public/find_contact",
     *      @OA\Response(response="200", description="An example resource"),
     *    @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_contact()
    {
        $site_info = cmf_get_option('site_info');
        if ($site_info['contact']) {
            $this->success('find', $site_info['contact']);
        } else {
            $this->error('暂无配置');
        }
    }

}

