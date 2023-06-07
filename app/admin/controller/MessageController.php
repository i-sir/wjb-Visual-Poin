<?php

namespace app\admin\controller;


use cmf\controller\AdminBaseController;
use think\db\Query;
use think\facade\Db;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use api\common\model\MemberModel;

error_reporting(0);

/**
 * 信息管理
 */
class MessageController extends AdminBaseController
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
        $category_list = Db::name("sudoku_second")->select();
        $this->assign('category_list', $category_list);


        $issue_list = Db::name("sudoku")->select();
        $this->assign('issue_list', $issue_list);

        $user_list = Db::name("member")->select();
        $this->assign('user_list', $user_list);


        /**搜索条件**/
        $search      = $this->request->param('search');
        $issue_id    = $this->request->param('issue_id');
        $classify_id = $this->request->param('classify_id');
        $user_id     = $this->request->param('user_id');

        $data = Db::name('message')->where('deletetime', '=', 0)
            ->where(function (Query $query) use ($search, $classify_id, $user_id, $issue_id) {
                if ($search) {
                    $query->where('title', 'like', "%$search%");
                }
                if ($issue_id) {
                    $query->where('issue_id', '=', $issue_id);
                }
                if ($user_id) {
                    $query->where('user_id', '=', $user_id);
                }
                if ($classify_id) {
                    $query->where('classify_id', '=', $classify_id);
                }
            })
            ->order("id DESC")
            ->paginate(10)->each(function ($item, $key) {
                if ($item['classify_id']) {
                    $item['classify_name'] = Db::name('sudoku_second')->where('id', '=', $item['classify_id'])->value('title');
                } else {
                    $item['classify_name'] = "暂无分类";
                }
                if ($item['user_id']) {
                    $item['nickname'] = Db::name('member')->where('id', '=', $item['user_id'])->value('nickname');
                } else {
                    $item['nickname'] = "暂无昵称";
                }

                if ($item['createtime']) {
                    $item['createtime'] = date('Y-m-d H:i:s', $item['createtime']);
                } else {
                    $item['createtime'] = '';
                }

                return $item;
            });


        $data->appends(['search' => $search, 'issue_id' => $issue_id, 'classify_id' => $classify_id, 'user_id' => $user_id]);

        // 获取分页显示
        $page = $data->render();
        $this->assign("page", $page);
        $this->assign("list", $data);


        return $this->fetch();
    }


    public function add()
    {
        $category_list = Db::name("message_category")->select();
        $this->assign('category_list', $category_list);
        return $this->fetch();
    }


    public function addPost()
    {
        $data = $this->request->param();
        //$data['post'] =   htmlspecialchars(cmf_replace_content_file_url(htmlspecialchars_decode($data['post']), true));
        $data['createtime'] = time();
        $data['updatetime'] = time();

        Db::name("message")->insert($data);

        $this->success("添加成功！", url("message/index"));
    }


    public function edit()
    {
        $id = $this->request->param('id');

        $result = Db::name("message")->where('id', $id)->find();
        //$result = $result->toArray();
        $result['post'] = cmf_replace_content_file_url(htmlspecialchars_decode($result['post']));
        $this->assign('item', $result);

        $category_list = Db::name("message")->select();
        $this->assign('category_list', $category_list);
        return $this->fetch();
    }


    public function find()
    {
        $id = $this->request->param('id');

        $item = Db::name("message")->where('id', $id)->find();


        if ($item['thumb']) {
            $thumb = explode(",", $item['thumb']);
            for ($i = 0; $i < count($thumb); $i++) {
                $new_thumb[$i] = $thumb[$i];
            }
            $item['thumb_text'] = $new_thumb;
        } else {
            $item['thumb_text'] = '';
        }

        if ($item['issue_id']) {
            $item['issue_id_text'] = Db::name('sudoku')->where('id', '=', $item['issue_id'])->value('title');
        } else {
            $item['issue_id_text'] = '';
        }

        if ($item['classify_id']) {
            $item['classify_id_text'] = Db::name('sudoku_second')->where('id', '=', $item['issue_id'])->value('title');
        } else {
            $item['classify_id_text'] = '';
        }

        if ($item['createtime']) {
            $item['createtime'] = date('Y-m-d H:i:s', $item['createtime']);
        } else {
            $item['createtime'] = '';
        }

        if ($item['is_urgent']) {
            $array                  = [0 => '无', 1 => '否', 2 => '是'];
            $item['is_urgent_text'] = $array[$item['is_urgent']];
        }


        $this->assign('item', $item);

        $category_list = Db::name("sudoku_second")->select();
        $this->assign('category_list', $category_list);


        return $this->fetch();
    }


    public function editPost()
    {
        $data = $this->request->param();
        //$data['post'] =   htmlspecialchars(cmf_replace_content_file_url(htmlspecialchars_decode($data['post']), true));
        $data['updatetime'] = time();
        Db::name("message")->update($data);
        $this->success("保存成功！", url("message/index"));
    }


    public function delete()
    {
        $id = $this->request->param('id', 0, 'intval');


        $resultSlide = Db::name("message")->where('id', $id)->delete();

        $this->success("删除成功！", url("message/index"));
    }


    /**
     * 跟新状态
     * @return void
     */
    public function update_record()
    {
        $data               = $this->request->param();
        $data['updatetime'] = time();
        Db::name("message")->strict(false)->update($data);
        $this->success("保存成功！", url("message/index"));
    }

}