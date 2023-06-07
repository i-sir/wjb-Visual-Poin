<?php

namespace api\wxapp\controller;

use PhpOffice\PhpSpreadsheet\Calculation\Database\DVar;
use think\facade\Db;
use think\facade\Cache;
use cmf\controller\RestBaseController;
use tree\Tree;
use wxapp\aes\WXBizDataCrypt;
use think\Validate;
use cmf\lib\Upload;
use OpenApi\Annotations as OA;
use plugins\weixin\lib\TPweixin as Wechat;

header('Access-Control-Allow-Origin:*');
// 响应类型
header('Access-Control-Allow-Methods:*');
// 响应头设置
header('Access-Control-Allow-Headers:*');
error_reporting(0);

class ExamController extends RestBaseController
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
    }

    /**
     * 查询题库分类列表(不用)
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"答题管理"},
     *     path="/wxapp/exam/find_cate_list",
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_cate_list()
    {
        $data = $this->request->param();

        $list = Db::name('exam_cate')->field("id,name")->select();
        $this->success("请求成功!", $list);
    }

    /**
     * 题库管理
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"答题管理"},
     *     path="/wxapp/exam/find_exam_list",
     * 	   @OA\Parameter(
     *         name="cate_id",
     *         in="query",
     *         description="分类ID (啥也不传)",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_exam_list()
    {
        $data = $this->request->param();
        if (isset($data['cate_id']) && empty($data['cate_id'])) {
            //$this->error("分类id不能为空！");
            $list = Db::name('exam')->where('cate_id', $data['cate_id'])->order("id asc")->paginate()->each(function ($item, $key) {
                $item['video_url']  = empty($item['video_url']) ? '' : cmf_get_asset_url($item['video_url']);
                $item['thumb']      = empty($item['thumb']) ? '' : cmf_get_asset_url($item['thumb']);
                $item['qrcode_url'] = empty($item['qrcode_url']) ? '' : cmf_get_domain() . "/upload/" . $item['qrcode_url'];
                $item['kefu_url']   = empty($item['kefu_url']) ? '' : cmf_get_asset_url($item['kefu_url']);
                //$item['remark']     = empty($item['remark']) ? '' : cmf_replace_content_file_url(htmlspecialchars_decode($item['remark']));

                return $item;
            });
        } else {
            $list = Db::name('exam')->order("id asc")->paginate()->each(function ($item, $key) {
                $item['video_url']  = empty($item['video_url']) ? '' : cmf_get_asset_url($item['video_url']);
                $item['thumb']      = empty($item['thumb']) ? '' : cmf_get_asset_url($item['thumb']);
                $item['qrcode_url'] = empty($item['qrcode_url']) ? '' : cmf_get_domain() . "/upload/" . $item['qrcode_url'];
                $item['kefu_url']   = empty($item['kefu_url']) ? '' : cmf_get_asset_url($item['kefu_url']);
                //$item['remark']     = empty($item['remark']) ? '' : cmf_replace_content_file_url(htmlspecialchars_decode($item['remark']));

                return $item;
            });
        }


        //$this->error("暂无相关数据！");
        // $list = [];
        $this->success("请求成功!", $list);
    }


    /**
     *查询视频详情(不用)
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"答题管理"},
     *     path="/wxapp/exam/find_video",
     * 	   @OA\Parameter(
     *         name="id",
     *         in="query",
     *         description="id",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     * 	  @OA\Parameter(
     *         name="openid",
     *         in="query",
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
    public function find_video()
    {
        $data = $this->request->param();
        if (empty($data['id'])) {
            $this->error("id不能为空!");
        }
        $v           = Db::name("exam")->where("id", $data['id'])->find();
        $v['remark'] = cmf_replace_content_file_url(htmlspecialchars_decode($v['remark']));

        $v['video_url'] = cmf_get_asset_url($v['video_url']);
        if ($v['thumb']) {
            $v['thumb'] = cmf_get_asset_url($v['thumb']);
        }
        $v['qrcode_url'] = empty($v['qrcode_url']) ? '' : "https://yundianbo.ausite.cn/upload/" . $v['qrcode_url'];
        $v['kefu_url']   = empty($v['kefu_url']) ? '' : cmf_get_asset_url($v['kefu_url']);

        $v['is_exam'] = 0;
        if ($v['cate_id'] == 2 && !empty($data['openid'])) {
            // if(!empty($data['openid'])){
            //分析是否需要答题
            $score        = Db::name("exam_result")->where("openid", $data['openid'])->where("exam_id", $data['id'])->max('score');
            $cmf_settings = cmf_get_option('site_info');
            $set_score    = $cmf_settings['site_score'];
            $v['is_exam'] = 1;
            if ($score >= $set_score) {
                $v['is_exam'] = 0;
            }
        }

        $this->success("请求成功!", $v);
    }


    /**
     * 题库列表
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"答题管理"},
     *     path="/wxapp/exam/find_question_list",
     * 	   @OA\Parameter(
     *         name="exam_id",
     *         in="query",
     *         description="exam_id = 1默认",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="random",
     *         in="query",
     *         description="是否随机出题 = true",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="limit",
     *         in="query",
     *         description="限制数 = 10",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function find_question_list()
    {
        $data = $this->request->param();

        $limit  = $this->request->param('limit') ? $this->request->param('limit') : 10;
        $random = $this->request->param('random') ? $this->request->param('random') : false;


        if (empty($data['exam_id'])) {
            $this->error("管理id不能为空!");
        }

        if ($random) {
            //乱序
            $list = Db::name('exam_question')
                ->field("*")
                ->where("exam_id", $data['exam_id'])
                ->orderRaw('rand()')
                ->select()
                ->each(function ($item, $key) {
                    $option = [];

                    for ($i = 1; $i <= 6; $i++) {
                        if ($item['option' . $i]) {
                            $option[$i - 1]['id']    = $i;
                            $option[$i - 1]['name']  = $item['option' . $i];
                            $option[$i - 1]['score'] = $item['score' . $i];
                        }
                    }

                    $item['option'] = $option;


                    return $item;
                });
        } else {

            //有序
            $list = Db::name('exam_question')
                ->field("*")
                ->where("exam_id", $data['exam_id'])
                ->order('list_order')
                ->select()
                ->each(function ($item, $key) {

                    $option = [];

                    for ($i = 1; $i <= 6; $i++) {
                        if ($item['option' . $i]) {
                            $option[$i - 1]['id']    = $i;
                            $option[$i - 1]['name']  = $item['option' . $i];
                            $option[$i - 1]['score'] = $item['score' . $i];
                        }
                    }

                    $item['option'] = $option;

                    return $item;
                });
        }

        if (empty($list)) {
            $this->error("暂无相关题目!");
        }
        $this->success("请求成功！", $list);
    }

    /**
     * 提交考试结果 (总结果)
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"答题管理"},
     *     path="/wxapp/exam/add_exam_result",
     * 	   @OA\Parameter(
     *         name="exam_id",
     *         in="query",
     *         description="exam_id",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     * 	  @OA\Parameter(
     *         name="person_id",
     *         in="query",
     *         description="会员id",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     * 	   @OA\Parameter(
     *         name="score",
     *         in="query",
     *         description="分值",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     * 	   @OA\Parameter(
     *         name="right_total",
     *         in="query",
     *         description="正确数量",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="error_total",
     *         in="query",
     *         description="错误数量",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="record_ids",
     *         in="query",
     *         description="记录id值",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function add_exam_result()
    {
        $data = $this->request->param();
        if (empty($data['exam_id'])) {
            $this->error("管理id不能为空!");
        }
        if (!$data['person_id']) {
            $data['person_id'] = $this->user_id;
        }
        // if($data['error_total']>0){
        // 	$this->error("部分题目存在错误，解锁失败!");
        // }
        $data['createtime'] = time();
        $data['updatetime'] = time();
        $data['score']      = Db::name('exam_record')->where('id', 'in', $data['record_ids'])->sum('score');
        $result             = Db::name("exam_result")->insertGetId($data);

        if ($result) {

            $score = [];
            //找出结果对应值 0-100
            $score_list = Db::name('exam_score')->where('exam_id', '=', $data['exam_id'])->order('lowest')->select();

            for ($i = 0; $i < count($score_list); $i++) {
                if ($data['score'] >= $score_list[$i]['lowest'] && $data['score'] < $score_list[$i]['tallest']) {
                    //大于最小值 小于最大值
                    $score = $score_list[$i];
                    break;
                }
            }

            if (!$score) {
                $this->error('错误1');
            }

            $this->success("提交成功!", $score);
        } else {
            $this->error("提交失败！");
        }
    }


    /**
     *提交答题记录 (每一题的记录)
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @OA\Post(
     *     tags={"答题管理"},
     *     path="/wxapp/exam/add_exam_record",
     *     @OA\Parameter(
     *         name="openid",
     *         in="query",
     *         description="openid",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     * 	   @OA\Parameter(
     *         name="exam_id",
     *         in="query",
     *         description="exam_id",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     * 	  @OA\Parameter(
     *         name="person_id",
     *         in="query",
     *         description="会员id",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     * 	   @OA\Parameter(
     *         name="score",
     *         in="query",
     *         description="分值",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *   @OA\Parameter(
     *         name="question_id",
     *         in="query",
     *         description="题目id",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="select_option",
     *         in="query",
     *         description="已选择选择",
     *         required=false,
     *         @OA\Schema(
     *             type="string",
     *         )
     *     ),
     *     @OA\Response(response="200", description="An example resource"),
     *     @OA\Response(response="default", description="An example resource")
     * )
     */
    public function add_exam_record()
    {
        $data = $this->request->param();
        if (empty($data['exam_id'])) {
            $this->error("管理id不能为空!");
        }
        if (!$data['person_id']) {
            $data['person_id'] = $this->user_id;
        }

        $params['createtime']    = time();
        $params['updatetime']    = time();
        $params['exam_id']       = $data['exam_id'];
        $params['question_id']   = $data['question_id'];
        $params['score']         = $data['score'];
        $params['select_option'] = $data['select_option'];

        $result = Db::name('exam_record')->strict(false)->insertGetId($params);
        if ($result) {
            $this->success("处理成功!", $result);
        } else {
            $this->error("处理失败，请稍后再试！");
        }

        return false;//不用下面格式了
        $list = json_decode($data['list'], true);
        //var_dump($list);
        //$this->success("处理成功!");
        foreach ($list as &$v) {
            $v['createtime'] = time();
            $v['updatetime'] = time();
            $v['exam_id']    = $data['exam_id'];
            $v['person_id']  = $data['person_id'];
        }

        $result = Db::name("exam_record")->insertAll($list);
        if ($result) {
            $this->success("处理成功!");
        } else {
            $this->error("处理失败，请稍后再试！");
        }
    }


}