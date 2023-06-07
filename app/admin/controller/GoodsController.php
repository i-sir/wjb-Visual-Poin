<?php

namespace app\admin\controller;

use app\admin\model\SlideModel;
use cmf\controller\AdminBaseController;
use think\App;
use think\db\Query;
use think\facade\Db;

error_reporting(0);

/**
 * 商品管理
 */
class GoodsController extends AdminBaseController
{
    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDeleteTime = [['deletetime', '=', 0]];
    }

    /***************************************************    商品管理    ******************************************************************/
    public function find_goods()
    {
        /**搜索条件**/
        $search      = $this->request->param('search');
        $status      = $this->request->param('status');
        $classify_id = $this->request->param('classify_id');

        $list = Db::name('after_goods')
            ->where('delete_time', '=', 0)
            ->where(function (Query $query) use ($search, $status, $classify_id) {
                if ($search) {
                    $query->where('name', 'like', "%$search%");
                }
                if ($status) {
                    $query->where('status', '=', $status);
                }
                if ($classify_id) {
                    $query->where('classify_id', '=', $classify_id);
                }
            })
            ->order("id DESC")
            ->paginate(10)->each(function ($item, $key) {
                if ($item['create_time']) {
                    $item['create_time'] = date('Y-m-d H:i:s', $item['create_time']);
                } else {
                    $item['create_time'] = '';
                }
                if ($item['classify_id']) {
                    $item['classify_name'] = Db::name('after_goods_classify')->where('id', '=', $item['classify_id'])->value('name');
                } else {
                    $item['classify_name'] = '';
                }
                return $item;
            });


        $list->appends(['name' => $search, 'status' => $status, 'classify_id' => $classify_id]);

        // 获取分页显示
        $page = $list->render();
        $this->assign('list', $list);
        $this->assign('page', $page);


        $category_list = Db::name('after_goods_classify')->where('delete_time', '=', 0)->select();
        $this->assign('category_list', $category_list);


        return $this->fetch();
    }

    public function add_goods()
    {
        $category_list = Db::name('after_goods_classify')->where('delete_time', '=', 0)->select();
        $this->assign('category_list', $category_list);


        return $this->fetch();
    }

    public function goodsAddPost()
    {
        $data                = $this->request->param();
        $data['create_time'] = time();

        Db::name("after_goods")->strict(false)->insert($data);

        $this->success("添加成功！", url("find_goods"));
    }

    public function edit_goods()
    {
        $id             = $this->request->param('id');
        $result         = Db::name("after_goods")->where('id', $id)->find();
        $result['post'] = cmf_replace_content_file_url(htmlspecialchars_decode($result['post']));
        $this->assign('item', $result);

        $category_list = Db::name('after_goods_classify')->where('delete_time', '=', 0)->select();
        $this->assign('category_list', $category_list);

        return $this->fetch();
    }

    public function goodsEditPost()
    {
        $data               = $this->request->param();
        $data['updatetime'] = time();
        Db::name("after_goods")->strict(false)->update($data);

        $this->success("保存成功！", url("find_goods"));
    }

    public function delete_goods()
    {
        $id          = $this->request->param('id', 0, 'intval');
        $deleteGoods = Db::name("after_goods")->where('id', '=', $id)->update(['delete_time' => time()]);

        if ($deleteGoods) {
            $this->success("删除成功！", url("find_goods"));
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
        Db::name("after_goods")->strict(false)->update($data);
        $this->success("保存成功！", 'find_goods');
    }


    /***************************************************    商品分类管理    ******************************************************************/
    public function find_goods_classify()
    {
        /**搜索条件**/
        $search = $this->request->param('search');
        $status = $this->request->param('status');

        $list = Db::name('after_goods_classify')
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

    public function add_goods_classify()
    {
        return $this->fetch();
    }

    public function goods_classifyAddPost()
    {
        $data                = $this->request->param();
        $data['create_time'] = time();

        Db::name("after_goods_classify")->strict(false)->insert($data);

        $this->success("添加成功！", url("find_goods_classify"));
    }

    public function edit_goods_classify()
    {
        $id     = $this->request->param('id');
        $result = Db::name("after_goods_classify")->where('id', $id)->find();
        $this->assign('item', $result);
        return $this->fetch();
    }

    public function goods_classifyEditPost()
    {
        $data               = $this->request->param();
        $data['updatetime'] = time();
        Db::name("after_goods_classify")->strict(false)->update($data);

        $this->success("保存成功！", url("find_goods_classify"));
    }

    public function delete_goods_classify()
    {
        $id          = $this->request->param('id', 0, 'intval');
        $deleteGoods = Db::name("after_goods_classify")->where('id', '=', $id)->update(['delete_time' => time()]);

        if ($deleteGoods) {
            $this->success("删除成功！", url("find_goods_classify"));
        } else {
            $this->error('失败,请重试!!!');
        }
    }


    /**
     * 更新状态
     * @return void
     */
    public function classify_update_status()
    {
        $data                = $this->request->param();
        $data['update_time'] = time();
        Db::name("after_goods_classify")->strict(false)->update($data);
        $this->success("保存成功！", 'find_goods_classify');
    }


}