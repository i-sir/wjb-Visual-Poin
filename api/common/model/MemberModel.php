<?php
// +----------------------------------------------------------------------
// | 会员模型
// +----------------------------------------------------------------------
namespace api\common\model;

use think\Model;
use think\facade\Db;

class MemberModel extends Model
{
    /**
     * 模型名称
     * @var string
     */
    protected $name = 'member';

    /**
     * 新增余额
     * @param $uid 用户id
     * @param $balance 增加金额
     * @param $content 备注内容
     * @param $order_id 订单id
     * @param $order_type 订单类型 0--充值 1--商城订单 2--秒杀订单 3--拼团订单 4--商城订单退款 5--秒杀订单退款 6--拼团订单退款 7--返佣  10--提现拒绝
     * @return void
     * @throws \think\db\exception\DbException
     */
    public function inc_balance($uid, $balance, $content, $order_id = 0, $order_type = 0)
    {
        $log = array(
            "uid"        => $uid,
            "type"       => 1,
            "total_fee"  => $balance,
            "content"    => $content,
            "order_id"   => $order_id,
            "order_type" => $order_type,
            "createtime" => time()
        );
        //写入明细
        Db::name('member_account_log')->strict(false)->insert($log);
        //更新当前余额
        Db::name('member')->where('id', $uid)->inc('balance', $balance)->update();
    }


    /**
     * 减少余额
     * @param $uid 用户id
     * @param $balance 扣除金额
     * @param $content 备注内容
     * @param $order_id 订单id
     * @param $order_type 订单类型 0--充值 1--商城订单 2--秒杀订单 3--拼团订单 4--商城订单退款 5--秒杀订单退款 6--拼团订单退款 9--提现
     * @return void
     * @throws \think\db\exception\DbException
     */
    public function dec_balance($uid, $balance, $content, $order_id = 0, $order_type = 0)
    {
        $log = array(
            "uid"        => $uid,
            "type"       => 2,
            "total_fee"  => $balance,
            "content"    => $content,
            "order_id"   => $order_id,
            "order_type" => $order_type,
            "createtime" => time()
        );
        //写入明细
        Db::name('member_account_log')->strict(false)->insert($log);
        //更新当前余额
        Db::name('member')->where('id', $uid)->dec('balance', $balance)->update();
    }


}
