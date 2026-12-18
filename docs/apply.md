# 账号申请

OLAINDEX 通过 Microsoft Graph API 访问 OneDrive，需要先在 Microsoft 身份平台注册一个应用，拿到 `clientId`、`clientSecret` 与重定向地址，再到后台完成绑定。

> 本节以本仓库验证环境为例：站点地址 `http://your-domain.example.com:8080`，回调地址 `http://your-domain.example.com:8080/callback`。请替换为你的实际 `APP_URL`。

## 前置条件

- 一个可用的 Microsoft 账号：个人账号，或 Microsoft 365 工作/学校账号。
- 站点已能正常访问（至少能打开 `/login`），且 `APP_URL` 已填写为实际地址（**含协议、域名/IP 与端口**）。
- 若使用世纪互联（由 21Vianet 运营）账号，请直接看 [世纪互联（CN）](#世纪互联cn)。

## 回调地址怎么填

回调地址必须与登录后 `{APP_URL}/callback` **完全一致**（协议、域名、端口、路径、大小写均需匹配），否则授权时会报 `AADSTS50011: The redirect URI specified in the request does not match`。

本版本在未提供重定向地址时，会回退到上游中转页 `https://olaindex.github.io/oauth.html`。两种用法：

| 方式 | 重定向地址填写 | 适用场景 | 说明 |
| --- | --- | --- | --- |
| 直连（推荐） | `{APP_URL}/callback`，如 `http://your-domain.example.com:8080/callback` | 站点有公网可访问地址 | 授权后浏览器直接回到本站完成绑定 |
| 中转 | 保留默认 `https://olaindex.github.io/oauth.html` | 本地开发、内网地址、无公网回调 | 依赖上游中转页可用性，不建议用于生产 |

最新版 Azure 门户对 `http://` + 非标准端口的回调地址限制较严，生产环境建议配置 HTTPS 并使用 `https://your-domain.example.com/callback`。启用 HTTPS 后记得把 `.env` 中 `SESSION_SECURE_COOKIE` 置为 `true`。

## 步骤一：注册应用（国际版）

1. 打开 [Azure 门户](https://portal.azure.com) → **Microsoft Entra ID** → **应用注册** → **新注册**。
2. 名称随意，例如 `OLAINDEX`。
3. 「受支持的账户类型」：
   - 个人 Microsoft 账号 + 组织账号：选择「任何组织目录中的账户和个人 Microsoft 账户」；
   - 仅组织账号：选择「仅此组织目录中的账户」。
4. 「重定向 URI」平台选择 **Web**，填写上表中的回调地址。
5. 注册完成后，在「概述」页复制 **应用程序(客户端) ID**，即 `clientId`。
6. 进入 **证书和密码** → **新客户端密码**，填写说明与有效期（建议 24 个月），保存后**立即复制「值」**，即 `clientSecret`。离开页面后无法再次查看，过期需重新生成。
7. 进入 **API 权限** → **添加权限** → **Microsoft Graph** → **委托的权限**，勾选：
   - `Files.ReadWrite.All`（读写文件，图床与目录索引必需）
   - `User.Read`
   - `offline_access`（获取刷新令牌，用于长期免登录访问）
8. 若账号属于组织且开启了用户同意限制，需在同页点击 **代表组织授予管理员同意**，否则首次授权会提示需要管理员批准。

> 关于 `accountType` 的取值：国际版为 `com`，世纪互联为 `cn`。作用域固定为 `offline_access user.read files.readwrite.all`。

## 步骤二：世纪互联（CN）

世纪互联账号的授权与资源端点为独立域名：

- 门户：<https://portal.azure.cn>
- 授权端点：`https://login.partner.microsoftonline.cn/common`
- Graph 端点：`https://microsoftgraph.chinacloudapi.cn/`

注册步骤与国际版一致，后台绑定表单中 `accountType` 选择 `cn` 即可。回调流程中会额外携带 `resource` 参数，由程序自动处理。

## 步骤三：后台填写并绑定

1. 登录后台，进入 `/admin/install`。
2. 填写四项：
   - `accountType`：`com`（国际版）或 `cn`（世纪互联）
   - `clientId`：应用(客户端) ID
   - `clientSecret`：客户端密码的「值」
   - `redirectUri`：与 Azure 中登记的回调地址严格一致
3. 提交后进入绑定页，点击继续会跳转到 Microsoft 登录页，使用要索引的 OneDrive 账号登录并同意授权。
4. 授权完成后浏览器回到 `/callback`，页面提示「绑定成功！」并跳转到账号列表。

绑定过程中的临时 OAuth 配置会缓存在应用缓存中，**有效期 15 分钟**。若超时未完成，回调会提示 `Invalid state`，需要回到 `/admin/install` 重新提交。使用 file 缓存时，若中途执行过 `php artisan cache:clear`，同样会导致 `Invalid state`。

绑定成功后：

- 账号备注会自动写为本次的临时 state 字符串，可在账号列表中修改为易读名称；
- 若此前没有设置主账号，本次绑定的账号会自动成为主账号。

## 步骤四：多账号与主账号

重复上述流程即可绑定多个 OneDrive 账号。在后台「账号」列表可以：

- 设为主账号（`primary_account`）：站点默认展示该账号的目录；
- 修改备注；
- 配置图床专用账号（基础设置中的 `image_host_account`）；
- 删除账号（即解绑，同时移除其访问令牌）。

## 关于「一键申请」

后台申请页的「申请密钥 / 前往申请」按钮现在**直接跳转 Azure 门户的「新建应用注册」页**，不再经过旧入口：

- 国际版：<https://portal.azure.com/#view/Microsoft_AAD_RegisteredApps/CreateApplicationBlade>
- 世纪互联：<https://portal.azure.cn/#view/Microsoft_AAD_RegisteredApps/CreateApplicationBlade>

历史入口已不可用，遇到报错不必再试：

| 入口 | 现状 |
| --- | --- |
| `https://apps.dev.microsoft.com/AADLogin` | 微软已 2019-12-15 停止该门户服务，现直接返回 HTTP 500，页面报错即由此而来 |
| `https://apps.dev.microsoft.com/?deepLink=...` | 同上，停服，无法完成注册 |
| `developer.microsoft.com/graph/quick-start` | 页面仍可打开，但语言下拉为空、「Get a client ID」「Download the code sample」按钮已禁用，自动注册链路失效 |

因此申请 `clientId` / `clientSecret` 只能走手工路径：按本文 [步骤一](#步骤一注册应用国际版) 在 Azure 门户注册，注册时把上文的回调地址填进「重定向 URI」，效果与旧的一键申请完全等价。

## 常见错误

| 报错 | 原因 | 处理 |
| --- | --- | --- |
| `AADSTS50011` 重定向地址不匹配 | 登记的 URI 与提交的 `redirectUri` 不一致 | 逐字符比对协议、域名、端口、`/callback` 路径 |
| `AADSTS700016` / `unauthorized_client` | `clientId` 不存在，或与所选账户类型不符（如用国际版 ID 登录世纪互联） | 核对 `clientId` 与 `accountType` |
| `invalid_client` / `AADSTS7000215` | `clientSecret` 错误或已过期 | 在 Azure 重新生成密码并更新后台配置 |
| `Invalid state` | 授权超过 15 分钟，或缓存被清空 | 回到 `/admin/install` 重新提交并尽快完成授权 |
| 需要管理员批准 | 组织限制用户同意 | 由管理员在 API 权限页授予管理员同意 |
| `Error requesting access token` | 服务器无法访问 Microsoft 登录端点 | 检查出站网络与 DNS，必要时在 `.env` 配置 `PROXY` |
| 绑定成功但首页提示「尚未设置账号！」 | 未设主账号，或账号状态异常 | 在账号列表把目标账号设为主账号 |
| 打开 `apps.dev.microsoft.com/AADLogin` 报 HTTP 500 | 旧版应用注册门户已退役（2019-12-15 停服） | 改用 Azure 门户「Microsoft Entra ID → 应用注册 → 新注册」，见 [步骤一](#步骤一注册应用国际版) |
| Quick Start 页面的「Get a client ID」按钮点不动 | 自动注册链路已下线，按钮被禁用 | 同上面工注册，效果等价 |

## 重置与解绑

- **解绑单个账号**：后台「账号」→ 删除。安全、可重复操作。
- **`/admin/install/reset`**：仅把页面重定向回安装表单，**不会**清除已有配置，不能当作卸载使用。
- ⚠️ **不要**用 `composer run uninstall-app`（`php artisan uninstall`）来重置：该命令会删除 `.env`（连同 `APP_KEY`、数据库口令）、移除 `install.lock` 并重命名 SQLite 库文件，执行后站点将直接不可用，只适合确实要重装且已完整备份的场景。

## 公共测试账号

出于安全与合规考虑，本项目**不提供**公共测试账号。请使用自有账号注册应用后自行绑定。
