# 开放接口

本版本提供图床（图片上传）开放接口，可在第三方程序中将图片上传至绑定的 OneDrive，并返回可直接访问的链接。接口定义见 `routes/api.php` 与 `app/Http/Controllers/Api/IndexController.php`。

## 启用步骤

1. 后台「基础设置」中开启图床（`open_image_host`）；
2. 在同一页面设置 **访问令牌**（`access_token`），任意足够复杂的随机字符串，客户端调用时使用；
3. 如需指定上传目标账号，在基础设置中设置图床账号（`image_host_account`）；未指定时依次回退到主账号（`primary_account`）→ 账号列表中的第一个账号；
4. 如返回链接需要短链形式，确认短链开关 `open_short_url` 已开启。

被选中的账号需在「账号 → 配置」中确认上传目录（`image_path`，默认 `/`）。

## 接口地址

| 方法 | 路径 | 说明 |
| --- | --- | --- |
| `POST` | `/api/image-upload` | 开放接口（`api` 前缀），使用 Bearer 令牌认证 |
| `POST` | `/image-upload` | 站内上传入口，走 `custom` 中间件（依赖前台登录态与防盗链设置），参数一致 |

示例（按实际 `APP_URL` 替换）：

```
POST http://your-domain.example.com:8080/api/image-upload
```

## 请求

### 请求头

```
Authorization: Bearer {access_token}
Content-Type: multipart/form-data
```

`access_token` 与后台基础设置中填写的值逐字比对（支持带 `Bearer ` 前缀的写法）。

### 请求体

| 字段 | 类型 | 必填 | 说明 |
| --- | --- | --- | --- |
| `olaindex_img` | file | 是 | 待上传图片，必须为图片类型，大小不超过 4MB（校验规则 `required\|max:4096\|image`，单位 KB） |

## 限流

- `api` 路由受 `throttle` 限制：**每分钟 `api_limit` 次**，`api_limit` 为基础设置中的调用频次，默认 10。
- 若调用方出口 IP 命中 `.env` 中 `API_ALLOW`（由 `config/olaindex.php` 读取，逗号分隔、不加空格），则跳过限流计数。
- 超出频次会返回 429，请降低调用频率或将该 IP 加入 `API_ALLOW`。

## 返回结构

所有响应统一为：

```json
{
  "code": 0,
  "msg": "ok",
  "error": "",
  "data": {}
}
```

- `code`：`0` 表示成功；非 `0` 表示失败（当前失败实现返回 `500`）。
- `msg` / `error`：失败时为具体原因，例如「上传文件为空」「账号不存在」。
- `data`：成功时包含上传结果。

成功示例：

```json
{
  "code": 0,
  "msg": "ok",
  "error": "",
  "data": {
    "item": { "id": "...", "name": "example.png", "size": 12345, "lastModifiedDateTime": "2026-12-16T10:00:00Z" },
    "filename": "example.png",
    "size": 12345,
    "time": "2026-12-16T10:00:00Z",
    "url": "http://your-domain.example.com:8080/s/xxxxxxxxxxxx?download=1"
  }
}
```

| 字段 | 说明 |
| --- | --- |
| `filename` | 存储后的文件名 |
| `size` | 文件字节数 |
| `time` | OneDrive 侧最后修改时间 |
| `url` | 直链下载地址；若开启短链则返回短链形式 |

上传路径规则：`{image_path}/{年}/{月}/{日}/{8 位随机串}/{原文件名}`；`image_path` 会被 URL 编码，文件名按 basename 处理（忽略客户端传入的目录部分，防止路径穿越）。

## 常见错误

| 现象 | 原因 | 处理 |
| --- | --- | --- |
| `账号不存在` | 未绑定账号，或图床账号被删除 | 在后台重新绑定账号并设置图床账号 |
| `上传文件为空` | 未使用 `olaindex_img` 字段，或表单不是 `multipart/form-data` | 检查字段名与 `Content-Type` |
| `文件上传出错` | 文件无效或超出限制 | 检查图片格式与大小（≤ 4MB） |
| 401 或提示令牌无效 | 请求头缺少 Bearer 令牌，或与后台 `access_token` 不一致 | 核对令牌，注意前后空格 |
| 429 | 触发限流 | 降低频率或将 IP 加入 `API_ALLOW` |
| 上传成功但链接打不开 | 短链未开启 / 主账号未设置 / 防盗链限制 | 检查 `open_short_url`、`primary_account` 与 `custom` 中间件设置 |

## 调用示例

### cURL

```bash
curl -X POST "http://your-domain.example.com:8080/api/image-upload" \
  -H "Authorization: Bearer your-access-token" \
  -F "olaindex_img=@/path/to/image.png"
```

### PHP

```php
$ch = curl_init('http://your-domain.example.com:8080/api/image-upload');
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => ['Authorization: Bearer your-access-token'],
    CURLOPT_POSTFIELDS     => ['olaindex_img' => new CURLFile('/path/to/image.png', 'image/png', 'image.png')],
]);
$resp = json_decode(curl_exec($ch), true);
curl_close($ch);

if (($resp['code'] ?? -1) === 0) {
    echo $resp['data']['url'];
} else {
    echo $resp['error'] ?? $resp['msg'];
}
```

### JavaScript（浏览器）

```javascript
const form = new FormData();
form.append('olaindex_img', fileInput.files[0]);

const res = await fetch('http://your-domain.example.com:8080/api/image-upload', {
  method: 'POST',
  headers: { Authorization: 'Bearer your-access-token' },
  body: form,
});
const json = await res.json();
console.log(json.code === 0 ? json.data.url : json.error);
```

## 安全提示

- `access_token` 等同于上传权限，请使用足够长的随机字符串，不要在前端公开页面中硬编码；
- 生产环境务必启用 HTTPS，避免令牌明文传输；
- 通过 `API_ALLOW` 与访问频次限制收窄调用来源，避免被当作公开图床滥用；
- 若发现令牌泄漏，立即在后台更换 `access_token`，旧令牌随即失效。
