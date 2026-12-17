# Q&A

本页为部署与使用中的常见问题。默认环境为 **Ubuntu 26.04.1 LTS + Nginx 1.30.8 + PHP 8.5.9 + `php8.5.9-fpm` + MySQL 9.7.4.1 + Laravel 13.47.0**，部署目录 `/www/wwwroot/olaindex`。若与你的实际路径不同，请相应替换。

## 安装与初始化

### 1. 为什么不能执行 `composer run install-app`？

该脚本实际调用 `php artisan install`，而本版本的初始化命令依赖 `storage/install/data/database.sample.sqlite`，仓库已不再包含该 SQLite 示例库，执行会直接失败。此外该命令会：

- 复制模板覆盖现有 `.env`（导致 `APP_KEY`、数据库口令丢失）；
- 写入 `config:cache`，与 `bootstrap/app.php` 中按 `HTTP_HOST` 加载 `env/<host>.env` 的多环境机制冲突；
- 按 SQLite 方式执行 `migrate --seed`。

因此 MySQL 部署请严格按 [部署安装](install.md) 手动执行 `php artisan key:generate` 与 `php artisan migrate --seed --force`。

### 2. `php artisan migrate` 提示 SQLSTATE 连接失败

依次排查：

1. `.env` 中 `DB_HOST`、`DB_PORT`、`DB_DATABASE`、`DB_USERNAME`、`DB_PASSWORD` 是否正确，`DB_CONNECTION` 是否为 `mysql`；
2. MySQL 是否在运行：`sudo systemctl status mysql`；
3. 用同一账号手工验证：`mysql -uolaindex -p olaindex`；
4. 之前执行过 `config:cache` 会导致 `.env` 修改不生效，执行 `php artisan config:clear` 后重试。

### 3. 站点打开是空白页或 500

按顺序检查：

```bash
tail -n 100 /www/wwwroot/olaindex/storage/logs/laravel.log
tail -n 100 /var/log/nginx/error.log
sudo systemctl status php8.5.9-fpm
```

常见原因：`storage`、`bootstrap/cache` 未对 `www` 用户可写；`.env` 缺失或 `APP_KEY` 为空；Nginx `root` 未指向 `public`；PHP-FPM socket 路径与实际不一致。

### 4. 提示 `The stream or file ".../laravel.log" could not be opened`

目录权限问题，执行：

```bash
cd /www/wwwroot/olaindex
chown -R www:www storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

注意不要用 `chmod -R 777`，会带来安全隐患。

### 5. Nginx 返回 502 Bad Gateway

说明 Nginx 连不上 PHP-FPM，检查：

```bash
ls -l /run/php/php8.5.9-fpm.sock
```

若 socket 不存在，说明 `php8.5.9-fpm` 未启动或未正确注册 systemd 服务；若存在，核对 `fastcgi_pass` 中的路径、socket 属主属组与 Nginx worker 用户是否匹配。

### 6. `composer install` 报 PHP 版本不满足要求

`composer.json` 要求 `php: ^8.5`。请确认 `php -v` 与 `composer -V` 使用的是同一个 PHP 8.5.9 可执行文件；多版本共存时，可用 `/usr/local/php/8.5.9/bin/php /usr/local/bin/composer install` 显式指定解释器。

### 7. 上传文件提示超出大小限制

上传上限由三处共同决定，需同时满足：

- `php.ini`：`upload_max_filesize`、`post_max_size`（建议 64M）；
- Nginx：`client_max_body_size 64m;`；
- 图床接口自身的单文件校验为 4MB（见 [开放接口](api.md)）。

修改后重启 `php8.5.9-fpm` 并 `nginx -s reload`。

## 使用与功能

### 8. 如何给目录设置密码或隐藏目录？

登录后台，进入「账号」→ 对应账号的「配置」（`/admin/account/config/{id}`），在配置项中填写：

- `encrypt_path`：需要密码访问的目录，一行一个，相对 OneDrive 根目录；
- `hide_path`：需要完全隐藏的目录，一行一个；
- `image_path`：作为图床账号时的上传目录，默认 `/`。

保存后访问对应目录即会要求输入密码，验证通过后 10 分钟内免重复输入（Cookie 有效期 600 秒）。

### 9. 路径兼容模式是什么？

开启后对含特殊字符的路径做兼容处理，适用于文件名包含 `#`、`%`、`&` 等字符时出现 404 或解析异常的情况。该开关位于后台「基础设置」，按需开启。

