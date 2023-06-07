<?php

namespace app\admin\controller;

use app\admin\model\SlideModel;
use cmf\controller\AdminBaseController;
use think\App;
use think\db\Query;
use think\facade\Db;

error_reporting(0);

/**
 * 设计审查
 * investigate
 */
class InvestigateController extends AdminBaseController
{
    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDeleteTime = [['deletetime', '=', 0]];
    }



    /***************************************************    商品管理    ******************************************************************/
    public function find_investigate()
    {
        /**搜索条件**/
        $search = $this->request->param('search');
        $status = $this->request->param('status');

        $list = Db::name('investigate')
            ->where('delete_time', '=', 0)
            ->where(function (Query $query) use ($search, $status) {
                if ($search) {
                    $query->where('name|username|mobile', 'like', "%$search%");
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

    public function add_investigate()
    {
        return $this->fetch();
    }

    public function investigateAddPost()
    {
        $data                = $this->request->param();
        $data['create_time'] = time();

        Db::name("investigate")->strict(false)->insert($data);

        $this->success("添加成功！", url("find_investigate"));
    }

    public function edit_investigate()
    {
        $id             = $this->request->param('id');
        $result         = Db::name("investigate")->where('id', $id)->find();
        $result['post'] = cmf_replace_content_file_url(htmlspecialchars_decode($result['post']));
        $this->assign('item', $result);
        return $this->fetch();
    }

    public function investigateEditPost()
    {
        $data                = $this->request->param();
        $data['update_time'] = time();
        Db::name("investigate")->strict(false)->update($data);

        $this->success("保存成功！", url("find_investigate"));
    }

    public function delete_investigate()
    {
        $id                = $this->request->param('id', 0, 'intval');
        $deleteinvestigate = Db::name("investigate")->where('id', '=', $id)->update(['delete_time' => time()]);

        if ($deleteinvestigate) {
            $this->success("删除成功！", url("find_investigate"));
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
        Db::name("investigate")->strict(false)->update($data);
        $this->success("保存成功！", 'find_investigate');
    }


}