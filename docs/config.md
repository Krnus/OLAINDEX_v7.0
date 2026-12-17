# 关键配置

> 本页说明运行期的关键配置项与 `.env` 模板，对应仓库根目录 `README.md` 拆分出的原第 5、6 节；部署步骤见[部署安装](install.md)。

## 5. 关键配置说明

### 5.1 环境变量

| 变量 | 作用 | 说明 |
| --- | --- | --- |
| `APP_NAME` | 站点名称 | 显示在页面标题与后台 |
| `APP_ENV` | 运行模式 | 生产固定 `production` |
| `APP_KEY` | 加密密钥 | 由 `php artisan key:generate` 生成，丢失将导致会话与加密数据失效 |
| `APP_DEBUG` | 调试开关 | 生产必须 `false`，否则异常页会暴露路径与配置 |
| `APP_URL` | 站点根地址 | **必须含端口**；同时决定 OAuth 回调地址 |
| `REPORT_DEPRECATIONS` | 弃用警告开关 | 在 `bootstrap/app.php` 中经 `getenv()` 读取，早于 `.env` 加载；只在通过系统环境变量或 FPM `env[]` 注入 `true` 时生效，未注入时默认屏蔽 `E_DEPRECATED` |
| `LOG_CHANNEL` | 日志通道 | 建议 `daily` |
| `DB_CONNECTION` | 数据库驱动 | MySQL 部署填 `mysql` |
| `CACHE_DRIVER` | 缓存驱动 | `file` 满足单机使用；并发升高可切 `redis` |
| `SESSION_DRIVER` | 会话驱动 | 同上 |
| `SESSION_SECURE_COOKIE` | 仅 HTTPS 传输 Cookie | 启用 HTTPS 后置 `true` |
| `QUEUE_CONNECTION` | 队列驱动 | 本项目未使用队列，保持 `sync` |
| `API_ALLOW` | API 白名单 | 由 `config/olaindex.php` 读取，命中列表的 IP 免于 `api` 路由限流计数；逗号分隔、不加空格。旧模板中的 `API_LIMIT` 已不被代码读取 |
| `PROXY` | 出站代理 | 访问 Graph API 受限时填写，如 `http://127.0.0.1:7890` |

### 5.2 后台可配置项（`settings` 表）

| 配置 | 说明 |
| --- | --- |
| `main_theme` | 主题，`default` 或 `mdui` |
| `cache_expires` | Graph API 结果缓存时长（分钟） |
| `single_account_mode` | 是否仅启用单账号 |
| `encrypt_path` | 需要密码访问的目录 |
| `stats_code` | 页尾统计代码（支持原始 HTML，谨慎配置） |

### 5.3 多环境机制

`bootstrap/app.php` 在非 CLI 场景下会尝试加载 `env/<HTTP_HOST>.env`（`HTTP_HOST` 中的 `.`、`:`、`@` 会被替换为 `_`）。同一台服务器部署多域名时，可将各自配置放入 `env/` 目录；该目录需在 `.gitignore` 之外妥善保管，且不要对多环境站点执行 `config:cache`。

### 5.4 目录约定

| 路径 | 说明 |
| --- | --- |
| `public/` | 唯一对外暴露目录，含入口 `index.php` 与静态资源 |
| `storage/logs/` | 应用日志，后台 `/admin/logs` 可查看 |
| `storage/framework/` | 缓存、会话、视图编译产物，需可写 |
| `bootstrap/cache/` | 配置与路由缓存，需可写 |
| `env/`（可选） | 多域名环境配置目录 |

## 6. .env 配置模板

仓库根目录的 [`.env.example`](../.env.example) 即为完整模板，所有值均为占位符，复制为 `.env` 后按需修改。

### 6.1 文件位置与目录结构

以默认部署目录 `/www/wwwroot/olaindex` 为例，与 `.env` 相关的文件路径如下：

```text
/www/wwwroot/olaindex/
├── .env.example              # 模板文件，随仓库提交，仅含占位符
├── .env                      # 生效文件，由模板复制生成，被 .gitignore 忽略
├── env/                      # 多域名环境目录（可选）
│   └── <HTTP_HOST>.env       # 如 example_com.env；点号 / 冒号 / @ 替换为下划线
├── bootstrap/
│   ├── app.php               # 决定加载哪个 env 文件；用 getenv() 读 REPORT_DEPRECATIONS
│   └── cache/                # 配置与路由缓存，需可写
├── config/
│   └── olaindex.php          # 读取 API_ALLOW 白名单
├── public/                   # DocumentRoot，唯一对外暴露目录
└── storage/
    ├── logs/                 # LOG_CHANNEL=daily 时的日志落盘位置
    └── framework/            # 缓存 / 会话 / 视图编译产物，需可写
```