### 10. 短链分享与图床开关在哪里？

两者均在后台「基础设置」中，对应设置项为 `open_short_url`（短链，默认开启）与 `open_image_host`（图床，默认关闭）。开启图床后，可在账号配置中指定 `image_host_account` 作为专用上传账号。

### 11. 如何切换主题？

后台「基础设置」中的主题项（`main_theme` / `site_theme`）可切换 `default`（Bootstrap 风格）与 `mdui`（Material Design 风格）。切换后若样式未更新，执行 `php artisan view:clear` 并强制刷新浏览器缓存。

### 12. 文件无法在线预览

预览能力由扩展名映射决定，映射关系存于设置表：`show_image`（默认 `png`）、`show_video`（`mp4`）、`show_dash`（`avi`）、`show_audio`（`mp3`）、`show_doc`（`doc`）、`show_code`（`php`）、`show_stream`（`text`）。未命中的扩展名会退化为下载链接。

## 性能与网络

### 13. 列表加载慢、Graph API 超时

- 优先检查服务器到 Microsoft Graph 的出站连通性；必要时在 `.env` 中配置 `PROXY`（如 `http://127.0.0.1:7890`）；
- 调大缓存有效期（设置项 `cache_expires`，默认 1800 秒），减少重复请求；
- 生产环境开启 OPcache，并执行 `php artisan route:cache`、`php artisan view:cache`。

### 14. 能否执行 `php artisan config:cache`？

**不建议**。`bootstrap/app.php` 在非 CLI 环境按 `HTTP_HOST` 加载 `env/<host>.env`，而 `config:cache` 在 CLI 下不会加载宿主环境文件，缓存后所有域名会共用根目录 `.env` 的配置。需要缓存时仅使用 `route:cache` 与 `view:cache`；已缓存请用 `config:clear` 清除。

## 维护与排障

### 15. 如何重置已绑定的应用或账号？

推荐做法（安全、不破坏密钥）：

1. 登录后台，进入「账号」，删除目标账号，然后在 `/admin/install` 重新填写应用信息并绑定；
2. `/admin/install/reset` 仅会返回安装表单页面，不会清除已有配置，不能当作「卸载」。

> ⚠️ **不要**用 `composer run uninstall-app`（即 `php artisan uninstall`）来「重置」：该命令会删除 `.env`（连同 `APP_KEY` 与数据库口令）、清除 `install.lock` 并重命名 SQLite 库文件，等同于让应用失去配置，只适合确实要重装且已备份的场景。

### 16. 忘记管理员密码怎么办？

本版本未提供找回密码入口。可在数据库中重置：

```bash
cd /www/wwwroot/olaindex
php artisan tinker
```

```php
// 将 admin 的密码重置为 123456（登录后请立即修改）
\App\Models\User::where('name', 'admin')->update(['password' => bcrypt('123456')]);
```

也可以用 `php artisan migrate:fresh --seed --force` 重建数据库，之后管理员恢复为 `admin / 123456`，但**该操作会清空全部数据**，务必先备份。

### 17. 运行日志在哪看？

- 文件：`/www/wwwroot/olaindex/storage/logs/laravel.log`；
- 后台：`/admin/logs`（基于 Laravel Log Viewer，需已登录后台）。

### 18. 如何升级到新版本？

```bash
cd /www/wwwroot/olaindex
git pull                                     # 或上传新版本文件
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan route:clear && php artisan view:clear && php artisan cache:clear
php artisan route:cache && php artisan view:cache
```

升级前请备份 `.env`、数据库与 `storage/app`。多环境部署请勿执行 `config:cache`。

### 19. 遇到本文未覆盖的问题

请按 [issue 指南](issue.md) 提交，并附上：PHP 版本（`php -v`）、Laravel 版本（`php artisan --version`）、操作系统与 Web 服务器版本、`storage/logs/laravel.log` 中的相关报错、复现步骤。
