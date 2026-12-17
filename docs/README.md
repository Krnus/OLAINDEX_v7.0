# OLAINDEX

**Another OneDrive Directory Index** · 简洁优雅的 OneDrive 目录索引

[![PHP](https://img.shields.io/badge/PHP-8.5.9-777bb4.svg?style=flat-square)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-13.47.0-ff2d20.svg?style=flat-square)](https://laravel.com/)
[![MySQL](https://img.shields.io/badge/MySQL-9.7-4479a1.svg?style=flat-square)](https://www.mysql.com/)
[![Ubuntu](https://img.shields.io/badge/Ubuntu-26.04.1%20LTS-e95420.svg?style=flat-square)](https://ubuntu.com/)
[![Nginx](https://img.shields.io/badge/Nginx-1.30.8-009639.svg?style=flat-square)](https://nginx.org/)
[![License](https://img.shields.io/github/license/Krnus/OLAINDEX_v7.0.svg?style=flat-square)](https://github.com/Krnus/OLAINDEX_v7.0/blob/dev/LICENSE)

> **阅读指引**：仓库根目录 [`README.md`](../README.md) 为精简入口，详细说明按主题拆分在本站各页面；两者若有差异，以本站对应页面为准。

---

## 项目简介

OLAINDEX 是一款简洁优雅的 OneDrive 目录索引应用，基于 Laravel 框架开发，通过 Microsoft Graph API 读取云端文件并生成可浏览、可预览、可分享的目录页面。支持多账号、多主题、目录加密与隐藏、短链分享等能力，仅需一个支持 PHP 的服务器即可运行。

本仓库基于 [WangNingkai/OLAINDEX](https://github.com/WangNingkai/OLAINDEX)（v6.0）修改，运行环境已升级至 **PHP 8.5.9 + Laravel 13.47.0 + MySQL 9.7**，并按 **Ubuntu 26.04.1 LTS + Nginx + PHP-FPM** 的生产部署方式重写了安装与配置说明。

## 功能特性

| 类别 | 能力 |
| --- | --- |
| 目录浏览 | OneDrive 目录索引、界面简洁、布局自适应 |
| 文件预览 | 图片、视频、音频、代码、Markdown、Office 文档 |
| 访问控制 | 目录加密（密码保护）、隐藏路径 |
| 检索与共享 | 目录内搜索（无需每次调用 Graph API）、短链分享模式 |
| 性能 | 资源预加载，首屏更快 |
| 主题 | `default`（Bootstrap）与 `mdui`（Material Design） |
| 多账号 | 支持多账号，可设置主账号与图床专用账号 |
| 后台管理 | 账号、短链、缓存、运行日志（`/admin/logs`）可视化管理 |

## 运行环境

下表为本次实际验证通过的组合。低于最低要求的版本未做兼容性验证。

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

扩展依赖与 `php.ini`、PHP-FPM 建议参数见 [环境要求](env.md)，完整部署步骤见 [部署安装](install.md)。

## 文档导航

**入门篇**

| 文档 | 内容 |
| --- | --- |
| [环境要求](env.md) | 系统组件、PHP 扩展、`php.ini` 与 PHP-FPM 参数 |
| [部署安装](install.md) | 从系统依赖到 Nginx 站点的完整部署流程 |
| [账号申请](apply.md) | Azure 应用注册、回调地址与账号绑定 |

**配置与运维篇**

| 文档 | 内容 |
| --- | --- |
| [关键配置](config.md) | 关键配置项、多环境机制、目录约定与 `.env` 模板全文 |
| [其它配置](other.md) | 后台管理、特殊文件、缓存与升级 |
| [运维与安全](maintenance.md) | 常用运维命令与安全加固要点 |
| [升级与已知限制](upgrade.md) | 从 Laravel 8 / PHP 7.4 升级要点与当前限制 |

**接口与支持**

| 文档 | 内容 |
| --- | --- |
| [开放接口](api.md) | 图床接口的认证与调用方式 |
| [Q&A](question.md) | 常见问题排查 |
| [issue](issue.md) | 问题反馈指南 |
| [更新日志](changelog.md) | 上游历史版本记录与本仓库环境升级记录 |

## 快速开始

| 步骤 | 操作 | 命令 |
| --- | --- | --- |
| 1 | 获取代码并安装依赖 | `composer install --no-dev --optimize-autoloader` |
| 2 | 生成配置与应用密钥 | `cp .env.example .env` · `php artisan key:generate` |
| 3 | 修改 `APP_URL` 与 `DB_*` | 见 [环境要求](env.md) / [关键配置](config.md) |
| 4 | 初始化数据库 | `php artisan migrate --seed --force` |

```bash
cd /www/wwwroot/olaindex

# 1. 获取代码并安装依赖
composer install --no-dev --optimize-autoloader

# 2. 生成配置与应用密钥
cp .env.example .env
php artisan key:generate

# 3. 初始化数据库
php artisan migrate --seed --force
```

> **注意**：本版本**不再提供**旧版 SQLite 安装包，`composer run install-app` / `php artisan install` 会因缺少 `install/data/database.sample.sqlite` 而直接退出，且会覆盖 `.env`、写入 `config:cache`，**请勿使用**。详见 [部署安装 · 生成密钥并初始化数据库](install.md#生成密钥并初始化数据库)。

## 已知限制

| 项目 | 现状 | 建议 |
| --- | --- | --- |
| `Dockerfile` | 仍为上游 `php:7-cli-alpine` 版本，**未适配 PHP 8.5 / Laravel 13** | 容器化时改用 `php:8.5-fpm` 并重装依赖 |
| `gd` 扩展 | 未编译，缩略图、水印等图片处理不可用（当前代码未强制依赖） | 需要时重新编译 PHP 并加 `--with-gd` |
| 缓存 / 会话 | 默认 `file` 驱动，仅适合单机部署 | 多实例需切换至 Redis 并统一 `CACHE_PREFIX` |

## 文档与反馈

| 渠道 | 地址 |
| --- | --- |
| 上游仓库 | <https://github.com/WangNingkai/OLAINDEX> |
| 问题反馈 | [GitHub Issues](https://github.com/WangNingkai/OLAINDEX/issues) |
| 交流讨论 | [GitHub Discussions](https://github.com/WangNingkai/OLAINDEX/discussions) |
| 邮件联系 | <i@ningkai.wang> |

本仓库的环境适配问题请优先核对 [部署安装](install.md) 与本机部署日志，再向上游提交与版本无关的通用缺陷。

## 许可证

本项目基于 [MIT 许可证](../LICENSE) 开源。

本仓库为 [WangNingkai/OLAINDEX](https://github.com/WangNingkai/OLAINDEX) 的修改版本，版权归原作者 WangNingkai 及贡献者所有；本仓库的修改部分同样以 MIT 许可证发布。原始版权声明与许可条款完整保留于 `LICENSE`，分发时不得移除。

## 致谢

感谢原作者 [WangNingkai](https://github.com/WangNingkai) 及 OLAINDEX 全体贡献者。
