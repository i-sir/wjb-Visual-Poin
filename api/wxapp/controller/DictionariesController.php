<?php

namespace api\wxapp\controller;


use api\wxapp\model\DictionariesModel;
use api\wxapp\model\FlightLogModel;
use api\wxapp\model\order\OrderModel;
use think\db\Query;
use think\facade\Db;
use think\facade\Cache;
use cmf\controller\RestBaseController;
use wxapp\aes\WXBizDataCrypt;
use think\Validate;
use cmf\lib\Upload;
use OpenApi\Annotations as OA;
use plugins\weixin\lib\TPweixin as Wechat;

header('Access-Control-Allow-Origin:*');
// 响应类型
header('Access-Control-Allow-Methods:*');
// 响应头设置
header('Access-Control-Allow-Headers:*');

error_reporting(0);

/**
 * 航空词典
 */
class DictionariesController extends RestBaseController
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

        $this->DictionariesModel = new DictionariesModel();
    }



    /**
     * 搜索
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"航空词典"},
     *     path="/wxapp/dictionaries/find_dictionaries_list",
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
    public function find_dictionaries_list()
    {
        $search = $this->request->param('search');
        $result = $this->DictionariesModel->where('english|chinese', 'like', "%$search%")->select();
        if (!$result) {
            $this->error('暂无数据!');
        }
        $this->success('单词列表', $result);
    }



}