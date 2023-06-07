<?php

namespace app\admin\controller;


use app\admin\model\SlideModel;
use cmf\controller\AdminBaseController;
use think\db\Query;
use think\facade\Db;

error_reporting(0);

/**
 * 产品管理
 */
class ProductController extends AdminBaseController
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
        /** 查询条件 **/
        $search   = $this->request->param('search');
        $category = $this->request->param('category');
        $list     = Db::name('enterprise_product')
            ->where(function (Query $query) use ($category, $search) {
                if ($search) {
                    $query->where('title', 'like', "%$search%");
                }
                if ($category) {
                    $query->where('cate_id', '=', $category);
                }
            })
            ->order("id DESC")
            ->paginate(10)
            ->each(function ($item, $key) {
                if ($item['cate_id']) {
                    $item['cate_name'] = Db::name("enterprise_product_category")->where('id', '=', $item['cate_id'])->value("name");
                } else {
                    $item['cate_name'] = "暂无分类";
                }
                if ($item['createtime']) {
                    $item['createtime'] = date('Y-m-d H:i:s', $item['createtime']);
                }
                return $item;
            });


        $list->appends(['title' => $search, 'category' => $category]);

        // 获取分页显示
        $page = $list->render();
        $this->assign('page', $page);
        $this->assign('list', $list);


        $category_list = Db::name("enterprise_product_category")->select();
        $this->assign('category_list', $category_list);

        return $this->fetch();
    }


    public function add()
    {
        $category_list = Db::name("enterprise_product_category")->select();
        $this->assign('category_list', $category_list);


        $project_list = Db::name("enterprise_project")->select();
        $this->assign('project_list', $project_list);


        return $this->fetch();
    }


    public function addPost()
    {
        $data = $this->request->param();

        if ($data['project_ids']) {
            $data['project_ids'] = implode(',', $data['project_ids']);
        }
        //$data['post'] =   htmlspecialchars(cmf_replace_content_file_url(htmlspecialchars_decode($data['post']), true));
        $data['createtime'] = time();
        $data['updatetime'] = time();

        Db::name("enterprise_product")->insert($data);

        $this->success("添加成功！", url("product/index"));
    }


    public function edit()
    {
        $id = $this->request->param('id');

        $result = Db::name("enterprise_product")->where('id', $id)->find();
        //$result = $result->toArray();
        $result['post']          = cmf_replace_content_file_url(htmlspecialchars_decode($result['post']));
        $result['project_array'] = explode(',', $result['project_ids']);

        $this->assign('item', $result);

        $category_list = Db::name("enterprise_product_category")->select();
        $this->assign('category_list', $category_list);


        $project_list = Db::name("enterprise_project")->select();
        $this->assign('project_list', $project_list);


        return $this->fetch();
    }


    public function editPost()
    {
        $data = $this->request->param();
        if ($data['project_ids']) {
            $data['project_ids'] = implode(',', $data['project_ids']);
        }
        //$data['post'] =   htmlspecialchars(cmf_replace_content_file_url(htmlspecialchars_decode($data['post']), true));
        $data['updatetime'] = time();
        Db::name("enterprise_product")->update($data);
        $this->success("保存成功！", url("product/index"));
    }


    public function delete()
    {
        $id          = $this->request->param('id', 0, 'intval');
        $resultSlide = Db::name("enterprise_product")->where('id', $id)->delete();


        //将关联的一并删除(关联)
        Db::name("enterprise_product_log")->where('product_id', $id)->delete();

        $this->success("删除成功！", url("product/index"));
    }


    /**
     * 关联项目
     * @return void
     */
    public function project_list()
    {
        $product_id = $this->request->param('product_id');
        $this->assign('product_id', $product_id);

        //链表查询

        $list = Db::name('enterprise_product_log')
            ->where('product_id', '=', $product_id)
            ->order("id DESC")
            ->paginate(10)
            ->each(function ($item, $key) {
                if ($item['project_id']) {
                    $item['project_title'] = Db::name('enterprise_project')->where('id', '=', $item['project_id'])->value('title');
                }
                return $item;
            });


        $list->appends(['product_id' => $product_id]);
        // 获取分页显示
        $page = $list->render();
        $this->assign('page', $page);
        $this->assign('list', $list);

        return $this->fetch();
    }

    /**
     * 关联项目
     * @return void
     */
    public function project_add()
    {
        $product_id = $this->request->param('product_id');
        $this->assign('product_id', $product_id);

        /** 查询条件 **/
        $search = $this->request->param('search');
        $list   = Db::name('enterprise_project')
            ->where(function (Query $query) use ($search) {
                if ($search) {
                    $query->where('title', 'like', "%$search%");
                }
            })
            ->order("id DESC")
            ->paginate(10)
            ->each(function ($item, $key) {
                if ($item['createtime']) {
                    $item['createtime'] = date('Y-m-d H:i:s', $item['createtime']);
                }
                return $item;
            });

        $list->appends(['product_id' => $product_id]);
        // 获取分页显示
        $page = $list->render();
        $this->assign('page', $page);
        $this->assign('list', $list);

        return $this->fetch();
    }

    /**
     * 删除 项目
     * @return void
     */
    public function project_delete()
    {

        $product_id = $this->request->param('product_id');
        $this->assign('product_id', $product_id);


        $id = $this->request->param('id');
        Db::name('enterprise_product_log')->where('id', '=', $id)->delete();
        $url = 'project_list?product_id=' . $product_id;


        $this->success("成功！", $url);
    }

    /**
     * 批量绑定
     * @return void
     */
    public function batch_deal()
    {
        $product_id = $this->request->param('product_id');
        $this->assign('product_id', $product_id);

        $params      = $this->request->param();
        $project_ids = $params['ids'];


        for ($i = 0; $i < count($project_ids); $i++) {

            $project = Db::name('enterprise_product_log')->where('product_id', '=', $product_id)->where('project_id', '=', $project_ids[$i])->find();
            if (!$project) {
                $data['project_id'] = $project_ids[$i];
                $data['product_id'] = $product_id;
                Db::name('enterprise_product_log')->insert($data);
            }
        }

        $url = 'project_add?product_id=' . $params['product_id'];
        $this->success("成功！", $url);
    }


    /**
     * 更改是否为热门
     * @return void
     */
    public function is_hot()
    {
        $data = $this->request->param();

        $update['is_hot'] = $data['is_hot'];

        Db::name("enterprise_product")->where('id', '=', $data['id'])->update($update);

        $this->success("修改成功！", 'index');
    }


}