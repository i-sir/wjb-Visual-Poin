<?php

namespace app\admin\controller;

use api\wxapp\model\HarnessModel;
use api\wxapp\model\LawModel;
use api\wxapp\model\LegalModel;
use api\wxapp\model\MatrixModel;
use api\wxapp\model\QualifiedCategoryModel;
use api\wxapp\model\QualifiedModel;
use cmf\controller\AdminBaseController;
use think\db\Query;
use think\facade\Db;

class HarnessController extends AdminBaseController
{
    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDeleteTime = [['deletetime', '=', 0]];
        $this->HarnessModel    = new HarnessModel();
    }


    public function index()
    {
        /** 查询条件 **/
        $search = $this->request->param('search');
        $pid    = $this->request->param('pid');

        $list = $this->HarnessModel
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

                if ($item['user_id']) {
                    $item['user_info'] = Db::name('member')->where('id', '=', $item['user_id'])->find();
                }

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

        $this->HarnessModel->strict(false)->insert($data);

        $this->success("添加成功！", url("index"));
    }

    public function edit()
    {
        $id     = $this->request->param('id');
        $result = $this->HarnessModel->where("id", $id)->find();

        if ($result['ext']) {
            $result['ext'] = unserialize($result['ext']);
        }


        $this->assign('data', $result);

        return $this->fetch();
    }

    public function editPost()
    {
        $data               = $this->request->param();
        $data['updatetime'] = time();
        $this->HarnessModel->strict(false)->update($data);
        $this->success("保存成功！", url("index"));
    }


    public function delete()
    {
        $id     = $this->request->param('id', 0, 'intval');
        $result = $this->HarnessModel->where("id", $id)->delete();
        if ($result) {
            $this->success("删除成功！", url("index"));
        } else {
            $this->error("删除失败");
        }
    }


}