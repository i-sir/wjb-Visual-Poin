<?php

namespace api\wxapp\controller;

use api\wxapp\model\MalfunctionModel;
use api\wxapp\model\NavigationModel;
use api\wxapp\model\NavigationSecondModel;
use cmf\controller\RestBaseController;

error_reporting(0);

//导航 表9

class NavigationController extends RestBaseController
{
    protected function initialize()
    {
        $this->NavigationModel       = new NavigationModel();
        $this->NavigationSecondModel = new NavigationSecondModel();
    }


    /**
     * 列表 一级
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"导航 表9"},
     *     path="/wxapp/navigation/find_navigation_list",
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_navigation_list()
    {
        $result = $this->NavigationModel->order('list_orders')->select();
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
     *     tags={"导航 表9"},
     *     path="/wxapp/navigation/find_navigation_second_list",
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
    public function find_navigation_second_list()
    {
        $pid    = $this->request->param('pid');
        $result = $this->NavigationSecondModel->where('pid', '=', $pid)->select();
        if (!$result) {
            $this->error('暂无数据!');
        }
        $this->success('导航', $result);
    }


}