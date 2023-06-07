<?php

// +----------------------------------------------------------------------

// |会员管理

// +----------------------------------------------------------------------


// +----------------------------------------------------------------------

namespace app\admin\controller;

use cmf\controller\AdminBaseController;
use think\facade\Db;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use api\common\model\MemberModel;

//引入会员模型
error_reporting(0);

/**
 * 会员管理
 */
class MemberController extends AdminBaseController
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
        $param = $this->request->param();
        $where = array();
        if ($param['keyword']) {
            $where[] = ['username|mobile|nickname', 'like', "%" . trim($param['keyword']) . "%"];
        }
        $list = Db::name("member")->where($where)->order("id desc")->paginate(10)->each(function ($item, $key) {
            $item['pname'] = Db::name("member")->where("id", $item['pid'])->value("nickname");
            return $item;
        });

        $list->appends($param);
        $this->assign('list', $list);
        $this->assign('params', $param);
        $this->assign('page', $list->render());
        return $this->fetch();
    }


    /**
     * 导出excel表
     * $data：要导出excel表的数据，接受一个二维数组
     * $name：excel表的表名
     * $head：excel表的表头，接受一个一维数组
     * $key：$data中对应表头的键的数组，接受一个一维数组
     * 备注：此函数缺点是，表头（对应列数）不能超过26；
     *循环不够灵活，一个单元格中不方便存放两个数据库字段的值
     */

    public function outdata($name = '测试表', $data = [], $head = [], $keys = [])
    {

        $count = count($head);  //计算表头数量

        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();

        for ($i = 65; $i < $count + 65; $i++) {

            //数字转字母从65开始，循环设置表头：

            $sheet->setCellValue(strtoupper(chr($i)) . '1', $head[$i - 65]);

        }

        /*--------------开始从数据库提取信息插入Excel表中------------------*/

        foreach ($data as $key => $item) {

            //循环设置单元格：

            //$key+2,因为第一行是表头，所以写到表格时   从第二行开始写

            for ($i = 65; $i < $count + 65; $i++) {

                //数字转字母从65开始：

                $sheet->setCellValue(strtoupper(chr($i)) . ($key + 2), $item[$keys[$i - 65]]);

                $spreadsheet->getActiveSheet()->getColumnDimension(strtoupper(chr($i)))->setWidth(20); //固定列宽

            }

        }

        header('Content-Type: application/vnd.ms-excel');

        header('Content-Disposition: attachment;filename="' . $name . '.xlsx"');

        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);

        $writer->save('php://output');//删除清空：

        $spreadsheet->disconnectWorksheets();

        unset($spreadsheet);
        exit;

    }


    public function add()
    {
        return $this->fetch();
    }

    public function addPost()
    {
        $data               = $this->request->param();
        $data['createtime'] = time();
        $data['updatetime'] = time();
        $result             = Db::name("car_license")->insert($data);


        if ($result) {
            $this->success("添加成功！", url("license/index"));
        } else {
            $this->error(Db::name("car_license")->getError());
        }
    }


    public function edit()
    {
        $id     = $this->request->param('id');
        $result = Db::name("member")->where("id", $id)->find();


        $this->assign('item', $result);
        return $this->fetch();
    }

    public function editPost()
    {
        $data               = $this->request->param();
        $data['updatetime'] = time();
        $result             = Db::name("member")->update($data);


        if ($result) {
            $this->success("保存成功！", url("member/index"));
        } else {
            $this->error("保存失败！");
        }
    }


    public function delete()
    {
        $id     = $this->request->param('id', 0, 'intval');
        $result = Db::name("member")->where("id", $id)->delete();


        //删除留言信息
        Db::name('leave')->where('user_id', '=', $id)->delete();


        if ($result) {
            $this->success("保存成功！", url("member/index"));
        } else {
            $this->error("保存失败！");
        }
    }


    /**
     * 提现申请记录
     */

    public function apply_list()
    {

        $param = $this->request->param();

        $where = array();
        if ($param['keyword']) {
            $where[] = ['s.name|s.mobile', 'like', "%" . trim($param['keyword']) . "%"];
        }
        $list = Db::name("member_apply")->alias("m")->join("cmf_member s", "m.user_id=s.id")->field("m.*,s.username name")->where($where)->paginate(10);
        $list->appends($param);
        $this->assign('list', $list);
        $this->assign('params', $param);
        $this->assign('page', $list->render());
        return $this->fetch();
    }


    /**
     * 删除提现记录
     */

    public function delete_apply()
    {

        $id = $this->request->param('id', 0, 'intval');

        $result = Db::name("member_apply")->where("id", $id)->delete();
        if ($result) {
            $this->success("删除成功！", url("member/apply_list"));
        } else {
            $this->error("删除失败！");
        }
    }


    /**
     * 更新提现状态太
     */

    public function update_apply()
    {

        $id = $this->request->param('id', 0, 'intval');

        $result = Db::name("member_apply")->where("id", $id)->update(array("status" => 1, "updatetime" => time()));
        if ($result) {
            $this->success("处理成功！", url("member/apply_list"));
        } else {
            $this->error("处理失败！");
        }
    }

    /**
     * 积分明细
     */
    public function jifen_list()
    {
        $id     = $this->request->param('id');
        $person = Db::name("member")->where("id", $id)->find();
        $this->assign('member', $person);
        $list = Db::name("member_jifen")->where("user_id", $id)->order("id desc")->select();
        $this->assign('list', $list);
        return $this->fetch();
    }

    /**
     * 积分操作
     */
    public function deal_jifen()
    {
        $data   = $this->request->param();
        $id     = $this->request->param('id');
        $person = Db::name("member")->where("id", $id)->find();
        $this->assign('member', $person);
        if ($this->request->isPost()) {
            if (empty($data['jifen'])) {
                $this->error("积分不能为空");
            }
//            if (empty($data['content'])) {
//                $this->error("内容不能为空");
//            }

            $jifen               = array("user_id" => $data['user_id']);
            $jifen['createtime'] = time();
            $jifen['updatetime'] = time();

            $jifen['jtype']   = $data['jtype'];
            $jifen['content'] = $data['content'];
            if ($data['operate'] == 1) {
                $jifen['jifen'] = $data['jifen'];
            }
            if ($data['operate'] == 2) {
                $jifen['jifen'] = -$data['jifen'];
            }
            $result = Db::name("member_jifen")->insert($jifen);
            if ($result) {
                if ($data['operate'] == 1) {
                    if ($data['jtype'] == 1) {
                        Db::name("member")->where("id", $data['user_id'])->inc("jifen", $data['jifen'])->update();
                    } else {
                        Db::name("member")->where("id", $data['user_id'])->inc("lock_jifen", $data['jifen'])->update();
                    }
                } else {
                    if ($data['jtype'] == 1) {
                        Db::name("member")->where("id", $data['user_id'])->dec("jifen", $data['jifen'])->update();
                    } else {
                        Db::name("member")->where("id", $data['user_id'])->dec("lock_jifen", $data['jifen'])->update();
                    }
                }
                $this->success("处理成功");
            }
        }
        return $this->fetch();
    }

    public function balance_list()
    {
        $id     = $this->request->param('id');
        $member = Db::name("member")->where("id", $id)->find();
        $this->assign('member', $member);
        $list = Db::name("member_recharge")->where("uid", $id)->where("is_pay", 1)->order("id desc")->select();
        $this->assign('list', $list);
        return $this->fetch();
    }

    public function deal_balance()
    {
        $data   = $this->request->param();
        $id     = $this->request->param('id');
        $member = Db::name("member")->where("id", $id)->find();
        $this->assign('member', $member);
        if ($this->request->isPost()) {
            $balance               = array("uid" => $data['uid']);
            $balance['createtime'] = time();
            $balance['updatetime'] = time();
            $balance['is_pay']     = 1;
            $balance['content']    = $data['content'];
            $balance['remark']     = "后台充值";
            if ($data['operate'] == 1) {
                $balance['balance'] = $data['balance'];
            }
            if ($data['operate'] == 2) {
                $balance['balance'] = -$data['balance'];
            }
            $result = Db::name("member_recharge")->strict(false)->insert($balance);
            if ($result) {
                $memberModel = new MemberModel();
                if ($data['operate'] == 1) {
                    $memberModel->inc_balance($data['uid'], $data['balance'], $balance['content'], 0, 0);
                } else {
                    $memberModel->dec_balance($data['uid'], $data['balance'], $balance['content'], 0, 0);
                }
                $this->success("处理成功");
            }
        }
        return $this->fetch();
    }

    /**************************************************   更改状态   ************************************************************/
    public function update_status()
    {
        $data = $this->request->param();

        $data['updatetime'] = time();
        $result             = Db::name("member")->update($data);
        if ($result) {
            $this->success("保存成功！", url("member/index"));
        } else {
            $this->error("保存失败！");
        }
    }
}