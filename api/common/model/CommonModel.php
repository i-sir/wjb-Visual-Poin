<?php
// +----------------------------------------------------------------------
// | ThinkCMF [ WE CAN DO IT MORE SIMPLE ]
// +----------------------------------------------------------------------
// | Copyright (c) 2013-present http://www.thinkcmf.com All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: 老猫 <thinkcmf@126.com>
// +----------------------------------------------------------------------
namespace api\common\model;

use api\portal\model\UserModel;
use api\user\model\UserBalanceLogModel;
use api\wxapp\model\AdminBalanceLogModel;
use api\wxapp\model\AreaModel;
use api\wxapp\model\BalanceOrderModel;
use api\wxapp\model\CouponModel;
use api\wxapp\model\OrderCodeModel;
use api\wxapp\model\OrderModel;
use api\wxapp\model\RestaurantModel;
use api\wxapp\model\RestCouponOrderModel;
use api\wxapp\model\RestPackOrderModel;
use api\wxapp\model\SceneModel;
use api\wxapp\model\ShopUserTokenModel;
use api\wxapp\model\SpecGoodsOrderModel;
use api\wxapp\model\UserPointLogModel;
use app\admin\model\AuthAccessModel;
use app\admin\model\RoleUserModel;
use app\user\model\ThirdPartyUserModel;
use cmf\model\UserTokenModel;
use think\Model;
use think\facade\Cache;
use PHPMailer\PHPMailer\PHPMailer;

class CommonModel extends Model
{
    /**
     * 模型名称
     * @var string
     */
    protected $name = '';

    /*
  * 根据token获取用户user_info
  */
    static public function getUserInfoByToken($token)
    {
        $Model = new UserTokenModel();

        /*if(empty($token)){
            $token = $Model->where(['user_id'=>1])->value('token');
        }*/

        $map['a.token'] = $token;
        $user           = $Model->alias('a')->field('b.user_type,b.id,a.expire_time')
            ->join('user b', 'a.user_id=b.id')
            ->where($map)->select()->toArray();
        if ($user) {
            return $user[0];
        } else {
            return [];
        }
    }

    /*
    * 根据token获取用户shop_user_info
    */
    static public function getShopUserInfoByToken($token)
    {
        $Model = new ShopUserTokenModel();
        /*if(empty($token)){
            $token = $Model->where(['user_id'=>10])->value('token');
        }*/
        $map            = [];
        $map['a.token'] = $token;
        $user           = $Model->alias('a')->field('b.type,b.id,a.expire_time')
            ->join('yq_shop_user b', 'a.user_id=b.id')
            ->where($map)->select()->toArray();
        if ($user) {
            return $user[0];
        } else {
            return [];
        }
    }

    /*
      * 根据openid获取用户user_info
    */
    static public function getUserInfoByOpenid($openid, $field = 'b.*,a.openid')
    {

        /* if(empty($openid)){
             $openid = '123';
         }*/

        $Model           = new ThirdPartyUserModel();
        $map['a.openid'] = $openid;
        $user            = $Model->alias('a')->field($field)
            ->join('user b', 'a.user_id=b.id')
            ->where($map)->select()->toArray();
        if ($user) {
            return $user[0];
        } else {
            return [];
        }
    }

    /*
     * 获取用户角色
     */
    static public function getUserRoleByUserId($user_id)
    {
        $Model          = new RoleUserModel();
        $map['user_id'] = $user_id;
        $role           = $Model->where($map)->column('role_id');
        return $role;
    }


    /*
     * 获取用户的的菜单
     */
    static public function getUserMenuByUserId($user_id)
    {
        $role_id_arr = CommonModel::getUserRoleByUserId($user_id);
        $AuthAccess  = new AuthAccessModel();
        $map         = [];
        $map[]       = ['role_id', 'in', $role_id_arr];
        $menu_id_arr = $AuthAccess->where($map)->column('menu_id');
        return $menu_id_arr;
    }


