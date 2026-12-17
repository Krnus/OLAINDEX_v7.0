# 运维与安全

> 本页汇总日常运维命令与安全加固要点，对应仓库根目录 `README.md` 拆分出的原第 7、8 节。

## 7. 常用运维命令

```bash
php artisan migrate --force          # 执行迁移
php artisan route:cache              # 路由缓存（生产）
php artisan view:cache               # 视图缓存（生产）
php artisan route:clear              # 清除路由缓存
php artisan view:clear               # 清除视图缓存
php artisan cache:clear              # 清除应用缓存
php artisan config:clear             # 清除配置缓存（多环境部署需执行）
php artisan down / php artisan up    # 维护模式开关
php artisan tinker                   # 交互式调试
```

日志与队列：

```bash
tail -f /www/wwwroot/olaindex/storage/logs/laravel.log
```

建议为 `/www/wwwlogs/olaindex-*.log` 配置 logrotate（每日切割、保留 14 份、压缩、reload Nginx），避免磁盘被日志占满。

## 8. 安全提示

部署完成后请逐项确认：

1. **修改默认口令**：`admin / 123456` 是种子数据硬编码的初始密码，公网可达的站点必须在首次登录后立即改为强口令。
2. **关闭调试**：`APP_ENV=production`、`APP_DEBUG=false`，异常页不得暴露堆栈与配置。
3. **保护 `.env`**：`chmod 600 .env`、`chown www:www .env`，并在 Nginx 中 `deny all` 点文件；真实口令与密钥禁止提交到版本库。
4. **`.git` 不在 webroot**：长期部署建议将 `.git` 移出站点目录；无法移出时必须由 Web 服务器显式拦截（本仓库配置已 `deny`）。
5. **最小化 `API_ALLOW`**：只放必要 IP，不要写 `0.0.0.0` 或整段公网。
6. **启用 HTTPS**：配置证书后同步设置 `SESSION_SECURE_COOKIE=true`，并考虑追加 HSTS。
7. **权限最小化**：目录 755、文件 644、仅 `storage` 与 `bootstrap/cache` 对 `www` 可写，禁止 `777`。
8. **不暴露版本信息**：`expose_php=Off`、Nginx `server_tokens off`。
9. **限制上传体量**：`upload_max_filesize`、`post_max_size`、`client_max_body_size` 三者保持一致（推荐 64M），避免 PHP 与 Nginx 限制不一致造成 413/上传截断。
10. **备份**：定期备份数据库与 `.env`；`.env` 含 `APP_KEY` 与数据库口令，丢失 `APP_KEY` 将导致既有加密数据不可恢复。
11. **后台写入面**：`stats_code`、Markdown 渲染等配置支持原始 HTML，仅授予可信管理员账号，避免持久化 XSS。
12. **时效性限制**：登录接口已启用限流（5 次/分钟）与会话重新生成；如站点公网长期暴露，建议在反向代理层追加 IP 白名单或基础认证。
