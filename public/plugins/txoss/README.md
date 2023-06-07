# 腾讯云COS存储

下载地址:码云

https://gitee.com/zoujingli/ThinkLibrary

安装命令 `composer require zoujingli/think-library 6.0.x-dev`





## 如需用weiadmin项目修改以下内容

vendor\zoujingli\think-library\src\storage\TxcosStorage.php

```php
/****************************************************   读取配置信息 begin  *************************************************************/
    /**
     * 数据中心(文件名?)
     * @var string
     */
    private $point;

    /**
     * 存储空间名称
     * @var string
     */
    private $bucket;

    /**
     * $secretId
     * @var string
     */
    private $secretId;

    /**
     * secretKey
     * @var string
     */
    private $secretKey;


    /**
     * secretKey
     * @var string
     */
    private $config;


    /**
     * 初始化入口
     * @throws \think\admin\Exception
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     */
    protected function initialize()
    {
        $pluginClass     = cmf_get_plugin_class('Txoss');
        $this->plugin    = new $pluginClass();
        $this->config    = $this->plugin->getConfig();
        $accessKeyId     = $this->config['accessKey'];
        $accessKeySecret = $this->config['secretKey'];
        $bucket          = $this->config['bucket'];

        // 读取配置文件
        $this->point     = $bucket;
        $this->bucket    = $this->config['domain'];
        $this->secretId  = $accessKeyId;
        $this->secretKey = $accessKeySecret;

        // 计算链接前缀
        $type   = $this->config['protocol'];
        $domain = $this->config['domain'];
        if ($type === 'auto') {
            $this->prefix = "//{$domain}";
        } elseif (in_array($type, ['http', 'https'])) {
            $this->prefix = "{$type}://{$domain}";
        } else throw new Exception('未配置腾讯云COS访问域名哦');
    }

    /****************************************************   读取配置信息 end  *************************************************************/
```







## 替换一个函数

```php
/**
 * 获取文件当前URL地址
 * @param string $name 文件名称
 * @param boolean $safe 安全模式
 * @param null|string $attname 下载名称
 * @return string
 */
public function url(string $name, bool $safe = false, ?string $attname = null): string
{
    return "{$this->prefix}.{$this->point}/{$this->delSuffix($name)}{$this->getSuffix($attname,$name)}";//自己
    return "{$this->prefix}/{$this->delSuffix($name)}{$this->getSuffix($attname,$name)}";
}
```







## txoss文件

暂无测试别的是否有问题 只测试前端展示问题 

```php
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
```











## upload() 函数需修改

修改文件地址:

vendor\thinkcmf\cmf\src\lib\Upload.php

```php
//上传文件地址(目前两个不会有问题)
$alioss_config = cmf_get_plugin_config('Oss');
$base_dir      = !empty($alioss_config) ? $alioss_config['dir'] . '/' : '';
if ($base_dir == '/') {
    $alioss_config = cmf_get_plugin_config('Txoss');
    $base_dir      = !empty($alioss_config) ? $alioss_config['dir'] . '/' : '';
}
```





































