<div align="center">

<h1>OLAINDEX</h1>

<p><strong>Another OneDrive Directory Index</strong> · 简洁优雅的 OneDrive 目录索引</p>

<p>
<a href="https://www.php.net/"><img src="https://img.shields.io/badge/PHP-8.5.9-777bb4.svg?style=flat-square" alt="PHP"></a>
<a href="https://laravel.com/"><img src="https://img.shields.io/badge/Laravel-13.47.0-ff2d20.svg?style=flat-square" alt="Laravel"></a>
<a href="https://www.mysql.com/"><img src="https://img.shields.io/badge/MySQL-9.7-4479a1.svg?style=flat-square" alt="MySQL"></a>
<a href="https://ubuntu.com/"><img src="https://img.shields.io/badge/Ubuntu-26.04.1%20LTS-e95420.svg?style=flat-square" alt="Ubuntu"></a>
<a href="https://nginx.org/"><img src="https://img.shields.io/badge/Nginx-1.30.8-009639.svg?style=flat-square" alt="Nginx"></a>
</p>

<p>
<a href="https://github.com/Krnus/OLAINDEX_v7.0/blob/dev/LICENSE"><img src="https://img.shields.io/github/license/Krnus/OLAINDEX_v7.0.svg?style=flat-square" alt="License"></a>
<a href="https://github.com/Krnus/OLAINDEX_v7.0/stargazers"><img src="https://img.shields.io/github/stars/Krnus/OLAINDEX_v7.0.svg?style=flat-square" alt="Stars"></a>
<a href="https://github.com/Krnus/OLAINDEX_v7.0/commits/dev"><img src="https://img.shields.io/github/last-commit/Krnus/OLAINDEX_v7.0/dev.svg?style=flat-square" alt="Last commit"></a>
</p>

<p>
<a href="https://krnus.github.io/OLAINDEX_v7.0/">在线文档</a> ·
<a href="docs/install.md">部署安装</a> ·
<a href="docs/env.md">环境要求</a> ·
<a href="docs/config.md">关键配置</a> ·
<a href="docs/maintenance.md">运维与安全</a> ·
<a href="docs/question.md">常见问题</a>
</p>

</div>

> 本仓库基于 [WangNingkai/OLAINDEX](https://github.com/WangNingkai/OLAINDEX)（v6.0）修改，运行环境已升级至 **PHP 8.5.9 + Laravel 13.47.0 + MySQL 9.7**，并按 Ubuntu 26.04.1 LTS + Nginx + PHP-FPM 的生产部署方式重写了安装与配置说明。

## 目录

- [功能特性](#功能特性)
- [文档索引](#文档索引)
- [快速开始](#快速开始)
- [版本说明](#版本说明)
- [文档与反馈](#文档与反馈)
- [许可证](#许可证)
- [致谢](#致谢)

## 功能特性

| 类别 | 能力 |
| --- | --- |
| 目录浏览 | OneDrive 目录索引，界面简洁，支持响应式布局 |
| 文件预览 | 图片、视频、音频、代码、Markdown、Office 文档 |
| 访问控制 | 目录加密（密码保护）与路径隐藏 |
| 检索与共享 | 目录内搜索（无需逐次调用 Graph API）、短链分享模式 |
| 性能 | 资源预加载，首屏更快 |
| 主题 | `default`（Bootstrap）与 `mdui`（Material Design） |
| 多账号 | 支持多账号，主账号可切换 |
| 后台管理 | 账号、短链、缓存、运行日志（`/admin/logs`）可视化管理 |

## 文档索引

详细说明已按主题拆分为多个文档，按需查阅：

| 文档 | 内容 |
| --- | --- |
| [环境要求](docs/env.md) | 版本矩阵、必需 / 可选 PHP 扩展、php.ini 与 PHP-FPM 参数、资源参考 |
| [部署安装](docs/install.md) | 系统依赖、源码编译 PHP 8.5.9、依赖安装、建库、初始化、Nginx / Apache 配置、生产缓存、LeePanel 面板部署 |
| [关键配置](docs/config.md) | 环境变量与后台配置项、多环境机制、目录约定、`.env` 模板全文 |
| [运维与安全](docs/maintenance.md) | 常用 artisan 命令、权限与暴露面收敛等安全提示 |
| [升级与已知限制](docs/upgrade.md) | 从 Laravel 8 / PHP 7.4 升级的依赖与代码改动、当前已知限制 |
| [账号申请](docs/apply.md) | Azure 应用注册与 OneDrive 账号绑定 |
| [其它配置](docs/other.md) | 后台设置项、特殊文件、缓存、日志与时区 |
| [开放接口](docs/api.md) | 开放接口说明 |
| [常见问题](docs/question.md) | Q&A 与排查 |
| [更新日志](docs/changelog.md) | 版本与环境适配变更记录 |


## 快速开始

以下为最短路径，参数取值、编译选项与服务器配置请以 [部署安装](docs/install.md) 为准。

```bash
# 1. 获取代码（需 PHP 8.5 + Composer 2.x）
git clone https://github.com/Krnus/OLAINDEX_v7.0.git olaindex
cd olaindex

# 2. 安装依赖
composer install --no-dev --optimize-autoloader

# 3. 准备配置：编辑 .env 中的 APP_URL / DB_* / API_ALLOW
cp .env.example .env
php artisan key:generate

# 4. 初始化数据库（默认管理员 admin / 123456，登录后立即修改）
php artisan migrate --seed --force

# 5. 目录权限
chown -R www:www .
chmod -R 775 storage bootstrap/cache
chmod 600 .env
```

完成后访问 `/login` 登录，进入 `/admin/install` 填写 Graph 应用的 `clientId`、`clientSecret` 等信息并完成绑定。

**部署要点**

| 项目 | 要求 |
| --- | --- |
| DocumentRoot | **必须指向 `public`**，否则会暴露 `.env` 与源码 |
| 安装命令 | 不要使用 `composer run install-app` / `php artisan install`（旧版 SQLite 安装包已移除） |
| 配置缓存 | 不要执行 `php artisan config:cache`，会破坏按 `HTTP_HOST` 加载 `env/<host>.env` 的多环境机制，详见[关键配置](docs/config.md) |

## 版本说明

本仓库的适配改动集中在 `composer.json`、`app/Http/Controllers/Auth/LoginController.php`、`app/Http/Middleware/TrustProxies.php`、`app/Http/Kernel.php`、`bootstrap/app.php` 等文件，完整改动清单见[升级与已知限制](docs/upgrade.md)。

## 文档与反馈

| 渠道 | 地址 |
| --- | --- |
| 上游仓库 | <https://github.com/WangNingkai/OLAINDEX> |
| 问题反馈 | [GitHub Issues](https://github.com/WangNingkai/OLAINDEX/issues) |
| 交流讨论 | [GitHub Discussions](https://github.com/WangNingkai/OLAINDEX/discussions) |
| 邮件联系 | <i@ningkai.wang> |

本仓库的环境适配问题请优先核对 [部署安装](docs/install.md) 与部署日志，再向上游提交与版本无关的通用缺陷。

## 许可证

本项目基于 [MIT 许可证](LICENSE) 开源。

本仓库为 [WangNingkai/OLAINDEX](https://github.com/WangNingkai/OLAINDEX) 的修改版本，版权归原作者 WangNingkai 及贡献者所有；本仓库的修改部分同样以 MIT 许可证发布。原始版权声明与许可条款完整保留于 [LICENSE](LICENSE)，分发时不得移除。

## 致谢

感谢原作者 [WangNingkai](https://github.com/WangNingkai) 及 OLAINDEX 全体贡献者。
