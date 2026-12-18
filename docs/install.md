# 部署安装

以下步骤以 **Ubuntu 26.04.1 LTS + Nginx + `php8.5.9-fpm`**、部署目录 `/www/wwwroot/olaindex` 为例，对应仓库根目录 `README.md` 第 4 节。命令中的域名、IP、口令均为占位符，请替换为实际值。

> ⚠️ 本版本**不支持** `composer run install-app` / `php artisan install`：仓库已不含 `install/data/database.sample.sqlite`，命令会因缺少该文件直接退出，同时会复制模板覆盖 `.env` 并写入 `config:cache`，与 MySQL 多环境部署冲突。请按本文手动完成初始化。

## 安装系统依赖

```bash
sudo apt update
sudo apt install -y nginx mysql-server git unzip curl \
  build-essential pkg-config autoconf bison re2c \
  libxml2-dev libsqlite3-dev libcurl4-openssl-dev libonig-dev libssl-dev \
  libpng-dev libjpeg-dev libwebp-dev libzip-dev
```

## 编译安装 PHP 8.5.9

Ubuntu 官方源不提供 PHP 8.5，需源码编译（也可使用第三方 PPA，但需自行确认版本一致）。编译配置摘要：

```bash
./configure --prefix=/usr/local/php/8.5.9 \
  --with-config-file-path=/usr/local/php/8.5.9/etc \
  --enable-fpm --with-fpm-user=www --with-fpm-group=www --with-fpm-systemd \
  --with-openssl --with-curl --with-zlib --enable-mbstring --enable-bcmath \
  --enable-ctype --enable-tokenizer --enable-xml --enable-fileinfo --enable-sockets \
  --with-pdo-mysql=mysqlnd --with-mysqli=mysqlnd --enable-opcache \
  --with-libdir=lib/x86_64-linux-gnu
# 需要图片处理时追加: --with-gd --with-freetype --with-jpeg --with-webp
make -j"$(nproc)"
sudo make install
```

编译完成后：

