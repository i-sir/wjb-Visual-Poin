<?php

namespace app\admin\controller;

use api\wxapp\model\LowModel;
use cmf\controller\AdminBaseController;
use think\db\Query;
use think\facade\Db;

/**
 * 低温修正
 */
class LowController extends AdminBaseController
{
    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDelete = [['delete_time', '=', 0]];
        $this->LowModel    = new LowModel();
    }

    /**
     * 寄件设置
     * @return mixed
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     */
    public function index()
    {
        $list = $this->LowModel->where('id', '=', 1)->find();
        $item = unserialize($list['ext']);

        $this->assign('item', $item);
        return $this->fetch();
    }


    public function add()
    {
        return $this->fetch();
    }


    public function addPost()
    {
        $data = $this->request->param();


        $volume = [];
        for ($i = 0; $i < count($data['height']); $i++) {
            if (!empty($data['height'][$i]) && $data['height'][$i] != '') {
                $volume[$i]['temperature'] = $data['temperature'][$i];
                $volume[$i]['id']          = $i + 1;
                $volume[$i]['value']       = $data['value'][$i];
                $volume[$i]['height']      = $data['height'][$i];
            }
        }

        $update['ext'] = serialize(['low' => $volume]);
        $this->LowModel->where('id', '=', 1)->strict(false)->update($update);

        $this->success("编辑成功！", url("index"));
    }


}