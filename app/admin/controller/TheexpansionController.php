<?php

namespace app\admin\controller;

use api\wxapp\model\NavigationModel;
use api\wxapp\model\NavigationSecondModel;
use api\wxapp\model\TheexpansionModel;
use api\wxapp\model\TheexpansionSecondModel;
use cmf\controller\AdminBaseController;
use think\db\Query;
use think\facade\Db;

/**
 * 非扩编飞机机组
 */

class TheexpansionController extends AdminBaseController
{
    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDeleteTime = [['deletetime', '=', 0]];

        $this->TheexpansionModel       = new TheexpansionModel();
        $this->TheexpansionSecondModel       = new TheexpansionSecondModel();
    }



    public function index()
    {

        /** 查询条件 **/
        $search = $this->request->param('search');
        $pid    = $this->request->param('pid');

        $list = $this->TheexpansionModel
            ->where(function (Query $query) use ($search, $pid) {
                if ($search) {
                    $query->where('title', 'like', "%$search%");
                }
                if ($pid) {
                    $query->where('pid', '=', $pid);
                }
            })
            ->order("id DESC")
            ->paginate(10)
            ->each(function ($item, $key) {

                return $item;
            });


        $list->appends(['search' => $search]);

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
        $data               = $this->request->param();
        $data['createtime'] = time();

        $this->TheexpansionModel->strict(false)->insert($data);

        $this->success("添加成功！", url("index"));
    }

    public function edit()
    {
        $id             = $this->request->param('id');
        $result         = $this->TheexpansionModel->where("id", $id)->find();


        $this->assign('data', $result);

        return $this->fetch();
    }

    public function editPost()
    {
        $data               = $this->request->param();
        $data['updatetime'] = time();
        $this->TheexpansionModel->strict(false)->update($data);
        $this->success("保存成功！", url("index"));
    }


    public function delete()
    {
        $id     = $this->request->param('id', 0, 'intval');
        $result = $this->TheexpansionModel->where("id", $id)->delete();
        if ($result) {
            $this->success("删除成功！", url("index"));
        } else {
            $this->error("删除失败");
        }
    }


    /**
     * 排序
     * @return void
     */
    public function listOrder()
    {
        // 启动事务
        Db::startTrans();

        $ids = $this->request->post("list_orders/a");

        if (!empty($ids)) {
            foreach ($ids as $key => $r) {
                $data['list_orders'] = $r;
                $this->TheexpansionModel->where('id', $key)->update($data);
            }
        }

        // 提交事务
        Db::commit();

        $this->success("保存成功！", 'index');
    }


    /************************************************************  对着陆最低标准的影响  ************************************************************************/
    public function theexpansion_second_list()
    {
        /** 查询条件 **/
        $search = $this->request->param('search');
        $pid    = $this->request->param('pid');
        $this->assign('pid', $pid);

        $list = $this->TheexpansionSecondModel
            ->where(function (Query $query) use ($search, $pid) {
                if ($search) {
                    $query->where('title', 'like', "%$search%");
                }
                if ($pid) {
                    $query->where('pid', '=', $pid);
                }
            })
            ->order("id DESC")
            ->paginate(10)
            ->each(function ($item, $key) {

                return $item;
            });


        $list->appends(['search' => $search]);

        // 获取分页显示
        $page = $list->render();
        $this->assign('page', $page);
        $this->assign('list', $list);


        return $this->fetch();
    }

    public function add_theexpansion_second()
    {
        $pid = $this->request->param('pid');
        $this->assign('pid', $pid);

        return $this->fetch();
    }

    public function theexpansion_second_addPost()
    {
        $data               = $this->request->param();
        $data['createtime'] = time();


        $this->TheexpansionSecondModel->strict(false)->insert($data);


        $url = 'theexpansion_second_list?pid=' . $data['pid'];


        $this->success("添加成功！", $url);
    }

    public function edit_theexpansion_second()
    {
        $id             = $this->request->param('id');
        $result         = $this->TheexpansionSecondModel->where("id", $id)->find();

        $pid = $this->request->param('pid');
        $this->assign('pid', $pid);


        $this->assign('data', $result);

        return $this->fetch();
    }

    public function theexpansion_second_editPost()
    {
        $data = $this->request->param();

        $url = 'theexpansion_second_list?pid=' . $data['pid'];

        $data['updatetime'] = time();
        $this->TheexpansionSecondModel->strict(false)->update($data);
        $this->success("保存成功！", $url);
    }


    public function delete_theexpansion_second()
    {
        $data = $this->request->param();
        $url  = 'theexpansion_second_list?pid=' . $data['pid'];

        $id     = $this->request->param('id', 0, 'intval');
        $result = $this->TheexpansionSecondModel->where("id", $id)->delete();


        if ($result) {
            $this->success("删除成功！", $url);
        } else {
            $this->error("删除失败");
        }
    }



}