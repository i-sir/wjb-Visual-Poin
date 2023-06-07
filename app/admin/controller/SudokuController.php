<?php

namespace app\admin\controller;

use cmf\controller\AdminBaseController;
use think\facade\Db;

/**
 * 宫格管理
 */
class SudokuController extends AdminBaseController
{
    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDeleteTime = [['deletetime', '=', 0]];
    }

    /**
     * 九宫格
     * @adminMenu(
     *     'name'   => '九宫格',
     *     'parent' => 'admin/sudoku/index',
     *     'display'=> false,
     *     'hasView'=> true,
     *     'order'  => 10000,
     *     'icon'   => '',
     *     'remark' => '九宫格列表',
     *     'param'  => ''
     * )
     * @return mixed
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    public function index()
    {
        $result = Db::name('sudoku')->order('list_order')->select();

        $this->assign('result', $result);
        return $this->fetch();
    }

    /**
     * 九宫格添加
     * @adminMenu(
     *     'name'   => '九宫格添加',
     *     'parent' => 'index',
     *     'display'=> false,
     *     'hasView'=> true,
     *     'order'  => 10000,
     *     'icon'   => '',
     *     'remark' => '九宫格添加',
     *     'param'  => ''
     * )
     */
    public function add()
    {
        return $this->fetch();
    }

    /**
     * 九宫格添加提交
     * @adminMenu(
     *     'name'   => '九宫格添加提交',
     *     'parent' => 'index',
     *     'display'=> false,
     *     'hasView'=> false,
     *     'order'  => 10000,
     *     'icon'   => '',
     *     'remark' => '九宫格添加提交',
     *     'param'  => ''
     * )
     */
    public function addPost()
    {
        if ($this->request->isPost()) {
            $data = $this->request->param();

            Db::name('sudoku')->strict(false)->insert($data['post']);
            $this->success("添加成功！", url("sudoku/index"));
        }
    }

    /**
     * 九宫格编辑
     * @adminMenu(
     *     'name'   => '九宫格编辑',
     *     'parent' => 'index',
     *     'display'=> false,
     *     'hasView'=> true,
     *     'order'  => 10000,
     *     'icon'   => '',
     *     'remark' => '九宫格编辑',
     *     'param'  => ''
     * )
     */
    public function edit()
    {
        $id     = $this->request->param('id', 0, 'intval');
        $result = Db::name('sudoku')->where('id', $id)->find();

        $this->assign('result', $result);
        return $this->fetch();
    }

    /**
     * 九宫格编辑
     * @adminMenu(
     *     'name'   => '九宫格编辑提交',
     *     'parent' => 'index',
     *     'display'=> false,
     *     'hasView'=> false,
     *     'order'  => 10000,
     *     'icon'   => '',
     *     'remark' => '九宫格编辑提交',
     *     'param'  => ''
     * )
     */
    public function editPost()
    {
        if ($this->request->isPost()) {
            $data                  = $this->request->param();
            $data['post']['image'] = cmf_asset_relative_url($data['post']['image']);

            Db::name('sudoku')->strict(false)->update($data['post']);

            $this->success("保存成功！", url("sudoku/index"));
        }
    }

    /**
     * 九宫格删除
     * @adminMenu(
     *     'name'   => '九宫格删除',
     *     'parent' => 'index',
     *     'display'=> false,
     *     'hasView'=> false,
     *     'order'  => 10000,
     *     'icon'   => '',
     *     'remark' => '九宫格删除',
     *     'param'  => ''
     * )
     */
    public function delete()
    {
        if ($this->request->isPost()) {
            $id = $this->request->param('id', 0, 'intval');

            $slideItem = Db::name('sudoku')->find($id);

            $result = Db::name('sudoku')->delete($id);
            if ($result) {
                //删除图片。
//            if (file_exists("./upload/".$slideItem['image'])){
//            }
                $this->success("删除成功！", url("sudoku/index"));
            } else {
                $this->error('删除失败！');
            }
        }

    }

    /**
     * 九宫格隐藏
     * @adminMenu(
     *     'name'   => '九宫格隐藏',
     *     'parent' => 'index',
     *     'display'=> false,
     *     'hasView'=> false,
     *     'order'  => 10000,
     *     'icon'   => '',
     *     'remark' => '九宫格隐藏',
     *     'param'  => ''
     * )
     */
    public function ban()
    {
        if ($this->request->isPost()) {
            $id = $this->request->param('id', 0, 'intval');
            if ($id) {
                $rst = Db::name('sudoku')->where('id', $id)->update(['status' => 0]);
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
     * 九宫格显示
     * @adminMenu(
     *     'name'   => '九宫格显示',
     *     'parent' => 'index',
     *     'display'=> false,
     *     'hasView'=> false,
     *     'order'  => 10000,
     *     'icon'   => '',
     *     'remark' => '九宫格显示',
     *     'param'  => ''
     * )
     */
    public function cancelBan()
    {
        if ($this->request->isPost()) {
            $id = $this->request->param('id', 0, 'intval');
            if ($id) {
                $result = Db::name('sudoku')->where('id', $id)->update(['status' => 1]);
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
     * 九宫格排序
     * @adminMenu(
     *     'name'   => '九宫格排序',
     *     'parent' => 'index',
     *     'display'=> false,
     *     'hasView'=> false,
     *     'order'  => 10000,
     *     'icon'   => '',
     *     'remark' => '九宫格排序',
     *     'param'  => ''
     * )
     */
    public function listOrder()
    {
        $ids       = $this->request->post("list_orders/a");
        $modelName = 'sudoku';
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