    /*
    * 获取字符串的图片
    */

    static public function getStringImageUrl($image_url)
    {
        if (!empty($image_url)) {
            if (is_array($image_url)) {
                $result = implode(',', $image_url);
            } else {
                $that_image_url   = $image_url;
                $decode_image_url = json_decode($image_url, true);
                if (empty($decode_image_url)) {
                    $result = $that_image_url;
                } else {
                    if (is_array($decode_image_url)) {
                        $result = implode(',', $decode_image_url);
                    } else {
                        $result = $decode_image_url;
                    }
                }
            }
        } else {
            $result = '';
        }

        return $result;
    }


    /*
    * 获取数组形式的的全路径图片
    */

    static public function getArrImageFullUrl($image_url)
    {
        $show_image_url = [];
        if (!empty($image_url)) {

            $image_url_arr = explode(',', $image_url);
            foreach ($image_url_arr as $key => $value) {
                $show_image_url[] = cmf_get_image_url($value);
            }
        }

        return $show_image_url;
    }

    /*
       * 获取一个的的全路径图片
    */

    static public function getOneImageFullUrl($image_url)
    {
        $show_image_url = '';
        if (!empty($image_url)) {
            $image_url_arr = explode(',', $image_url);
            $image_arr     = [];
            foreach ($image_url_arr as $key => $value) {
                $image_arr[] = cmf_get_image_url($value);
            }
            $show_image_url = $image_arr[0];
        }
        return $show_image_url;
    }

    /*
    * 获取编辑时的全路径和半路径
    * $num 1取一维
    */
    static function getEditImageUrl($image_path, $num = 0)
    {
        $image_url_arr = [];
        if (!empty($image_path)) {
            if ($num == 1) {
                $image_url_arr['show_image'] = cmf_get_image_url($image_path);
                $image_url_arr['image']      = $image_path;
            } else {
                $image_url = explode(',', $image_path);

                foreach ($image_url as $key => $value) {
                    $image_url_arr[$key]['show_image'] = cmf_get_image_url($value);
                    $image_url_arr[$key]['image']      = $value;
                }
            }
        }
        return $image_url_arr;
    }

    /*
     * 获取item的订单model
     */
    static function getItemModel($order_num, $user_id = 0)
    {
        $OrderModel = new OrderModel();
        if (empty($user_id)) {
            $order_all_info = $OrderModel->where(['order_num' => $order_num])->find();
        } else {
            $order_all_info = $OrderModel->where(['order_num' => $order_num, 'user_id' => $user_id])->find();
        }

        if (empty($order_all_info)) {
            return false;
        }
        $type = $order_all_info['type'];
        if ($type == 1) {
            $Model = new BalanceOrderModel();
        } elseif ($type == 2) {
            //美食套餐
            $Model = new RestPackOrderModel();
        } elseif ($type == 3) {
            //美食抵扣券
            $Model = new RestCouponOrderModel();
        } elseif ($type == 10) {
            //9块9
            $Model = new SpecGoodsOrderModel();
        } else {
            $Model = '';
        }
        $order_info           = $Model->where(['order_num' => $order_num])->find();
        $return['model']      = $Model;
        $return['order_info'] = $order_info;
        $return['type']       = $type;
        return $return;
    }

