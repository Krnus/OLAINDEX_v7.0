<?php
/**
 * This file is part of the wangningkai/olaindex.
 * (c) wangningkai <i@ningkai.wang>
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace App\Console\Commands;

use App\Models\Account;
use App\Service\AliyunDrive;
use Curl\Curl;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

/**
 * 通过 refresh_token 直接绑定阿里云盘账号
 *
 * 用法：
 *   php artisan olaindex:aliyun-bind \
 *     --client-id=xxx --client-secret=xxx --refresh-token=xxx --remark=阿里云盘
 */
class AliyunBindCommand extends Command
{
    protected $signature = 'olaindex:aliyun-bind
        {--client-id= : 阿里云盘开放平台 client_id}
        {--client-secret= : 阿里云盘开放平台 client_secret}
        {--refresh-token= : 授权后取得的 refresh_token}
        {--remark= : 账号备注}
        {--root= : 账号根目录（可留空）}
        {--test : 仅校验令牌，不写入数据库}';

    protected $description = '绑定阿里云盘账号（使用 refresh_token）';

    public function handle(): int
    {
        $clientId = (string)$this->option('client-id');
        $clientSecret = (string)$this->option('client-secret');
        $refreshToken = (string)$this->option('refresh-token');

        if ($clientId === '' || $clientSecret === '' || $refreshToken === '') {
            $this->error('必须提供 --client-id / --client-secret / --refresh-token');
            return 1;
        }

        // 1. 换取 access_token
        $curl = new Curl();
        $curl->setTimeout(30);
        $curl->setHeader('Content-Type', 'application/json');
        $curl->post(AliyunDrive::API_URL . '/oauth/access_token', json_encode([
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'grant_type' => 'refresh_token',
            'refresh_token' => $refreshToken,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        $resp = json_decode((string)$curl->rawResponse, true);
        if (!is_array($resp) || empty($resp['access_token'])) {
            $this->error('换取 access_token 失败：' . (string)$curl->rawResponse);
            return 1;
        }

        $accessToken = (string)$resp['access_token'];
        $newRefreshToken = (string)($resp['refresh_token'] ?? $refreshToken);
        $tokenExpires = time() + (int)($resp['expires_in'] ?? 7200);

        // 2. 校验云盘可用性
        $drive = new AliyunDrive($accessToken, AliyunDrive::API_URL, [
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'refresh_token' => $newRefreshToken,
            'token_expires' => $tokenExpires,
        ]);
        $info = $drive->fetchInfo();
        if (isset($info['code'])) {
            $this->error('校验云盘失败：' . $info['code'] . ' ' . ($info['message'] ?? ''));
            return 1;
        }
        $me = $drive->fetchMe();

        $total = (int)($info['quota']['total'] ?? 0);
        $used = (int)($info['quota']['used'] ?? 0);
        $this->line('云盘 ID：' . ($info['id'] ?? '-'));
        $this->line('账号：' . ($me['displayName'] ?? '-'));
        $this->line('容量：' . $this->readableSize($total) . '，已用 ' . $this->readableSize($used));

        if ($this->option('test')) {
            $this->info('校验通过（未写入数据库）');
            return 0;
        }

        // 3. 写入账号
        $config = ['drive_type' => 'default'];
        if ((string)$this->option('root') !== '') {
            $config['root'] = (string)$this->option('root');
        }

        $account = Account::create([
            'remark' => (string)($this->option('remark') ?: ('阿里云盘 ' . date('YmdHis'))),
            'accountType' => 'ALIYUN',
            'clientId' => $clientId,
            'clientSecret' => $clientSecret,
            'redirectUri' => '',
            'accessToken' => $accessToken,
            'refreshToken' => $newRefreshToken,
            'tokenExpires' => $tokenExpires,
            'status' => 1,
            'config' => $config,
        ]);

        Cache::forget('d:quota:' . $account->id);
        Cache::forget('d:me:' . $account->id);

        if ((int)setting('primary_account', 0) === 0) {
            setting_set('primary_account', $account->id);
            $this->line('已设置为主账号');
        }

        $this->info('绑定成功，账号 ID：' . $account->id);
        return 0;
    }

    private function readableSize(int $size): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
        $i = 0;
        while ($size >= 1024 && $i < count($units) - 1) {
            $size /= 1024;
            $i++;
        }

        return round($size, 2) . $units[$i];
    }
}
