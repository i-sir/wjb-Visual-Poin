<?php

namespace api\wxapp\controller;

use api\wxapp\model\LegalModel;
use cmf\controller\RestBaseController;
use think\db\Query;
use wxapp\aes\WXBizDataCrypt;
use think\facade\Db;

use OpenApi\Annotations as OA;
use think\Validate;
use think\facade\Cache;
use api\common\model\MemberModel;

//法律法规

error_reporting(0);

class LegalController extends RestBaseController
{
    protected function initialize()
    {
        $this->LegalModel = new LegalModel();
    }


    /**
     * 列表
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"法律法规"},
     *     path="/wxapp/legal/find_legal_list",
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="search 搜索(选填)",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_legal_list()
    {
        $search = $this->request->param('search');

        $result = $this->LegalModel
            ->where(function (Query $query) use ($search) {
                if ($search) {
                    $query->where('title', 'like', "%$search%");
                }
            })
            ->field('id,title,list_orders')
            ->order("list_orders")
            ->paginate(10)
            ->each(function ($item, $key) {

                return $item;
            });

        if (!$result) {
            $this->error('暂无数据');
        }

        $this->success('法律法规', $result);
    }

    /**
     * 详情
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"法律法规"},
     *     path="/wxapp/legal/find_legal",
     *     @OA\Parameter(
     *         name="id",
     *         in="query",
     *         description="id",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_legal()
    {
        $id     = $this->request->param('id');
        $result = $this->LegalModel->where("id", $id)->field('id,title,post,list_orders')->find();
        if (!$result) {
            $this->error('暂无数据!');
        }

        if ($result['post']) {
            $result['post'] = cmf_replace_content_file_url(htmlspecialchars_decode($result['post']));
        }

        $this->success('法律法规详情', $result);
    }


}