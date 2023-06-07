<?php

namespace api\wxapp\controller;

use api\wxapp\model\FlightLogModel;
use think\facade\Db;
use cmf\controller\RestBaseController;

header('Access-Control-Allow-Origin:*');
// 响应类型
header('Access-Control-Allow-Methods:*');
// 响应头设置
header('Access-Control-Allow-Headers:*');

error_reporting(0);

/**
 * 飞行日志
 */
class FlightLogController extends RestBaseController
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

        $this->FlightLogModel = new FlightLogModel();

    }

    /**
     * 添加日志信息
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"飞行日志"},
     *     path="/wxapp/flight_log/add_flight_log",
     *     @OA\Parameter(
     *         name="openid",
     *         in="header",
     *         description="openid",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="time",
     *         in="query",
     *         description="时间",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="type",
     *         in="query",
     *         description="类型",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="unit",
     *         in="query",
     *         description="机组",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="air",
     *         in="query",
     *         description="航线",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="content",
     *         in="query",
     *         description="日志内容",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function add_flight_log()
    {
        $this->CheckUser();

        $params               = $this->request->param();
        $params['user_id']    = $this->user_id;
        $params['createtime'] = time();


        $result               = $this->FlightLogModel->strict(false)->insert($params, true);

        if (!$result) {
            $this->error('添加失败!');
        }

        $this->success('添加成功', $result);
    }


    /**
     * 日志信息 列表
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"飞行日志"},
     *     path="/wxapp/flight_log/find_flight_log_list",
     *     @OA\Parameter(
     *         name="openid",
     *         in="header",
     *         description="openid",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_flight_log_list()
    {
        $this->CheckUser();

        $result = $this->FlightLogModel->where('user_id', '=', $this->user_id)->order('id desc')->paginate(15);

        if (!$result) {
            $this->error('暂无数据!');
        }

        $this->success('日志列表', $result);
    }

}