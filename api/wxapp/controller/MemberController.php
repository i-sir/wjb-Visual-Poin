<?php
// +----------------------------------------------------------------------
// | 会员中心
// +----------------------------------------------------------------------
// +----------------------------------------------------------------------
namespace api\wxapp\controller;

use cmf\controller\RestBaseController;
use wxapp\aes\WXBizDataCrypt;
use think\facade\Db;

use OpenApi\Annotations as OA;
use think\Validate;
use think\facade\Cache;

error_reporting(0);

class MemberController extends RestBaseController
{
    protected function initialize()
    {

        $openid       = $this->request->header('openid');
        $nickname     = urldecode($this->request->header('nickname'));
        $avatar       = $this->request->header('avatar');
        $wxfans       = array(
            "openid"   => $openid,
            "nickname" => $nickname,
            "avatar"   => $avatar,
        );
        $this->wxfans = $wxfans;
        $this->uid    = Db::name('member')->where('openid', $openid)->value('id');
    }

    /**
     * 查询会员信息
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"会员中心模块"},
     *     path="/wxapp/member/find_member",
     *     @OA\Parameter(
     *         name="openid",
     *         in="header",
     *         description="openid",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */

    public function find_member()
    {

        $data = $this->request->param();

        if (empty($this->wxfans['openid'])) {
            $this->error("openid不能为空!");
        }

        $result = Db::name('member')->where('openid', $this->wxfans['openid'])->find();
        if (empty($result)) {
            $this->error("暂无数据!");
        }

        if ($result) {
            $result['pname'] = Db::name('member')->where('id', $result['pid'])->value("nickname");
        }

        $this->success("请求成功!", $result);
    }

    /**
     * 更新会员信息
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"会员中心模块"},
     *     path="/wxapp/member/update_member",
     *     @OA\Parameter(
     *         name="openid",
     *         in="header",
     *         description="openid",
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
     *         name="mobile",
     *         in="query",
     *         description="手机号",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="province",
     *         in="query",
     *         description="省份",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="city",
     *         in="query",
     *         description="城市",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="area",
     *         in="query",
     *         description="区域",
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
     * 	  @OA\Parameter(
     *         name="area_id",
     *         in="query",
     *         description="订阅区域id，多个之间逗号隔开",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     * 	   @OA\Parameter(
     *         name="business",
     *         in="query",
     *         description="订阅需求",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *      @OA\Parameter(
     *         name="certificate_number",
     *         in="query",
     *         description="证件号(选填)",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="certificate_type",
     *         in="query",
     *         description="证件类型(选填)",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */

    public function update_member()
    {

        $data               = $this->request->param();
        $data['updatetime'] = time();
        $member             = Db::name('member')->where('id', $this->uid)->find();

        if (empty($member)) {
            $this->error("该会员不存在!");
        }
        if ($member['pid']) {
            unset($data['pid']);
        }
        //如果传验证码，则校验验证码的合法性
        if ($data['code']) {
            $result = cmf_check_verification_code($data['mobile'], $data['code']);
            if ($result) {
                $this->error($result);
            }
        }
        $result = Db::name('member')->where('id', $member['id'])->strict(false)->update($data);
        if ($result) {
            $member = Db::name('member')->where('id', $member['id'])->find();
            $this->success("保存成功!", $member);
        } else {
            $this->error("保存失败!");
        }
    }

    /**
     * 手机号验证码登录
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"会员中心模块"},
     *     path="/wxapp/member/dologin",
     * 	   @OA\Parameter(
     *         name="openid",
     *         in="query",
     *         description="openid",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     * 	   @OA\Parameter(
     *         name="mobile",
     *         in="query",
     *         description="手机号码",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     * 	   @OA\Parameter(
     *         name="code",
     *         in="query",
     *         description="验证码",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */

    public function dologin()
    {

        $data = $this->request->param();

        $mobile = $this->request->param('mobile');
        $mobile = trim($mobile);
        $member = Db::name("member")->where("id", $data['id'])->find();
        if (empty($mobile)) {
            $this->error("手机号不能为空！");
        }

        if (empty($data['code'])) {
            $this->error("验证码不能为空！");
        }
        $result = cmf_check_verification_code($data['mobile'], $data['code']);

        if ($result) {
            $this->error($result);
        } else {
            //更新会员手机号
            Db::name('member')->where('id', $data['id'])->strict(false)->update(array("mobile" => $mobile, "updatetime" => time()));
            $member = Db::name("member")->where('id', $data['id'])->find();
            $this->success("登录成功！", $member);
        }
    }

    /**
     * 账户变动明细
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"会员中心模块"},
     *     path="/wxapp/member/find_accountlog_list",
     *     @OA\Parameter(
     *         name="openid",
     *         in="header",
     *         description="openid",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_accountlog_list()
    {
        $data = $this->request->param();
        $list = Db::name("member_account_log")->where("uid", $this->uid)->order("id desc")->paginate($data['page_size']);
        $this->success("请求成功！", $list);
    }

}