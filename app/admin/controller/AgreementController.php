<?php

namespace app\admin\controller;


use cmf\controller\AdminBaseController;
use think\db\Query;
use think\facade\Db;

error_reporting(0);


/**
 * 协议管理 agreement
 */

class AgreementController extends AdminBaseController
{
    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDeleteTime = [['deletetime', '=', 0]];
    }

    /****************************************************    公共部分    **************************************************************/

    /**
     * 获取协议 列表
     * @return void
     * agreement/index
     */
    public function index()
    {
        /**搜索条件**/
        $search = $this->request->param('search');
        $data   = Db::name('agreement')->where('delete_time', '=', 0)
            ->where(function (Query $query) use ($search) {
                if ($search) {
                    $query->where('name', 'like', "%$search%");
                }
            })
            ->order("id DESC")
            ->paginate(10);


        $data->appends(['search' => $search]);

        // 获取分页显示
        $page = $data->render();
        $this->assign("page", $page);
        $this->assign("data", $data);


        return $this->fetch();
    }


    /**
     *  获取协议 add
     * @return void
     * agreement/add
     */
    public function add()
    {
        return $this->fetch();
    }


    /**
     * 获取协议 add 提交
     * @return void
     * agreement/agreementAddPost
     */
    public function agreementAddPost()
    {
        if ($this->request->isPost()) {
            $params = $this->request->param();
            if (!empty($params['content'])) {
                $params['content'] = htmlspecialchars_decode($params['content']);//提交富文本
            }
            $result = Db::name('agreement')->strict(false)->insert($params);
            if ($result) {
                $this->success('成功', 'index');
            } else {
                $this->error('失败');
            }
        }
    }


    /**
     * 获取协议 edit
     * @return void
     * agreement/edit
     */
    public function edit()
    {
        $params            = $this->request->param();
        $result            = Db::name('agreement')->where('id', '=', $params['id'])->find();
        $result['content'] = cmf_replace_content_file_url($result['content']);//查看富文本
        $this->assign("data", $result);
        $this->assign("id", $params['id']);

        return $this->fetch();
    }


    /**
     * 获取协议 edit 提交
     * @return void
     * agreement/agreementEditPost
     */
    public function agreementEditPost()
    {
        if ($this->request->isPost()) {
            $params = $this->request->param();
            if (!empty($params['content'])) {
                $params['content'] = htmlspecialchars_decode($params['content']);//提交富文本
            }
            $result = Db::name("agreement")->update($params);
            if ($result) {
                $this->success('成功', 'index');
            } else {
                $this->error('失败');
            }
        }
    }


    /**
     * 获取协议 delete
     * @return void
     * agreement/delete
     */
    public function delete()
    {
        $id     = $this->request->param('id');
        $result = Db::name("agreement")->where('id', '=', $id)->useSoftDelete('delete_time', time())->delete();
        if ($result) {
            $this->success('成功', 'index');
        } else {
            $this->error('失败');
        }
    }


}