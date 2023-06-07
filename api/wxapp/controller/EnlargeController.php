<?php

namespace api\wxapp\controller;


use api\wxapp\model\EnlargeEhreeModel;
use api\wxapp\model\EnlargeModel;
use api\wxapp\model\EnlargeSecondModel;
use cmf\controller\RestBaseController;

error_reporting(0);

//扩编飞机机组 enlarge

class EnlargeController extends RestBaseController
{
    protected function initialize()
    {
        $this->EnlargeEhreeModel  = new EnlargeEhreeModel();
        $this->EnlargeSecondModel = new EnlargeSecondModel();
        $this->EnlargeModel       = new EnlargeModel();
    }

    /**
     * 列表 一级
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"扩编飞机机组"},
     *     path="/wxapp/enlarge/find_enlarge_list",
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_enlarge_list()
    {
        //时间手动输入
        $result = $this->EnlargeModel->order('list_orders')->select();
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
     *     tags={"扩编飞机机组"},
     *     path="/wxapp/enlarge/find_enlarge_second_list",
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
    public function find_enlarge_second_list()
    {
        $pid    = $this->request->param('pid');
        $result = $this->EnlargeSecondModel->where('pid', '=', $pid)->select();
        if (!$result) {
            $this->error('暂无数据!');
        }

        $this->success('导航', $result);
    }


    /**
     * 列表 三级
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"扩编飞机机组"},
     *     path="/wxapp/enlarge/find_enlarge_three_list",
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
    public function find_enlarge_three_list()
    {
        $pid    = $this->request->param('pid');
        $result = $this->EnlargeEhreeModel->where('pid', '=', $pid)->select();
        if (!$result) {
            $this->error('暂无数据!');
        }

        $this->success('导航', $result);
    }


}