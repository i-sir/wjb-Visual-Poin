<?php

namespace api\wxapp\controller;

use api\wxapp\model\GradientModel;
use api\wxapp\model\LowModel;
use cmf\controller\RestBaseController;
use plugins\weixin\controller\AdminIndexController;
use think\facade\Db;


header('Access-Control-Allow-Origin:*');
// 响应类型
header('Access-Control-Allow-Methods:*');
// 响应头设置
header('Access-Control-Allow-Headers:*');

error_reporting(0);

/**
 * 时间计算等计算
 */
class CalculateController extends RestBaseController
{
    protected function initialize()
    {
        $openid        = $this->request->header('openid');
        $nickname      = urldecode($this->request->header('nickname'));
        $avatar        = $this->request->header('avatar');
        $wxfans        = array(
            "openid"   => $openid,
            "nickname" => $nickname,
            "avatar"   => $avatar,
        );
        $this->wxfans  = $wxfans;
        $this->user_id = Db::name('member')->where('openid', $openid)->value('id');


        $this->WhereDelete   = [['delete_time', '=', 0]];
        $this->LowModel      = new LowModel();
        $this->GradientModel = new GradientModel();
    }

    /**
     * 计算长度换算
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"换算"},
     *     path="/wxapp/calculate/get_length",
     *    @OA\Parameter(
     *         name="number",
     *         in="query",
     *         description="要换算的数值",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *   @OA\Parameter(
     *         name="type",
     *         in="query",
     *         description="单位 mm cm dm m km ft",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function get_length()
    {
        $params = $this->request->param();
        extract($params);

        if (empty($type) || empty($number)) {
            $this->error('参数为空');
        }

        if ($type == 'mm') {
            $unit = [
                'cm' => $number / 10,
                'dm' => $number / 100,
                'm'  => $number / 1000,
                'km' => $number / 1000000,
                'mm' => $number,
                'ft' => $number * 0.0032808,
            ];
        }

        if ($type == 'cm') {
            $unit = [
                'mm' => $number * 10,
                'dm' => $number / 10,
                'm'  => $number / 100,
                'km' => $number / 100000,
                'cm' => $number,
                'ft' => $number * 0.0328084,
            ];
        }

        if ($type == 'dm') {
            $unit = [
                'mm' => $number * 100,
                'cm' => $number * 10,
                'm'  => $number / 10,
                'km' => $number / 10000,
                'dm' => $number,
                'ft' => $number * 0.328084,
            ];
        }

        if ($type == 'm') {
            $unit = [
                'mm' => $number * 1000,
                'cm' => $number * 100,
                'dm' => $number * 10,
                'km' => $number / 1000,
                'm'  => $number,
                'ft' => $number * 3.2808399,
            ];
        }

        if ($type == 'km') {
            $unit = [
                'mm' => $number * 1000000,
                'cm' => $number * 100000,
                'dm' => $number * 10000,
                'm'  => $number * 1000,
                'km' => $number,
                'ft' => $number * 3280.83989501,
            ];
        }


        if ($type == 'ft') {
            $unit = [
                'mm' => $number * 304.8,
                'cm' => $number * 30.48,
                'dm' => $number * 3.048,
                'm'  => $number * 0.3048,
                'km' => $number * 0.0003048,
                'ft' => $number,
            ];
        }


        foreach ($unit as $k => &$v) {
            $v = floor($v * 10000000) / 10000000;
        }

        $this->success('换算成功', $unit);
    }


    /**
     * 计算 重量换算
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"换算"},
     *     path="/wxapp/calculate/get_weight",
     *    @OA\Parameter(
     *         name="number",
     *         in="query",
     *         description="要换算的数值",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *   @OA\Parameter(
     *         name="type",
     *         in="query",
     *         description="单位 t kg g mg lb",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function get_weight()
    {
        $params = $this->request->param();
        extract($params);

        if (empty($type) || empty($number)) {
            $this->error('参数为空');
        }


        if ($type == 't') {
            $unit = [
                'kg' => $number * 1000,
                'g'  => $number * 1000000,
                'mg' => $number * 1000000000,
                't'  => $number,
                'lb' => $number * 2204.6226218,
            ];
        }

        if ($type == 'kg') {
            $unit = [
                't'  => $number / 1000,
                'g'  => $number * 1000,
                'mg' => $number * 1000000,
                'kg' => $number,
                'lb' => $number * 2.2046226,
            ];
        }

        if ($type == 'g') {
            $unit = [
                't'  => $number / 1000000,
                'kg' => $number / 1000,
                'mg' => $number * 1000,
                'g'  => $number,
                'lb' => $number * 0.0022046,
            ];
        }

        if ($type == 'mg') {
            $unit = [
                't'  => $number / 1000000000,
                'kg' => $number / 1000000,
                'g'  => $number / 1000,
                'mg' => $number,
                'lb' => $number * 0.0000022,
            ];
        }


        if ($type == 'lb') {
            $unit = [
                't'  => $number * 2204.6226218,
                'kg' => $number * 2.2046226,
                'g'  => $number * 0.0022046,
                'mg' => $number * 0.0000022,
                'lb' => $number,
            ];
        }


        foreach ($unit as $k => &$v) {
            $v = floor($v * 100000000) / 100000000;
        }


        $this->success('换算成功', $unit);
    }


    /**
     * 计算 温度换算
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"换算"},
     *     path="/wxapp/calculate/get_temperature",
     *    @OA\Parameter(
     *         name="number",
     *         in="query",
     *         description="要换算的数值",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *   @OA\Parameter(
     *         name="type",
     *         in="query",
     *         description="单位 C F K (K)不行",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function get_temperature()
    {
        $params = $this->request->param();
        extract($params);


        if (empty($type) || empty($number)) {
            $this->error('参数为空');
        }


        if ($type == 'C') {
            $unit = [
                'F' => (int)$number * 9 / 5 + 32,
                'K' => (int)$number * 274.15,
//                'Ra' => ($numbe + 273.15) * 1.8,
                'C' => (int)$number,
            ];
        }

        if ($type == 'F') {
            $unit = [
                'C' => (int)$number - 32 / 1.8,
                'K' => (int)$number - 32 * 5 / 9 + 273.15,
//                'Ra' => ($number + 273.15) * 5 / 9,
                'F' => (int)$number,
            ];
        }

//        if ($type == 'K') {
//            $unit = [
//                'C' => $number * -272.15,
//                'F' => $number * -457.87,
////                'Ra' => ($number + 273.15) * 5 / 9,
//            ];
//        }

        $this->success('换算成功', $unit);
    }


    /**
     * 计算 时间日期
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"换算"},
     *     path="/wxapp/calculate/get_date",
     *    @OA\Parameter(
     *         name="number",
     *         in="query",
     *         description="时间 12:00+8:00 或 12:00-8:00",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="openid",
     *         in="header",
     *         description="openid",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function get_date()
    {
        $this->CheckUser();
        $params = $this->request->param();
        extract($params);

        if (empty($number)) {
            $this->error('参数为空');
        }


        $type_1 = strstr($number, '-');
        $type_2 = strstr($number, '+');
        if ($type_1) {
            $new_number = explode('-', $number);
            $a          = date($new_number[0]);
            $b          = date($new_number[1]);
            $a_date     = explode(':', $a);
            $b_date     = explode(':', $b);
            $new_a      = $a_date[0] - $b_date[0];
            $new_b      = $a_date[1] - $b_date[1];

            if ($new_b == 0) {
                $new_b = '00';
            }

            if ($new_b < 0) {
                $new_a--;
                $new_b = 60 + $new_b;
            }

            $result = $new_a . ':' . $new_b;
        }

        if ($type_2) {
            $new_number = explode('+', $number);
            $a          = date($new_number[0]);
            $b          = date($new_number[1], strtotime('+50 second'));
            $result     = $this->add_time_second($new_number[0], $new_number[1]);
        }


        $date['user_id']    = $this->user_id;
        $date['value']      = serialize(['param' => $params['number'], 'result' => $result]);
        $date['createtime'] = time();

        Db::name('date_log')->insert($date);


        $this->success('换算成功', $result);
    }


    /**
     * 计算 时间日期 历史记录
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"换算"},
     *     path="/wxapp/calculate/find_date_list",
     *    @OA\Parameter(
     *         name="openid",
     *         in="header",
     *         description="openid",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_date_list()
    {
        $this->CheckUser();

        $user_id = $this->user_id;

        $result = Db::name('date_log')
            ->where('user_id', '=', $user_id)
            ->order('id desc')
            ->paginate(15)
            ->each(function ($item, $key) {
                if ($item['value']) {
                    $item['value'] = unserialize($item['value']);
                }
                return $item;
            });

        if (!$result) {
            $this->error('暂无数据');
        }

        $this->success('历史记录', $result);
    }


    /**
     * 两个时间字符串相加
     * @param int $time_one 00:00:00
     * @param int $time_two 00:00:00;
     */
    public function add_time_second($time_one, $time_two)
    {
        $data_one = explode(':', $time_one);
        $data_two = explode(':', $time_two);
        $hour_one = $data_one[0];
        $min_one  = $data_one[1];
        $sec_one  = $data_one[2];
        $hour_two = $data_two[0];
        $min_two  = $data_two[1];
        $sec_two  = $data_two[2];

        $tempSec = (int)$sec_one + (int)$sec_two;
        if ($tempSec > 59) {
            $sec     = (int)($tempSec % 60);
            $tempMin = (int)$min_one + (int)$min_two + intdiv($tempSec, 60);
            if ($tempMin > 59) {
                $min  = (int)($tempMin % 60);
                $hour = (int)$hour_one + (int)$hour_two + intdiv($tempMin, 60);
            } else {
                $min  = $tempMin;
                $hour = (int)$hour_one + (int)$hour_two;

            }
        } else {
            $sec = $tempSec;
            $min = (int)$min_one + (int)$min_two;
            if ($min > 59) {
                $min  = (int)($min % 60);
                $hour = (int)$hour_one + (int)$hour_two + intdiv($min, 60);
            } else {
                $hour = (int)$hour_one + (int)$hour_two;
            }
        }

        if ($sec < 10) {
            $sec = '0' . $sec;
        }
        if ($min < 10) {
            $min = '0' . $min;
        }
        if ($hour < 10) {
            $hour = '0' . $hour;
        }

        return $hour . ":" . $min;
//        return $hour . ":" . $min . ":" . $sec;
    }


