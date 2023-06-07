<?php

namespace api\wxapp\model\order;

use think\facade\Db;
use think\Model;

class orderModel extends Model
{
    protected $name = 'after_order';

    protected $append = [

    ];


    /*******************************************************   用户模块   ************************************************************/

    /**
     * 用户下单
     * @param $params
     * @return void
     */
    public static function addUserOrder($params)
    {
        Db::startTrans();
        extract($params);


        $order['order_sn']         = cmf_get_order_sn();//支付的时候生成订单
        $order['consignee']        = $consignee;
        $order['consignee_mobile'] = $consignee_mobile;
        $order['openid']           = $openid;
        $order['user_id']          = $user_id;
        $order['order_price']      = $price;
        $order['total_price']      = $price;
        $order['real_price']       = $price;
        $order['province']         = $province;
        $order['city']             = $city;
        $order['province_code']    = $province_code;
        $order['city_code']        = $city_code;
        $order['county_code']      = $county_code;
        $order['address']          = $address;
        $order['longitude']        = $longitude;
        $order['latitude']         = $latitude;
        $order['create_time']      = time();
        $order['goods_id']         = $goods_id;
        $order['total']            = $total;

        $result = (new self())->strict(false)->insert($order, true);
        if ($result) {
            $result = (new self())->where('id', '=', $result)->find();
            Db::commit();
            return $result;
        } else {
            return false;
        }
    }


    /**
     * 获取用户订单列表
     * @param $params
     * @return void
     */
    public static function findUserOrderList($params)
    {
        extract($params);
        $where['user_id'] = $user_id;
        if (isset($status) && !empty($status)) {
            $where['status'] = $status;
        }

        $result = (new self())->where($where)->order('create_time desc')->paginate(10)->each(function ($item, $key) {
            if ($item['status']) {
                $statusArray         = [1 => '已下单', 2 => '待支付', 3 => '已支付', 5 => '已取消', 6 => '已退款', 7 => '已完成', 8 => '代发货', 9 => '待收货'];
                $item['status_text'] = $statusArray[$item['status']];
                return $item;
            }
        });

        return $result;
    }


    /**
     * 获取用户订单 详情
     * @param $params
     * @return void
     */
    public static function findUserOrder($params)
    {
        extract($params);

        $where['id'] = $id;
        $result      = (new self())->where($where)->find();

        return $result;
    }


    /**
     * 用户 确认收货
     * @param $params
     * @return void
     * 状态:1=>'已下单',2=>'待支付',3=>'已支付',5=>'已取消',6=>'已退款',7=>'已完成/用户已收货',8=>'代发货',9=>'待收货'
     */
    public static function editUserOrderAccomplish($params)
    {
        extract($params);

        $where['id'] = $order_id;
        $order       = (new self())->where($where)->find();

        if ($order['is_pay'] == 0) {
            return '请先支付';
        }

        $order->status          = 7; //已完成
        $order->accomplish_time = time();
        $result                 = $order->save();

        if ($result) {
            return $result;
        } else {
            return false;
        }


    }

    /**
     * 用户 取消订单
     * @param $params
     * @return void
     * 状态:1=>'已下单',2=>'待支付',3=>'已支付',5=>'已取消',6=>'已退款',7=>'已完成/用户已收货',8=>'代发货',9=>'待收货'
     */
    public static function editUserOrderCancel($params)
    {
        extract($params);

        $where['id'] = $order_id;
        $order       = (new self())->where($where)->find();

        if ($order['cancel_time'] || $order['is_cancel']) {
            return '订单已取消';
        }

        if ($order['rider_id']) {
            return '骑手已接单';
        }


        $order->status      = 5; //已完成
        $order->cancel_time = time();
        $order->is_cancel   = 1;
        $result             = $order->save();

        if ($result) {
            return $result;
        } else {
            return false;
        }


    }


}