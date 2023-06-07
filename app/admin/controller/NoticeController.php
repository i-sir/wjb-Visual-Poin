<?php

namespace app\admin\controller;

use cmf\controller\AdminBaseController;

use think\facade\Db;

error_reporting(0);

/**
 * 公告管理
 */
class NoticeController extends AdminBaseController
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
        $list = Db::name("notice")->select();
        $list = $list->toArray();
        foreach ($list as &$v) {
            $v['createtime'] = date("Y-m-d H:i:s", $v['createtime']);
        }
        $this->assign('list', $list);
        return $this->fetch();
    }


    public function add()
    {
        return $this->fetch();
    }


    public function addPost()
    {
        $data               = $this->request->param();
        $data['createtime'] = time();
        $data['updatetime'] = time();

        Db::name("notice")->insert($data);

        $this->success("添加成功！", url("notice/index"));
    }


    public function edit()
    {
        $id = $this->request->param('id');

        $result = Db::name("notice")->where('id', $id)->find();

        if ($result['post']) {
            $result['post'] = cmf_replace_content_file_url(htmlspecialchars_decode($result['post']));
        }

        $this->assign('item', $result);

        return $this->fetch();
    }


    public function editPost()
    {
        $data               = $this->request->param();
        $data['updatetime'] = time();
        Db::name("notice")->update($data);
        $this->success("保存成功！", url("notice/index"));
    }


    public function delete()
    {
        $id          = $this->request->param('id', 0, 'intval');
        $resultSlide = Db::name("notice")->where('id', $id)->delete();
        $this->success("删除成功！", url("notice/index"));
    }

}