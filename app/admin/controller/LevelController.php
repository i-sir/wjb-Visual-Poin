<?php
// +----------------------------------------------------------------------
// |会员等级
// +----------------------------------------------------------------------
// | Copyright (c) 2013-2019 http://www.thinkcmf.com All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: 小夏 < 449134904@qq.com>
// +----------------------------------------------------------------------
namespace app\admin\controller;

use cmf\controller\AdminBaseController;
use think\facade\Db;

error_reporting(0);

/**
 * 会员等级管理
 */
class LevelController extends AdminBaseController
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

        $param = $this->request->param();

        $list = Db::name("member_level")->paginate(10)->each(function ($item, $key) {
            $item['register_total'] = Db::name("member")->where("level", $item['id'])->count();
            return $item;
        });
        $list->appends($param);
        $this->assign('list', $list);
        $this->assign('params', $param);
        $this->assign('page', $list->render());

        return $this->fetch();
    }


    public function add()
    {
        return $this->fetch();
    }

    public function addPost()
    {
        $data = $this->request->param();

        Db::name("member_level")->strict(false)->insert($data);

        $this->success("添加成功！", url("level/index"));
    }

    public function edit()
    {
        $id = $this->request->param('id');

        $result = Db::name("member_level")->where("id", $id)->find();

        $this->assign('item', $result);

        return $this->fetch();
    }

    public function editPost()
    {
        $data = $this->request->param();

        Db::name("member_level")->strict(false)->update($data);
        $this->success("保存成功！", url("level/index"));
    }


    public function delete()
    {
        $id     = $this->request->param('id', 0, 'intval');
        $result = Db::name("member_branch")->where("id", $id)->delete();
        if ($result) {
            $this->success("删除成功！", url("level/index"));
        } else {
            $this->error("删除失败");
        }
    }


}