<?php

namespace api\wxapp\controller;

use api\wxapp\model\MalfunctionModel;
use api\wxapp\model\PassingModel;
use cmf\controller\RestBaseController;

class PassingController extends RestBaseController
{
    protected function initialize()
    {
        $this->PassingModel = new PassingModel();
    }


    /**
     * 列表
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"近光系统 表3"},
     *     path="/wxapp/passing/find_passing_list",
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_passing_list()
    {
        $result = $this->PassingModel->order('list_orders')->select();
        if (!$result) {
            $this->error('暂无数据!');
        }

        $this->success('设备故障', $result);
    }

}