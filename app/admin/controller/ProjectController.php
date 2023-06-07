<?php

namespace app\admin\controller;


use app\admin\model\SlideModel;
use cmf\controller\AdminBaseController;
use think\db\Query;
use think\facade\Db;

error_reporting(0);

/**
 * 项目管理
 */
class ProjectController extends AdminBaseController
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
        $search = $this->request->param('search');
        $list   = Db::name('enterprise_project')
            ->where(function (Query $query) use ($search) {
                if ($search) {
                    $query->where('title', 'like', "%$search%");
                }
            })
            ->order("id DESC")
            ->paginate(10)
            ->each(function ($item, $key) {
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

        return $this->fetch();
    }


    public function add()
    {
        return $this->fetch();
    }


    public function addPost()
    {
        $data = $this->request->param();
        //$data['post'] =   htmlspecialchars(cmf_replace_content_file_url(htmlspecialchars_decode($data['post']), true));
        if ($data['createtime']) {
            $data['createtime'] = strtotime($data['createtime']);
        } else {
            $data['createtime'] = time();
        }
        $data['updatetime'] = time();
        Db::name("enterprise_project")->strict(false)->insert($data);

        $this->success("添加成功！", url("project/index"));
    }


    public function edit()
    {
        $id = $this->request->param('id');

        $result               = Db::name("enterprise_project")->where('id', $id)->find();
        $result['createtime'] = date('Y-m-d H:i:s', $result['createtime']);
        //$result = $result->toArray();
        $result['post'] = cmf_replace_content_file_url(htmlspecialchars_decode($result['post']));
        $this->assign('item', $result);

        return $this->fetch();
    }


    public function editPost()
    {
        $data = $this->request->param();
        //$data['post'] =   htmlspecialchars(cmf_replace_content_file_url(htmlspecialchars_decode($data['post']), true));
        if ($data['createtime']) {
            $data['createtime'] = strtotime($data['createtime']);
        }
        $data['updatetime'] = time();
        Db::name("enterprise_project")->strict(false)->update($data);
        $this->success("保存成功！", url("project/index"));
    }


    public function delete()
    {
        $id = $this->request->param('id', 0, 'intval');

        $enterprise_product_log = Db::name('enterprise_product_log')->where('project_id', '=', $id)->find();
        if ($enterprise_product_log) {
            $this->error("删除失败-本项目已被关联！", url("project/index"));
        }


        $resultSlide = Db::name("enterprise_project")->where('id', $id)->delete();

        $this->success("删除成功！", url("project/index"));
    }

}