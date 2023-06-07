<?php
// +----------------------------------------------------------------------
// |考试管理
// +----------------------------------------------------------------------
// | Copyright (c) 2013-2019 http://www.thinkcmf.com All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: 小夏 < 449134904@qq.com>
// +----------------------------------------------------------------------
namespace app\admin\controller;

use app\admin\model\ExamQuestionModel;
use cmf\controller\AdminBaseController;
use think\facade\Db;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use think\facade\Cache;

use PhpOffice\PhpSpreadsheet\Reader\Xls;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

error_reporting(0);

class ExamController extends AdminBaseController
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
        $param   = $this->request->param();
        $where   = array();
        $user_id = $this->request->param('user_id');

        if ($param['keyword']) {
            $where[] = ['name', 'like', "%" . trim($param['keyword']) . "%"];
        }
        $list = Db::name("exam")->where($where)->paginate(10)->each(function ($item, $key) {
            $item['cate_name'] = Db::name('exam_cate')->where('id', $item['cate_id'])->value('name');
            return $item;
        });

        $list->appends($param);
        $this->assign('list', $list);
        $this->assign('params', $param);
        $this->assign('page', $list->render());


        return $this->fetch();
    }

    /**
     * 使用PHPEXECL导入
     * @param string $file 文件地址
     * @param int $sheet 工作表sheet(传0则获取第一个sheet)
     * @param int $columnCnt 列数(传0则自动获取最大列)
     * @param array $options 操作选项
     *                          array mergeCells 合并单元格数组
     *                          array formula    公式数组
     *                          array format     单元格格式数组
     * @return array
     * @throws Exception
     */
    function importExecl($file = '', $sheet = 0, $columnCnt = 0, &$options = [])
    {
        try {
            /* 转码 */
            $file = iconv("utf-8", "gb2312", $file);
            if (empty($file) or !file_exists($file)) {
                throw new \Exception('文件不存在!');
            }
            /** @var Xlsx $objRead */
            $objRead = IOFactory::createReader('Xlsx');
            if (!$objRead->canRead($file)) {
                /** @var Xls $objRead */
                $objRead = IOFactory::createReader('Xls');
                if (!$objRead->canRead($file)) {
                    throw new \Exception('只支持导入Excel文件！');
                }
            }
            /* 如果不需要获取特殊操作，则只读内容，可以大幅度提升读取Excel效率 */
            empty($options) && $objRead->setReadDataOnly(true);
            /* 建立excel对象 */
            $obj = $objRead->load($file);
            /* 获取指定的sheet表 */
            $currSheet = $obj->getSheet($sheet);
            if (isset($options['mergeCells'])) {
                /* 读取合并行列 */
                $options['mergeCells'] = $currSheet->getMergeCells();
            }
            if (0 == $columnCnt) {
                /* 取得最大的列号 */
                $columnH = $currSheet->getHighestColumn();
                /* 兼容原逻辑，循环时使用的是小于等于 */
                $columnCnt = Coordinate::columnIndexFromString($columnH);
            }
            /* 获取总行数 */
            $rowCnt = $currSheet->getHighestRow();
            $data   = [];
            /* 读取内容 */
            for ($_row = 1; $_row <= $rowCnt; $_row++) {
                $isNull = true;
                for ($_column = 1; $_column <= $columnCnt; $_column++) {
                    $cellName = Coordinate::stringFromColumnIndex($_column);
                    $cellId   = $cellName . $_row;
                    $cell     = $currSheet->getCell($cellId);
                    if (isset($options['format'])) {
                        /* 获取格式 */
                        $format = $cell->getStyle()->getNumberFormat()->getFormatCode();
                        /* 记录格式 */
                        $options['format'][$_row][$cellName] = $format;
                    }
                    if (isset($options['formula'])) {
                        /* 获取公式，公式均为=号开头数据 */
                        $formula = $currSheet->getCell($cellId)->getValue();
                        if (0 === strpos($formula, '=')) {
                            $options['formula'][$cellName . $_row] = $formula;
                        }
                    }
                    if (isset($format) && 'm/d/yyyy' == $format) {
                        /* 日期格式翻转处理 */
                        $cell->getStyle()->getNumberFormat()->setFormatCode('yyyy/mm/dd');
                    }
                    $data[$_row][$cellName] = trim($currSheet->getCell($cellId)->getFormattedValue());
                    if (!empty($data[$_row][$cellName])) {
                        $isNull = false;
                    }
                }
                /* 判断是否整行数据为空，是的话删除该行数据 */
                if ($isNull) {
                    unset($data[$_row]);
                }
            }
            return $data;
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function add()
    {
        $cate_list = Db::name('exam_cate')->select();
        $this->assign("cate_list", $cate_list);
        return $this->fetch();

    }


    public function addPost()
    {
        $data = $this->request->param();

        $data['begintime'] = strtotime($data['begintime']);
        $data['endtime']   = strtotime($data['endtime']);

        $data['createtime'] = time();
        $data['updatetime'] = time();

        $result = Db::name("exam")->insertGetId($data);
        if ($result) {
            $this->gen_qrcode($result);
            $this->success("添加成功！", url("exam/index"));
        } else {
            $this->error(Db::name("exam")->getError());
        }
    }


    public function edit()
    {
        $id = $this->request->param('id');

        $result           = Db::name("exam")->where("id", $id)->find();
        //$result['remark'] = cmf_replace_content_file_url(htmlspecialchars_decode($result['remark']));

        $this->assign('item', $result);
        $cate_list = Db::name('exam_cate')->select();
        $this->assign("cate_list", $cate_list);
        return $this->fetch();
    }

    public function editPost()
    {
        $data              = $this->request->param();
        $data['begintime'] = strtotime($data['begintime']);
        $data['endtime']   = strtotime($data['endtime']);

        $data['updatetime'] = time();

        $result = Db::name("exam")->update($data);
        if ($result) {
            $this->gen_qrcode($data['id']);

            $this->success("添加成功！", url("exam/index"));
        } else {
            $this->error(Db::name("exam")->getError());
        }
    }


    public function delete()
    {
        $id     = $this->request->param('id', 0, 'intval');
        $result = Db::name("exam")->where("id", $id)->delete();
        if ($result) {
            $this->success("添加成功！", url("exam/index"));
        } else {
            $this->error(Db::name("exam")->getError());
        }
    }


    /**
     * 答题结果
     */
    public function exam_result()
    {
        $param = $this->request->param();
        $where = array();


//        if ($param['keyword']) {
//            $where[] = ['name', 'like', "%" . trim($param['keyword']) . "%"];
//        }

        if ($param['user_id']) {
            $where[] = ['person_id', '=', $param['user_id']];
        }
        if ($param['exam_id']) {
            $where[] = ['exam_id', '=', $param['exam_id']];
        }

        $list = Db::name("exam_result")->where($where)->order('id desc')->paginate(10)->each(function ($item, $key) {
            if ($item['person_id']) {
                $item['username'] = Db::name('member')->where('id', '=', $item['person_id'])->value('username');
            }
            if ($item['exam_id']) {
                $item['exam_name'] = Db::name('exam')->where('id', $item['exam_id'])->value('name');
            }

            return $item;
        });

        $list->appends($param);

        $this->assign('list', $list);
        $this->assign('params', $param);
        $this->assign('page', $list->render());

        $user_list = Db::name('member')->where('username', '<>', '')->where('certificate_number', '<>', '')->select();
        $this->assign('user_list', $user_list);

        $exam_list = Db::name('exam')->select();
        $this->assign('exam_list', $exam_list);

        return $this->fetch();
    }


    /**
     * 答题结果 明细日志
     */
    public function exam_record()
    {
        $param       = $this->request->param();
        $where       = array();
        $exam_result = Db::name('exam_result')->where('id', '=', $param['id'])->find();

        if ($exam_result) {
            $list = Db::name("exam_record")
                ->where('id', 'in', $exam_result['record_ids'])
                ->order('id desc')
                ->paginate(20)
                ->each(function ($item, $key) {
                    if ($item['person_id']) {
                        $item['username'] = Db::name('member')->where('id', '=', $item['person_id'])->value('username');
                    }
                    if ($item['exam_id']) {
                        $item['exam_name'] = Db::name('exam')->where('id', $item['exam_id'])->value('name');
                    }
                    if ($item['question_id']) {
                        $item['question_name'] = Db::name('exam_question')->where('id', $item['question_id'])->value('question');
                    }

                    return $item;
                });
        } else {
            $list = [];
        }

        $list->appends($param);
        $this->assign('list', $list);
        $this->assign('params', $param);
        $this->assign('page', $list->render());
        return $this->fetch();
    }


    /**
     * 题库管理
     */
    public function question_list()
    {
        $param   = $this->request->param();
        $where   = array();
        $where[] = ['exam_id', '=', $param['exam_id']];

        if ($param['keyword']) {
            $where[] = ['question', 'like', "%" . trim($param['keyword']) . "%"];
        }
        $list = Db::name("exam_question")->where($where)->order('list_order')->paginate(10);
        $list->appends($param);

        $this->assign('list', $list);
        $this->assign('params', $param);
        $this->assign('exam_id', $param['exam_id']);

        $this->assign('page', $list->render());
        return $this->fetch();
    }

    /**
     * 添加题目
     */
    public function add_question()
    {
        if ($this->request->isPost()) {
            $data               = $this->request->param();
            $data['createtime'] = time();
            $data['updatetime'] = time();
            $result             = Db::name("exam_question")->insert($data);
            if ($result) {
                $this->success("添加成功！", url("exam/question_list", array("exam_id" => $data['exam_id'])));
            } else {
                $this->error(Db::name("exam_question")->getError());
            }
        }


        $param = $this->request->param();
        $this->assign('exam_id', $param['exam_id']);

        return $this->fetch();
    }

    /**
     * 编辑题目
     */
    public function edit_question()
    {
        if ($this->request->isPost()) {
            $data               = $this->request->param();
            $data['updatetime'] = time();
            $result             = Db::name("exam_question")->update($data);
            if ($result) {
                $this->success("保存成功！", url("exam/question_list", array("exam_id" => $data['exam_id'])));
            } else {
                $this->error(Db::name("exam")->getError());
            }
        }
        $id     = $this->request->param('id', 0, 'intval');
        $result = Db::name("exam_question")->where("id", $id)->find();
        $this->assign('exam_id', $result['exam_id']);
        $this->assign('item', $result);
        return $this->fetch();
    }

    /**
     * 删除题目
     */
    public function delete_question()
    {
        $id      = $this->request->param('id', 0, 'intval');
        $exam_id = $this->request->param('exam_id', 0, 'intval');
        $result  = Db::name("exam_question")->where("id", $id)->delete();
        if ($result) {
            $this->success("删除成功！", url("exam/question_list", array("exam_id" => $exam_id)));
        } else {
            $this->error(Db::name("exam")->getError());
        }
    }

    public function listOrder()
    {
        $examQuestionModel = new  ExamQuestionModel();
        parent::listOrders($examQuestionModel);
        $this->success("排序更新成功！");
    }


    /**
     * 分类列表
     */
    public function cate_list()
    {
        $list = Db::name("exam_cate")->select();
        $this->assign("list", $list);
        return $this->fetch();
    }

    /**
     * 新增分类
     */
    public function add_cate()
    {
        if ($this->request->isPost()) {
            $data               = $this->request->param();
            $data['updatetime'] = time();
            $data['createtime'] = time();
            $result             = Db::name("exam_cate")->insert($data);
            if ($result) {
                $this->success("保存成功！", url("exam/cate_list"));
            } else {
                $this->error("保存失败，请稍后再试");
            }
        }
        return $this->fetch();
    }

    /**
     * 编辑分类
     */
    public function edit_cate()
    {
        if ($this->request->isPost()) {
            $data               = $this->request->param();
            $data['updatetime'] = time();
            $result             = Db::name("exam_cate")->update($data);
            if ($result) {
                $this->success("保存成功！", url("exam/cate_list"));
            } else {
                $this->error("保存失败，请稍后再试");
            }
        }
        $id     = $this->request->param('id', 0, 'intval');
        $result = Db::name("exam_cate")->where("id", $id)->find();
        $this->assign('exam_id', $result['exam_id']);
        $this->assign('item', $result);
        return $this->fetch();
    }

    /**
     * 删除分类
     */
    public function delete_cate()
    {
        $id     = $this->request->param('id', 0, 'intval');
        $result = Db::name("exam_cate")->where("id", $id)->delete();
        if ($result) {
            $this->success("删除成功！", url("exam/cate_list"));
        } else {
            $this->error(Db::name("exam")->getError());
        }
    }


    public function gen_qrcode($id)
    {
        // $data = $this->request->param();
        // if(empty($data['goods_id'])){
        //     $this->error("样衣id不能为空!");
        // }
        $exam       = Db::name("exam")->where('id', $id)->find();
        $data['id'] = $id;
        $filename   = time();
        $path       = "upload/qrcode/" . $exam['id'] . "_" . $filename . ".jpg";
        $rel_path   = "qrcode/" . $exam['id'] . "_" . $filename . ".jpg";
        if (!file_exists($path)) {
            $wxappSettings = cmf_get_option('wxapp_settings');
            $defaultWxapp  = $wxappSettings['default'];
            $appId         = $defaultWxapp['app_id'];
            $appSecret     = $defaultWxapp['app_secret'];
            //先获取access_token
            $accesstoken = Cache::get('wxapp_accesstoken');
            if (empty($accesstoken)) {
                //https://api.weixin.qq.com/cgi-bin/token?grant_type=client_credential&appid=APPID&secret=APPSECRET

                $response    = cmf_curl_get("https://api.weixin.qq.com/cgi-bin/token?grant_type=client_credential&appid=$appId&secret=$appSecret");
                $response    = json_decode($response, true);
                $accesstoken = $response['access_token'];
                Cache::set('wxapp_accesstoken', $response['access_token'], $response['expires_in']);
            }
            //调用二维码接口
            $url    = "https://api.weixin.qq.com/wxa/getwxacodeunlimit?access_token=$accesstoken";
            $params = array(
                "scene" => $id,
                "page"  => "pages/index/detail"
            );
            $result = cmf_curl_post($url, $params);
            file_put_contents($path, $result);
        }

        $url = cmf_get_asset_url($rel_path);
        Db::name("exam")->where("id", $id)->update(array("qrcode_url" => $rel_path, "updatetime" => time()));
        // echo $url;
        // $this->success("请求成功！",array('url'=>$url));
    }

    /********************************************************      分值管理     ***************************************************************/


    /**
     * 分值管理
     */
    public function score_list()
    {
        $param   = $this->request->param();
        $where   = array();
        $where[] = ['exam_id', '=', $param['exam_id']];

        if ($param['keyword']) {
            $where[] = ['name|lowest|tallest', 'like', "%" . trim($param['keyword']) . "%"];
        }
        $list = Db::name("exam_score")->where($where)->paginate(10);
        $list->appends($param);

        $this->assign('list', $list);
        $this->assign('params', $param);
        $this->assign('exam_id', $param['exam_id']);
        $this->assign('page', $list->render());
        return $this->fetch();
    }

    /**
     * 添加 分值
     */
    public function add_score()
    {
        if ($this->request->isPost()) {
            $data               = $this->request->param();
            $data['createtime'] = time();
            $data['updatetime'] = time();
            $result             = Db::name("exam_score")->insert($data);
            if ($result) {
                $this->success("添加成功！", url("exam/score_list", array("exam_id" => $data['exam_id'])));
            } else {
                $this->error(Db::name("exam_score")->getError());
            }
        }


        $param = $this->request->param();
        $this->assign('exam_id', $param['exam_id']);

        return $this->fetch();
    }

    /**
     * 编辑 分值
     */
    public function edit_score()
    {
        if ($this->request->isPost()) {
            $data               = $this->request->param();
            $data['updatetime'] = time();
            $result             = Db::name("exam_score")->update($data);
            if ($result) {
                $this->success("保存成功！", url("exam/score_list", array("exam_id" => $data['exam_id'])));
            } else {
                $this->error(Db::name("exam_score")->getError());
            }
        }
        $id     = $this->request->param('id', 0, 'intval');
        $result = Db::name("exam_score")->where("id", $id)->find();
        $this->assign('exam_id', $result['exam_id']);
        $this->assign('item', $result);
        return $this->fetch();
    }

    /**
     * 删除 分值
     */
    public function delete_score()
    {
        $id      = $this->request->param('id', 0, 'intval');
        $exam_id = $this->request->param('exam_id', 0, 'intval');
        $result  = Db::name("exam_score")->where("id", $id)->delete();
        if ($result) {
            $this->success("删除成功！", url("exam/score_list", array("exam_id" => $exam_id)));
        } else {
            $this->error(Db::name("exam_score")->getError());
        }
    }


    /**************************************************************************************************************************************/


}