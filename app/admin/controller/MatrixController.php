<?php

namespace app\admin\controller;

use api\wxapp\model\LawModel;
use api\wxapp\model\LegalModel;
use api\wxapp\model\MatrixModel;
use cmf\controller\AdminBaseController;
use think\db\Query;
use think\facade\Db;

class MatrixController extends AdminBaseController
{
    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDeleteTime = [['deletetime', '=', 0]];


        $this->MatrixModel = new MatrixModel();
    }


    public function index()
    {

        /** 查询条件 **/
        $search = $this->request->param('search');

        $list = $this->MatrixModel
            ->where(function (Query $query) use ($search) {
                if ($search) {
                    $query->where('title', 'like', "%$search%");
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

        $this->MatrixModel->strict(false)->insert($data);

        $this->success("添加成功！", url("index"));
    }

    public function edit()
    {
        $id             = $this->request->param('id');
        $result         = $this->MatrixModel->where("id", $id)->find();
        $result['post'] = cmf_replace_content_file_url(htmlspecialchars_decode($result['post']));


        $this->assign('data', $result);

        return $this->fetch();
    }

    public function editPost()
    {
        $data               = $this->request->param();
        $data['updatetime'] = time();

        $this->MatrixModel->strict(false)->update($data);
        $this->success("保存成功！", url("index"));
    }


    public function delete()
    {
        $id     = $this->request->param('id', 0, 'intval');
        $result = $this->MatrixModel->where("id", $id)->delete();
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
                $this->MatrixModel->where('id', $key)->update($data);
            }
        }

        // 提交事务
        Db::commit();

        $this->success("保存成功！", 'index');
    }


}