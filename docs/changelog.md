# Changelog

以下「上游版本」部分为 OLAINDEX 上游仓库的历史记录，保留原文；最上方的环境升级记录对应本仓库当前版本。

## 2026.12 环境升级（基于上游 v6.0）

运行环境与依赖升级：

- 运行环境升级为 Ubuntu 26.04.1 LTS + Nginx 1.30.8 + PHP 8.5.9（`php8.5.9-fpm`）+ MySQL 9.7.4.1
- 框架升级：Laravel 8 → Laravel 13.47.0；`composer.json` 要求 `php: ^8.5`
- 依赖升级：`hashids/hashids ^5.1`、`laravel/tinker ^3.0`、`microsoft/microsoft-graph ^2.56`、`php-curl-class/php-curl-class ^13.1`、`rap2hpoutre/laravel-log-viewer ^3.1`、`league/commonmark ^2.7`、`laravel/helpers ^1.10`、Composer 2.11.4
- 移除不兼容依赖：`barryvdh/laravel-debugbar`、`barryvdh/laravel-ide-helper`、`overtrue/laravel-lang`

代码适配：

- 登录逻辑适配（`app/Http/Controllers/Auth/LoginController.php`），保留 5 次失败锁定
- 反向代理适配（`app/Http/Middleware/TrustProxies.php`）
- 请求限流中间件注册调整（`app/Http/Kernel.php`）
- 时区与本地化配置调整（`config/app.php`）

配置与部署变更：

- **不再使用** `composer run install-app` / `php artisan install`：仓库不含 `install/data/database.sample.sqlite`，命令会失败，且会覆盖 `.env` 并写入 `config:cache`
- `API_LIMIT` 已失效，改为 `API_ALLOW` 白名单（`config/olaindex.php`）
- `.env.example` 重写为占位符模板，覆盖 `APP_URL`、`DB_*`、`API_ALLOW`、`PROXY`、`SESSION_SECURE_COOKIE` 等
- 明确多环境部署（`env/<host>.env`）不可执行 `php artisan config:cache`
- 补全 `.env` 模板的文件位置与目录结构（模板 / 生效文件 / `env/` 多环境目录）、三档加载顺序
- 新增 LeePanel 桌面端面板部署说明（SSH 直连、零服务端安装），与手工部署步骤一一对应
- 文档全面对齐新版本：重写 [部署安装](install.md)、[环境要求](env.md)、[Q&A](question.md)；校订 [账号申请](apply.md)、[开放接口](api.md)、[其它配置](other.md)
- 文档按主题拆分：根目录 `README.md` 精简为入口与索引，配置与 `.env` 模板独立为 [关键配置](config.md)，运维与安全独立为 [运维与安全](maintenance.md)，升级改动与已知限制独立为 [升级与已知限制](upgrade.md)；[部署安装](install.md) 不再重复模板全文
- 删除 README 与文档站中「本项目受 oneindex 启发」「JetBrains 提供的开源工具支持」相关表述

已知限制：

- 仓库内 `Dockerfile` 仍为上游 `php:7-cli-alpine`，不建议用于本版本
- 未编译 `gd` 扩展，缩略图/图片处理能力不可用
- 缓存与会话默认 `file` 驱动，仅适合单机

```
   ____  __    ___    _____   ______  _______  __
  / __ \/ /   /   |  /  _/ | / / __ \/ ____/ |/ /
 / / / / /   / /| |  / //  |/ / / / / __/  |   /
/ /_/ / /___/ ___ |_/ // /|  / /_/ / /___ /   |
\____/_____/_/  |_/___/_/ |_/_____/_____//_/|_|
```

## 2020.12 v6.0

- 简化功能
- 修复已知问题
- 添加目录搜索功能（不调用接口）
- 优化加密、隐藏功能
- 更完善的路径模式
- 新增短链模式，方便分享
- 资源预加载，加速访问

## 2020.06 v5.0

- 简化功能，专注浏览
- 支持多账号

## 2019.06 v4.0

- 搜索功能增强(前台可搜索、后台设置搜索频次)
- 目录额外功能优化（文件隐藏、加密）
- 文件排序功能加强
- 静态资源CDN更换
- 路径优化（可自定义兼容模式）
- 后台刷新任务执行
- 整合部分命令
- 上传、搜索频次设置
- 更换信息存储为数据库存储

## 2019.03

- 添加前端排序 orderBy={field},asc 正序
             orderBy={field},desc 倒序
- field 支持 id/name/size/lastModifiedDateTime

- 优化长视频401问题


## 2019.01.27

- 添加链接排序 orderBy={field},asc 正序
             orderBy={field},desc 倒序
- field 支持 id/name/size/lastModifiedDateTime

## 2018.12.22

- 优化防盗链，前端代码压缩优化

## 2018.12.20

- 优化加密逻辑，可指定加密选项

## 2018.12.18

- 更新加密目录逻辑，支持递归加密，层级由下到上

## 2018.12.12 / v3.2.1

- 优化缩略图显示
- 优化页面打开速度
- 添加后台调试日志查看

## 2018.12.07

- fix curl:35 错误
```
{"code":35,"msg":"SSL connect error: OpenSSL SSL_connect: SSL_ERROR_SYSCALL in connection toxxx:443"}
```
- 添加多主题

## 2018.12.06

- 更换核心请求类，优化报错显示

## 2018.12.04

- 添加批量获取下载链接 
- 优化请求响应

## 2018.12.01

- 添加任务调度
- 添加命令行缓存目录

## 2018.11.25 / v3.2

- 不再兼容 `3.2` 以下升级

## 2018.11.19

- 命令行添加文件目录列表功能
- 命令行添加搜索文件功能
- 命令行添加登录功能

## 2018.11.19

- 自定义页脚版权区
- 可使用 https://olaindex.ningkai.wang 进行中转，此中转可不再强制使用https

## 2018.11.16

- 优化账户绑定流程，后台可直接解绑、绑定(建议重新绑定账号)

## 2018.11.15

- 安装流程优化，支持及时重置。

## 2018.11.11 / v3.1.1

 - 升级3.1.1 支持世纪互联账号
 - 增强命令行 `php artisan od:command` 查看全部命令行命令
 - 图床显示优化

## 2018.11.02 to 11.09 / v3.1

- 重构部分接口逻辑，减少composer依赖
- 添加离线下载（个人版）
- 添加文件的基础操作（移动复制）
- 添加文件的直连分享
- 修改重置账户代码 查看命令行 `php artisan list od` 具体命令行操作帮助，例如： `php artisan od:upload -h`
- 命令行上传文件，支持分片上传
- 添加命令行操作支持

## 2018.10.28 / v3.0

- 抛弃数据库，数据json格式保存

## 2018.10.20 / v2.0

- 全新路径显示(原先模式的图床路径会失效，请谨慎升级)

## 2018.10.16 / v1.2

- 支持dash视频流播放（理论支持大多数视频）

## 2018.10.15 / v1.1

- 加入防盗链


## 2018.10.10 / v1.0
- 安装流程优化；
