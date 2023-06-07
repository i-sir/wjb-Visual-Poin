<?php

namespace plugins\txoss\lib;

use think\admin\Controller;
use think\admin\Storage;
use think\admin\storage\AliossStorage;
use think\admin\storage\LocalStorage;
use think\admin\storage\QiniuStorage;
use think\admin\storage\TxcosStorage;
use think\exception\HttpResponseException;
use think\file\UploadedFile;
use think\Response;

class Txoss
{
    private $config;

    private $storageRoot;

    /**
     * @var \plugins\oss\TxossPlugin
     */
    private $plugin;

    /**
     * Oss constructor.
     * @param $config
     */
    public function __construct($config)
    {
        $pluginClass       = cmf_get_plugin_class('Txoss');
        $this->plugin      = new $pluginClass();
        $this->config      = $this->plugin->getConfig();
        $this->storageRoot = $this->config['protocol'] . '://' . $this->config['domain'] . '.' . $this->config['bucket'] . '/';
    }


    /**
     * 文件上传入口
     * @login true
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     */
    public function upload($file, $filePath, $fileType = 'image', $param = null)
    {
        $safeMode  = $this->getSafe();
        $extension = $param['suffix'];
        $saveName  = $param['filename'];
        try {
            $bina = file_get_contents($filePath);
            $info = Storage::instance('txcos')->set($file, $bina, $safeMode, false);

            if (isset($info['url'])) {
                return [
                    'preview_url' => $info['url'],
                    'url'         => $info['url'],
                    'file'        => $info['file'],
                    'key'         => $info['key'],
                ];
            } else {
                return ['msg' => '文件处理失败，请稍候再试！'];
            }
        } catch (HttpResponseException $exception) {
            throw $exception;
        } catch (\Exception $exception) {
            $this->error($exception->getMessage());
        }
    }

    /**
     * 获取文件上传类型
     * @return boolean
     */
    private function getSafe(): bool
    {
        return boolval(input('safe', '0'));
    }



    /**************************************************************************************************************************************/
    /**
     * 获取图片预览地址
     * @param string $file
     * @param string $style
     * @return mixed
     */
    public function getPreviewUrl($file, $style = 'watermark')
    {
        $url = $this->getUrl($file);
        //$url = $this->getUrl($file, $style);

        return $url;
    }

    /**
     * 获取图片地址
     * @param string $file
     * @param string $style
     * @return mixed
     */
    public function getImageUrl($file, $style = 'watermark')
    {

        $config = $this->config;
        $url    = $this->storageRoot . $file;
        return $url;


        $config = $this->config;
        $url    = $this->storageRoot . $file;

        if (!empty($style)) {
            $url = $url . $config['style_separator'] . $style;
        }

        return $url;
    }

    /**
     * 获取文件地址
     * @param string $file
     * @param string $style
     * @return mixed
     */
    public function getUrl($file, $style = '')
    {
        $config = $this->config;
        $url    = $this->storageRoot . $file;

        if (!empty($style)) {
            $url = $url . $config['style_separator'] . $style;
        }

        return $url;
    }

    /**
     * 获取文件下载地址
     * @param string $file
     * @param int $expires
     * @return mixed
     */
    public function getFileDownloadUrl($file, $expires = 3600)
    {
        return $this->storageRoot . $file;
    }

    /**
     * 获取云存储域名
     * @return mixed
     */
    public function getDomain()
    {
        return $this->config['domain'];
    }

    /**
     * 获取文件相对上传目录路径
     * @param string $url
     * @return mixed
     */
    public function getFilePath($url)
    {
        $parsedUrl = parse_url($url);

        if (!empty($parsedUrl['path'])) {
            $url            = ltrim($parsedUrl['path'], '/\\');
            $config         = $this->config;
            $styleSeparator = $config['style_separator'];

            $styleSeparatorPosition = strpos($url, $styleSeparator);
            if ($styleSeparatorPosition !== false) {
                $url = substr($url, 0, strpos($url, $styleSeparator));
            }
        } else {
            $url = '';
        }

        return $url;
    }

}