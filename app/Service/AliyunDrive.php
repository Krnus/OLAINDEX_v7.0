<?php
/**
 * This file is part of the wangningkai/olaindex.
 * (c) wangningkai <i@ningkai.wang>
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace App\Service;

use Curl\Curl;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * 阿里云盘（开放平台 adrive）驱动
 *
 * 接口协议参考 OpenListTeam/OpenList drivers/aliyundrive_open：
 *  - 令牌：POST /oauth/access_token
 *  - 容量：POST /adrive/v1.0/user/getSpaceInfo
 *  - 用户：POST /adrive/v1.0/user/getDriveInfo
 *  - 列表：POST /adrive/v1.0/openFile/list
 *  - 详情：POST /adrive/v1.0/openFile/get
 *  - 下载：POST /adrive/v1.0/openFile/getDownloadUrl
 *  - 搜索：POST /adrive/v1.0/openFile/search
 *  - 新建：POST /adrive/v1.0/openFile/create
 *  - 改名：POST /adrive/v1.0/openFile/update
 *  - 移动：POST /adrive/v1.0/openFile/move
 *  - 复制：POST /adrive/v1.0/openFile/copy
 *  - 删除：POST /adrive/v1.0/openFile/recyclebin/trash
 *
 * 对外暴露的方法与 App\Service\OneDrive 保持一致，并把返回结构映射为
 * Microsoft Graph 的形态，以便 OLAINDEX 现有的控制器、视图与 DriveService 复用。
 */
class AliyunDrive
{
    public const API_URL = 'https://openapi.alipan.com';
    public const ROOT_ID = 'root';
    public const DEFAULT_PAGE_SIZE = 200;

    private string $accessToken;
    private string $apiUrl;
    private string $clientId;
    private string $clientSecret;
    private string $refreshToken;
    private ?int $tokenExpires;
    private ?int $accountId;
    private string $driveType;
    private ?string $driveId = null;
    private bool $isBlock = false;
    private int $blockTime = 0;
    /** @var callable|null 令牌刷新后回调，用于把新的令牌写回账号表 */
    private $tokenCallback = null;

    public function __construct(string $accessToken = '', string $apiUrl = self::API_URL, array $options = [])
    {
        $this->accessToken = (string)$accessToken;
        $this->apiUrl = rtrim($apiUrl !== '' ? $apiUrl : self::API_URL, '/');
        $this->clientId = (string)($options['client_id'] ?? '');
        $this->clientSecret = (string)($options['client_secret'] ?? '');
        $this->refreshToken = (string)($options['refresh_token'] ?? '');
        $this->tokenExpires = isset($options['token_expires']) ? (int)$options['token_expires'] : null;
        $this->accountId = isset($options['account_id']) ? (int)$options['account_id'] : null;
        $this->driveType = (string)($options['drive_type'] ?? 'default');
    }

    public function setTokenCallback(callable $callback): self
    {
        $this->tokenCallback = $callback;
        return $this;
    }

    /**
     * 兼容 OneDrive::sharepoint()，阿里云盘无 SharePoint 概念
     */
    public function sharepoint($status = false, $sp_id = ''): self
    {
        return $this;
    }

    public function isBlock(): bool
    {
        return $this->isBlock;
    }

    public function getBlockTime(): int
    {
        return $this->blockTime;
    }

    public function isConfigured(): bool
    {
        return $this->accessToken !== '' && $this->refreshToken !== ''
            && $this->clientId !== '' && $this->clientSecret !== '';
    }

    // ------------------------------------------------------------------
    // 账号信息
    // ------------------------------------------------------------------

    /**
     * 获取云盘信息（映射 Graph /me/drive）
     */
    public function fetchInfo(): array
    {
        $space = $this->request('/adrive/v1.0/user/getSpaceInfo');
        if (isset($space['code'])) {
            return $space;
        }
        $total = (int)($space['personal_space_info']['total_size'] ?? 0);
        $used = (int)($space['personal_space_info']['used_size'] ?? 0);

        return [
            'id' => $this->getDriveId(),
            'driveType' => 'personal',
            'quota' => [
                'total' => $total,
                'used' => $used,
                'remaining' => max($total - $used, 0),
                'deleted' => 0,
            ],
        ];
    }

