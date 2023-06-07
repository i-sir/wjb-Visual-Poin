<?php

namespace app\admin\controller;

use api\wxapp\model\EnlargeEhreeModel;
use api\wxapp\model\EnlargeModel;
use api\wxapp\model\EnlargeSecondModel;
use cmf\controller\AdminBaseController;
use think\db\Query;
use think\facade\Db;

/**
 * 扩编飞机机组
 */
class EnlargeController extends AdminBaseController
{
    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDeleteTime = [['deletetime', '=', 0]];

        $this->EnlargeModel       = new EnlargeModel();
        $this->EnlargeSecondModel = new EnlargeSecondModel();
        $this->EnlargeEhreeModel  = new EnlargeEhreeModel();
    }


    public function index()
    {

        /** 查询条件 **/
        $search = $this->request->param('search');
        $pid    = $this->request->param('pid');

        $list = $this->EnlargeModel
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

        $this->EnlargeModel->strict(false)->insert($data);

        $this->success("添加成功！", url("index"));
    }

    public function edit()
    {
        $id     = $this->request->param('id');
        $result = $this->EnlargeModel->where("id", $id)->find();


        $this->assign('data', $result);

        return $this->fetch();
    }

    public function editPost()
    {
        $data               = $this->request->param();
        $data['updatetime'] = time();
        $this->EnlargeModel->strict(false)->update($data);
        $this->success("保存成功！", url("index"));
    }


    public function delete()
    {
        $id     = $this->request->param('id', 0, 'intval');
        $result = $this->EnlargeModel->where("id", $id)->delete();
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
                $this->EnlargeModel->where('id', $key)->update($data);
            }
        }

        // 提交事务
        Db::commit();

        $this->success("保存成功！", 'index');
    }


    /************************************************************  2  ************************************************************************/
    public function enlarge_second_list()
    {
        /** 查询条件 **/
        $search = $this->request->param('search');
        $pid    = $this->request->param('pid');
        $this->assign('pid', $pid);

        $list = $this->EnlargeSecondModel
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

    public function add_enlarge_second()
    {
        $pid = $this->request->param('pid');
        $this->assign('pid', $pid);

        return $this->fetch();
    }

    public function enlarge_second_addPost()
    {
        $data               = $this->request->param();
        $data['createtime'] = time();


        $this->EnlargeSecondModel->strict(false)->insert($data);


        $url = 'enlarge_second_list?pid=' . $data['pid'];


        $this->success("添加成功！", $url);
    }

    public function edit_enlarge_second()
    {
        $id     = $this->request->param('id');
        $result = $this->EnlargeSecondModel->where("id", $id)->find();

        $pid = $this->request->param('pid');
        $this->assign('pid', $pid);


        $this->assign('data', $result);

        return $this->fetch();
    }

    public function enlarge_second_editPost()
    {
        $data = $this->request->param();

        $url = 'enlarge_second_list?pid=' . $data['pid'];

        $data['updatetime'] = time();
        $this->EnlargeSecondModel->strict(false)->update($data);
        $this->success("保存成功！", $url);
    }


    public function delete_enlarge_second()
    {
        $data = $this->request->param();
        $url  = 'enlarge_second_list?pid=' . $data['pid'];

        $id     = $this->request->param('id', 0, 'intval');
        $result = $this->EnlargeSecondModel->where("id", $id)->delete();


        if ($result) {
            $this->success("删除成功！", $url);
        } else {
            $this->error("删除失败");
        }
    }

    /************************************************************  3  ************************************************************************/

    public function enlarge_three_list()
    {
        /** 查询条件 **/
        $search = $this->request->param('search');
        $pid    = $this->request->param('pid');
        $this->assign('pid', $pid);

        $list = $this->EnlargeEhreeModel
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

    public function add_enlarge_three()
    {
        $pid = $this->request->param('pid');
        $this->assign('pid', $pid);

        return $this->fetch();
    }

    public function enlarge_three_addPost()
    {
        $data               = $this->request->param();
        $data['createtime'] = time();


        $this->EnlargeEhreeModel->strict(false)->insert($data);


        $url = 'enlarge_three_list?pid=' . $data['pid'];


        $this->success("添加成功！", $url);
    }

    public function edit_enlarge_three()
    {
        $id     = $this->request->param('id');
        $result = $this->EnlargeEhreeModel->where("id", $id)->find();

        $pid = $this->request->param('pid');
        $this->assign('pid', $pid);


        $this->assign('data', $result);

        return $this->fetch();
    }

    public function enlarge_three_editPost()
    {
        $data = $this->request->param();

        $url = 'enlarge_three_list?pid=' . $data['pid'];

        $data['updatetime'] = time();
        $this->EnlargeEhreeModel->strict(false)->update($data);
        $this->success("保存成功！", $url);
    }


    public function delete_enlarge_three()
    {
        $data = $this->request->param();
        $url  = 'enlarge_three_list?pid=' . $data['pid'];

        $id     = $this->request->param('id', 0, 'intval');
        $result = $this->EnlargeEhreeModel->where("id", $id)->delete();


        if ($result) {
            $this->success("删除成功！", $url);
        } else {
            $this->error("删除失败");
        }
    }
}