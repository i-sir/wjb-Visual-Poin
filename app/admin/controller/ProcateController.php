<?php

namespace app\admin\controller;

use cmf\controller\AdminBaseController;
use think\facade\Db;

/**
 * 产品管理
 */
class ProcateController extends AdminBaseController
{

    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDeleteTime = [['deletetime', '=', 0]];
    }


    protected $pageSize = 20;

    /**
     * 分类列表
     * @return mixed
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     */
    public function index()
    {
        $list = DB::name('product_category')->order('uptime desc')->paginate($this->pageSize);
        $page = $list->render();
        $this->assign('list', $list);
        $this->assign('page', $page);
        return $this->fetch();
    }

    /**
     * 添加商品分类
     * @return mixed|void
     */
    public function add()
    {
        if ($this->request->isPost()) {
            $catename = $this->request->post('catename');
            if (empty($catename)) {
                return $this->error('分类名称为空');
            }
            $data      = [
                'parentid' => 0,
                'name'     => $catename,
                'addtime'  => time(),
                'uptime'   => time(),
            ];
            $affectRow = Db::name('product_category')->insert($data);
            if ($affectRow) {
                return $this->success('添加成功', 'procate/index');
            } else {
                return $this->error('产品分类添加失败');
            }
        }
        return $this->fetch();
    }

    /**
     * 分类编辑
     * @return mixed|void
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     */
    public function edit()
    {
        $id = $this->request->get('id');
        if (empty($id)) {
            return $this->error('参数异常');
        }
        $info = Db::name('product_category')->where('id', $id)->find();
        if ($this->request->isPost()) {
            $catename = $this->request->post('catename');
            if (empty($catename)) {
                return $this->error('分类名称为空');
            }
            $data      = [
                'id'       => $id,
                'parentid' => 0,
                'name'     => $catename,
                'uptime'   => time(),
            ];
            $affectRow = Db::name('product_category')->update($data);
            if ($affectRow) {
                return $this->success('修改成功', 'procate/index');
            } else {
                return $this->error('产品分类修改失败');
            }
        }
        $this->assign('info', $info);
        return $this->fetch();
    }

    /**
     * 删除一个商品分类
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     */
    public function delete()
    {
        $id = intval($this->request->get('id'));
        if (empty($id)) {
            return $this->error('参数异常');
        }
        $info = Db::name('product_category')->where('id', $id)->find();
        if (empty($info)) {
            return $this->error('商品分类不存在');
        }
        $affectRow = Db::name('product_category')->where('id', $id)->delete();
        if ($affectRow) {
            return $this->success('商品分类删除成功', 'procate/index');
        } else {
            return $this->error('商品分类删除失败');
        }
    }
}