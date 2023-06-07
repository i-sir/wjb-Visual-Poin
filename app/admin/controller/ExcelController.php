<?php
/**
 * Created by PhpStorm.
 * User: zhang
 * Date: 2021/11/29
 * Time: 16:38
 */

namespace app\admin\controller;

use cmf\controller\AdminBaseController;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use think\facade\Db;

/**
 * 导出
 */
class ExcelController extends AdminBaseController
{
    /**
     * 公共
     */
    protected function initialize()
    {
        $this->WhereDeleteTime = [['deletetime', '=', 0]];
    }

    //下载扩展 composer require phpoffice/phpspreadsheet
    /**
     * excel导入
     */
    public function excelImport()
    {
        if ($this->request->isPost()) {
            $my_file = $_FILES['my_file'];
            //获取表格的大小，限制上传表格的大小5M
            if ($my_file['size'] > 5 * 1024 * 1024) {
                $this->error('文件大小不能超过5M');
            }

            //限制上传表格类型
            $fileExtendName = substr(strrchr($my_file["name"], '.'), 1);

            if ($fileExtendName != 'xls' && $fileExtendName != 'xlsx') {
                $this->error('必须为excel表格');
            }

            if (is_uploaded_file($my_file['tmp_name'])) {
                // 有Xls和Xlsx格式两种
                if ($fileExtendName == 'xlsx') {
                    $objReader = IOFactory::createReader('Xlsx');
                } else {
                    $objReader = IOFactory::createReader('Xls');
                }

                $filename = $my_file['tmp_name'];

                $objPHPExcel = $objReader->load($filename);    //$filename可以是上传的表格，或者是指定的表格

                $sheet = $objPHPExcel->getSheet(0);   //excel中的第一张sheet

                $highestRow = $sheet->getHighestRow();        // 取得总行数

                // $highestColumn = $sheet->getHighestColumn(); // 取得总列数

                //循环读取excel表格，整合成数组。如果是不指定key的二维，就用$data[i][j]表示。
                for ($j = 2; $j <= $highestRow; $j++) {
                    if (empty($objPHPExcel->getActiveSheet()->getCell("A" . $j)->getValue())) {
                        continue;
                    }
                    $data[$j - 2] = [
                        'conclusion'    => $objPHPExcel->getActiveSheet()->getCell("A" . $j)->getValue(),
                        'number'        => $objPHPExcel->getActiveSheet()->getCell("B" . $j)->getValue(),
                        'weight'        => $objPHPExcel->getActiveSheet()->getCell("C" . $j)->getValue(),
                        'shape'         => $objPHPExcel->getActiveSheet()->getCell("D" . $j)->getValue(),
                        'color'         => $objPHPExcel->getActiveSheet()->getCell("E" . $j)->getValue(),
                        'magnification' => $objPHPExcel->getActiveSheet()->getCell("F" . $j)->getValue(),
                    ];
                }

                Db::name('excel')->insertAll($data);
                $this->success("导入成功！", url('index/index'));
            }
        }
    }

    /**
     * excel导出
     */
    public function excelExport()
    {
        //切记只能直接请求，不能使用后台自带的ajax请求

        $list = Db::name('excel')->order(['id' => 'desc'])->select()->toArray();

        //创建一个新的excel文档
        $newExcel = new Spreadsheet();

        //获取当前操作sheet的对象
        $objSheet = $newExcel->getActiveSheet();

        //设置宽度为true,不然太窄了
        $newExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
        $newExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
        $newExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
        $newExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
        $newExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
        $newExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
        $newExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
        $newExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
        $newExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);

        //设置第一栏的标题
        $objSheet->setCellValue('A1', '试卷')
            ->setCellValue('B1', '学生姓名')
            ->setCellValue('C1', '学校')
            ->setCellValue('D1', '年级')
            ->setCellValue('E1', '奖项')
            ->setCellValue('F1', '总排名')
            ->setCellValue('G1', '理论排名')
            ->setCellValue('H1', '实验排名')
            ->setCellValue('I1', '第一题');

        //第二行起，每一行的值,setCellValueExplicit是用来导出文本格式的。
        //->setCellValueExplicit('C' . $key, $val['admin_password']PHPExcel_Cell_DataType::TYPE_STRING),可以用来导出数字不变格式

        if (!empty($list)) {
            foreach ($list as $key => $val) {
                $key = $key + 2;

                //设置第行高度
                $newExcel->getActiveSheet()->getRowDimension($key)->setRowHeight(20);
                $newExcel->getActiveSheet()->getStyle($key)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER);

                //样式设置 - 水平、垂直居中
                $styleArray = [
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
                    ],
                ];
                $newExcel->getActiveSheet()->getStyle('A1:V' . $key)->applyFromArray($styleArray);

