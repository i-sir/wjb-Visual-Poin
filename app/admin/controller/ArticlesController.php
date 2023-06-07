<?php

namespace app\admin\controller;

use app\admin\model\SlideModel;
use cmf\controller\AdminBaseController;
use think\db\Query;
use think\facade\Db;

error_reporting(0);

/**
 * 文章管理2
 */
class ArticlesController extends AdminBaseController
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
        /** 查询条件 **/
        $search   = $this->request->param('search');
        $category = $this->request->param('category');
        $list     = Db::name('post')
            ->where(function (Query $query) use ($category, $search) {
                if ($search) {
                    $query->where('title', 'like', "%$search%");
                }
                if ($category) {
                    $query->where('cate_id', '=', $category);
                }
            })
            ->order("id DESC")
            ->paginate(10)
            ->each(function ($item, $key) {
                if ($item['cate_id']) {
                    $item['cate_name'] = Db::name("category")->where('id', '=', $item['cate_id'])->value("name");
                } else {
                    $item['cate_name'] = "暂无分类";
                }
                if ($item['createtime']) {
                    $item['createtime'] = date('Y-m-d H:i:s', $item['createtime']);
                }
                return $item;
            });


        $list->appends(['title' => $search]);

        // 获取分页显示
        $page = $list->render();
        $this->assign('page', $page);
        $this->assign('list', $list);


        $category_list = Db::name("category")->select();
        $this->assign('category_list', $category_list);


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

        $this->success("添加成功！", url("articles/index"));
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
        $this->success("保存成功！", url("articles/index"));
    }


    public function delete()
    {
        $id = $this->request->param('id', 0, 'intval');


        $resultSlide = Db::name("post")->where('id', $id)->delete();

        $this->success("删除成功！", url("articles/index"));
    }
}