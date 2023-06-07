<?php

namespace api\wxapp\controller;


use api\wxapp\model\FailureModel;
use api\wxapp\model\FailureSecondModel;
use api\wxapp\model\TheexpansionModel;
use api\wxapp\model\TheexpansionSecondModel;
use cmf\controller\RestBaseController;

error_reporting(0);

//非扩编飞机机组

class TheexpansionController extends RestBaseController
{
    protected function initialize()
    {
        $this->TheexpansionModel       = new TheexpansionModel();
        $this->TheexpansionSecondModel = new TheexpansionSecondModel();
    }


    /**
     * 列表 一级
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"非扩编飞机机组"},
     *     path="/wxapp/theexpansion/find_theexpansion_list",
     *    @OA\Parameter(
     *         name="date",
     *         in="query",
     *         description="时间",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_theexpansion_list()
    {
        $params = $this->request->param();
        $result = $this->TheexpansionModel->order('end_h desc')->select()->toArray();


        $date = strtotime($params['date']);
        $h    = date('H', $date);
        $i    = date('i', $date);


        $value = [];
        //执行计算时间问题.
        foreach ($result as $k => $v) {
            if ($v['end_h'] < $h) {
                if ($v['end_i'] > $i) {
                    $value[] = $v;
                    break;// 当 $value为c时，终止循环
                }
            }
        }

        if (!$result) {
            $this->error('暂无数据!');
        }

        $this->success('导航', $value);
    }


    /**
     * 列表 二级
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"非扩编飞机机组"},
     *     path="/wxapp/theexpansion/find_theexpansion_second_list",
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
    public function find_theexpansion_second_list()
    {
        $pid    = $this->request->param('pid');
        $result = $this->TheexpansionSecondModel->where('pid', '=', $pid)->select();
        if (!$result) {
            $this->error('暂无数据!');
        }

        $this->success('导航', $result);
    }


    /**
     * 计算
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"非扩编飞机机组"},
     *     path="/wxapp/theexpansion/calculate_theexpansion",
     *    @OA\Parameter(
     *         name="date",
     *         in="query",
     *         description="提交时间",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="value",
     *         in="query",
     *         description="结果值 多少个小时",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function calculate_theexpansion()
    {
        $params = $this->request->param();
        $result = $this->TheexpansionModel->order('end_h desc')->select()->toArray();


        $date = strtotime($params['date']);
        $h    = date('H', $date);
        $i    = date('i', $date);


        $value = [];
        //执行计算时间问题.
        foreach ($result as $k => $v) {
            if ($v['begin_h'] < $h) {
                if ($v['end_i'] > $i) {
                    $value = $v;
                    break;// 当 $value为c时，终止循环
                }
            }
        }

        if (!$result) {
            $this->error('暂无数据!');
        }

        $this->success('导航', $value);
    }


}