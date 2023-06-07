<?php

namespace app\admin\controller;


use app\admin\model\SlideModel;
use cmf\controller\AdminBaseController;
use think\db\Query;
use think\facade\Db;

error_reporting(0);

/**
 * 活动管理
 */
class ActivityController extends AdminBaseController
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
        /**搜索条件**/
        $status = $this->request->param('status');
        $search = $this->request->param('search');
        $list   = Db::name('activity')
            ->where(function (Query $query) use ($status, $search) {
                if ($status) {
                    $query->where('status', '=', $status);
                }
                if ($search) {
                    $query->where('title', 'like', "%$search%");
                }
            })
            ->order("id DESC")
            ->paginate(10);


        $list->appends(['status' => $status, 'title' => $search]);

        // 获取分页显示
        $page = $list->render();
        $this->assign('list', $list);
        $this->assign('page', $page);


        return $this->fetch();
    }


    public function add()
    {
        return $this->fetch();
    }


    public function addPost()
    {
        $data = $this->request->param();

        //$data['post'] =   htmlspecialchars(cmf_replace_content_file_url(htmlspecialchars_decode($data['post']), true));
        $data['createtime'] = time();
        $data['updatetime'] = time();
        $data['endtime']    = strtotime($data['endtime']);
        $data['begintime']  = strtotime($data['begintime']);

        Db::name("activity")->insert($data);

        $this->success("添加成功！", url("activity/index"));
    }


    public function edit()
    {
        $id = $this->request->param('id');

        $result = Db::name("activity")->where('id', $id)->find();
        //$result = $result->toArray();
        $result['post']      = cmf_replace_content_file_url(htmlspecialchars_decode($result['post']));
        $result['endtime']   = date('Y-m-d H:i:s', $result['endtime']);
        $result['begintime'] = date('Y-m-d H:i:s', $result['begintime']);

        $this->assign('item', $result);

        return $this->fetch();
    }


    public function editPost()
    {
        $data = $this->request->param();
        //$data['post'] =   htmlspecialchars(cmf_replace_content_file_url(htmlspecialchars_decode($data['post']), true));
        $data['updatetime'] = time();
        $data['endtime']    = strtotime($data['endtime']);
        $data['begintime']  = strtotime($data['begintime']);


        Db::name("activity")->update($data);
        $this->success("保存成功！", url("activity/index"));
    }


    public function delete()
    {
        $id          = $this->request->param('id', 0, 'intval');
        $resultSlide = Db::name("activity")->where('id', $id)->delete();

        $this->success("删除成功！", url("activity/index"));
    }


    /**
     * 参加活动用户管理
     * @return void
     */
    public function user_list()
    {
        $activity_id = $this->request->param('activity_id');
        $this->assign('activity_id', $activity_id);


        /** 查询条件 **/
        $search = $this->request->param('search');
        $list   = Db::name('activity_log')->where('activity_id', '=', $activity_id)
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
                if ($item['user_id']) {
                    $item['username'] = Db::name('member')->where('id', '=', $item['user_id'])->value('username');
                } else {
                    $item['username'] = '暂无昵称';
                }
                if ($item['activity_id']) {
                    $item['activity_title'] = Db::name('activity')->where('id', '=', $item['activity_id'])->value('title');
                } else {
                    $item['activity_title'] = '暂无标题';
                }
                return $item;
            });

        $list->appends(['title' => $search, 'activity_id' => $activity_id]);

        // 获取分页显示
        $page = $list->render();
        $this->assign('page', $page);
        $this->assign('list', $list);


        return $this->fetch();
    }


}