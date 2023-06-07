<?php

namespace api\wxapp\controller;

use api\wxapp\model\order\OrderModel;
use think\facade\Db;
use think\facade\Cache;
use cmf\controller\RestBaseController;
use wxapp\aes\WXBizDataCrypt;
use think\Validate;
use cmf\lib\Upload;
use OpenApi\Annotations as OA;
use plugins\weixin\lib\TPweixin as Wechat;

/**
 * 资源管理
 */
class ResourceController extends RestBaseController
{
    protected function initialize()
    {
        $pluginClass       = cmf_get_plugin_class('Oss');
        $this->plugin      = new $pluginClass();
        $this->config      = $this->plugin->getConfig();
        $this->storageRoot = $this->config['protocol'] . '://' . $this->config['domain'] . '/';


        $openid        = $this->request->header('openid');
        $nickname      = urldecode($this->request->header('nickname'));
        $avatar        = $this->request->header('avatar');
        $wxfans        = array(
            "openid"   => $openid,
            "nickname" => $nickname,
            "avatar"   => $avatar,
        );
        $this->openid  = $openid;
        $this->wxfans  = $wxfans;
        $this->user_id = Db::name("member")->where("openid", $openid)->value('id');
    }


    /**
     * 资源列表
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"资源模块"},
     *     path="/wxapp/resource/find_resource_list",
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_resource_list()
    {
        $params = $this->request->param();

        $result = Db::name('resource')
            ->where('delete_time', '=', 0)
            ->order('list_order')
            ->paginate(10)
            ->each(function ($item, $key) {
                if ($item['image']) {
                    $item['image'] = cmf_get_asset_url($item['image']);
                } else {
                    $item['image'] = "";
                }

                if ($item['accessory']) {
                    $item['accessory'] = $this->storageRoot . $item['accessory'];
                } else {
                    $item['accessory'] = "";
                }

                return $item;
            });

        if ($result) {
            $this->success('list', $result);
        } else {
            $this->error('暂无数据');
        }
    }


    /**
     * 资源详情
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"资源模块"},
     *     path="/wxapp/resource/find_resource",
     *    @OA\Parameter(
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
    public function find_resource()
    {
        $params = $this->request->param();
        $item   = Db::name('resource')->where('id', '=', $params['id'])->find();

        if ($item['image']) {
            $item['image'] = cmf_get_asset_url($item['image']);
        } else {
            $item['image'] = "";
        }

        if ($item['accessory']) {
            $item['accessory'] = $this->storageRoot . $item['accessory'];
        } else {
            $item['accessory'] = "";
        }

        if ($item) {
            $this->success('find', $item);
        } else {
            $this->error('暂无数据');
        }
    }


    /********************************************************   下载   *******************************************************************/
    /**
     * 资源下载 先请求这个接口 存下 下载记录
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"资源模块"},
     *     path="/wxapp/resource/add_resource_download",
     *    @OA\Parameter(
     *         name="id",
     *         in="query",
     *         description="id",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="resource_id",
     *         in="query",
     *         description="resource_id",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function add_resource_download()
    {
        $this->CheckUser(1);

        $params            = $this->request->param();
        $params['user_id'] = $this->user_id;
        $result            = Db::name('resource_log')->strict(false)->insert($params);


        if ($result) {
            $this->success('成功');
        } else {
            $this->error('失败');
        }
    }


    /**
     * 资源下载 下载记录 列表
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"资源模块"},
     *     path="/wxapp/resource/find_resource_download_list",
     *    @OA\Parameter(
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
    public function find_resource_download_list()
    {
        $this->CheckUser(1);

        $params            = $this->request->param();
        $params['user_id'] = $this->user_id;
        $result            = Db::name('resource_log')
            ->alias('l')
            ->join("resource r", "l.resource_id=r.id")
            ->field("r.*,l.create_time,l.user_id")
            ->where('l.user_id', '=', $params['user_id'])
            ->where('r.delete_time', '=', 0)
            ->order('l.create_time desc')
            ->paginate(10)
            ->each(function ($item, $key) {
                if ($item['image']) {
                    $item['image'] = cmf_get_asset_url($item['image']);
                } else {
                    $item['image'] = "";
                }

                if ($item['accessory']) {
                    $item['accessory'] = $this->storageRoot . $item['accessory'];
                } else {
                    $item['accessory'] = "";
                }

                return $item;
            });

        if ($result) {
            $this->success('list', $result);
        } else {
            $this->error('失败');
        }
    }

}