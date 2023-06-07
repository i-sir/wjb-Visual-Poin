<?php

namespace plugins\txoss;

use cmf\lib\Plugin;

class TxossPlugin extends Plugin
{

    public $info = [
        'name'        => 'Txoss',
        'title'       => '腾讯OSS上传',
        'description' => 'TxoSS上传',
        'status'      => 1,
        'author'      => 'zsl',
        'version'     => '1.0.0'
    ];

    public $hasAdmin = 0;//插件是否有后台管理界面

    // 插件安装
    public function install()
    {
        $storageOption = cmf_get_option('storage');
        if (empty($storageOption)) {
            $storageOption = [];
        }

        $storageOption['storages']['Txoss'] = ['name' => '腾讯OSS存储', 'driver' => '\\plugins\\txoss\\lib\\Txoss'];

        cmf_set_option('storage', $storageOption);

        return true;//安装成功返回true，失败false
    }


    // 插件卸载
    public function uninstall()
    {
        $storageOption = cmf_get_option('storage');
        if (empty($storageOption)) {
            $storageOption = [];
        }

        unset($storageOption['storages']['TxOss']);

        cmf_set_option('storage', $storageOption);
        return true;//卸载成功返回true，失败false
    }


    public function fetchUploadView()
    {

        $config = $this->getConfig();

    }


}