<?php

namespace app\admin\controller;

use app\admin\model\SlideModel;
use cmf\controller\AdminBaseController;
use think\facade\Db;

/**
 * 二级下拉
 */
class CategorysController extends AdminBaseController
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
        $list = Db::name("category")->select()->each(function ($item, $key) {
            if ($item['pid']) {
                $item['cate_name'] = Db::name("category")->where('id', '=', $item['pid'])->value("name");
            } else {
                $item['cate_name'] = "一级分类";
            }
            return $item;
        });
        $this->assign('list', $list);
        return $this->fetch();
    }

    public function top_list()
    {
        $list = Db::name("category")->where('pid', '=', 0)->select();
        $this->assign('list', $list);
        return $this->fetch();
    }


    public function add()
    {
        $list = Db::name("category")->where('pid', '=', 0)->select();
        $this->assign('category_list', $list);

        return $this->fetch();
    }


    public function addPost()
    {
        $data = $this->request->param();
        if ($data['pid']) {
            $data['level'] = 2;
        }

        Db::name("category")->insert($data);

        $this->success("添加成功！", url("categorys/index"));
    }


    public function edit()
    {
        $id = $this->request->param('id');

        $result = Db::name("category")->where('id', $id)->find();
        $this->assign('item', $result);

        $list = Db::name("category")->where('pid', '=', 0)->select();
        $this->assign('category_list', $list);

        return $this->fetch();
    }


    public function editPost()
    {
        $data = $this->request->param();
        if ($data['pid']) {
            $data['level'] = 2;
        }
        Db::name("category")->update($data);
        $this->success("保存成功！", url("categorys/index"));
    }


    public function delete()
    {
        $id = $this->request->param('id', 0, 'intval');


        $resultSlide = Db::name("category")->where('id', $id)->delete();

        $this->success("删除成功！", url("categorys/index"));
    }
}