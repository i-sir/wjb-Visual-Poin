<?php

namespace app\admin\controller;

use app\admin\model\SlideModel;
use cmf\controller\AdminBaseController;
use think\facade\Db;

error_reporting(0);

/**
 * 文章管理
 */
class ArticleController extends AdminBaseController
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


        $category_list = Db::name("category")->select();
        $this->assign('category_list', $category_list);
        $list = Db::name("post")->select();
        $list = $list->toArray();
        foreach ($list as &$v) {
            $v['cate_name']  = Db::name("category")->where('id', $v['cate_id'])->value("name");
            $v['createtime'] = date("Y-m-d H:i:s", $v['createtime']);
        }
        $this->assign('list', $list);
        return $this->fetch();
    }


    public function add()
    {
        $category_list = Db::name("category")->select();
        $this->assign('category_list', $category_list);
        return $this->fetch();
    }


    public function addPost()
    {
        $data = $this->request->param();
        //$data['post'] =   htmlspecialchars(cmf_replace_content_file_url(htmlspecialchars_decode($data['post']), true));
        $data['createtime'] = time();
        $data['updatetime'] = time();

        Db::name("post")->insert($data);

        $this->success("添加成功！", url("article/index"));
    }


    public function edit()
    {
        $id = $this->request->param('id');

        $result = Db::name("post")->where('id', $id)->find();
        //$result = $result->toArray();
        $result['post'] = cmf_replace_content_file_url(htmlspecialchars_decode($result['post']));
        $this->assign('item', $result);

        $category_list = Db::name("category")->select();
        $this->assign('category_list', $category_list);
        return $this->fetch();
    }


    public function editPost()
    {
        $data = $this->request->param();
        //$data['post'] =   htmlspecialchars(cmf_replace_content_file_url(htmlspecialchars_decode($data['post']), true));
        $data['updatetime'] = time();
        Db::name("post")->update($data);
        $this->success("保存成功！", url("article/index"));
    }


    public function delete()
    {
        $id = $this->request->param('id', 0, 'intval');


        $resultSlide = Db::name("post")->where('id', $id)->delete();

        $this->success("删除成功！", url("article/index"));
    }


    /**
     * 更新状态
     * @return void
     */
    public function update_record()
    {
        $data               = $this->request->param();
        $data['updatetime'] = time();
        Db::name("post")->strict(false)->update($data);
        $this->success("保存成功！", 'index');
    }
}