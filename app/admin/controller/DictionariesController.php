<?php

namespace app\admin\controller;

use api\wxapp\model\DictionariesModel;
use app\admin\model\SlideModel;
use cmf\controller\AdminBaseController;
use think\App;
use think\db\Query;
use think\facade\Db;

error_reporting(0);

/**
 * 航空词典
 */
class DictionariesController extends AdminBaseController
{
    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDeleteTime = [['deletetime', '=', 0]];


        $this->DictionariesModel = new DictionariesModel();

    }


    public function index()
    {


        /** 查询条件 **/
        $search = $this->request->param('search');

        $list = $this->DictionariesModel
            ->where(function (Query $query) use ($search) {
                if ($search) {
                    $query->where('english|chinese', 'like', "%$search%");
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
        $this->assign('data', $list);


        return $this->fetch();
    }


    public function add()
    {
        return $this->fetch();
    }

    public function addPost()
    {
        $data = $this->request->param();
        $this->DictionariesModel->strict(false)->insert($data);

        $this->success("添加成功！", url("index"));
    }

    public function edit()
    {
        $id = $this->request->param('id');

        $result = $this->DictionariesModel->where("id", $id)->find();

        $this->assign('data', $result);

        return $this->fetch();
    }

    public function editPost()
    {
        $data = $this->request->param();

        $this->DictionariesModel->strict(false)->update($data);
        $this->success("保存成功！", url("index"));
    }


    public function delete()
    {
        $id     = $this->request->param('id', 0, 'intval');
        $result = $this->DictionariesModel->where("id", $id)->delete();
        if ($result) {
            $this->success("删除成功！", url("index"));
        } else {
            $this->error("删除失败");
        }
    }

}