    /*
    * 获取下订单时的各个支付金额
    */
    static function getOrderItemPrice($user_id, $one_price, $count, $coupon_id = 0, $is_balance = 0)
    {

        $item_price['all_price'] = $one_price * $count;
        //计算优惠券
        if (!empty($coupon_id)) {
            $item_price['coupon_id'] = $coupon_id;
            //计算优惠券金额
            $CouponModel              = new CouponModel();
            $coupon_info              = $CouponModel->where(['id' => $coupon_id])->find();
            $coupon_price             = $coupon_info['amount'];
            $item_price['coupon_pay'] = $coupon_price;
        } else {
            $item_price['coupon_id']  = 0;
            $item_price['coupon_pay'] = 0;
        }

        $cur_price = $item_price['all_price'] - $item_price['coupon_pay'];

        if (empty($is_balance)) {
            $item_price['price']       = $cur_price;
            $item_price['balance_pay'] = 0;
        } else {

            $UserModel = new UserModel();

            $balance = $UserModel->where(['id' => $user_id])->value('balance');

            if ($balance >= $cur_price) {
                $balance_pay = $cur_price;
                $price       = 0;
            } else {
                $balance_pay = $balance;
                $price       = $cur_price - $balance;

            }

            $item_price['price']       = $price;
            $item_price['balance_pay'] = $balance_pay;
            if (checkZero($price)) {
                $item_price['status'] = 2;
            } else {
                $item_price['status'] = 1;
            }
        }

        return $item_price;
    }

    /*
    * 添加总订单
    * type 1充值 2美食套餐 3美食抵扣券 4景点，5购物  6酒店，7出行，8生活，9娱乐 10 9块9
    */
    static function addAllOrder($order_num, $type, $user_id)
    {
        $OrderModel        = new OrderModel();
        $data              = [];
        $data['order_num'] = $order_num;
        $data['type']      = $type;
        $data['user_id']   = $user_id;
        $data['status']    = 1;
        $OrderModel->save($data);
        return true;
    }

    /*
  * 设置总订单转态
  *
  */
    static function setAllOrderStatus($order_num, $status)
    {
        $OrderModel = new OrderModel();
        $OrderModel->where(['order_num' => $order_num])->save(['status' => $status]);
    }

    /*
     * 设置各个订单状态
     */
    static function setOrderStatus($order_num, $status, $field_time = '', $param = [])
    {
        $OrderModel     = new OrderModel();
        $item_return    = self::getItemModel($order_num);
        $ItemModel      = $item_return['model'];
        $OrderCodeModel = new OrderCodeModel();
        $OrderModel->where(['order_num' => $order_num])->save(['status' => $status]);//总订单
        if ($status == 12) {
            $cancel_reason = $param['cancel_reason'];
            $ItemModel->where(['order_num' => $order_num])->save(['status' => $status, $field_time => time(), 'cancel_reason' => $cancel_reason]);//item订单
        } else {
            $ItemModel->where(['order_num' => $order_num])->save(['status' => $status, $field_time => time()]);//item订单
        }

        $OrderCodeModel->where(['order_num' => $order_num])->save(['status' => $status]);//券码

    }

    /*
     * 生成唯一订单号
     */
    static function createOrderNumber()
    {
        $str = date('Ymd') . substr(implode(NULL, array_map('ord', str_split(substr(uniqid(), 7, 13), 1))), 0, 8);
        return $str;
    }


    /*
     * 生成券码
     */
    static function createOrderCode()
    {
        $str = mt_rand(100000, 999999) . mt_rand(100000, 999999);
        return $str;
    }


    static function createQrcode($order_num, $code, $only = 0)
    {
        require_once '../vendor/phpqrcode/phpqrcode.php';
        $dir = './upload/qrcode/' . date('Ymd');

        if (!file_exists($dir)) {
            mkdir($dir);
        }
        if ($only == 1) {
            $content = $code;//内容
        } else {
            $content = 'order_num=' . $order_num . '&code=' . $code;//内容
        }

        $outfile = $dir . '/' . $code . '.png';
        $QRcode  = new \QRcode();

        //生成png图片
        $QRcode->png($content, $outfile, 'L', 10, 1, false, 0xFFFFFF, 0x000000);

        $qrpath = 'qrcode/' . date('Ymd') . '/' . $code . '.png';
        return $qrpath;
    }

