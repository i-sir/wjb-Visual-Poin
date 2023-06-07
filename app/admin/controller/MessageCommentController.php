<?php

namespace app\admin\controller;

use cmf\controller\AdminBaseController;
use think\facade\Db;

error_reporting(0);

/**
 * 信息评论管理
 */
class MessageCommentController extends AdminBaseController
{
    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDeleteTime = [['deletetime', '=', 0]];
    }

    /**
     * 评论列表
     */
    public function index()
    {

        $param = $this->request->param();

        $list = Db::name("message_comment")->order("id desc")->paginate(15)->each(function ($item, $key) {
            $member           = Db::name("member")->where("id", $item['uid'])->find();
            $item['nickname'] = $member['nickname'];
            $item['avatar']   = $member['avatar'];
            $item['title']    = Db::name("message")->where("id", $item['rid'])->value("title");
            return $item;
        });
        $list->appends($param);
        $this->assign('list', $list);
        $this->assign('params', $param);
        $this->assign('page', $list->render());
        return $this->fetch();
    }

    /**
     * 评论回复
     */
    public function reply()
    {
        if ($this->request->isPost()) {
            $data = $this->request->param();
            if (isset($data['id'])) {
                $result = Db::name("message_comment")->where('id', $data['id'])->update(['reply' => $data['reply'], 'updatetime' => time()]);
                if ($result) {
                    $this->success("处理成功！", url("message_comment/index"));
                } else {
                    $this->error("处理失败！");
                }
            }
        }
        $data = $this->request->param();
        $item = Db::name("message_comment")->where('id', $data['id'])->find();
        $this->assign("item", $item);
        return $this->fetch();
    }

    /**
     * 批处理状态
     */
    public function batch_deal()
    {
        if ($this->request->isPost()) {
            $data = $this->request->param();
            if (isset($data['ids'])) {
                $ids = $this->request->param('ids/a');
                Db::name("message_comment")->where('id', 'in', $ids)->update(['status' => $data['status'], 'updatetime' => time()]);
                $this->success("处理成功！");
            }
        }
    }

    /**
     * 删除评论
     */
    public function delete()
    {
        $id     = $this->request->param('id', 0, 'intval');
        $result = Db::name("message_comment")->where("id", $id)->delete();
        if ($result) {
            $this->success("删除成功！");
        } else {
            $this->error("删除失败");
        }
    }


}