1. 复制 `php.ini-production` 到 `/usr/local/php/8.5.9/etc/php.ini`，按 [环境要求 · php.ini 建议参数](env.md#phpini-建议参数) 调整。
2. 配置 PHP-FPM 进程池（默认 `www.conf`），按 [环境要求 · PHP-FPM 进程池](env.md#php-fpm-进程池1-核--950mb-参考) 调整。
3. 将 `php-fpm.service` 注册为 systemd 服务并设为开机自启，确认 socket 路径为 `/run/php/php8.5.9-fpm.sock`。
4. 将 `php` 加入 `PATH`（如 `ln -s /usr/local/php/8.5.9/bin/php /usr/local/bin/php`），以便 Composer 与 artisan 使用同一版本。

```bash
php -v          # 应输出 PHP 8.5.9
php -m          # 确认所需扩展均已加载
```

## 获取代码

```bash
sudo mkdir -p /www/wwwroot
cd /www/wwwroot
# 方式一：从上游克隆后切换到本仓库
git clone https://github.com/WangNingkai/OLAINDEX.git olaindex
# 方式二：直接上传本仓库代码到 /www/wwwroot/olaindex
```

注意：`git clone` 得到的是上游代码。本仓库的 PHP 8.5 / Laravel 13 适配（`composer.json`、`app/Http/Controllers/Auth/LoginController.php`、`app/Http/Middleware/TrustProxies.php`、`app/Http/Kernel.php` 等）需一并以本仓库内容为准，否则会在旧依赖上安装失败。

## 安装 Composer 依赖

```bash
cd /www/wwwroot/olaindex
composer install --no-dev --optimize-autoloader
# 国内网络可先设置镜像
# composer config -g repo.packagist composer https://mirrors.aliyun.com/composer
```

`composer.json` 已锁定关键依赖：`laravel/framework ^13.0`、`microsoft/microsoft-graph ^2.56`、`hashids/hashids ^5.1`、`laravel/tinker ^3.0`、`php-curl-class/php-curl-class ^13.1`、`rap2hpoutre/laravel-log-viewer ^3.1`、`league/commonmark ^2.7`、`laravel/helpers ^1.10`。

## 创建数据库

```bash
sudo mysql -uroot -p
```

```sql
CREATE DATABASE olaindex CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'olaindex'@'localhost' IDENTIFIED BY 'your-database-password';
GRANT ALL PRIVILEGES ON olaindex.* TO 'olaindex'@'localhost';
FLUSH PRIVILEGES;
```

MySQL 9 默认使用 `caching_sha2_password`，PHP 8.5 的 mysqlnd 已原生支持，无需降级认证插件。

## 配置 .env

```bash
cd /www/wwwroot/olaindex
cp .env.example .env
```

至少修改以下三项，其余保持模板默认即可（完整说明见 [关键配置](config.md)）：

- `APP_URL`：填写实际访问地址，**必须带协议与端口**，例如 `http://your-domain.example.com:8080`。该值同时用于生成 OneDrive OAuth 回调地址，填错会导致账号绑定失败。
- `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD`：与上一步创建的库和用户一致。
- `API_ALLOW`：需要免限流的出口 IP。

## 生成密钥并初始化数据库

```bash
cd /www/wwwroot/olaindex
php artisan key:generate
php artisan migrate --seed --force
```

补充说明：

- 迁移共 5 个文件：`users`、`settings`、`accounts`、`short_urls`、`accounts` 配置列。
- 种子数据会创建默认管理员：**账号 `admin` / 密码 `123456`**，首次登录后必须立即修改。
- 本版本**不再包含**旧版 SQLite 安装包（`install/data/database.sample.sqlite` 已不存在），因此 `composer run install-app` / `php artisan install` 会因缺少该文件而直接退出；且该命令会复制模板覆盖 `.env` 并写入 `config:cache`，与 MySQL 多环境部署冲突，**请勿使用**。

## 目录权限

```bash
cd /www/wwwroot/olaindex
chown -R www:www .
find . -type d -exec chmod 755 {} \;
find . -type f -exec chmod 644 {} \;
chmod -R 775 storage bootstrap/cache
chmod 600 .env
chown www:www .env
```

不要使用 `chmod -R 777`。`storage`、`bootstrap/cache` 必须对 `www` 可写，否则会出现空白页或 500。

## 配置 php.ini 与 PHP-FPM

按 [环境要求 · php.ini 建议参数](env.md#phpini-建议参数) 与 [环境要求 · PHP-FPM 进程池](env.md#php-fpm-进程池1-核--950mb-参考) 修改配置，随后重启：

```bash
sudo systemctl restart php8.5.9-fpm    # 服务名以实际注册的名称为准
```

## Nginx 站点配置

```nginx
server {
    listen 8080;
    server_name your-domain.example.com;

    root /www/wwwroot/olaindex/public;
    index index.php index.html;

    charset utf-8;
    client_max_body_size 64m;
    server_tokens off;

    add_header X-Content-Type-Options nosniff;
    add_header X-Frame-Options SAMEORIGIN;
    add_header Referrer-Policy strict-origin-when-cross-origin;

    gzip on;
    gzip_comp_level 5;
    gzip_min_length 1k;
    gzip_types text/plain text/css application/javascript application/json image/svg+xml;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~* \.(css|js|png|jpg|jpeg|gif|svg|ico|woff2?)$ {
        expires 30d;
        add_header Cache-Control "public";
        access_log off;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.5.9-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_buffer_size 32k;
        fastcgi_buffers 8 32k;
        fastcgi_busy_buffers_size 64k;
        fastcgi_read_timeout 60s;
        include fastcgi_params;
    }

    # 拦截敏感文件
    location ~ /\.(?!well-known) { deny all; }
    location ~* /(composer\.(json|lock)|package\.json|artisan|\.env.*|.*\.(bak|sql|log|sqlite))$ { deny all; }
}
```

使用宝塔等面板时，将上述规则映射为面板配置项即可，务必保证：运行目录为 `public`、伪静态为 `try_files` 规则、PHP 版本选择 8.5 且 socket 指向 `php8.5.9-fpm.sock`。

### Apache 配置（可选）

Apache 亦可用于部署，需开启 `mod_rewrite` 并将 `DocumentRoot` 指向 `public`，`public/.htaccess` 已内置 Laravel 默认重写规则。虚拟主机需允许 `.htaccess` 生效：

```apache
<Directory /www/wwwroot/olaindex/public>
    AllowOverride All
    Require all granted
</Directory>
```

## 完成站点初始化

1. 访问 `http://your-domain.example.com:8080/login`，使用 `admin / 123456` 登录。
2. 进入 `/admin` 修改管理员密码。
3. 在 Azure 门户注册应用（Microsoft Graph，`Files.ReadWrite.All`、`offline_access`、`User.Read`），将重定向 URI 设为 `APP_URL/callback`，例如 `http://your-domain.example.com:8080/callback`。
4. 进入 `/admin/install` 填写 `accountType`（`com` 国际版 / `cn` 世纪互联）、`clientId`、`clientSecret`、`redirectUri`，保存后执行绑定，浏览器跳转完成授权后回到 `/callback`。
5. 绑定成功后访问站点根路径即可看到目录。若返回「尚未设置账号！」，说明账号尚未完成绑定或未设为主账号。

应用注册细节见 [账号申请](apply.md)。

## 生产缓存（可选）

```bash
php artisan route:cache
php artisan view:cache
```

**不要执行 `php artisan config:cache`**：`bootstrap/app.php` 支持按 `HTTP_HOST` 加载 `env/<host>.env` 的多环境机制，而 `config:cache` 在 CLI 下不会加载宿主环境文件，缓存后所有域名会共用根目录 `.env` 的配置。需要清理缓存时使用 `php artisan config:clear`、`php artisan cache:clear`、`php artisan view:clear`。

## 配置与运维

本页只保留部署必需的步骤。以下内容已拆分到独立文档，避免重复维护：

- `.env` 模板全文、文件位置结构、加载顺序与逐项变量说明、后台可配置项、目录约定：见[关键配置](config.md)；
- 日常运维命令与安全加固要点：见[运维与安全](maintenance.md)；
- 升级改动与已知限制：见[升级与已知限制](upgrade.md)。

## LeePanel 面板部署（可选）

[LeePanel](https://github.com/zhongguomeng/LeePanel) 是开源的 Linux 服务器管理面板桌面端（Tauri 2 + React），所有操作由本地客户端经 SSH 在服务器上执行，服务器侧不安装面板代码、不额外开放 8888 等面板端口。支持 Windows 10/11、macOS 12+、Linux x64/arm64，已在 Ubuntu / Debian 验证。

本节是**纯界面操作**版流程：全程在面板里点完，不需要在服务器终端输入命令，也不需要在服务器上安装 Composer。起点固定为「发布包已上传并解压到站点目录」，下文以 `/www/wwwroot/olaindex` 为例；菜单文字随版本变化，按功能对应即可。

### 前置条件

- Nginx、MySQL、PHP 8.5 FPM 已在装机阶段装好，面板「服务管理」里能看到并重启它们（这两步仍属服务器初始化，见前文「安装系统依赖」「编译安装 PHP 8.5.9」）。
- 发布包**已自带 `vendor/`**：本仓库 `dev` 分支已提交完整依赖，直接下载仓库压缩包上传解压即可，无需 `composer install`。
- 域名 A 记录已指向本机、80 端口外部可达，否则 Let's Encrypt 无法签发。

### 第 1 步｜核对目录层级

打开**文件管理**，进入 `/www/wwwroot/olaindex/`，确认 `public/index.php` 出现在哪一层：

| 实际结构 | 处理方式 |
| --- | --- |
| `olaindex/public/index.php`、`olaindex/.env`、`olaindex/vendor/` | 层级正常，直接进第 2 步 |
| `olaindex/OLAINDEX-v7.0/public/...`（多套了一层） | 二选一：① 用文件管理把内层所有文件/目录**批量移动**到 `olaindex/` 根；② 不动结构，第 5 步建站时把根目录直接指向内层 `public` |

同时确认三样东西在位：`vendor/` 内有文件、`storage/` 目录存在、`.env.example` 存在。

### 第 2 步｜准备 `.env`

全程在文件管理里完成：

1. 把 `.env.example` **复制**一份并重命名为 `.env`；若发布包已带 `.env`，跳过复制直接编辑。
2. 用内置编辑器打开，改动至少包含：

```ini
APP_ENV=production
APP_DEBUG=false
APP_URL=https://你的域名
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=olaindex
DB_USERNAME=olaindex
DB_PASSWORD=你设置的强密码
```

3. `APP_KEY` 必须非空，格式为 `base64:` 加 44 位 base64 字符，例如 `base64:Am+xtbXsutFszbJHKFZ3rUVbmQ9TtL2kkb9I4/gm6ys=`，可直接使用这段。该值用于加密 OneDrive 令牌，**部署后不要更换**，否则已绑定的账号需要重新授权。

`APP_URL` 必须带协议；要上 HTTPS 就写 `https://`。

### 第 3 步｜设置权限

文件管理 → 权限管理：

- 目录 `755`、文件 `644`，递归执行一次
- 属主 / 属组设为 `www:www`（与 PHP-FPM 进程用户一致）；面板没有属主项时，单独把 `storage`、`bootstrap/cache` 设为 `777` 兜底
- `.env` 单独设为 `600`

### 第 4 步｜建库并导入表结构

**数据库**页：

1. 新建数据库 `olaindex`，字符集 `utf8mb4`、排序 `utf8mb4_unicode_ci`
2. 新建同名用户 `olaindex`，主机 `localhost`，密码与 `.env` 的 `DB_PASSWORD` 一致，授予该库全部权限
3. **导入 SQL**：上传并导入仓库内的 `storage/install/data/olaindex.sql`，其中包含全部表结构与初始管理员

面板里没有 artisan 入口，`php artisan migrate --seed` 只能用这个 SQL 文件替代。**跳过这一步，访问站点会直接报「表不存在」。**

导入后的初始管理员为 `admin` / `123456`，登录后第一件事是改密码。

### 第 5 步｜新建站点

**站点管理 → 新建站点**：

| 配置项 | 填写内容 |
| --- | --- |
| 域名 | 你的域名，需要 www 时一并加上 |
| 网站目录 | `/www/wwwroot/olaindex` |
| 运行目录 | `public` |
| PHP 版本 | 8.5 |
| 伪静态 / 重写规则 | `location / { try_files $uri $uri/ /index.php?$query_string; }` |

保存后启用站点，再到**服务管理**里重载 Nginx。

若面板没识别自定义编译的 PHP 8.5，在站点配置里把 `fastcgi_pass` 指向 `unix:/run/php/php8.5.9-fpm.sock`。

### 第 6 步｜证书与端口

- **SSL 管理 → Let's Encrypt**：域名解析生效且 80 端口可达才能签发，签完开启强制 HTTPS
- **防火墙**：放行 `22`、`80`、`443`

### 第 7 步｜验收

1. 打开 `https://你的域名/admin/install`，能出安装页说明站点、重写与 PHP-FPM 全部通了
2. 填 `accountType`（`com` 国际版 / `cn` 世纪互联）、`clientId`、`clientSecret`、`redirectUri`（`https://你的域名/callback`），保存后点绑定完成授权
3. Azure 应用里注册的重定向 URI 必须是 `https://你的域名/callback`，细节见[账号申请](apply.md)
4. 传一个小文件验证 `storage` 可写；面板监控里看负载与错误日志是否正常
5. 后台「设置」里补齐站点名称、目录索引等配置（`settings` 表初始为空）

最容易卡住的三处：根目录没指到 `public`（404 或目录列表）、SQL 未导入（500 报表不存在）、`storage` 不可写（白屏）。

### 与手工步骤的对应关系

| 手工步骤 | 面板中的对应位置 | 说明 |
| --- | --- | --- |
| 安装系统依赖 / 编译 PHP 8.5.9 | 服务管理 | 装机阶段完成，面板只负责选用与重启 |
| 获取代码 | 文件管理（SFTP） | 上传自带 `vendor/` 的发布包后解压 |
| 安装 Composer 依赖 | — | `dev` 分支已含 `vendor/`，本流程不需要 |
| 创建数据库 | MySQL 页 | 建库建用户，导入 `storage/install/data/olaindex.sql` |
| 配置 `.env` / 生成密钥 | 文件管理编辑器 | 手动填 `APP_KEY`，不执行 `key:generate` |
| 目录权限 | 文件管理 → 权限管理 | 属主 `www:www`，`.env` 为 `600` |
| Nginx 站点配置 | 站点管理 | 根目录指向 `public`，填伪静态规则 |
| 完成站点初始化 | 浏览器 | 访问 `/admin/install` 完成 OneDrive 绑定 |

### 注意事项

- LeePanel 发布于 2026 年 7 月，仍处早期阶段；在已有业务的服务器上操作前先做快照备份。
- 面板命令以 `root` 执行，应用侧权限仍需收紧：属主 `www:www`、`.env` 为 `600`。
- 面板不改变多环境机制，`.env` 与 `env/<host>.env` 的加载顺序见[关键配置](config.md)；不要为站点写入 `config:cache` 的缓存产物。

## Docker（当前不建议使用）

仓库内 `Dockerfile` 仍为上游的 `php:7-cli-alpine` 版本，未随本次升级更新，**不建议用于 PHP 8.5 / Laravel 13 部署**。如需容器化，请将基础镜像调整为 `php:8.5-fpm` 并重新安装依赖，再参照本文的 Nginx 与 `.env` 配置完成初始化。