    /**
     * 获取账号信息（映射 Graph /me）
     */
    public function fetchMe(): array
    {
        $info = $this->request('/adrive/v1.0/user/getDriveInfo');
        if (isset($info['code'])) {
            return $info;
        }

        return [
            'id' => (string)($info['user_id'] ?? ''),
            'displayName' => (string)($info['name'] ?? ($info['nick_name'] ?? '')),
            'userPrincipalName' => (string)($info['user_name'] ?? ($info['name'] ?? '')),
            'accountType' => 'aliyun',
        ];
    }

    // ------------------------------------------------------------------
    // 列表 / 详情
    // ------------------------------------------------------------------

    public function fetchList($query = '/', $params = [], $chuck = false): array
    {
        $parentId = $this->resolveId((string)$query);
        if ($parentId === '') {
            return ['code' => 'ItemNotFound', 'message' => '路径不存在'];
        }
        $files = $this->listFiles($parentId);
        $path = $this->normalizePath((string)$query);

        $value = [];
        foreach ($files as $file) {
            $item = $this->toGraphItem($file, $path);
            if ($item['id'] !== '') {
                $this->rememberPath($item['id'], trim($path . '/' . $item['name'], '/'));
            }
            $value[] = $item;
        }

        return [
            'value' => $value,
            '@odata.count' => count($value),
        ];
    }

    public function fetchListById($id, $params = [], $chuck = false): array
    {
        return $this->fetchListByIdInternal((string)$id);
    }

    private function fetchListByIdInternal(string $id): array
    {
        $files = $this->listFiles($id === '' ? self::ROOT_ID : $id);
        $parentPath = $this->pathOfItem($id);
        $value = [];
        foreach ($files as $file) {
            $item = $this->toGraphItem($file, $parentPath);
            if ($item['id'] !== '') {
                $this->rememberPath($item['id'], trim($parentPath . '/' . $item['name'], '/'));
            }
            $value[] = $item;
        }

        return ['value' => $value, '@odata.count' => count($value)];
    }

    public function fetchItem($query = '/'): array
    {
        $id = $this->resolveId((string)$query);
        if ($id === '') {
            return ['code' => 'ItemNotFound', 'message' => '路径不存在'];
        }

        return $this->fetchItemById($id);
    }

    public function fetchItemById($id): array
    {
        $file = $this->getFile((string)$id);
        if (isset($file['code'])) {
            return $file;
        }
        $parentPath = $this->pathOfItem((string)($file['parent_file_id'] ?? ''));
        $item = $this->toGraphItem($file, $parentPath);

        if (!isset($item['folder'])) {
            $item['@microsoft.graph.downloadUrl'] = $this->getDownloadUrl($item['id']);
        }

        return $item;
    }

    public function search($query = '/', $keyword = ''): array
    {
        $this->getDriveId();
        $resp = $this->request('/adrive/v1.0/openFile/search', 'POST', [
            'drive_id' => $this->driveId,
            'query' => (string)$keyword,
            'limit' => 100,
            'order_by' => 'name',
        ]);
        if (isset($resp['code'])) {
            return $resp;
        }
        $value = [];
        foreach ($resp['items'] ?? [] as $file) {
            $item = $this->toGraphItem($file, (string)$query);
            if ($item['id'] !== '') {
                $this->rememberPath($item['id'], trim((string)$query . '/' . $item['name'], '/'));
            }
            $value[] = $item;
        }

        return ['value' => $value, '@odata.count' => count($value)];
    }