                //设置行值
                $objSheet->setCellValue('A' . $key, $val['title'])
                    ->setCellValue('B' . $key, $val['name'])
                    ->setCellValue('C' . $key, $val['school_name'])
                    ->setCellValue('D' . $key, $val['grade'])
                    ->setCellValue('E' . $key, $val['prize'])
                    ->setCellValue('F' . $key, $val['total'])
                    ->setCellValue('G' . $key, $val['theory'])
                    ->setCellValue('H' . $key, $val['experiment'])
                    ->setCellValue('I' . $key, !empty($val['subject'][1]) ? $val['subject'][1] : '');
            }
        } else {
            $this->error('暂无数据');
        }

        //设置当前sheet的标题
        $objSheet->setTitle('评测试卷列表');

        //导出
        $filename = '评测试卷';

        $format = 'Xlsx';

        //清空缓冲区并关闭输出缓冲
        ob_end_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=" . $filename . date('Y-m-d') . '.' . strtolower($format));
        header('Cache-Control: max-age=0');
        $objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($newExcel, $format);
        $objWriter->save('php://output');
        exit();
    }


    /**
     * activity_user_list_export 导出
     */
    public function activity_user_list_export()
    {
        //切记只能直接请求，不能使用后台自带的ajax请求
        $params = $this->request->param();
        extract($params);
        if (isset($activity_id) && $activity_id != '') {
            $where['activity_id'] = $activity_id;
        }

        $list     = Db::name('activity_log')->order(['id' => 'desc'])->where($where)->select()->toArray();
        $activity = Db::name('activity')->where('id', '=', $activity_id)->find();

        //创建一个新的excel文档
        $newExcel = new Spreadsheet();

        //获取当前操作sheet的对象
        $objSheet = $newExcel->getActiveSheet();

        //设置宽度为 true,不然太窄了
        $newExcel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
        $newExcel->getActiveSheet()->getColumnDimension('B')->setWidth(10);
        $newExcel->getActiveSheet()->getColumnDimension('C')->setWidth(10);
        $newExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
        $newExcel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
        $newExcel->getActiveSheet()->getColumnDimension('F')->setWidth(30);;

        //设置第一栏的标题
        $objSheet->setCellValue('A1', 'id')
            ->setCellValue('B1', '活动id')
            ->setCellValue('C1', '用户id')
            ->setCellValue('D1', '活动标题')
            ->setCellValue('E1', '用户名字')
            ->setCellValue('F1', '参与时间');

        //第二行起，每一行的值,setCellValueExplicit是用来导出文本格式的。
        //->setCellValueExplicit('C' . $key, $val['admin_password']PHPExcel_Cell_DataType::TYPE_STRING),可以用来导出数字不变格式

        if (!empty($list)) {
            foreach ($list as $key => $val) {
                $key = $key + 2;

                //设置第行高度
                $newExcel->getActiveSheet()->getRowDimension($key)->setRowHeight(20);
                $newExcel->getActiveSheet()->getStyle($key)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER);

                //样式设置 - 水平、垂直居中
                $styleArray = [
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
                    ],
                ];
                $newExcel->getActiveSheet()->getStyle('A1:V' . $key)->applyFromArray($styleArray);
                $username = Db::name('member')->where('id', '=', $val['user_id'])->value('username');
                //设置行值
                $objSheet->setCellValue('A' . $key, $val['id'])
                    ->setCellValue('B' . $key, $val['activity_id'])
                    ->setCellValue('C' . $key, $val['user_id'])
                    ->setCellValue('D' . $key, $activity['title'])
                    ->setCellValue('E' . $key, $username)
                    ->setCellValue('F' . $key, date('Y-m-d H:i:s', $val['createtime']));
            }
        } else {
            $this->error('暂无数据');
        }

        //设置当前sheet的标题
        $objSheet->setTitle($activity['title'] . '-人员列表');

        //导出
//        $filename = $activity['title'] . '-人员列表';
        $filename = '活动人员列表';

        $format = 'Xlsx';

        //清空缓冲区并关闭输出缓冲
        ob_end_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
