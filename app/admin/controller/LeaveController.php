<?php
// +----------------------------------------------------------------------
// |会员等级
// +----------------------------------------------------------------------
// | Copyright (c) 2013-2019 http://www.thinkcmf.com All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: 小夏 < 449134904@qq.com>
// +----------------------------------------------------------------------
namespace app\admin\controller;


use cmf\controller\AdminBaseController;
use think\db\Query;
use think\facade\Db;

error_reporting(0);

/**
 * 留言管理
 */
class LeaveController extends AdminBaseController
{
    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDeleteTime = [['deletetime', '=', 0]];
    }
    /*******************************************************    留言管理     *******************************************************************/


    /**
     * 留言管理 列表
     * @return void
     * enterprise/find_leave
     */
    public function index()
    {
        /**搜索条件**/
        $search = $this->request->param('search');
        $data   = Db::name('leave')->where('delete_time', '=', 0)
            ->where(function (Query $query) use ($search) {
                if ($search) {
                    $query->where('name', 'like', "%$search%");
                }
            })
            ->order("id DESC")
            ->paginate(10)->each(function ($item, $key) {

                if ($item['createtime']) {
                    $item['createtime'] = date('Y-m-d H:i:s', $item['createtime']);
                } else {
                    $item['createtime'] = '';
                }

//                if ($item['management_id']) {
//                    $item['management_username'] = Db::name('management')->where('id', '=', $item['management_id'])->value('username');
//                } else {
//                    $item['management_username'] = '暂无';
//                }

                if ($item['user_id']) {
                    $item['user_info'] = Db::name('member')->where('id', '=', $item['user_id'])->find();
                } else {
                    $item['user_info'] = '暂无';
                }

                return $item;
            });


        $data->appends(['search' => $search]);

        // 获取分页显示
        $page = $data->render();
        $this->assign("page", $page);
        $this->assign("data", $data);


        return $this->fetch();
    }


    /**
     *  留言管理 add
     * @return void
     * enterprise/add_leave
     */
    public function add()
    {
        return $this->fetch();
    }


    /**
     * 留言管理 add 提交
     * @return void
     * enterprise/enterpriseAddPost
     */
    public function addPost()
    {
        if ($this->request->isPost()) {
            $params = $this->request->param();
            $result = Db::name('leave')->adds($params);
            if ($result) {
                $this->success('成功', 'index');
            } else {
                $this->error('失败');
            }
        }
    }


    /**
     * 留言管理 edit
     * @return void
     * enterprise/edit_leave
     */
    public function edit()
    {
        $params = $this->request->param();
        $result = Db::name('leave')->find($params['id']);
        $this->assign("data", $result);
        $this->assign("id", $params['id']);

        return $this->fetch();
    }


    /**
     * 留言管理 edit 提交
     * @return void
     * enterprise/enterpriseEditPost
     */
    public function editPost()
    {
        if ($this->request->isPost()) {
            $params = $this->request->param();
            $result = Db::name('leave')->edit($params);
            if ($result) {
                $this->success('成功', 'index');
            } else {
                $this->error('失败');
            }
        }
    }


    /**
     * 留言管理 delete
     * @return void
     * enterprise/delete_leave
     */
    public function delete()
    {
        $id     = $this->request->param('id');
        $result = Db::name('leave')->where('id', '=', $id)->useSoftDelete('delete_time', time())->delete();
        if ($result) {
            $this->success('成功', 'index');
        } else {
            $this->error('失败');
        }
    }


}