    /**
     * 获取文件直链
     */
    public function getDownloadUrl(string $id, int $expireSeconds = 14400): string
    {
        if ($id === '') {
            return '';
        }
        $this->getDriveId();
        $resp = $this->request('/adrive/v1.0/openFile/getDownloadUrl', 'POST', [
            'drive_id' => $this->driveId,
            'file_id' => $id,
            'expire_sec' => $expireSeconds,
        ]);
        if (isset($resp['code'])) {
            return '';
        }

        return (string)($resp['url'] ?? '');
    }

    /**
     * 缩略图（开放平台通过列表/详情返回的 thumbnail 字段提供）
     */
    public function fetchThumbnails($id, $size = 'large'): array
    {
        $file = $this->getFile((string)$id);
        if (isset($file['code'])) {
            return $file;
        }
        $url = (string)($file['thumbnail'] ?? '');

        return [
            'id' => (string)$id,
            'size' => $size,
            'url' => $url,
            'large' => ['url' => $url],
        ];
    }

    // ------------------------------------------------------------------
    // 写操作
    // ------------------------------------------------------------------

    public function mkdir($fileName, $parentId): array
    {
        $this->getDriveId();
        $resp = $this->request('/adrive/v1.0/openFile/create', 'POST', [
            'drive_id' => $this->driveId,
            'parent_file_id' => (string)($parentId ?: self::ROOT_ID),
            'name' => (string)$fileName,
            'type' => 'folder',
            'check_name_mode' => 'refuse',
        ]);
        if (isset($resp['code'])) {
            return $resp;
        }
        $this->flushListCache();

        return [
            'id' => (string)($resp['file_id'] ?? ''),
            'name' => (string)$fileName,
            'folder' => ['childCount' => 0],
        ];
    }

    public function delete($id, $eTag = ''): array
    {
        $this->getDriveId();
        $resp = $this->request('/adrive/v1.0/openFile/recyclebin/trash', 'POST', [
            'drive_id' => $this->driveId,
            'file_id' => (string)$id,
        ]);
        if (!isset($resp['code'])) {
            $this->flushListCache();
        }

        return $resp;
    }

    public function move($id, $target_id, $fileName = null): array
    {
        $this->getDriveId();
        $body = [
            'drive_id' => $this->driveId,
            'file_id' => (string)$id,
            'to_parent_file_id' => (string)($target_id ?: self::ROOT_ID),
            'check_name_mode' => 'ignore',
        ];
        if ($fileName) {
            $body['new_name'] = (string)$fileName;
        }
        $resp = $this->request('/adrive/v1.0/openFile/move', 'POST', $body);
        if (!isset($resp['code'])) {
            $this->flushListCache();
        }

        return $resp;
    }

    public function copy($id, $target_id, $fileName = null): array
    {
        $this->getDriveId();
        $body = [
            'drive_id' => $this->driveId,
            'file_id' => (string)$id,
            'to_parent_file_id' => (string)($target_id ?: self::ROOT_ID),
            'auto_rename' => false,
        ];
        if ($fileName) {
            $body['new_name'] = (string)$fileName;
        }
        $resp = $this->request('/adrive/v1.0/openFile/copy', 'POST', $body);
        if (!isset($resp['code'])) {
            $this->flushListCache();
        }

        return $resp;
    }

    /**
     * 开放平台不提供匿名分享链接能力
     */
    public function share($id): array
    {
        return [
            'code' => 'NotSupported',
            'message' => '阿里云盘开放平台不支持创建匿名分享链接',
        ];
    }

    // ------------------------------------------------------------------
    // 内部实现
    // ------------------------------------------------------------------

    private function getDriveId(): string
    {
        if ($this->driveId) {
            return $this->driveId;
        }
        $info = $this->request('/adrive/v1.0/user/getDriveInfo');
        if (isset($info['code'])) {
            Log::error('[aliyun] getDriveInfo failed: ' . ($info['message'] ?? ''));
            return '';
        }
        $key = $this->driveType . '_drive_id';
        $this->driveId = (string)($info[$key] ?? ($info['default_drive_id'] ?? ''));

        return $this->driveId;
    }

