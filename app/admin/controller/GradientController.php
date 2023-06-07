<?php

namespace app\admin\controller;
use api\wxapp\model\GradientModel;
use api\wxapp\model\LowModel;
use cmf\controller\AdminBaseController;
use think\db\Query;
use think\facade\Db;

/**
 * 梯度和角度
 */
class GradientController extends AdminBaseController
{
    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDelete = [['delete_time', '=', 0]];
        $this->GradientModel    = new GradientModel();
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
        $list = $this->GradientModel->where('id', '=', 1)->find();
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
        for ($i = 0; $i < count($data['gradient']); $i++) {
            if (!empty($data['gradient'][$i]) && $data['angle'][$i] != '') {
                $volume[$i]['gradient']  = $data['gradient'][$i];
                $volume[$i]['id']    = $i + 1;
                $volume[$i]['angle'] = $data['angle'][$i];
            }
        }

        $update['ext'] = serialize(['gradient_and_angle' => $volume]);
        $this->GradientModel->where('id', '=', 1)->strict(false)->update($update);

        $this->success("编辑成功！", url("index"));
    }


}