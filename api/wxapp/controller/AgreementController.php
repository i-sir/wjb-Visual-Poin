<?php

namespace api\wxapp\controller;

use cmf\controller\RestBaseController;
use think\db\Query;
use think\facade\Db;

/**
 * 协议管理
 */
class AgreementController extends RestBaseController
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
        $this->user_id = Db::name("member")->where("openid", $openid)->value('id');
    }


    /*********************************************     协议管理     ********************************************/

    /**
     * 协议管理 列表
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *    tags={"协议管理"},
     *    @OA\Parameter(
     *         name="openid",
     *         in="header",
     *         description="openid",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="关键字搜索",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     path="/wxapp/agreement/find_agreement_list",
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_agreement_list()
    {

        $search = $this->request->param('search');
        $status = $this->request->param('status');
        $list   = Db::name('agreement')
            ->where(function (Query $query) use ($search, $status) {
                if ($search) {
                    $query->where('name', 'like', "%$search%");
                }
                if ($status) {
                    $query->where('status', '=', $status);
                }
            })
            ->order("list_order")
            ->paginate(10)->each(function ($item, $key) {
                if ($item['content']) {
                    $item['content'] = cmf_replace_content_file_url(htmlspecialchars_decode($item['content']));
                }
                return $item;
            });


        if ($list) {
            $this->success('列表', $list);
        } else {
            $this->error('暂无商品');
        }
    }


    /**
     * 协议管理 详情
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *    tags={"协议管理"},
     *    @OA\Parameter(
     *         name="openid",
     *         in="header",
     *         description="openid",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="id",
     *         in="query",
     *         description="id",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     path="/wxapp/agreement/find_agreement",
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_agreement()
    {
        $id   = $this->request->param('id');
        $list = Db::name('agreement')->where('id', '=', $id)->find();

        if ($list) {
            $this->success('find', $list);
        } else {
            $this->error('暂无数据');
        }
    }


}