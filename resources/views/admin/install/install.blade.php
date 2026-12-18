@extends('admin.layouts.main')

@section('title', '初始化安装')

@push('stylesheet')
    <style>
        .oi-wrap {
            --oi-text: #0f172a;
            --oi-sub: #667085;
            --oi-faint: #98a2b3;
            --oi-line: #e8eaee;
            --oi-soft: #f8f9fb;
            --oi-brand: #2563eb;
            --oi-dark: #101828;
            --oi-dark-hover: #1d2939;
            padding-bottom: 8px;
        }

        .oi-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            margin: 4px 0 22px;
        }

        .oi-pretitle {
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: .09em;
            text-transform: uppercase;
            color: var(--oi-faint);
            margin-bottom: 6px;
        }

        .oi-title {
            margin: 0 0 6px;
            font-size: 22px;
            font-weight: 650;
            letter-spacing: -.2px;
            color: var(--oi-text);
        }

        .oi-desc {
            margin: 0;
            font-size: 13.5px;
            line-height: 1.6;
            color: var(--oi-sub);
            max-width: 640px;
        }

        .oi-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 12px;
            border-radius: 999px;
            background: #fff;
            border: 1px solid var(--oi-line);
            font-size: 12.5px;
            font-weight: 560;
            color: var(--oi-sub);
            white-space: nowrap;
            flex: none;
        }

        .oi-badge .oi-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #f79009;
            box-shadow: 0 0 0 3px rgba(247, 144, 9, .16);
        }

        .oi-card {
            background: #fff;
            border: 1px solid var(--oi-line);
            border-radius: 14px;
            box-shadow: 0 1px 2px rgba(16, 24, 40, .03), 0 10px 30px -18px rgba(16, 24, 40, .18);
            margin-bottom: 16px;
            overflow: hidden;
        }

        .oi-card-head {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 18px 22px;
            border-bottom: 1px solid #f1f2f5;
            background: linear-gradient(180deg, #fcfcfd, #ffffff);
        }

        .oi-step {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            font-size: 12.5px;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(140deg, #3b82f6, #1d4ed8);
            flex: none;
            margin-top: 1px;
        }

        .oi-card-title {
            margin: 0 0 4px;
            font-size: 15px;
            font-weight: 620;
            color: var(--oi-text);
        }

        .oi-card-sub {
            margin: 0;
            font-size: 12.8px;
            line-height: 1.6;
            color: var(--oi-sub);
        }

        .oi-card-body {
            padding: 20px 22px 22px;
        }

        .oi-label {
            display: block;
            font-size: 12.5px;
            font-weight: 560;
            color: var(--oi-sub);
            margin-bottom: 7px;
        }

        .oi-label code {
            background: var(--oi-soft);
            border: 1px solid var(--oi-line);
            border-radius: 5px;
            padding: 1px 5px;
            font-size: 12px;
            color: #344054;
        }

        .oi-field {
            margin-bottom: 16px;
        }

        .oi-input {
            position: relative;
            display: block;
        }

        .oi-input > svg {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: var(--oi-faint);
            pointer-events: none;
            z-index: 2;
        }

        .oi-input .form-control,
        .oi-input .form-select {
            height: 44px;
            padding-left: 37px;
            border-radius: 10px;
            border: 1px solid #e4e7ec;
            background-color: #fff;
            color: var(--oi-text);
            font-size: 13.8px;
            transition: border-color .16s ease, box-shadow .16s ease;
        }

        .oi-input .form-control:hover,
        .oi-input .form-select:hover {
            border-color: #cfd4dc;
        }

        .oi-input .form-control:focus,
        .oi-input .form-select:focus {
            border-color: var(--oi-brand);
            box-shadow: 0 0 0 3.5px rgba(37, 99, 235, .12);
            outline: 0;
        }

        .oi-input .form-control::placeholder {
            color: var(--oi-faint);
        }

        .oi-input.oi-has-btn .form-control {
            padding-right: 64px;
        }

        .oi-copy,
        .oi-peek {
            position: absolute;
            right: 7px;
            top: 50%;
            transform: translateY(-50%);
            height: 30px;
            border: 1px solid var(--oi-line);
            background: #fff;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 560;
            color: var(--oi-sub);
            padding: 0 10px;
            cursor: pointer;
            z-index: 2;
            transition: background .15s ease, color .15s ease, border-color .15s ease;
        }

        .oi-copy:hover,
        .oi-peek:hover {
            background: var(--oi-soft);
            color: var(--oi-text);
            border-color: #d0d5dd;
        }

        .oi-peek {
            width: 34px;
            padding: 0;
            display: grid;
            place-items: center;
        }

        .oi-peek svg {
            width: 15px;
            height: 15px;
        }

        .oi-hint {
            display: block;
            margin-top: 7px;
            font-size: 12px;
            line-height: 1.6;
            color: var(--oi-faint);
        }

        .oi-note {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-top: 12px;
            padding: 11px 13px;
            border-radius: 10px;
            font-size: 12.5px;
            line-height: 1.6;
        }

        .oi-note svg {
            width: 15px;
            height: 15px;
            flex: none;
            margin-top: 1.5px;
        }

        .oi-note-warn {
            background: #fffaeb;
            border: 1px solid #fedf89;
            color: #93370d;
        }

        .oi-note-info {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
        }

        .oi-note b {
            font-weight: 650;
        }

        .oi-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .oi-actions-end {
            justify-content: flex-end;
            margin-top: 4px;
        }

        .oi-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 40px;
            padding: 0 18px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            font-family: inherit;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none !important;
            transition: background .16s ease, border-color .16s ease, color .16s ease, transform .1s ease, box-shadow .16s ease;
            white-space: nowrap;
        }

        .oi-btn:active {
            transform: translateY(.5px);
        }

        .oi-btn-dark {
            background: var(--oi-dark);
            color: #fff !important;
            box-shadow: 0 1px 2px rgba(16, 24, 40, .16);
        }

        .oi-btn-dark:hover {
            background: var(--oi-dark-hover);
            color: #fff !important;
        }

        .oi-btn-ghost {
            background: #fff;
            border-color: #dcdfe4;
            color: #344054 !important;
        }

        .oi-btn-ghost:hover {
            background: var(--oi-soft);
            border-color: #c9cdd4;
            color: var(--oi-text) !important;
        }

        .oi-btn svg {
            width: 15px;
            height: 15px;
        }

        .oi-btn[disabled] {
            opacity: .65;
            cursor: default;
            transform: none;
        }

        .oi-side .oi-card-body {
            padding: 18px 20px 20px;
        }

        .oi-side-title {
            margin: 0 0 12px;
            font-size: 13.5px;
            font-weight: 620;
            color: var(--oi-text);
        }

        .oi-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .oi-list li {
            position: relative;
            padding-left: 24px;
            font-size: 12.8px;
            line-height: 1.65;
            color: var(--oi-sub);
            margin-bottom: 10px;
        }

        .oi-list li:last-child {
            margin-bottom: 0;
        }

        .oi-list li::before {
            content: "";
            position: absolute;
            left: 1px;
            top: 4px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #ecfdf3;
            border: 1px solid #abefc6;
        }

        .oi-list li::after {
            content: "";
            position: absolute;
            left: 5px;
            top: 8px;
            width: 5px;
            height: 3px;
            border-left: 1.6px solid #067647;
            border-bottom: 1.6px solid #067647;
            transform: rotate(-45deg);
        }

        .oi-kv {
            display: block;
            margin-top: 12px;
            padding: 10px 12px;
            background: var(--oi-soft);
            border: 1px solid var(--oi-line);
            border-radius: 9px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 11.8px;
            line-height: 1.5;
            color: #344054;
            word-break: break-all;
        }

        @media (max-width: 768px) {
            .oi-head {
                flex-direction: column;
                gap: 12px;
            }

            .oi-title {
                font-size: 19px;
            }

            .oi-card-head {
                padding: 15px 16px;
            }

            .oi-card-body {
                padding: 16px;
            }

            .oi-actions-end {
                justify-content: stretch;
            }

            .oi-actions-end .oi-btn {
                flex: 1 1 auto;
            }
        }
    </style>
@endpush

@section('content')
    <div class="oi-wrap">
        <div class="oi-head">
            <div>
                <div class="oi-pretitle">OLAINDEX · 初始化</div>
                <h2 class="oi-title">初始化安装</h2>
                <p class="oi-desc">完成 OneDrive 应用申请与参数配置。保存后回到首页绑定账号，站点即可对外提供目录浏览与直链服务。</p>
            </div>
            <span class="oi-badge"><span class="oi-dot"></span>待完成配置</span>
        </div>

        <div class="row g-3">
            <div class="col-12 col-lg-8">

                <section class="oi-card">
                    <header class="oi-card-head">
                        <span class="oi-step">1</span>
                        <div>
                            <h3 class="oi-card-title">申请 OneDrive 应用</h3>
                            <p class="oi-card-sub">复制回调地址，前往 Azure 应用注册创建应用，获取 client_id 与 client_secret。</p>
                        </div>
                    </header>
                    <div class="oi-card-body">
                        <form action="{{ route('apply') }}" method="get" target="_blank">
                            <input type="hidden" name="accountType" id="accountTypeApply" value="com">
                            <div class="oi-field">
                                <label class="oi-label" for="redirectUriApply">redirect_uri</label>
                                <div class="oi-input oi-has-btn">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M10 13.5a4 4 0 0 0 5.66 0l2.83-2.83a4 4 0 0 0-5.66-5.66L11.6 6.24"/>
                                        <path d="M14 10.5a4 4 0 0 0-5.66 0L5.5 13.33a4 4 0 0 0 5.66 5.66l1.24-1.24"/>
                                    </svg>
                                    <input type="text" class="form-control" id="redirectUriApply" name="redirectUri"
                                           value="{{ trim(config('app.url'),'/').'/callback' }}" spellcheck="false">
                                    <button type="button" class="oi-copy" data-copy="redirectUriApply">复制</button>
                                </div>
                                <span class="oi-hint">回调地址格式必须为 http(s)://你的域名/callback</span>
                            </div>

                            <div class="oi-note oi-note-warn">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 8v4.5"/>
                                    <path d="M12 16h.01"/>
                                </svg>
                                <span>此申请流程<b>仅支持国际版 OneDrive</b>，世纪互联版需单独申请。</span>
                            </div>

                            <div class="oi-actions" style="margin-top:16px">
                                <button type="submit" class="oi-btn oi-btn-dark">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M14 4h6v6"/>
                                        <path d="M20 4 11 13"/>
                                        <path d="M18 14.5V19a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 4 19V8a1.5 1.5 0 0 1 1.5-1.5H10"/>
                                    </svg>
                                    前往申请
                                </button>
                                <a class="oi-btn oi-btn-ghost" href="https://olaindex.github.io/oauth.html"
                                   target="_blank" rel="noopener">使用中转页申请</a>
                            </div>
                        </form>
                    </div>
                </section>

                <section class="oi-card">
                    <header class="oi-card-head">
                        <span class="oi-step">2</span>
                        <div>
                            <h3 class="oi-card-title">填写初始化配置</h3>
                            <p class="oi-card-sub">把 Azure 中获取到的参数填入下方，保存后立即生效。</p>
                        </div>
                    </header>
                    <div class="oi-card-body">
                        <form action="" method="post" id="oiForm">
                            @csrf

                            <div class="oi-field">
                                <label class="oi-label" for="redirectUri">redirect_uri</label>
                                <div class="oi-input oi-has-btn">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M10 13.5a4 4 0 0 0 5.66 0l2.83-2.83a4 4 0 0 0-5.66-5.66L11.6 6.24"/>
                                        <path d="M14 10.5a4 4 0 0 0-5.66 0L5.5 13.33a4 4 0 0 0 5.66 5.66l1.24-1.24"/>
                                    </svg>
                                    <input type="text" class="form-control" id="redirectUri" name="redirectUri"
                                           value="{{ trim(config('app.url'),'/').'/callback' }}" spellcheck="false">
                                    <button type="button" class="oi-copy" data-copy="redirectUri">复制</button>
                                </div>
                                <span class="oi-hint">须与 Azure 应用中配置的重定向 URI 完全一致</span>
                            </div>

                            <div class="oi-field">
                                <label class="oi-label" for="clientId"><code>client_id</code></label>
                                <div class="oi-input">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="6" width="18" height="12" rx="2.6"/>
                                        <path d="M7 12h4"/>
                                        <path d="M15.5 12h1.5"/>
                                    </svg>
                                    <input type="text" class="form-control" id="clientId" name="clientId"
                                           placeholder="例如 00000000-0000-0000-0000-000000000000"
                                           autocomplete="off" spellcheck="false">
                                </div>
                            </div>

                            <div class="oi-field">
                                <label class="oi-label" for="clientSecret"><code>client_secret</code></label>
                                <div class="oi-input oi-has-btn">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="4.5" y="10.5" width="15" height="9.5" rx="2.6"/>
                                        <path d="M8.2 10.5V7.8a3.8 3.8 0 0 1 7.6 0v2.7"/>
                                    </svg>
                                    <input type="password" class="form-control" id="clientSecret" name="clientSecret"
                                           placeholder="Azure 应用注册中生成的客户端密码值"
                                           autocomplete="new-password" spellcheck="false">
                                    <button type="button" class="oi-peek" data-peek="clientSecret" aria-label="显示密钥">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                             stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2.5 12S6 5.8 12 5.8 21.5 12 21.5 12 18 18.2 12 18.2 2.5 12 2.5 12Z"/>
                                            <circle cx="12" cy="12" r="2.9"/>
                                        </svg>
                                    </button>
                                </div>
                                <span class="oi-hint">仅填写“值”一栏，不要带 client_secret 前缀</span>
                            </div>

                            <div class="oi-field" style="margin-bottom:8px">
                                <label class="oi-label" for="accountType">账户类型</label>
                                <div class="oi-input">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="8.5"/>
                                        <path d="M3.5 12h17"/>
                                        <path d="M12 3.5a14 14 0 0 1 0 17a14 14 0 0 1 0-17"/>
                                    </svg>
                                    <select class="form-select" name="accountType" id="accountType">
                                        <option value="">选择账户类型</option>
                                        <option value="COM" selected>国际版</option>
                                        <option value="CN">国内版（世纪互联）</option>
                                        <option value="ALIYUN">阿里云盘（开放平台）</option>
                                    </select>
                                </div>
                            </div>

                            <div class="oi-actions oi-actions-end">
                                <span class="oi-hint" style="margin:0 auto 0 0">保存后请前往首页绑定账号</span>
                                <button type="submit" class="oi-btn oi-btn-dark" id="oiSave">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12.5 9.5 17 19 7.5"/>
                                    </svg>
                                    保存配置
                                </button>
                            </div>
                        </form>
                    </div>
                </section>
            </div>

            <div class="col-12 col-lg-4 oi-side">
                <section class="oi-card">
                    <div class="oi-card-body">
                        <h4 class="oi-side-title">需要准备</h4>
                        <ul class="oi-list">
                            <li>已注册的 Azure 应用</li>
                            <li>应用 client_id</li>
                            <li>客户端密码值 client_secret</li>
                            <li>与站点匹配的回调地址</li>
                        </ul>
                        <span class="oi-kv">{{ trim(config('app.url'),'/').'/callback' }}</span>
                    </div>
                </section>

                <section class="oi-card">
                    <div class="oi-card-body">
                        <h4 class="oi-side-title">注意事项</h4>
                        <div class="oi-note oi-note-info" style="margin-top:0">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 11v5"/>
                                <path d="M12 8h.01"/>
                            </svg>
                            <span>通过 CDN 开启 HTTPS 但源站未配证书时，回调可能被跳转回 http 导致申请失败。</span>
                        </div>
                        <div class="oi-note oi-note-warn">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3.5 21 19.5H3z"/>
                                <path d="M12 9.5v4"/>
                                <path d="M12 16.5h.01"/>
                            </svg>
                            <span>client_secret 属于敏感凭据，勿截图或写入公开仓库。</span>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@stop

@push('scripts')
    <script>
        (function () {
            document.querySelectorAll('[data-copy]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var el = document.getElementById(btn.getAttribute('data-copy'));
                    if (!el) { return; }
                    var text = el.value || '';
                    var flash = function () {
                        var old = btn.textContent;
                        btn.textContent = '已复制';
                        setTimeout(function () { btn.textContent = old; }, 1400);
                    };
                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(text).then(flash).catch(function () {
                            el.select();
                            try { document.execCommand('copy'); } catch (e) {}
                            flash();
                        });
                    } else {
                        el.select();
                        try { document.execCommand('copy'); } catch (e) {}
                        flash();
                    }
                });
            });

            document.querySelectorAll('[data-peek]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var el = document.getElementById(btn.getAttribute('data-peek'));
                    if (!el) { return; }
                    var show = el.type === 'password';
                    el.type = show ? 'text' : 'password';
                    btn.setAttribute('aria-label', show ? '隐藏密钥' : '显示密钥');
                    el.focus();
                });
            });

            var form = document.getElementById('oiForm');
            var save = document.getElementById('oiSave');
            if (form && save) {
                form.addEventListener('submit', function () {
                    save.disabled = true;
                });
            }

            // 「前往申请」按账户类型跳转到对应 Azure 门户（com → portal.azure.com，cn → portal.azure.cn）
            var typeSelect = document.getElementById('accountType');
            var typeApply = document.getElementById('accountTypeApply');
            if (typeSelect && typeApply) {
                var syncType = function () {
                    typeApply.value = (typeSelect.value || 'com').toLowerCase();
                };
                typeSelect.addEventListener('change', syncType);
                syncType();
            }
        })();
    </script>
@endpush
