<?php

namespace app\admin\controller;


use app\admin\model\order\OrderModel;
use app\admin\model\order\ShipperModel;
use cmf\controller\AdminBaseController;
use think\db\Query;
use think\facade\Db;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use api\common\model\MemberModel;

/**
 * 订单管理
 */
class OrderController extends AdminBaseController
{
    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDeleteTime = [['deletetime', '=', 0]];
    }


    /***********************************************************     订单管理       ***************************************************************/
    /**
     * 订单管理 列表
     */
    public function find_order_list()
    {
        /**搜索条件**/
        $params  = $this->request->param();
        $search  = $this->request->param('search');
        $where[] = ['id', '>', 0];

        if ($this->request->isGet()) {
            if (isset($params['status']) && $params['status'] != '' && $params['status']) {
                $where[] = ['status', '=', $params['status']];
            }
        }


        $data = OrderModel::where($where)
            ->where(function (Query $query) use ($search) {
                if ($search) {
                    $query->where('order_sn|consignee|consignee_mobile', 'like', "%$search%");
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
     * 订单管理 详情
     */
    public function find_order()
    {
        $id   = $this->request->param('id');
        $data = OrderModel::where('id', '=', $id)
            ->order("id DESC")
            ->find();

        // 状态:1=>'已下单',2=>'待支付',3=>'已支付',5=>'已取消',6=>'已退款',7=>'已完成/用户已收货',8=>'代发货',9=>'待收货'
        $statusArray         = [1 => '已下单', 2 => '待支付', 3 => '已支付', 5 => '已取消', 6 => '已退款', 7 => '已完成', 8 => '代发货', 9 => '待收货'];
        $data['status_text'] = $statusArray[$data['status']];


        $payTypeArray          = ['WECHAT' => '微信支付', 'JIFEN' => '积分支付', 'BALANCE' => '余额支付'];
        $data['pay_type_text'] = $payTypeArray[$data['pay_type']];


        if ($data['pay_time']) {
            $data['pay_time'] = date('Y-m-d H:i:s', $data['pay_time']);
        }


        $this->assign("data", $data);
        $this->assign("images", []);

        return $this->fetch();
    }

    /**
     * 订单发货
     * @return void
     */
    public function find_order_deliver()
    {
        $params       = $this->request->param();
        $order        = Db::name('after_order')->where('id', '=', $params['order_id'])->find();
        $shipper_list = ShipperModel::where('delete_time', '=', 0)->order("id DESC")->select();


        $this->assign("data", $order);
        $this->assign("shipper_list", $shipper_list);
        return $this->fetch();
    }

    /**
     * 订单发货 提交
     * @return void
     */
    public function findOrderDeliverPost()
    {
        $params = $this->request->param();
        $order  = Db::name('after_order')->where('id', '=', $params['order_id'])->find();

//        if ($order['express_code'] || $order['express_type'] || $order['express_number']) {
//            $this->error('已发货');
//        }
        $express                = ShipperModel::where('id', '=', $params['express_id'])->find();
        $params['express_type'] = $express['name'];
        $params['express_code'] = $express['code'];
        $params['status']       = 9;//已发货状态
        $update                 = Db::name('after_order')->where('id', '=', $params['order_id'])->strict(false)->update($params);

        $url = 'find_order_deliver?order_id=' . $params['order_id'];
        if ($update) {
            $this->success('提交成功');
        } else {
            $this->error('失败请重试');
        }
    }

    /***********************************************************     物流公司管理       ***************************************************************/
    /**
     * 物流公司 列表
     */
    public function find_shipper_list()
    {
        /**搜索条件**/
        $search = $this->request->param('search');
        $data   = ShipperModel::where('delete_time', '=', 0)
            ->where(function (Query $query) use ($search) {
                if ($search) {
                    $query->where('name|code|kcode', 'like', "%$search%");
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
     * 添加
     */
    public function add_shipper()
    {
        return $this->fetch();
    }


    /**
     * 添加提交
     */
    public function shipperAddPost()
    {
        if ($this->request->isPost()) {
            $params                = $this->request->param();
            $params['create_time'] = time();
            $result                = ShipperModel::adds($params);
            if ($result) {
                $this->success('操作成功', 'find_shipper_list');
            } else {
                $this->error('操作失败');
            }
        }
    }

    /**
     * 编辑
     */
    public function edit_shipper()
    {
        $params = $this->request->param();
        $result = ShipperModel::find($params['id']);
        $this->assign("data", $result);
        $this->assign("id", $params['id']);

        return $this->fetch();
    }


    /**
     * 编辑提交
     */
    public function shipperEditPost()
    {
        if ($this->request->isPost()) {
            $params                = $this->request->param();
            $params['update_time'] = time();
            $result                = ShipperModel::edit($params);
            if ($result) {
                $this->success('操作成功', 'find_shipper_list');
            } else {
                $this->error('操作失败');
            }
        }
    }


    /**
     * 删除
     */
    public function delete_shipper()
    {
        $id     = $this->request->param('id');
        $result = ShipperModel::where('id', '=', $id)->useSoftDelete('delete_time', time())->delete();
        if ($result) {
            $this->success('操作成功', 'find_shipper_list');
        } else {
            $this->error('操作失败');
        }
    }


}