    static function createCouponCode($order_num, $code)
    {
        require_once '../vendor/phpqrcode/phpqrcode.php';
        $dir = './upload/qrcode/' . date('Ymd');

        if (!file_exists($dir)) {
            mkdir($dir);
        }
        $content = 'order_num=' . $order_num . '&code=' . $code;//内容

        $outfile = $dir . '/' . $code . '.png';
        $QRcode  = new \QRcode();

        //生成png图片
        $QRcode->png($content, $outfile, 'L', 10, 1, false, 0xFFFFFF, 0x000000);

        $qrpath = 'qrcode/' . date('Ymd') . '/' . $code . '.png';
        return $qrpath;
    }

    /*
    * 生成随机字符串
    */
    static function randomKeys($length)
    {
        $pattern = '1234567890abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLOMNOPQRSTUVWXYZ';
        $key     = '';
        for ($i = 0; $i < $length; $i++) {
            $key .= $pattern{mt_rand(0, 35)};    //生成php随机数
        }
        return $key;
    }

    static function sendEmail($emailAddress, $title, $message)
    {
        $mail = new PHPMailer();

        //3.设置属性，告诉我们的服务器，谁跟谁发送邮件
        $mail->IsSMTP();            //告诉服务器使用smtp协议发送
        $mail->SMTPAuth   = true;        //开启SMTP授权
        $mail->SMTPSecure = 'ssl';
        $mail->Port       = 465;
        $mail->Host       = config('wxapp.email.host');
        $mail->From       = config('wxapp.email.form');    //发送者的邮件地址
        $mail->FromName   = config('wxapp.email.formName');        //发送邮件的用户昵称
        $mail->Username   = config('wxapp.email.user');    //登录到邮箱的用户名
        $mail->Password   = config('wxapp.email.password');        //第三方登录的授权码，在邮箱里面设置
        //编辑发送的邮件内容
        $mail->IsHTML(true);            //发送的内容使用html编写
        $mail->CharSet = 'utf-8';        //设置发送内容的编码
        $mail->Subject = $title;//设置邮件的标题
        $mail->MsgHTML($message);    //发送的邮件内容主体
        $mail->AddAddress($emailAddress);    //收人的邮件地址
        //调用send方法，执行发送
        $result = $mail->Send();
        if ($result) {
            //写入数据库
            return true;
        } else {
            return $mail->ErrorInfo;
        }
    }

    static function get_vcode($userid = '')
    {
        $Model   = new UserModel();
        $map[]   = ['id', '=', $userid];
        $rmdcode = $Model->where($map)->find();
        if ($rmdcode["vcode"] != '') {
            return $rmdcode["vcode"];
        } else {
            $vcode   = self::get_ma();
            $where[] = ['vcode', '=', $vcode];
            $result  = $Model->where($where)->find();
            while ($result) {
                $vcode   = self::get_ma();
                $where   = array();
                $where[] = ['vcode', '=', $vcode];
                $result  = $Model->where($where)->find();
            }
            return $vcode;
        }
    }

    static function get_ma()
    {
        $a = chr(rand(97, 122)) . chr(rand(97, 122)) . rand(1000, 9999);
        return $a;
    }


    static function setShareImage($id, $shareUrl, $file_path)
    {
        $assess_token = self::getAssessToken();

        $imgUrl = "https://api.weixin.qq.com/wxa/getwxacodeunlimit?access_token=" . $assess_token;
        $res    = [
            'scene' => $id,
            'page'  => $shareUrl,
        ];
        $res    = json_encode($res);
        $qrcode = curl_post($imgUrl, $res);
        file_put_contents($file_path, $qrcode);

        return true;
    }

    static function getAssessToken()
    {

        $assess_token = Cache::get('access_token');

        if (empty($assess_token)) {
            //获取accessToken
            $appid  = config('wxapp.appid');
            $secret = config('wxapp.secret');

            $url = 'https://api.weixin.qq.com/cgi-bin/token?grant_type=client_credential&appid=' . $appid . '&secret=' . $secret;

            $arr = curl_get($url);

            $data = json_decode($arr, true);

            if (isset($data['access_token'])) {
                Cache::set('access_token', $data['access_token'], 3600);

                return $data['access_token'];
            } else {
                return false;
            }
        } else {
            return $assess_token;
        }
    }

