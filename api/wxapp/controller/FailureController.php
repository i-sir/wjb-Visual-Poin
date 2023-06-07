<?php

namespace api\wxapp\controller;


use api\wxapp\model\FailureModel;
use api\wxapp\model\FailureSecondModel;
use cmf\controller\RestBaseController;

error_reporting(0);

//灯光系统 表10

class FailureController extends RestBaseController
{
    protected function initialize()
    {
        $this->FailureModel       = new FailureModel();
        $this->FailureSecondModel = new FailureSecondModel();
    }


    /**
     * 列表 一级
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"灯光系统 表10"},
     *     path="/wxapp/failure/find_failure_list",
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_failure_list()
    {
        $result = $this->FailureModel->order('list_orders')->select();
        if (!$result) {
            $this->error('暂无数据!');
        }

        $this->success('导航', $result);
    }


    /**
     * 列表 二级
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"灯光系统 表10"},
     *     path="/wxapp/failure/find_failure_second_list",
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
    public function find_failure_second_list()
    {
        $pid    = $this->request->param('pid');
        $result = $this->FailureSecondModel->where('pid', '=', $pid)->select();
        if (!$result) {
            $this->error('暂无数据!');
        }

        $this->success('导航', $result);
    }


}