<?php

namespace api\wxapp\controller;

use api\wxapp\model\MalfunctionModel;
use cmf\controller\RestBaseController;

error_reporting(0);


//设备故障 表11

class MalfunctionController extends RestBaseController
{
    protected function initialize()
    {
        $this->MalfunctionModel = new MalfunctionModel();
    }


    /**
     * 列表
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"设备故障 表11"},
     *     path="/wxapp/malfunction/find_malfunction_list",
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_malfunction_list()
    {
        $result = $this->MalfunctionModel->order('list_orders')->select();
        if (!$result) {
            $this->error('暂无数据!');
        }

        $this->success('设备故障', $result);
    }


}