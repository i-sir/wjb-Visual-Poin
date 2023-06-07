<?php

namespace api\wxapp\controller;

use api\wxapp\model\LegalModel;
use api\wxapp\model\MatrixModel;
use cmf\controller\RestBaseController;
use think\db\Query;
use wxapp\aes\WXBizDataCrypt;
use think\facade\Db;

use OpenApi\Annotations as OA;
use think\Validate;
use think\facade\Cache;
use api\common\model\MemberModel;

//矩阵管理

error_reporting(0);

class MatrixController extends RestBaseController
{
    protected function initialize()
    {
        $this->MatrixModel = new MatrixModel();
    }


    /**
     * 列表
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"矩阵管理"},
     *     path="/wxapp/matrix/find_matrix_list",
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
    public function find_matrix_list()
    {
        $search = $this->request->param('search');

        $result = $this->MatrixModel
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

        $this->success('矩阵管理列表', $result);
    }

    /**
     * 详情
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"矩阵管理"},
     *     path="/wxapp/matrix/find_matrix",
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
    public function find_matrix()
    {
        $id     = $this->request->param('id');
        $result = $this->MatrixModel->where("id", $id)->field('id,title,post,list_orders')->find();
        if (!$result) {
            $this->error('暂无数据!');
        }

        if ($result['post']) {
            $result['post'] = cmf_replace_content_file_url(htmlspecialchars_decode($result['post']));
        }

        $this->success('矩阵管理详情', $result);
    }


}