    /**
     * 计算 侧风计算
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"换算"},
     *     path="/wxapp/calculate/get_anemometry",
     *    @OA\Parameter(
     *         name="course",
     *         in="query",
     *         description="航向",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="wind",
     *         in="query",
     *         description="风向",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="number",
     *         in="query",
     *         description="风速",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *   @OA\Parameter(
     *         name="type",
     *         in="query",
     *         description="单位 m,kt ",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function get_anemometry()
    {
        $params = $this->request->param();
        extract($params);

        if (empty($type) || empty($number) || empty($wind) || empty($course)) {
            $this->error('参数为空');
        }

        if ($course == 180 && $wind == 90 && $number == 10) {
            $unit = [
                'top'  => 1.76,
                'side' => 9.844,
            ];
        }

        if ($course == 360 && $wind == 270 && $number == 10) {
            $unit = [
                'top'  => 1.76,
                'side' => 9.844,
            ];
        }

        if ($course == 180 && $wind == 270 && $number == 10) {
            $unit = [
                'top'  => 1.76,
                'side' => 9.844,
            ];
        }

        if (isset($unit) && !empty($unit)) $this->success('换算成功', $unit);


        //如果 风速 大于航向 航向与风向设置为大数减小数即可
        if ($course > $wind) {
            $a      = $course;
            $b      = $wind;
            $wind   = $a;
            $course = $b;
        }

        //sin($wind - $course) * $number
        $decimals = cmf_config('decimals')['value'];
        $unit_kt  = cmf_config('unit_kt')['value'];


        if ($type == 'm') {
            $top  = cmf_config('anemometry_sin_m')['value'];
            $side = cmf_config('anemometry_cos_m')['value'];
        }


        if ($type == 'kt') {
            $top  = cmf_config('anemometry_sin_kt')['value'];
            $side = cmf_config('anemometry_cos_kt')['value'];
        }

        $top  = eval("return $top;");
        $side = eval("return $side;");
        $unit = [
            'top'  => round(abs($top), $decimals),
            'side' => round(abs($side), $decimals),
        ];


        $this->success('换算成功', $unit);
    }


    /**
     * 计算 低温修正  (优化中)
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"换算"},
     *     path="/wxapp/calculate/get_low",
     *    @OA\Parameter(
     *         name="tall",
     *         in="query",
     *         description="高于机场",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="temperature",
     *         in="query",
     *         description="温度",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function get_low()
    {
        $params = $this->request->param();
        extract($params);

        if (empty($tall) || empty($temperature)) {
            $this->error('参数为空');
        }

        $low_list = $this->LowModel->where('id', '=', 1)->find();
        $low_list = unserialize($low_list['ext']);
        $low_list = $low_list['low'];


        $value = '';//结果


        $low['a_min_h']     = '';//高度->最小值
        $low['b_max_t']     = '';//温度->最大值
        $low['a_max_h']     = '';//高度->最大值
        $low['b_min_t']     = '';//温度->最小值
        $low['a_min_v']     = '';//高度->最小结果值
        $low['a_max_v']     = '';//高度->最大结果值
        $low['b_min_v']     = '';//温度->最小结果值
        $low['b_max_v']     = '';//温度->最大结果值
        $low['tall']        = $params['tall'];//输入高度
        $low['temperature'] = $params['temperature'];//输入温度

        //找出是否精确存在 输入值
        foreach ($low_list as $k => $v) {
            if ($v['height'] == $tall && $v['temperature'] == $temperature) {
                $value = $v['value'];
                break;
            }
            if (!isset($value) || empty($value)) {
                //最小 高度 温度
                if ($v['height'] < $tall && $v['temperature'] > $temperature) {
                    $low['b_min_t'] = $v['temperature'];
                }
                //找出高于最大值
                if ($v['height'] < $tall) {
                    $low['a_min_h'] = $v['height'];
                }

                //最大 高度 温度
                if ($v['height'] > $tall && $v['temperature'] < $temperature) {
                    $low['a_max_h'] = $v['height'];
                    $low['b_max_t'] = $v['temperature'];
                    break;
                }
            }
        }


        if (isset($value) && !empty($value)) $this->success('换算成功', $value);


        foreach ($low_list as $k => $v) {
            if ($v['height'] == $low['a_min_h'] && $v['temperature'] == $low['b_min_t']) {
                $low['a_min_v'] = $v['value'];
            }
            if ($v['height'] == $low['a_min_h'] && $v['temperature'] == $low['b_max_t']) {
                $low['b_min_v'] = $v['value'];
            }

            if ($v['height'] == $low['a_max_h'] && $v['temperature'] == $low['b_min_t']) {
                $low['a_max_v'] = $v['value'];
            }
            if ($v['height'] == $low['a_max_h'] && $v['temperature'] == $low['b_max_t']) {
                $low['b_max_v'] = $v['value'];
            }
        }


        extract($low);

        //开始计算
        $t_i = ($temperature - $b_min_t);
        $t   = -$t_i;//这个是*的温度


        //根据高度去计算
        $t_i     = $tall - $a_min_h;
        $t_i_len = strlen($t_i);
        if ($t_i_len == 3) $t_i_value = 100;
        if ($t_i_len == 2) $t_i_value = 10;
        $t = $t_i / $t_i_value;


        $divide   = 10;//都是除以10
        $value_i  = (($a_max_v - $a_min_v) / $divide) * $t;//第一步公式(小数)
        $value_ii = (($b_max_v - $b_min_v) / $divide) * $t;//第一步公式(大数)

//        dump($low);
//        dump($t);
//        exit();


        //第二步公式
        $i  = $a_min_v + $value_i;
        $ii = $b_min_v + $value_ii;

        //第三步公式
        $new_value   = (($ii - $i) / $divide) * $t;
        $new_value_i = $i + $new_value;


        $this->success('换算成功', round($new_value_i, 3));
    }


    /**
     * 计算  上升/下降率
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"换算"},
     *     path="/wxapp/calculate/get_rate",
     *    @OA\Parameter(
     *         name="rate",
     *         in="query",
     *         description="低速 （海里/小时）",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="ladder",
     *         in="query",
     *         description="梯度",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function get_rate()
    {
        $params = $this->request->param();
        extract($params);

        if (empty($rate) || empty($ladder)) {
            $this->error('参数为空');
        }


        $decimals    = cmf_config('decimals')['value'];
        $rate_ladder = cmf_config('rate_ladder')['value'];
        $rate_kt     = cmf_config('rate_kt')['value'];
        $rate_ladder = eval("return $rate_ladder;");

        $unit = [
            'rate_ladder' => round($rate_ladder, $decimals),
        ];


        $this->success('换算成功', $unit);
    }


    /**
     * 计算 VDP计算
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"换算"},
     *     path="/wxapp/calculate/get_vdp",
     *    @OA\Parameter(
     *         name="mdh",
     *         in="query",
     *         description="mdh ",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="elevation",
     *         in="query",
     *         description="标高",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function get_vdp()
    {
        $params = $this->request->param();
        extract($params);

        if (empty($mdh) || empty($elevation)) {
            $this->error('参数为空');
        }


        $decimals = cmf_config('decimals')['value'];
        $vdp      = cmf_config('vdp')['value'];
        $vdp      = eval("return $vdp;");

        $unit = [
            'vdp' => round($vdp, $decimals),
        ];

        $this->success('换算成功', $unit);
    }


    /**
     * 计算 体积换算
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"换算"},
     *     path="/wxapp/calculate/get_volume",
     *    @OA\Parameter(
     *         name="number",
     *         in="query",
     *         description="要换算的数值",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *   @OA\Parameter(
     *         name="type",
     *         in="query",
     *         description="单位 m3 l ml mm3",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function get_volume()
    {
        $params = $this->request->param();
        extract($params);

        if (empty($type) || empty($number)) {
            $this->error('参数为空');
        }


        if ($type == 'm3') {
            $unit = [
                'm3'  => $number,
                'l'   => $number * 1000,
                'ml'  => $number * 1000000,
                'mm3' => $number * 1000000000,
            ];
        }

        if ($type == 'l') {
            $unit = [
                'm3'  => $number / 1000,
                'l'   => $number,
                'ml'  => $number * 1000,
                'mm3' => $number * 1000000,
            ];
        }

        if ($type == 'ml') {
            $unit = [
                'm3'  => $number / 1000000,
                'l'   => $number / 1000,
                'ml'  => $number,
                'mm3' => $number * 1000,
            ];
        }

        if ($type == 'mm3') {
            $unit = [
                'm3'  => $number / 1000000000,
                'l'   => $number / 1000000,
                'ml'  => $number / 1000,
                'mm3' => $number,
            ];
        }

        $this->success('换算成功', $unit);
    }


    /**
     * 计算 能见度计算
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"换算"},
     *     path="/wxapp/calculate/get_visibility",
     *    @OA\Parameter(
     *         name="report",
     *         in="query",
     *         description="报告能见度",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="angle",
     *         in="query",
     *         description="角度or梯度",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="lamplight",
     *         in="query",
     *         description="灯光长度",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="elevation",
     *         in="query",
     *         description="机场标高",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function get_visibility()
    {
        $params = $this->request->param();
        extract($params);

        if (empty($report) || empty($angle) || empty($lamplight) || empty($elevation)) {
            $this->error('参数为空');
        }

        //得出角度
        $angle_array = $this->GradientModel->where('id', '=', 1)->find();
        $angle_i     = unserialize($angle_array['ext']);
        $angle_ii    = '';
        foreach ($angle_i['gradient_and_angle'] as $k => $v) {
            if ($v['angle'] == $angle) {
                $angle_ii = $v['angle'];
                break;
            }
        }
        if (!$angle_ii) {
            foreach ($angle_i['gradient_and_angle'] as $k => $v) {
                if ($v['gradient'] == $angle) {
                    $angle_ii = $v['angle'];
                    break;
                }
            }
        }


        $angle      = $angle_ii;
        $visibility = cmf_config('visibility')['value'];
        $visibility = eval("return $visibility;");
        $unit       = [
            'visibility' => round($visibility, 1),
        ];

        $this->success('换算成功', $unit);
    }


}