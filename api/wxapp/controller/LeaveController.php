<?php

namespace api\wxapp\controller;

use api\common\model\MemberModel;
use cmf\controller\RestBaseController;
use think\facade\Db;

//留言管理

class LeaveController extends RestBaseController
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
     * 留言
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"公共模块"},
     *    @OA\Parameter(
     *         name="mobile",
     *         in="query",
     *         description="手机号",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="content",
     *         in="query",
     *         description="留言内容",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="openid",
     *         in="query",
     *         description="openid",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     path="/wxapp/leave/add_leave",
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function add_leave()
    {
        $this->CheckUser(1);
        $params               = $this->request->param();
        $params['user_id']    = $this->user_id;
        $params['createtime'] = time();
        $result               = Db::name('leave')->strict(false)->insert($params);
        $this->success('成功', $result);
    }

}