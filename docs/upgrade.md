# 升级与已知限制

> 本页记录从 Laravel 8 / PHP 7.4 升级的改动要点与当前已知限制，对应仓库根目录 `README.md` 拆分出的原第 9、10 节。

## 9. 从 Laravel 8 / PHP 7.4 升级要点

本次适配基于上游 v6.0，主要变更如下，便于排查历史部署问题：

**依赖调整**

| 类型 | 变更 |
| --- | --- |
| 升级 | `php ^8.5`、`laravel/framework ^13.0`、`hashids/hashids ^5.1`、`laravel/tinker ^3.0`、`microsoft/microsoft-graph ^2.56`、`php-curl-class/php-curl-class ^13.1`、`rap2hpoutre/laravel-log-viewer ^3.1`、`league/commonmark ^2.7`、`laravel/helpers ^1.10` |
| 移除 | `barryvdh/laravel-debugbar`、`barryvdh/laravel-ide-helper`、`overtrue/laravel-lang`（与 Laravel 13 / PHP 8.5 不兼容） |

**代码适配**

1. `config/app.php`：移除 `Overtrue\LaravelLang` 引用，恢复框架默认的 `TranslationServiceProvider`。
2. `app/Http/Controllers/Auth/LoginController.php`：按 Laravel 13 方式重写 `showLoginForm` / `login` / `logout` / `redirectPath`，加入 `RateLimiter`（5 次）与会话 `regenerate`。
3. `app/Http/Middleware/TrustProxies.php`：改用 `Illuminate\Http\Middleware\TrustProxies`，`headers` 由 `FOR` / `HOST` / `PORT` / `PROTO` 组合。
4. `app/Http/Kernel.php`：`throttle` 路由中间件指向框架 `ThrottleRequests`，并清理重复别名。
5. 引用旧 `AuthenticatesUsers` 等已废弃 trait 的 Auth 控制器（Register / Reset / Verify / ConfirmPassword）已归档删除，仅保留 `LoginController`。
6. `bootstrap/app.php`：更新为 Laravel 13 + PHP 8.5 的启动流程，保留 `REPORT_DEPRECATIONS` 与多环境 `.env` 加载逻辑。

**备份文件**

仓库内 `composer.json.l8bak`、`composer.lock.l8bak` 为升级前的依赖快照，仅作回滚参考，不参与安装（已被 `.gitignore` 忽略）。

## 10. 已知限制

- 仓库内 `Dockerfile` 仍为上游的 `php:7-cli-alpine` 版本，未随本次升级更新，**目前不建议用于 PHP 8.5 / Laravel 13 部署**；如需容器化，请将基础镜像调整为 `php:8.5-fpm` 并重新安装依赖。
- 未编译 `gd` 扩展，缩略图、水印等图片处理能力不可用（当前代码未强制依赖）。
- 缓存与会话默认使用 `file` 驱动，仅适合单机部署；多实例需切换至 Redis 并统一 `CACHE_PREFIX`。
- `docs/` 目录已按本版环境（PHP 8.5.9 / Laravel 13.47.0 / MySQL 9.7）同步更新，内容与本文件保持一致；`docs/superpowers/specs/` 下为旧版本设计记录，仅作归档参考。
