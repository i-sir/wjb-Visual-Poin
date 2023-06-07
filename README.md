WeiAdmin
===============
基于thinkcmf，构建微巨宝内源开发框架

### WeiAdmin主要特性
* 框架协议依旧为`MIT`,让你更自由地飞
* 基于`ThinkPHP 6.0`重构
* API增加Swagger支持
* 增加`.env`环境配置支持



### 已集成插件

- [x] 阿里云存储 oss  <u>composer require aliyuncs/oss-sdk-php</u> 
- [x] Excel导入导出 phpspreadsheet <u>composer require phpoffice/phpspreadsheet</u>
- [x] 微信开发工具包 WeChatDeveloper  <u>composer require zoujingli/wechat-developer</u>
- [x] Pdf生成插件 mpdf  <u>composer require mpdf/mpdf</u>

### 已完成功能

- [x] url美化
- [x] `url()`方法单独维护
- [x] 后台加密码
- [x] 插件功能
- [x] 插件钩子功能
- [x] 补齐相关钩子(action_begin、module_init)
- [x] 迁移behavior到listener
- [x] 应用导航共享
- [x] 应用后台菜单注解
- [x] 应用钩子配置
- [x] 用户操作配置
- [x] URL 规则配置
- [x] 插件和应用的command功能
- [x] 网站安装功能
- [x] `View::share`
- [x] 规范所有`Db::name()`为Model调用
- [x] 单独维护`think-template`,`think-view`
- [x] 单独维护`cmf-route`
- [x] API
- [x] API基顾功能
- [x] API用户基顾功能
- [x] 应用第三方库的支持
- [x] 傻瓜式模板
- [x] 前台模板切换
- [x] 后台多模板机制
- [x] 默认过滤器htmlspecialchars
- [x] 文件上传
- [x] 验证码优化
- [x] Swagger规范
- [x] 强制所有创建，更新，删除操作为POST请求
- [x] 增加基础控制器validateFailError()方法

### 开发手册
https://www.kancloud.cn/manual/thinkphp6_0/1037479

### Git仓库

2. 码云:https://gitee.com/shenzhen-micro-giant/weiadmin.git


### 环境推荐
> php7.2

> mysql 5.7+

> 打开rewrite


### 最低环境要求
> php7.1+

> mysql 5.5+ (mysql5.1安装时选择utf8编码，不支持表情符)

> 打开rewrite

### 安装程序

1. public目录做为网站根目录,入口文件在 public/index.php
2. 配置好网站，请访问http://你的域名



### Swagger
#### 开启swagger
调试模式下访问: http://你的域名/swagger

#### 相关文档
**OpenAPI** (https://www.openapis.org)  
**Swagger-PHP** (https://zircote.github.io/swagger-php/)


### 待优化功能
- [ ] 总结数据库和模型统一使用规范
- [ ] 应用单独配置目录（待定）
- [ ] 移动Model的逻辑方法到Service里

### 更新日志
#### 6.0.0
* 待补充