    /**
     * 按相对路径逐级解析出 file_id
     */
    public function resolveId(string $path): string
    {
        $path = $this->normalizePath($path);
        if ($path === '') {
            return self::ROOT_ID;
        }
        $cacheKey = $this->pathCacheKey($path);
        $cached = Cache::get($cacheKey);
        if ($cached) {
            return (string)$cached;
        }

        $parentId = self::ROOT_ID;
        $accumulated = '';
        foreach (explode('/', $path) as $segment) {
            if ($segment === '') {
                continue;
            }
            $find = null;
            foreach ($this->listFiles($parentId) as $file) {
                if (($file['name'] ?? ($file['file_name'] ?? '')) === $segment) {
                    $find = $file;
                    break;
                }
            }
            if ($find === null || ($find['type'] ?? '') !== 'folder') {
                return '';
            }
            $parentId = (string)$find['file_id'];
            $accumulated = trim($accumulated . '/' . $segment, '/');
            $this->rememberPath($parentId, $accumulated);
        }

        Cache::put($cacheKey, $parentId, 3600);

        return $parentId;
    }

    /**
     * 获取指定目录（或文件父目录）的相对路径
     */
    private function pathOfItem(string $id): string
    {
        if ($id === '' || $id === self::ROOT_ID) {
            return '';
        }
        $cacheKey = $this->idPathCacheKey($id);
        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            return (string)$cached;
        }

        // 逐级向上追溯父目录，拼出相对路径（每级结果都会写入缓存）
        $segments = [];
        $cursor = $id;
        $guard = 0;
        while ($cursor !== '' && $cursor !== self::ROOT_ID && $guard++ < 32) {
            $file = $this->getFile($cursor);
            if (isset($file['code'])) {
                break;
            }
            $segments[] = (string)($file['name'] ?? '');
            $parent = (string)($file['parent_file_id'] ?? '');
            if ($parent === '' || $parent === self::ROOT_ID) {
                break;
            }
            $cursor = $parent;
        }
        $path = implode('/', array_reverse($segments));
        $this->rememberPath($id, $path);

