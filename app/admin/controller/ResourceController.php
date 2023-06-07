<?php

namespace app\admin\controller;

use app\admin\model\SlideModel;
use cmf\controller\AdminBaseController;
use think\App;
use think\db\Query;
use think\facade\Db;

error_reporting(0);


/**
 * 资源管理
 */
class ResourceController extends AdminBaseController
{

    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDeleteTime = [['deletetime', '=', 0]];
    }

    /***************************************************    资源管理    ******************************************************************/
    public function find_resource()
    {
        /**搜索条件**/
        $search = $this->request->param('search');
        $status = $this->request->param('status');

        $list = Db::name('resource')
            ->where('delete_time', '=', 0)
            ->where(function (Query $query) use ($search, $status) {
                if ($search) {
                    $query->where('name', 'like', "%$search%");
                }
                if ($status) {
                    $query->where('status', '=', $status);
                }
            })
            ->order("id DESC")
            ->paginate(10)->each(function ($item, $key) {
                if ($item['create_time']) {
                    $item['create_time'] = date('Y-m-d H:i:s', $item['create_time']);
                } else {
                    $item['create_time'] = '';
                }
                return $item;
            });


        $list->appends(['name' => $search, 'status' => $status]);

        // 获取分页显示
        $page = $list->render();
        $this->assign('list', $list);
        $this->assign('page', $page);


        return $this->fetch();
    }

    public function add_resource()
    {
        return $this->fetch();
    }

    public function resourceAddPost()
    {
        $data                = $this->request->param();
        $data['create_time'] = time();

        if ($data['accessory']) {
            $arr               = explode('.', $data['accessory']);
            $data['file_type'] = array_pop($arr);
        }
        if ($data['image']) {
            $arr               = explode('.', $data['image']);
            $data['file_type'] = array_pop($arr);
        }

        Db::name("resource")->strict(false)->insert($data);

        $this->success("添加成功！", url("find_resource"));
    }

    public function edit_resource()
    {
        $id     = $this->request->param('id');
        $result = Db::name("resource")->where('id', $id)->find();

        $this->assign('item', $result);
        return $this->fetch();
    }

    public function resourceEditPost()
    {
        $data               = $this->request->param();
        $data['updatetime'] = time();

        if ($data['accessory']) {
            $arr               = explode('.', $data['accessory']);
            $data['file_type'] = array_pop($arr);
        }
        if ($data['image']) {
            $arr               = explode('.', $data['image']);
            $data['file_type'] = array_pop($arr);
        }

        Db::name("resource")->strict(false)->update($data);

        $this->success("保存成功！", url("find_resource"));
    }

    public function delete_resource()
    {
        $id          = $this->request->param('id', 0, 'intval');
        $deleteGoods = Db::name("resource")->where('id', '=', $id)->update(['delete_time' => time()]);

        if ($deleteGoods) {
            $this->success("删除成功！", url("find_resource"));
        } else {
            $this->error('失败,请重试!!!');
        }
    }


    /**
     * 更新状态
     * @return void
     */
    public function update_status()
    {
        $data                = $this->request->param();
        $data['update_time'] = time();
        Db::name("resource")->strict(false)->update($data);
        $this->success("保存成功！", 'find_resource');
    }


}