    /*
     * 获取缩略图路径
     */
    static function getThumbImagePath($filepath)
    {
        $path_arr       = explode(',', $filepath);
        $image_name_arr = explode('.', end($path_arr));

        if (count($image_name_arr) >= 2) {
            $thumb_image_name = $image_name_arr[0] . '_thumb.' . $image_name_arr[1];
            //$thumb_path = $path_arr[0].'/'.$path_arr[1].'/'.$thumb_image_name;
            array_pop($path_arr);
            array_push($path_arr, $thumb_image_name);
            $thumb_path = implode('/', $path_arr);
            return $thumb_path;
        } else {
            return $filepath;
        }
    }


    /*
   * 用户余额记录
   * $type  1用户充值 2订单抵扣 3订单取消  6提现 7提现不通过
   *
   */
    static function add_user_balance($user_id, $type, $change, $param = [])
    {
        $UserBalanceModel = new UserBalanceLogModel();
        $UserModel        = new UserModel();
        $UserModel->where(['id' => $user_id])->inc('balance', $change)->update();
        //余额
        $new_balance = $UserModel->where(['id' => $user_id])->value('balance');
        //low
        $param                 = json_encode($param);
        $data_i['user_id']     = $user_id;
        $data_i['change']      = $change;
        $data_i['type']        = $type;
        $data_i['balance']     = $new_balance;
        $data_i['create_time'] = time();
        $data_i['param']       = $param;
        $UserBalanceModel->insert($data_i);
    }

    /*
        * 用户余额记录
        * $type  1积分增加订单 2订单取消 2积分消费
        *
    */
    static function add_user_point($user_id, $type, $change, $param = [])
    {
        $UserPointLogModel = new UserPointLogModel();
        $UserModel         = new UserModel();
        $UserModel->where(['id' => $user_id])->inc('point', $change)->update();
        //积分
        $new_point = $UserModel->where(['id' => $user_id])->value('point');
        //low
        $param                 = json_encode($param);
        $data_i['user_id']     = $user_id;
        $data_i['change']      = $change;
        $data_i['type']        = $type;
        $data_i['point']       = $new_point;
        $data_i['create_time'] = time();
        $data_i['param']       = $param;
        $UserPointLogModel->insert($data_i);
    }

    /*
      * 用户余额记录
      * $type  1订单收益  6提现 7提现不通过
      * $admin_type  2美食 3景区
      *
     */
    static function add_admin_balance($item_id, $type, $change, $param = [], $admin_type)
    {
        $AdminBalanceModel = new AdminBalanceLogModel();

        if ($admin_type == 2) {
            $ItemModel = new RestaurantModel();
        } elseif ($admin_type == 3) {
            $ItemModel = new SceneModel();
        }

        $ItemModel->where(['id' => $item_id])->inc('balance', $change)->update();
        //余额
        $new_balance = $ItemModel->where(['id' => $item_id])->value('balance');
        //low
        $data_i = [];
        if (isset($param['order_num'])) {
            $data_i['order_num'] = $param['order_num'];
        }

        $param                 = json_encode($param);
        $data_i['admin_type']  = $admin_type;
        $data_i['item_id']     = $item_id;
        $data_i['change']      = $change;
        $data_i['type']        = $type;
        $data_i['balance']     = $new_balance;
        $data_i['create_time'] = time();
        $data_i['param']       = $param;
        $AdminBalanceModel->insert($data_i);
    }


    static function getAreaName($code)
    {
        $Model = new AreaModel();
        $name  = $Model->where(['code' => $code])->value('name');
        return $name;
    }


}