        return $path;
    }

    private function rememberPath(string $id, string $path): void
    {
        if ($id === '' || $id === self::ROOT_ID) {
            return;
        }
        Cache::put($this->idPathCacheKey($id), $path, 3600);
        if ($path !== '') {
            Cache::put($this->pathCacheKey($path), $id, 3600);
        }
    }

    private function pathCacheKey(string $path): string
    {
        return 'ali:path2id:' . ($this->accountId ?? 0) . ':' . $this->listVersion() . ':' . md5($path);
    }

    private function idPathCacheKey(string $id): string
    {
        return 'ali:id2path:' . ($this->accountId ?? 0) . ':' . $id;
    }

    private function listVersion(): int
    {
        return (int)Cache::get('ali:listver:' . ($this->accountId ?? 0), 1);
    }

    private function listCacheKey(string $parentId): string
    {
        return 'ali:list:' . ($this->accountId ?? 0) . ':' . $this->listVersion() . ':' . $parentId;
    }

    /**
     * 写操作后递增列表版本号，等效于精确失效
     */
    private function flushListCache(): void
    {
        Cache::forever('ali:listver:' . ($this->accountId ?? 0), $this->listVersion() + 1);
    }

    private function normalizePath(string $path): string
    {
        $path = rawurldecode(trim($path));
        $path = preg_replace('#/+#', '/', $path);

        return trim((string)$path, '/');
    }

    /**
     * 分页拉取目录下全部文件
     */
    public function listFiles(string $parentId): array
    {
        $cacheKey = $this->listCacheKey($parentId);
        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        $driveId = $this->getDriveId();
        if ($driveId === '') {
            return [];
        }

        $items = [];
        $marker = '';
        $guard = 0;
        do {
            $body = [
                'drive_id' => $driveId,
                'parent_file_id' => $parentId === '' ? self::ROOT_ID : $parentId,
                'limit' => self::DEFAULT_PAGE_SIZE,
                'order_by' => 'name',
                'order_direction' => 'ASC',
                'image_thumbnail_width' => 480,
            ];
            if ($marker !== '') {
                $body['marker'] = $marker;
            }
            $resp = $this->request('/adrive/v1.0/openFile/list', 'POST', $body);
            if (isset($resp['code'])) {
                return [];
            }
            foreach ($resp['items'] ?? [] as $it) {
                $items[] = $it;
            }
            $marker = (string)($resp['next_marker'] ?? '');
        } while ($marker !== '' && ++$guard < 30);

        Cache::put($cacheKey, $items, (int)(setting('cache_expires') ?: 10));

        return $items;
    }

    private function getFile(string $id): array
    {
        $driveId = $this->getDriveId();
        if ($driveId === '' || $id === '') {
            return ['code' => 'ItemNotFound', 'message' => '文件不存在'];
        }
        $cacheKey = 'ali:file:' . ($this->accountId ?? 0) . ':' . $id;
        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }
        $resp = $this->request('/adrive/v1.0/openFile/get', 'POST', [
            'drive_id' => $driveId,
            'file_id' => $id,
        ]);
        if (isset($resp['code'])) {
            return $resp;
        }
        Cache::put($cacheKey, $resp, (int)(setting('cache_expires') ?: 10));

        return $resp;
    }

    /**
     * 阿里云盘条目 → Graph driveItem 结构
     */
    private function toGraphItem(array $file, string $parentPath = ''): array
    {
        $id = (string)($file['file_id'] ?? '');
        $name = (string)($file['name'] ?? ($file['file_name'] ?? ''));
        $isFolder = ($file['type'] ?? '') === 'folder';
        $parentPath = $this->normalizePath($parentPath);

        $item = [
            'id' => $id,
            'name' => $name,
            'size' => (int)($file['size'] ?? 0),
            'createdDateTime' => $this->formatTime($file['created_at'] ?? null),
            'lastModifiedDateTime' => $this->formatTime($file['updated_at'] ?? ($file['created_at'] ?? null)),
            'parentReference' => [
                'id' => (string)($file['parent_file_id'] ?? ''),
                'path' => '/drive/root:' . ($parentPath === '' ? '' : '/' . $parentPath),
            ],
        ];

        if ($isFolder) {
            $item['folder'] = ['childCount' => 0];
        } else {
            $ext = strtolower((string)($file['file_extension'] ?? pathinfo($name, PATHINFO_EXTENSION)));
            $item['file'] = [
                'mimeType' => $this->guessMimeType($ext),
                'hashes' => ['sha1' => (string)($file['content_hash'] ?? '')],
            ];
            $item['@microsoft.graph.downloadUrl'] = '';
            $category = (string)($file['category'] ?? '');
            if ($category === 'image') {
                $item['image'] = [];
            } elseif ($category === 'video') {
                $item['video'] = [];
            }
        }

        $thumbnail = (string)($file['thumbnail'] ?? '');
        if ($thumbnail !== '') {
            $item['thumbnails'] = [[
                'large' => ['url' => $thumbnail, 'width' => 480, 'height' => 480],
                'medium' => ['url' => $thumbnail, 'width' => 240, 'height' => 240],
                'small' => ['url' => $thumbnail, 'width' => 96, 'height' => 96],
            ]];
        }

        return $item;
    }

    private function formatTime($value): string
    {
        if (!$value) {
            return now()->toIso8601String();
        }
        $ts = strtotime((string)$value);

        return $ts ? gmdate('Y-m-d\TH:i:s\Z', $ts) : now()->toIso8601String();
    }

    private function guessMimeType(string $ext): string
    {
        $map = [
            'md' => 'text/markdown', 'txt' => 'text/plain', 'html' => 'text/html',
            'json' => 'application/json', 'pdf' => 'application/pdf',
            'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
            'gif' => 'image/gif', 'webp' => 'image/webp', 'svg' => 'image/svg+xml',
            'mp4' => 'video/mp4', 'mkv' => 'video/x-matroska', 'webm' => 'video/webm',
            'mp3' => 'audio/mpeg', 'flac' => 'audio/flac',
            'zip' => 'application/zip', 'rar' => 'application/vnd.rar',
            'doc' => 'application/msword', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls' => 'application/vnd.ms-excel', 'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'ppt' => 'application/vnd.ms-powerpoint', 'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        ];

        return $map[$ext] ?? 'application/octet-stream';
    }

    // ------------------------------------------------------------------
    // 令牌与请求
    // ------------------------------------------------------------------

    private function tokenExpired(): bool
    {
        if ($this->accessToken === '') {
            return true;
        }
        if ($this->tokenExpires === null) {
            return false;
        }

        return $this->tokenExpires <= time() + 300;
    }

    public function refreshToken(): bool
    {
        if ($this->clientId === '' || $this->clientSecret === '' || $this->refreshToken === '') {
            Log::error('[aliyun] refresh token failed: 缺少 client_id / client_secret / refresh_token');
            return false;
        }
        $curl = new Curl();
        $curl->setTimeout(30);
        $curl->setHeader('Content-Type', 'application/json');
        $curl->post($this->apiUrl . '/oauth/access_token', json_encode([
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'grant_type' => 'refresh_token',
            'refresh_token' => $this->refreshToken,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        if ($curl->error) {
            Log::error('[aliyun] refresh token request error: ' . $curl->errorMessage);
            return false;
        }
        $resp = json_decode((string)$curl->rawResponse, true);
        if (!is_array($resp) || empty($resp['access_token'])) {
            Log::error('[aliyun] refresh token failed: ' . (string)$curl->rawResponse);
            return false;
        }
        $this->accessToken = (string)$resp['access_token'];
        if (!empty($resp['refresh_token'])) {
            $this->refreshToken = (string)$resp['refresh_token'];
        }
        $this->tokenExpires = time() + (int)($resp['expires_in'] ?? 7200) - 300;

        if (is_callable($this->tokenCallback)) {
            call_user_func($this->tokenCallback, [
                'accessToken' => $this->accessToken,
                'refreshToken' => $this->refreshToken,
                'tokenExpires' => $this->tokenExpires,
            ]);
        }

        return true;
    }

    /**
     * 统一的 API 请求
     */
    private function request(string $uri, string $method = 'POST', ?array $body = null, bool $retry = false): array
    {
        if ($this->tokenExpired()) {
            $this->refreshToken();
        }
        if ($this->accessToken === '') {
            return ['code' => 'AccessTokenInvalid', 'message' => '访问令牌为空，请先重新绑定账号'];
        }

        $curl = new Curl();
        $curl->setTimeout(60);
        $curl->setHeader('Content-Type', 'application/json');
        $curl->setHeader('Authorization', 'Bearer ' . $this->accessToken);
        $url = $this->apiUrl . $uri;

        $payload = $body === null ? null : json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if (strtoupper($method) === 'GET') {
            $curl->get($url);
        } else {
            $curl->post($url, $payload);
        }

        if ($curl->error) {
            Log::error('[aliyun] request error: ' . $url . ' ' . $curl->errorMessage);
            return ['code' => 'RequestError', 'message' => $curl->errorMessage];
        }

        $resp = json_decode((string)$curl->rawResponse, true);
        if (!is_array($resp)) {
            return ['code' => 'InvalidResponse', 'message' => (string)$curl->rawResponse];
        }

        $code = (string)($resp['code'] ?? '');
        if ($code !== '') {
            if (!$retry && in_array($code, ['AccessTokenInvalid', 'AccessTokenExpired', 'I400JD'], true)) {
                if ($this->refreshToken()) {
                    return $this->request($uri, $method, $body, true);
                }
            }
            Log::error('[aliyun] api error: ' . $code . ' ' . ($resp['message'] ?? ''));
        }

        return $resp;
    }
}
