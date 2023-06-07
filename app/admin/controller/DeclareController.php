<?php

namespace app\admin\controller;

use app\admin\model\SlideModel;
use cmf\controller\AdminBaseController;
use think\App;
use think\db\Query;
use think\facade\Db;

error_reporting(0);

/**
 * 申报管理
 */
class DeclareController extends AdminBaseController
{
    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDeleteTime = [['deletetime', '=', 0]];
    }


    /***************************************************    申报管理    ******************************************************************/

    /**
     * 申报管理 列表
     * @return void
     * declare
     */
    
    public function find_declare()
    {
        /** 查询条件 **/
        $search = $this->request->param('search');
        $status = $this->request->param('status');

        $list = Db::name('declare')->where('delete_time', '=', 0)
            ->where(function (Query $query) use ($search, $status) {
                if ($search) {
                    $query->where('code_sn|username|mobile', 'like', "%$search%");
                }
                if ($status) {
                    $query->where('status', '=', $status);
                }
            })
            ->order("id DESC")
            ->paginate(10)
            ->each(function ($item, $key) {
                if ($item['create_time']) {
                    $item['create_time'] = date('Y-m-d H:i:s', $item['create_time']);
                } else {
                    $item['create_time'] = '';
                }
                return $item;
            });

        $list->appends(['code_sn' => $search, 'status' => $status]);


        // 获取分页显示
        $page = $list->render();
        $this->assign('page', $page);
        $this->assign('list', $list);


        return $this->fetch();
    }


    public function add_declare()
    {
        return $this->fetch();
    }


    public function declareAddPost()
    {
        $data                = $this->request->param();
        $data['create_time'] = time();
        Db::name("declare")->strict(false)->insert($data);

        $this->success("添加成功！", url("find_declare"));
    }


    public function edit_declare()
    {
        $id     = $this->request->param('id');
        $result = Db::name("declare")->where('id', $id)->find();

        $this->assign('item', $result);
        return $this->fetch();
    }


    public function declareEditPost()
    {
        $data = $this->request->param();

        Db::name("declare")->strict(false)->update($data);
        $this->success("保存成功！", url("find_declare"));
    }


    public function delete_declare()
    {
        $id          = $this->request->param('id', 0, 'intval');
        $resultSlide = Db::name("declare")->where('id', $id)->delete();

        $this->success("删除成功！", url("find_declare"));
    }

    /**
     * 更新状态
     * @return void
     */
    public function update_record_declare()
    {
        $data                = $this->request->param();
        $data['update_time'] = time();
        Db::name("declare")->strict(false)->update($data);
        $this->success("保存成功！", 'find_declare');
    }

    
    
     /***************************************************    申报 分类 管理    ******************************************************************/

    /**
     * 申报管理 列表
     * @return void
     * declare
     */

    public function find_declare_category()
    {
        /** 查询条件 **/
        $search = $this->request->param('search');

        $list = Db::name('declare_category')->where('id', '>', 0)
            ->where(function (Query $query) use ($search) {
                if ($search) {
                    $query->where('name', 'like', "%$search%");
                }
            })
            ->order("id DESC")
            ->paginate(10)
            ->each(function ($item, $key) {
                return $item;
            });

        $list->appends(['name' => $search]);


        // 获取分页显示
        $page = $list->render();
        $this->assign('page', $page);
        $this->assign('list', $list);


        return $this->fetch();
    }


    public function add_declare_category()
    {
        return $this->fetch();
    }


    public function declareCategoryAddPost()
    {
        $data                = $this->request->param();
        $data['create_time'] = time();
        Db::name("declare_category")->strict(false)->insert($data);

        $this->success("添加成功！", url("find_declare_category"));
    }


    public function edit_declare_category()
    {
        $id     = $this->request->param('id');
        $result = Db::name("declare_category")->where('id', $id)->find();

        $this->assign('item', $result);
        return $this->fetch();
    }


    public function declareCategoryEditPost()
    {
        $data = $this->request->param();

        Db::name("declare_category")->strict(false)->update($data);
        $this->success("保存成功！", url("find_declare_category"));
    }


    public function delete_declare_category()
    {
        $id          = $this->request->param('id', 0, 'intval');
        $resultSlide = Db::name("declare_category")->where('id', $id)->delete();

        $this->success("删除成功！", url("find_declare_category"));
    }

    /**
     * 更新状态
     * @return void
     */
    public function update_record_declare_category()
    {
        $data                = $this->request->param();
        $data['update_time'] = time();
        Db::name("declare_category")->strict(false)->update($data);
        $this->success("保存成功！", 'find_declare_category');
    }




    


}