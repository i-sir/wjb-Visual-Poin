<?php

namespace api\wxapp\controller;

use api\wxapp\model\AssessModel;
use api\wxapp\model\LegalModel;
use api\wxapp\model\MatrixModel;
use api\wxapp\model\QualifiedCategoryModel;
use api\wxapp\model\QualifiedModel;
use cmf\controller\RestBaseController;
use think\db\Query;
use wxapp\aes\WXBizDataCrypt;
use think\facade\Db;

use OpenApi\Annotations as OA;
use think\Validate;
use think\facade\Cache;
use api\common\model\MemberModel;

//风险主管评估

error_reporting(0);

class AssessController extends RestBaseController
{
    protected function initialize()
    {
        $this->AssessModel = new AssessModel();
    }


    /**
     * 列表(用下面那个)
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"风险主管评估"},
     *     path="/wxapp/assess/find_assess_list",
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
    public function find_assess_list()
    {
        $search = $this->request->param('search');
        $pid    = $this->request->param('pid');

        $result = $this->AssessModel
            ->where(function (Query $query) use ($search, $pid) {
                if ($search) {
                    $query->where('title', 'like', "%$search%");
                }
                if ($pid) {
                    $query->where('pid', '=', $pid);
                }
            })
            ->field('id,title,list_orders,pid')
            ->order("list_orders")
            ->paginate(10)
            ->each(function ($item, $key) {

                return $item;
            });

        if (!$result) {
            $this->error('暂无数据');
        }

        $this->success('胜任力行为指标列表', $result);
    }

    /**
     * 详情
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"风险主管评估"},
     *     path="/wxapp/assess/find_assess",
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
    public function find_assess()
    {
        $id     = $this->request->param('id');
        $result = $this->AssessModel->where("id", $id)->field('id,title,post,list_orders,pid')->find();
        if (!$result) {
            $this->error('暂无数据!');
        }

        if ($result['post']) {
            $result['post'] = cmf_replace_content_file_url(htmlspecialchars_decode($result['post']));
        }

        $this->success('风险主管评估详情', $result);
    }


    /**
     * 左侧目录列表
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"风险主管评估"},
     *     path="/wxapp/assess/find_assess_category_list",
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_assess_category_list()
    {
        $result = $this->AssessModel->field('id,title')->order("list_orders")->select();
        if (!$result) {
            $this->error('暂无数据!');
        }

        $this->success('左侧目录列表', $result);
    }


}