`.env` 与 `env/` 均不入库，仓库内只保留 `.env.example`。

### 6.2 加载顺序

1. `env/<HTTP_HOST>.env`：非 CLI 场景下，`bootstrap/app.php` 检测到该文件存在时，先把环境目录切到 `env/`，再加载该文件；
2. 根目录 `.env`：上述文件不存在时的默认加载目标；
3. 进程环境变量 / PHP-FPM `env[]`：`REPORT_DEPRECATIONS` 只认这一层，写进 `.env` 无效。

> 多域名站点不要执行 `php artisan config:cache`，否则切换域名时不会重新加载对应的 `env/*.env`。

### 6.3 模板全文

```dotenv
# ==============================================================================
# OLAINDEX 环境配置模板
# 适用环境: Ubuntu 26.04.1 LTS / PHP 8.5.9 / MySQL 9.7 / Laravel 13.47.0
# ------------------------------------------------------------------------------
# 使用方式:
#   1) cp .env.example .env
#   2) php artisan key:generate
#   3) 按实际环境修改 DB_* 与 APP_URL
#   4) php artisan migrate --seed --force
# ------------------------------------------------------------------------------
# 注意:
#   - 本文件中所有值均为占位符, 不含任何真实口令或密钥
#   - .env 已被 .gitignore 忽略, 禁止将生产配置提交到版本库
#   - 生产环境请 chmod 600 .env 并 chown www:www .env
# ==============================================================================

# ------------------------------------------------------------------------------
# 应用基础
# ------------------------------------------------------------------------------
APP_NAME=OLAINDEX
APP_ENV=production
# 留空, 由 php artisan key:generate 生成
APP_KEY=
APP_DEBUG=false
# 必须与实际访问地址完全一致(协议 + 域名/IP + 端口)
# 该值决定 OneDrive OAuth 回调地址, 填错会导致账号绑定失败
APP_URL=http://your-domain.example.com:8080
# 静态资源 CDN 前缀, 留空则使用 APP_URL
ASSET_URL=

# ------------------------------------------------------------------------------
# 报错与日志
# ------------------------------------------------------------------------------
# 该值在 bootstrap/app.php 中通过 getenv() 读取, 早于 .env 加载
# 仅在通过系统环境变量 / PHP-FPM env[] 显式注入 "true" 时生效
# 未注入时默认屏蔽 PHP 8.4+ 的 E_DEPRECATED 警告
REPORT_DEPRECATIONS=false
# 可选值: single / daily / stack / syslog / errorlog
LOG_CHANNEL=daily

# ------------------------------------------------------------------------------
# 数据库 (MySQL 9.7)
# ------------------------------------------------------------------------------
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=olaindex
DB_USERNAME=olaindex
DB_PASSWORD=your-database-password

# ------------------------------------------------------------------------------
# 会话 / 缓存 / 队列
# ------------------------------------------------------------------------------
# 驱动可选: file / redis (单机小流量用 file 即可)
CACHE_DRIVER=file
CACHE_PREFIX=olaindex_cache
SESSION_DRIVER=file
SESSION_LIFETIME=120
# 站点启用 HTTPS 后改为 true, 防止 Cookie 明文传输
SESSION_SECURE_COOKIE=false
# 可选值: sync / database / redis
QUEUE_CONNECTION=sync

# ------------------------------------------------------------------------------
# Redis (仅当 CACHE_DRIVER / SESSION_DRIVER 切换为 redis 时需要)
# ------------------------------------------------------------------------------
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# ------------------------------------------------------------------------------
# API 访问白名单
# ------------------------------------------------------------------------------
# 由 config/olaindex.php 读取: config('olaindex.api.allow_list')
# 命中白名单的 IP 免于 api 路由的限流计数, 多个 IP 用英文逗号分隔且不加空格
# 注意: 旧模板中的 API_LIMIT 已不被代码读取, 请勿再使用
API_ALLOW=127.0.0.1

# ------------------------------------------------------------------------------
# 出站代理 (可选, 用于访问 Microsoft Graph API)
# ------------------------------------------------------------------------------
# 形如 http://127.0.0.1:7890 或 socks5h://127.0.0.1:1080, 留空表示直连
PROXY=
```
