<?php
// +----------------------------------------------------------------------
// | 充值相关接口
// +----------------------------------------------------------------------
// +----------------------------------------------------------------------
namespace api\wxapp\controller;

use cmf\controller\RestBaseController;
use wxapp\aes\WXBizDataCrypt;
use OpenApi\Annotations as OA;
use api\common\model\MemberModel; //引入会员模型

use think\facade\Db;
error_reporting(0);
class RechargeController extends RestBaseController
{
	protected function initialize(){
		
		$openid = $this->request->header('openid');
		$nickname = urldecode($this->request->header('nickname'));
		$avatar = $this->request->header('avatar');
		$wxfans = array(
			"openid" => $openid,
			"nickname" => $nickname,
			"avatar" => $avatar,
		);
		$this->wxfans = $wxfans;
		$this->user_id = Db::name("member")->where("openid",$wxfans['openid'])->value('id');
		$this->memberModel = new MemberModel();
	}
	


	

}