//        header("Content-Disposition: attachment;filename=" . $filename . date('Y-m-d') . '-' . time() . '.' . strtolower($format));
        header("Content-Disposition: attachment;filename=" . $filename . date('Y-m-d') . '-' . '.' . strtolower($format));
        header('Cache-Control: max-age=0');
        $objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($newExcel, $format);
        $objWriter->save('php://output');
        exit();
    }


    /**
     * 订单导出
     * @return void
     */
    public function find_order_list_export()
    {
        //切记只能直接请求，不能使用后台自带的ajax请求

        $list = Db::name('after_order')->order(['id' => 'desc'])->select()->toArray();

        //创建一个新的excel文档
        $newExcel = new Spreadsheet();

        //获取当前操作sheet的对象
        $objSheet = $newExcel->getActiveSheet();

        //设置宽度为true,不然太窄了
        $newExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
        $newExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
        $newExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
        $newExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
        $newExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
        $newExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
        $newExcel->getActiveSheet()->getColumnDimension('G')->setWidth(60);
        $newExcel->getActiveSheet()->getColumnDimension('H')->setWidth(30);
        $newExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
        $newExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
        $newExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
        $newExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
        $newExcel->getActiveSheet()->getColumnDimension('M')->setWidth(30);
        $newExcel->getActiveSheet()->getColumnDimension('N')->setWidth(30);
        $newExcel->getActiveSheet()->getColumnDimension('O')->setWidth(15);
        $newExcel->getActiveSheet()->getColumnDimension('P')->setWidth(50);

        //设置第一栏的标题
        $objSheet->setCellValue('A1', 'ID')
            ->setCellValue('B1', '单号')
            ->setCellValue('C1', '用户id')
            ->setCellValue('D1', '支付方式')
            ->setCellValue('E1', '收货人名字')
            ->setCellValue('F1', '收货人手机号')
            ->setCellValue('G1', '收货人地址')
            ->setCellValue('H1', '订单状态')
            ->setCellValue('I1', '备注')
            ->setCellValue('J1', '订单费用')
            ->setCellValue('K1', '支付金额')
            ->setCellValue('L1', '是否支付')
            ->setCellValue('M1', '支付时间')
            ->setCellValue('N1', '物流公司')
            ->setCellValue('O1', '物流单号');

        //第二行起，每一行的值,setCellValueExplicit是用来导出文本格式的。
        //->setCellValueExplicit('C' . $key, $val['admin_password']PHPExcel_Cell_DataType::TYPE_STRING),可以用来导出数字不变格式

        if (!empty($list)) {
            foreach ($list as $key => $val) {
                $key = $key + 2;

                //设置第行高度
                $newExcel->getActiveSheet()->getRowDimension($key)->setRowHeight(20);
                $newExcel->getActiveSheet()->getStyle($key)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER);

                //样式设置 - 水平、垂直居中
                $styleArray = [
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
                    ],
                ];
                $newExcel->getActiveSheet()->getStyle('A1:V' . $key)->applyFromArray($styleArray);


                $status   = [0 => '无', 1 => '已下单', 2 => '待支付', 3 => '已支付', 5 => '已取消', 6 => '已退款', 7 => '已完成/用户已收货', 8 => '代发货', 9 => '待收货'];
                $is_pay   = [0 => '否', 2 => '是', 1 => '是', 3 => '是', 4 => '是'];
                $pay_type = ['JIFEN' => '积分', 'WECHAT' => '微信支付', 'BALANCE' => '余额支付'];

                if ($val['create_time']) {
                    $create_time = date('Y-m-d H:i:s', $val['create_time']);
                } else {
                    $create_time = '暂无时间';
                }
                if ($val['update_time']) {
                    $update_time = date('Y-m-d H:i:s', $val['update_time']);
                } else {
                    $update_time = '暂无时间';
                }


                if ($val['pay_time']) {
                    $pay_time = date('Y-m-d H:i:s', $val['pay_time']);
                } else {
                    $pay_time = '暂无时间';
                }

                //设置行值
                $address = '地址:' . $val['province_code'] . '-' . $val['city_code'] . '-' . $val['county_code'] . "\r\n" . '详细地址' . $val['address'];


                $objSheet->setCellValue('A' . $key, $val['id'])
                    ->setCellValue('B' . $key, $val['order_sn'])
                    ->setCellValue('C' . $key, $val['user_id'])
                    ->setCellValue('D' . $key, $pay_type[$val['pay_type']])
                    ->setCellValue('E' . $key, $val['consignee'])
                    ->setCellValue('F' . $key, $val['consignee_mobile'])
                    ->setCellValue('G' . $key, $address)
                    ->setCellValue('H' . $key, $status[$val['status']])
                    ->setCellValue('I' . $key, $val['remark'])
                    ->setCellValue('J' . $key, $val['real_price'])
                    ->setCellValue('K' . $key, $val['real_price'])
                    ->setCellValue('L' . $key, $is_pay[$val['is_pay']])
                    ->setCellValue('M' . $key, $pay_time)
                    ->setCellValue('N' . $key, $val['express_type'])
                    ->setCellValue('O' . $key, $val['express_number']);
            }
        } else {
            $this->error('暂无数据');
        }

        //设置当前sheet的标题
        $objSheet->setTitle('订单管理');

        //导出
        $filename = '订单管理';

        $format = 'Xlsx';

        //清空缓冲区并关闭输出缓冲
        ob_end_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=" . $filename . date('Y-m-d') . '.' . strtolower($format));
        header('Cache-Control: max-age=0');
        $objWriter = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($newExcel, $format);
        $objWriter->save('php://output');
        exit();
    }

}