<?php

namespace app\admin\model\order;

use think\Model;

class ShipperModel extends Model
{
    protected $name = 'after_shipper';

    /**
     * 编辑
     */
    public static function edit($params)
    {
        extract($params);
        $where['id'] = $id;
        unset($params['id']);
        $result = (new self())->update($params, $where);
        return $result;
    }


    /**
     * 增加
     */
    public static function adds($params)
    {
        extract($params);
        $result = (new self())->save($params);
        return $result;
    }
}