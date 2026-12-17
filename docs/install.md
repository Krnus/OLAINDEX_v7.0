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

本节把手工步骤映射到面板界面，产物与手工部署一致；菜单文字随版本变化，按功能对应即可。

| 手工步骤 | LeePanel 中的对应位置 | 要点 |
| --- | --- | --- |
| 4.1 / 4.4 | 内置终端 | 系统依赖、PHP 扩展、Composer 仍需手工安装，面板不代为处理 |
| 4.2 | 服务管理 + 内置终端 | PHP 列表含 8.5 直接选；最高只到 8.4 时按编译安装 PHP 8.5.9 编译到 `/usr/local/php/8.5.9` |
| 4.5 | MySQL 页 | 新建库 `olaindex` 与同名用户，主机选 `localhost` |
| 4.3 | 文件管理（SFTP） | 上传发布包到 `/www/wwwroot/olaindex` 后解压，支持 zip / tar.gz；或终端 `git clone` |
| 4.11 | 站点管理 | 根目录 / 运行目录指向 `/www/wwwroot/olaindex/public`，PHP 版本选 8.5，伪静态填下方规则 |
| 4.6 / 4.7 | 内置终端 | 复制 `.env` 后生成 `APP_KEY`、执行迁移与种子 |
| SSL | SSL 页 | Let's Encrypt 需域名已解析且 80 端口外部可达 |
| 端口 | 站点管理 / 防火墙 | 面板默认生成 80/443 vhost；沿用 8080 需改 `listen` 并放行防火墙 |

伪静态（Rewrite）规则：

```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

面板经 SSH 执行命令，`php` 未必指向 8.5.9，初始化请用全路径：

```bash
cd /www/wwwroot/olaindex
cp .env.example .env
# 编辑 .env：APP_URL（含端口）、DB_*、API_ALLOW
/usr/local/php/8.5.9/bin/php artisan key:generate
/usr/local/php/8.5.9/bin/php artisan migrate --seed --force
chown -R www:www /www/wwwroot/olaindex storage bootstrap/cache
chmod 600 .env
```

若面板未识别自定义编译的 PHP，把站点 vhost 中的 `fastcgi_pass` 指向 `unix:/run/php/php8.5.9-fpm.sock` 即可。注意事项：

- LeePanel 发布于 2026 年 7 月，仍处早期阶段；在已有业务的服务器上操作前先做快照备份。
- 面板命令以 `root` 执行，应用侧权限仍需收紧：属主 `www:www`、`.env` 为 `600`。
- 面板不改变多环境机制，仍不要执行 `php artisan config:cache`。

## Docker（当前不建议使用）

仓库内 `Dockerfile` 仍为上游的 `php:7-cli-alpine` 版本，未随本次升级更新，**不建议用于 PHP 8.5 / Laravel 13 部署**。如需容器化，请将基础镜像调整为 `php:8.5-fpm` 并重新安装依赖，再参照本文的 Nginx 与 `.env` 配置完成初始化。
