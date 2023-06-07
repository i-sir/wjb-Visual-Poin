<?php

namespace app\admin\controller;

use cmf\controller\AdminBaseController;
use think\facade\Db;

/**
 * 宫格管理
 */
class SecondController extends AdminBaseController
{
    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDeleteTime = [['deletetime', '=', 0]];
    }

    /**
     * 九宫格二级分类
     * @adminMenu(
     *     'name'   => '九宫格二级分类',
     *     'parent' => 'admin/second/index',
     *     'display'=> false,
     *     'hasView'=> true,
     *     'order'  => 10000,
     *     'icon'   => '',
     *     'remark' => '九宫格二级分类列表',
     *     'param'  => ''
     * )
     * @return mixed
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function index()
    {
        $result = Db::name('sudoku_second')->order('list_order')->select();

        $this->assign('result', $result);
        return $this->fetch();
    }

    /**
     * 九宫格二级分类添加
     * @adminMenu(
     *     'name'   => '九宫格二级分类添加',
     *     'parent' => 'index',
     *     'display'=> false,
     *     'hasView'=> true,
     *     'order'  => 10000,
     *     'icon'   => '',
     *     'remark' => '九宫格二级分类添加',
     *     'param'  => ''
     * )
     */
    public function add()
    {
        $sudoku_second = Db::name('sudoku')->where('status', '=', 1)->order('list_order')->select();

        $this->assign('sudoku_second', $sudoku_second);


        return $this->fetch();
    }

    /**
     * 九宫格二级分类添加提交
     * @adminMenu(
     *     'name'   => '九宫格二级分类添加提交',
     *     'parent' => 'index',
     *     'display'=> false,
     *     'hasView'=> false,
     *     'order'  => 10000,
     *     'icon'   => '',
     *     'remark' => '九宫格二级分类添加提交',
     *     'param'  => ''
     * )
     */
    public function addPost()
    {
        if ($this->request->isPost()) {
            $data = $this->request->param();

            Db::name('sudoku_second')->strict(false)->insert($data['post']);
            $this->success("添加成功！", url("second/index"));
        }
    }

    /**
     * 九宫格二级分类编辑
     * @adminMenu(
     *     'name'   => '九宫格二级分类编辑',
     *     'parent' => 'index',
     *     'display'=> false,
     *     'hasView'=> true,
     *     'order'  => 10000,
     *     'icon'   => '',
     *     'remark' => '九宫格二级分类编辑',
     *     'param'  => ''
     * )
     */
    public function edit()
    {
        $id     = $this->request->param('id', 0, 'intval');
        $result = Db::name('sudoku_second')->where('id', $id)->find();


        $sudoku_second = Db::name('sudoku')->where('status', '=', 1)->order('list_order')->select();
        $this->assign('sudoku_second', $sudoku_second);


        $this->assign('result', $result);
        return $this->fetch();
    }

    /**
     * 九宫格二级分类编辑
     * @adminMenu(
     *     'name'   => '九宫格二级分类编辑提交',
     *     'parent' => 'index',
     *     'display'=> false,
     *     'hasView'=> false,
     *     'order'  => 10000,
     *     'icon'   => '',
     *     'remark' => '九宫格二级分类编辑提交',
     *     'param'  => ''
     * )
     */
    public function editPost()
    {
        if ($this->request->isPost()) {
            $data = $this->request->param();
            //$data['post']['image'] = cmf_asset_relative_url($data['post']['image']);//处理图片


            Db::name('sudoku_second')->strict(false)->update($data['post']);

            $this->success("保存成功！", url("second/index"));
        }
    }

    /**
     * 九宫格二级分类删除
     * @adminMenu(
     *     'name'   => '九宫格二级分类删除',
     *     'parent' => 'index',
     *     'display'=> false,
     *     'hasView'=> false,
     *     'order'  => 10000,
     *     'icon'   => '',
     *     'remark' => '九宫格二级分类删除',
     *     'param'  => ''
     * )
     */
    public function delete()
    {
        if ($this->request->isPost()) {
            $id = $this->request->param('id', 0, 'intval');

            $slideItem = Db::name('sudoku_second')->find($id);

            $result = Db::name('sudoku_second')->delete($id);
            if ($result) {
                //删除图片。
//            if (file_exists("./upload/".$slideItem['image'])){
//            }
                $this->success("删除成功！", url("second/index"));
            } else {
                $this->error('删除失败！');
            }
        }

    }

    /**
     * 九宫格二级分类隐藏
     * @adminMenu(
     *     'name'   => '九宫格二级分类隐藏',
     *     'parent' => 'index',
     *     'display'=> false,
     *     'hasView'=> false,
     *     'order'  => 10000,
     *     'icon'   => '',
     *     'remark' => '九宫格二级分类隐藏',
     *     'param'  => ''
     * )
     */
    public function ban()
    {
        if ($this->request->isPost()) {
            $id = $this->request->param('id', 0, 'intval');
            if ($id) {
                $rst = Db::name('sudoku_second')->where('id', $id)->update(['status' => 0]);
                if ($rst) {
                    $this->success("隐藏成功！");
                } else {
                    $this->error('隐藏失败！');
                }
            } else {
                $this->error('数据传入失败！');
            }
        }
    }

    /**
     * 九宫格二级分类显示
     * @adminMenu(
     *     'name'   => '九宫格二级分类显示',
     *     'parent' => 'index',
     *     'display'=> false,
     *     'hasView'=> false,
     *     'order'  => 10000,
     *     'icon'   => '',
     *     'remark' => '九宫格二级分类显示',
     *     'param'  => ''
     * )
     */
    public function cancelBan()
    {
        if ($this->request->isPost()) {
            $id = $this->request->param('id', 0, 'intval');
            if ($id) {
                $result = Db::name('sudoku_second')->where('id', $id)->update(['status' => 1]);
                if ($result) {
                    $this->success("启用成功！");
                } else {
                    $this->error('启用失败！');
                }
            } else {
                $this->error('数据传入失败！');
            }
        }
    }

    /**
     * 九宫格二级分类排序
     * @adminMenu(
     *     'name'   => '九宫格二级分类排序',
     *     'parent' => 'index',
     *     'display'=> false,
     *     'hasView'=> false,
     *     'order'  => 10000,
     *     'icon'   => '',
     *     'remark' => '九宫格二级分类排序',
     *     'param'  => ''
     * )
     */
    public function listOrder()
    {
        $ids       = $this->request->post("list_orders/a");
        $modelName = 'sudoku_second';
        $pk        = 'id';
        if (!empty($ids)) {
            foreach ($ids as $key => $r) {
                $data['list_order'] = $r;
                Db::name($modelName)->where($pk, $key)->update($data);
            }
        }
        $this->success("排序更新成功！");
    }
}