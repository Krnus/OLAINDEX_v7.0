# 环境要求

本页对应仓库根目录 `README.md` 第 3 节「运行环境」与第 4.1、4.2、4.9、4.10 节。低于下表最低要求的版本未做兼容性验证。

## 系统组件

| 组件 | 本次验证版本 | 最低要求 | 说明 |
| --- | --- | --- | --- |
| 操作系统 | Ubuntu 26.04.1 LTS（kernel 7.0.0-48-generic） | 任意现代 Linux | Windows / macOS 仅建议用于开发 |
| Web 服务器 | Nginx 1.30.8 | Nginx 1.24+ | 也可使用 Apache（需开启 rewrite） |
| PHP | PHP 8.5.9（NTS，含 OPcache） | **PHP 8.5** | 低版本无法满足 `composer.json` 的 `php: ^8.5` 约束 |
| PHP-FPM | php8.5.9-fpm，socket `/run/php/php8.5.9-fpm.sock` | 与 PHP 同版本 | 运行用户 `www` |
| 数据库 | MySQL 9.7.4.1（MySQL 9.7 LTS） | MySQL 8.0+ | 亦支持 SQLite（仅建议单机测试） |
| 依赖管理 | Composer 2.11.4 | Composer 2.x | 1.x 已停止维护 |
| 框架 | Laravel 13.47.0 | Laravel 13 | 见 `composer.json` |
| 部署目录 | `/www/wwwroot/olaindex` | 任意路径 | **DocumentRoot 必须指向 `public`** |

> ⚠️ Ubuntu 官方源不提供 PHP 8.5，需源码编译或使用可信的第三方 PPA。编译参数见 [部署安装 · 编译安装 PHP 8.5.9](install.md#编译安装-php-859)。

## PHP 扩展

必需（缺失会直接导致安装或运行失败）：

| 扩展 | 用途 |
| --- | --- |
| `openssl` | HTTPS、OAuth、加密 |
| `pdo_mysql` | MySQL 驱动 |
| `mbstring` | 多字节字符串处理 |
| `tokenizer` | Blade 模板编译 |
| `xml` / `dom` | 框架与依赖解析 |
| `ctype` | 框架字符串校验 |
| `json` | JSON 编解码 |
| `bcmath` | 文件大小换算 |
| `curl` | Microsoft Graph API 调用 |
| `fileinfo` | 上传文件类型识别 |

可选：

- `gd`：缩略图、水印等图片处理，当前代码未强制依赖，需要时再编译（追加 `--with-gd --with-freetype --with-jpeg --with-webp`）。
- `opcache`：强烈建议生产环境开启。

安装完成后自检：

```bash
php -v          # 应输出 PHP 8.5.9
php -m          # 确认上表扩展均已在列
```

## 系统依赖包

编译 PHP 与运行 Laravel 所需的软件包：

```bash
sudo apt update
sudo apt install -y nginx mysql-server git unzip curl \
  build-essential pkg-config autoconf bison re2c \
  libxml2-dev libsqlite3-dev libcurl4-openssl-dev libonig-dev libssl-dev \
  libpng-dev libjpeg-dev libwebp-dev libzip-dev
```

## php.ini 建议参数

```ini
date.timezone = Asia/Shanghai        ; 与应用时区 PRC 对齐，避免日志与 OneDrive 时间戳偏差
memory_limit = 256M
upload_max_filesize = 64M            ; 需与 Nginx client_max_body_size 一致
post_max_size = 64M
max_execution_time = 60
max_input_time = 60
expose_php = Off                     ; 不暴露 PHP 版本

; OPcache（生产建议）
opcache.enable = 1
opcache.memory_consumption = 192
opcache.interned_strings_buffer = 16
opcache.max_accelerated_files = 20000
opcache.revalidate_freq = 2
opcache.validate_timestamps = 1
opcache.save_comments = 1
```

修改后需重启 `php8.5.9-fpm`。

## PHP-FPM 进程池（1 核 / 950MB 参考）

```ini
pm = dynamic
pm.max_children = 6
pm.start_servers = 2
pm.min_spare_servers = 2
pm.max_spare_servers = 3
pm.max_requests = 500
request_terminate_timeout = 60s
```

未设置 `request_terminate_timeout` 时，卡住的请求会长期占用 worker，最终耗尽内存。

## 资源参考

本项目在 1 核 / 950MB 内存的实例上可正常服务，但需按上节下调 PHP-FPM 进程数，并为 Composer 安装、编译类操作预留时间与 swap。

## Composer

Composer 2.x 为必需。安装与镜像配置：

```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# 国内网络可切换镜像
composer config -g repo.packagist composer https://mirrors.aliyun.com/composer
```

> 💡 请确保 `composer` 使用的 `php` 即 8.5.9（可用 `composer -V` 与 `php -v` 交叉确认），否则会出现依赖解析结果与实际运行版本不一致。

## 数据库

MySQL 9 默认使用 `caching_sha2_password`，PHP 8.5 的 mysqlnd 已原生支持，无需降级认证插件。建库脚本见 [部署安装 · 创建数据库](install.md#创建数据库)。

## 多环境说明

`bootstrap/app.php` 在非 CLI 场景下会尝试加载 `env/<HTTP_HOST>.env`（`HTTP_HOST` 中的 `.`、`:`、`@` 会被替换为 `_`）。同一台服务器部署多域名时，可将各自配置放入 `env/` 目录；该目录需在 `.gitignore` 之外妥善保管，且**不要对多环境站点执行 `php artisan config:cache`**，详见 [其它配置 · 缓存配置](other.md#缓存配置)。
