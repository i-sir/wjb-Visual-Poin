<?php

namespace api\wxapp\controller;

use api\wxapp\model\FlightLogModel;
use api\wxapp\model\HarnessModel;
use http\Exception\UnexpectedValueException;
use think\facade\Db;
use cmf\controller\RestBaseController;

header('Access-Control-Allow-Origin:*');
// 响应类型
header('Access-Control-Allow-Methods:*');
// 响应头设置
header('Access-Control-Allow-Headers:*');

error_reporting(0);

/**
 * 装具检查单
 */
class HarnessController extends RestBaseController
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

        $this->HarnessModel = new HarnessModel();

    }


    /**
     * 添加 装具检查单
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"装具检查单"},
     *     path="/wxapp/harness/add_harness_log",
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
     *         name="boarding",
     *         in="query",
     *         description="登机",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="drive",
     *         in="query",
     *         description="驾驶",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="physical",
     *         in="query",
     *         description="体验",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="identity",
     *         in="query",
     *         description="身份证",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="passport",
     *         in="query",
     *         description="护照",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="headset",
     *         in="query",
     *         description="耳机",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="flashlight",
     *         in="query",
     *         description="手电筒",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="shine",
     *         in="query",
     *         description="发光背心",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="glasses",
     *         in="query",
     *         description="眼镜",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="efb",
     *         in="query",
     *         description="efb",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="liquid",
     *         in="query",
     *         description="液体",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="ext",
     *         in="query",
     *         description="扩展自定义信息 数组格式 ['例子1'=>'是','例子2'=>'否']  ",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function add_harness_log()
    {
        $this->CheckUser();

        $params               = $this->request->param();
        $params['user_id']    = $this->user_id;
        $params['createtime'] = time();


//        if ($params['ext']) {
//            for ($i = 0; $i < count($params['ext']); $i++) {
//                $ext[$i][$params['ext'][$i]['title']] = $params['ext'][$i]['label'];
//            }
//            $params['ext'] = serialize($ext);
//        }

        if ($params['ext']) {
            $params['ext'] = serialize($params['ext']);
        }


        $result = $this->HarnessModel->strict(false)->insert($params, true);

        if (!$result) {
            $this->error('添加失败!');
        }

        $this->success('添加成功', $result);
    }


}