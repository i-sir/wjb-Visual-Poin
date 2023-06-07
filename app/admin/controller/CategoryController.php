<?php

namespace app\admin\controller;

use app\admin\model\SlideModel;
use cmf\controller\AdminBaseController;
use think\facade\Db;

/**
 * 分类管理 文章
 */
class CategoryController extends AdminBaseController
{
    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDeleteTime = [['deletetime', '=', 0]];
    }

    public function index()
    {


        $list = Db::name("category")->select();
        $this->assign('list', $list);
        return $this->fetch();
    }


    public function add()
    {
        return $this->fetch();
    }


    public function addPost()
    {
        $data = $this->request->param();

        Db::name("category")->insert($data);

        $this->success("添加成功！", url("category/index"));
    }


    public function edit()
    {
        $id = $this->request->param('id');

        $result = Db::name("category")->where('id', $id)->find();
        $this->assign('item', $result);
        return $this->fetch();
    }


    public function editPost()
    {
        $data = $this->request->param();

        Db::name("category")->update($data);
        $this->success("保存成功！", url("category/index"));
    }


    public function delete()
    {
        $id = $this->request->param('id', 0, 'intval');


        $resultSlide = Db::name("category")->where('id', $id)->delete();

        $this->success("删除成功！", url("category/index"));
    }
}