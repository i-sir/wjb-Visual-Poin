<?php

namespace app\admin\controller;


use api\common\model\MemberModel;
use cmf\controller\AdminBaseController;
use think\db\Query;
use think\facade\Db;


class WithdrawalController extends AdminBaseController
{
    /**
     * 公共
     */
    protected function initialize()
    {
        $this->whereDelete = [['deletetime', '=', 0]];
    }


    /**
     * 提现记录查询
     */
    public function find_withdrawal_list()
    {
        $data = $this->request->param();

        $where[] = ['w.id', '>', 0];


        if (isset($data['keyword']) && $data['keyword']) {
            $where[] = ['m.nickname|m.mobile|w.ali_username|w.ali_account', 'like', '%' . trim($data['keyword']) . '%'];
        } else {
            $data['keyword'] = '';
        }

        if (isset($data['status']) && $data['status']) {
            $where[] = ['w.status', '=', $data['status'] - 1];
        }

        $list = Db::name("member_withdrawal")
            ->alias("w")
            ->join("member m", "w.user_id=m.id")
            ->field("w.*,m.nickname,m.avatar,m.mobile,m.username")
            ->where($where)->order("w.id desc")
            ->paginate(10)
            ->each(function ($item, $key) {
                $item['bank_name'] = '';
                $item['username']  = '';
                $item['account']   = '';
                if ($item['bank_id']) {
//                    $bank              = Db::name('member_bank')->where('id', $item['bank_id'])->find();
//                    $item['bank_name'] = $bank['bank_name'];
//                    $item['username']  = $bank['username'];
//                    $item['account']   = $bank['account'];
                }

                if ($item['createtime']) {
                    $item['createtime'] = date('Y-m-d H:i:s', $item['createtime']);
                }

                $status              = [0 => '待审核', 1 => '已审核', 2 => '已拒绝'];
                $item['status_name'] = $status[$item['status']];

                return $item;
            });


        $list->appends(['keyword' => $data['keyword']]);

        // 获取分页显示
        $page = $list->render();
        $this->assign('page', $page);
        $this->assign('list', $list);

        return $this->fetch();
    }


    /**
     * 修改状态
     */
    public function update_withdrawal()
    {

        // 启动事务
        Db::startTrans();

        $data   = $this->request->param();
        $record = Db::name('member_withdrawal')->where('id', $data['id'])->find();
        if ($record['status'] != 0) {
            $this->error("已处理不能重复处理!");
        }

        if ($data['status'] == 1 && $record['type'] == 1) {
            //触发微信支付到零钱
            try {
                //执行退款逻辑
                $config  = cmf_get_wxapp_setting();
                $config  = [];//关闭自动打款
                $wePay   = \We::WePayTransfers($config);
                $options = [
                    'partner_trade_no' => time(),
                    'openid'           => $record['openid'],
                    'check_name'       => 'NO_CHECK',
                    'amount'           => ($record['total_fee'] - $record['charges']) * 100,
                    // 'amount'      => 100,
                    'desc'             => '微信提现',
                    'spbill_create_ip' => get_client_ip(),
                ];
                $res     = $wePay->create($options);
                // file_put_contents("wd.txt",print_r($res,true),FILE_APPEND);
                if ($res['result_code'] == 'FAIL') {
                    $this->error($res['err_code_des']);
                }
            } catch (Exception $e) {
                $this->error($e->getMessage());
            }
        }

        $result = Db::name('member_withdrawal')->where('id', $data['id'])->update(['status' => $data['status'], 'updatetime' => time()]);


        if ($result) {


            if ($data['status'] == 2) {
                $MemberModel = new MemberModel();
                $MemberModel->inc_balance($record['user_id'], $record["total_fee"], '提现驳回', $data['id'], 10);
            }

            // 提交事务
            Db::commit();

            $this->success("处理成功!");
        } else {
            $this->error("处理失败!");
        }
    }


    /**
     * 删除提现记录
     */
    public function delete_withdrawal()
    {
        $data   = $this->request->param();
        $result = Db::name('member_withdrawal')->where('id', $data['id'])->delete();
        if ($result) {
            $this->success("删除成功!");
        } else {
            $this->error("删除失败!");
        }
    }


}