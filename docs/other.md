# 其它配置

本页汇总后台使用、特殊文件、缓存与升级等日常运维内容。环境与安装请见 [环境要求](env.md) 与 [部署安装](install.md)。

## 后台入口

- 地址：`{APP_URL}/admin`
- 默认账号：**`admin` / `123456`**（由 `UsersTableSeeder` 创建），**首次登录后必须立即修改**。
- 主要功能：

| 入口 | 说明 |
| --- | --- |
| `/admin` | 概览（账号数、文件数等统计） |
| `/admin/config` | 基础设置（站点、主题、缓存、接口、预览、限流等） |
| `/admin/account/list` | 账号列表：设为主账号、改备注、删除（解绑） |
| `/admin/account/config/{id}` | 单账号配置：图床目录、加密目录、隐藏目录、SharePoint |
| `/admin/url/list` | 短链列表 |
| `/admin/logs` | 运行日志（Laravel Log Viewer） |
| `/admin/clear` | 清除应用缓存 |
| `/admin/install`、`/admin/install/apply` | 应用信息填写与账号绑定 |

后台登录带失败次数限制：同一来源连续失败 5 次后会触发锁定（基于 Laravel RateLimiter），请勿用脚本反复尝试。

## 基础设置项

基础设置页对应 `settings` 表中的键，含义如下（默认值来自 `app/Models/Setting.php`）：

| 设置项 | 说明 |
| --- | --- |
| `site_name` | 站点名称，默认 `OLAINDEX` |
| `site_theme` / `main_theme` | 主题，`default`（Bootstrap）或 `mdui`（Material Design） |
| `cache_expires` | 目录缓存有效期（秒），默认 1800 |
| `copyright` | 页脚版权信息 |
| `stats_code` | 统计代码（原样输出到页面） |
| `access_token` | 图床接口访问令牌，见 [开放接口](api.md) |
| `api_limit` | 接口调用频次（次/分钟），默认 10 |
| `open_search` | 是否开启站内搜索 |
| `open_short_url` | 短链模式开关 |
| `open_image_host` | 图床功能开关 |
| `public_image_host` | 图床是否允许公开访问 |
| `image_host_account` | 图床专用账号 ID |
| `single_account_mode` | 路径兼容模式：开启后按路径访问资源，链接形式与旧版兼容 |
| `encrypt_tip` | 加密目录的提示文案 |
| `download_limit` | 下载链接有效期（分钟） |
| `user_limit` | 用户相关限制 |
| `show_image` / `show_video` / `show_dash` / `show_audio` / `show_doc` / `show_code` / `show_stream` | 各类型预览的默认扩展名映射，默认依次为 `png`、`mp4`、`avi`、`mp3`、`doc`、`php`、`text` |

## 单账号配置

在 `/admin/account/config/{id}` 中可设置：

| 字段 | 说明 |
| --- | --- |
| `image_path` | 作为图床账号时的上传目录，默认 `/` |
| `encrypt_path` | 需要密码访问的目录，一行一个（相对 OneDrive 根目录） |
| `hide_path` | 需要完全隐藏的目录，一行一个 |
| `open_sp` / `sp` | SharePoint 站点共享链接与解析出的站点 ID |

加密目录验证通过后会写入 Cookie（有效期 600 秒），期间免重复输入。

## 特殊文件

在 OneDrive 目录中放置以下文件可控制该目录的展示：

| 文件 | 作用 |
| --- | --- |
| `README.md` | 目录说明，支持 Markdown，显示在文件列表上方 |
| `HEAD.md` | 目录头部说明，显示在列表之前（优先级高于 `README.md` 的位置） |

这两种文件可直接在 OneDrive 网页端创建，也可在后台的文件管理入口中创建与更新。若内容未生效，清除缓存后刷新。

## 缓存配置

- 驱动由 `.env` 的 `CACHE_DRIVER` 决定：`file`（默认，单机够用）或 `redis`。
- 目录列表缓存时长由设置项 `cache_expires` 控制，默认 1800 秒；调小会频繁请求 Graph API，调大会延迟反映 OneDrive 侧改动。
- 使用 `file` 驱动时，缓存文件位于 `storage/framework/cache`，需要 `www` 可写；相关框架说明见 [Laravel 缓存文档](https://laravel.com/docs/13.x/cache)。

### 不要执行 `config:cache`

`bootstrap/app.php` 在非 CLI 环境会按 `HTTP_HOST` 尝试加载 `env/<host>.env`，而 `php artisan config:cache` 在 CLI 下不加载宿主环境文件，缓存后所有域名会共用根目录 `.env` 的配置，多环境部署会直接串配置。

- 可用：`php artisan route:cache`、`php artisan view:cache`
- 不可用：`php artisan config:cache`
- 已误执行：`php artisan config:clear`

## 日志与时区

- 应用时区为 `PRC`（`config/app.php`），`php.ini` 建议同时设置 `date.timezone = Asia/Shanghai`，避免日志与 OneDrive 时间戳偏差。
- 日志驱动由 `.env` 的 `LOG_CHANNEL` 决定，建议 `daily`；文件位于 `storage/logs/laravel.log`，后台 `/admin/logs` 可在线查看。
- 建议为 Nginx 与应用日志配置 logrotate（每日切割、保留 14 份、压缩、reload），防止磁盘占满。

## 版本升级

```bash
cd /www/wwwroot/olaindex
cp .env /path/to/backup/.env.$(date +%Y%m%d)      # 备份配置
git pull                                          # 或上传新版本文件
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan route:clear && php artisan view:clear && php artisan cache:clear
php artisan route:cache && php artisan view:cache
```

升级注意：

- 升级前备份 `.env`、数据库与 `storage/app`；
- 从 Laravel 8 / PHP 7.4 升级到本版本时，需同步更新 `composer.json` 依赖（`php ^8.5`、`laravel/framework ^13.0`、`hashids/hashids ^5.1`、`laravel/tinker ^3.0`、`microsoft/microsoft-graph ^2.56` 等），并移除与新版本不兼容的 `barryvdh/laravel-debugbar`、`barryvdh/laravel-ide-helper`、`overtrue/laravel-lang`；
- 旧版本的 `API_LIMIT` 已不再被代码读取，请改用 `API_ALLOW`；
- 迁移完成后检查 `storage`、`bootstrap/cache` 权限与 PHP-FPM socket 路径是否同步为 `php8.5.9-fpm.sock`。

## 安全建议

1. **改默认口令**：`admin / 123456` 仅用于初始化，务必第一时间修改，并设置足够复杂的密码。
2. **关闭调试**：`APP_DEBUG=false`，避免异常页泄露路径与配置。
3. **保护配置文件**：`chmod 600 .env`，`chown www:www .env`；Nginx 中拦截 `.env`、`.git`、`*.sql`、`*.log` 等路径。
4. **限制接口**：设置复杂的 `access_token`，用 `API_ALLOW` 限定来源 IP，避免图床被滥用。
5. **启用 HTTPS**：配置证书后将 `SESSION_SECURE_COOKIE` 置为 `true`，防止会话 Cookie 明文传输。
6. **最小权限**：站点目录属主为 `www`，不要使用 `777`；不要以 root 运行 PHP-FPM。
7. **注意原始 HTML 输出**：`copyright`、`stats_code` 等设置项会原样输出到页面，仅填写可信内容，避免存储型 XSS。
8. **日志与备份**：定期归档日志，定期备份数据库与 `.env`，并对备份目录做访问限制。
