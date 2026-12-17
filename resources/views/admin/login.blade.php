<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <meta name="robots" content="noindex,nofollow"/>
    <meta name="theme-color" content="#0b0f19"/>
    <title>{{ setting('site_name','OLAINDEX') }} · 登录</title>
    <style>
        :root{
            --bg:#f6f7f9;
            --bg-glow-1:rgba(37,99,235,.10);
            --bg-glow-2:rgba(16,185,129,.08);
            --card:#ffffff;
            --card-border:#e8eaee;
            --card-shadow:0 1px 2px rgba(16,24,40,.04),0 18px 48px -18px rgba(16,24,40,.22);
            --text:#0f172a;
            --text-sub:#667085;
            --text-faint:#98a2b3;
            --field:#ffffff;
            --field-border:#e4e7ec;
            --field-border-hover:#cfd4dc;
            --field-icon:#98a2b3;
            --ring:rgba(37,99,235,.16);
            --btn:#101828;
            --btn-hover:#1d2939;
            --btn-text:#ffffff;
            --danger:#b42318;
            --danger-bg:#fef3f2;
            --danger-border:#fecdca;
            --divider:#f0f1f4;
        }
        @media (prefers-color-scheme: dark){
            :root{
                --bg:#0b0f19;
                --bg-glow-1:rgba(59,130,246,.16);
                --bg-glow-2:rgba(16,185,129,.10);
                --card:#121826;
                --card-border:#1f2937;
                --card-shadow:0 1px 2px rgba(0,0,0,.4),0 24px 60px -24px rgba(0,0,0,.8);
                --text:#f2f4f7;
                --text-sub:#98a2b3;
                --text-faint:#667085;
                --field:#0d1421;
                --field-border:#243044;
                --field-border-hover:#334155;
                --field-icon:#64748b;
                --ring:rgba(96,165,250,.22);
                --btn:#f2f4f7;
                --btn-hover:#d0d5dd;
                --btn-text:#0b0f19;
                --danger:#fda29b;
                --danger-bg:rgba(180,35,24,.12);
                --danger-border:rgba(253,162,155,.28);
                --divider:#1b2333;
            }
        }

        *{box-sizing:border-box}
        html,body{height:100%}
        body{
            margin:0;
            background:var(--bg);
            color:var(--text);
            font-family:ui-sans-serif,-apple-system,BlinkMacSystemFont,"Segoe UI","PingFang SC","Hiragino Sans GB","Microsoft YaHei",sans-serif;
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:28px 20px;
            position:relative;
            overflow-x:hidden;
        }
        body::before,
        body::after{
            content:"";
            position:fixed;
            border-radius:50%;
            filter:blur(90px);
            pointer-events:none;
            z-index:0;
        }
        body::before{
            width:560px;height:560px;
            top:-220px;left:-160px;
            background:var(--bg-glow-1);
        }
        body::after{
            width:480px;height:480px;
            bottom:-200px;right:-140px;
            background:var(--bg-glow-2);
        }

        .shell{
            position:relative;
            z-index:1;
            width:100%;
            max-width:404px;
        }

        .brand{
            display:flex;
            align-items:center;
            justify-content:center;
            gap:11px;
            margin-bottom:26px;
        }
        .brand-mark{
            width:38px;height:38px;
            border-radius:11px;
            display:grid;
            place-items:center;
            color:#fff;
            background:linear-gradient(140deg,#3b82f6,#1d4ed8 55%,#1e40af);
            box-shadow:0 8px 20px -8px rgba(29,78,216,.7);
            flex:none;
        }
        .brand-mark svg{width:20px;height:20px;display:block}
        .brand-name{
            font-size:17px;
            font-weight:650;
            letter-spacing:.2px;
            color:var(--text);
        }

        .card{
            background:var(--card);
            border:1px solid var(--card-border);
            border-radius:18px;
            box-shadow:var(--card-shadow);
            padding:32px 30px 28px;
        }

        .card h1{
            margin:0 0 6px;
            font-size:21px;
            font-weight:650;
            letter-spacing:-.2px;
            text-align:center;
        }
        .card .sub{
            margin:0 0 24px;
            text-align:center;
            font-size:13.5px;
            color:var(--text-sub);
            line-height:1.5;
        }

        .alert{
            display:flex;
            gap:9px;
            align-items:flex-start;
            padding:11px 13px;
            margin-bottom:18px;
            border-radius:11px;
            background:var(--danger-bg);
            border:1px solid var(--danger-border);
            color:var(--danger);
            font-size:13px;
            line-height:1.5;
        }
        .alert svg{width:16px;height:16px;flex:none;margin-top:1px}

        .field{display:block;margin-bottom:16px}
        .field-label{
            display:block;
            font-size:12.5px;
            font-weight:560;
            color:var(--text-sub);
            margin-bottom:7px;
            letter-spacing:.1px;
        }
        .field-box{
            display:flex;
            align-items:center;
            gap:10px;
            height:46px;
            padding:0 13px;
            background:var(--field);
            border:1px solid var(--field-border);
            border-radius:11px;
            transition:border-color .16s ease,box-shadow .16s ease,background .16s ease;
        }
        .field-box:hover{border-color:var(--field-border-hover)}
        .field-box:focus-within{
            border-color:#2563eb;
            box-shadow:0 0 0 3.5px var(--ring);
        }
        .field-box.is-error{border-color:var(--danger)}
        .field-box.is-error:focus-within{box-shadow:0 0 0 3.5px rgba(180,35,24,.14)}
        .field-box > svg{
            width:17px;height:17px;
            color:var(--field-icon);
            flex:none;
            transition:color .16s ease;
        }
        .field-box:focus-within > svg{color:#2563eb}
        .field-box input{
            flex:1 1 auto;
            min-width:0;
            height:100%;
            border:0;
            outline:0;
            background:transparent;
            color:var(--text);
            font-size:14.5px;
            font-family:inherit;
            letter-spacing:.2px;
        }
        .field-box input::placeholder{color:var(--text-faint)}
        .field-box input:-webkit-autofill,
        .field-box input:-webkit-autofill:hover,
        .field-box input:-webkit-autofill:focus{
            -webkit-text-fill-color:var(--text);
            -webkit-box-shadow:0 0 0 1000px var(--field) inset;
            transition:background-color 9999s ease-out 0s;
        }
        .field-hint{
            display:block;
            margin-top:6px;
            font-size:12px;
            color:var(--danger);
            min-height:0;
        }

        .peek{
            border:0;
            background:transparent;
            padding:4px;
            margin:-4px -4px -4px 0;
            cursor:pointer;
            color:var(--field-icon);
            display:grid;
            place-items:center;
            border-radius:7px;
            flex:none;
            transition:color .16s ease,background .16s ease;
        }
        .peek:hover{color:var(--text-sub);background:var(--divider)}
        .peek svg{width:17px;height:17px;display:block}

        .row-between{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:12px;
            margin:2px 0 22px;
        }
        .check{
            display:inline-flex;
            align-items:center;
            gap:8px;
            cursor:pointer;
            font-size:13px;
            color:var(--text-sub);
            user-select:none;
        }
        .check input{
            appearance:none;
            -webkit-appearance:none;
            width:16px;height:16px;
            margin:0;
            border:1px solid var(--field-border-hover);
            border-radius:5px;
            background:var(--field);
            cursor:pointer;
            position:relative;
            flex:none;
            transition:background .15s ease,border-color .15s ease;
        }
        .check input:checked{
            background:#2563eb;
            border-color:#2563eb;
        }
        .check input:checked::after{
            content:"";
            position:absolute;
            left:4.6px;top:1.4px;
            width:4.6px;height:8.4px;
            border:solid #fff;
            border-width:0 2px 2px 0;
            transform:rotate(45deg);
        }
        .check input:focus-visible{
            outline:0;
            box-shadow:0 0 0 3.5px var(--ring);
        }

        .btn{
            width:100%;
            height:46px;
            border:0;
            border-radius:11px;
            background:var(--btn);
            color:var(--btn-text);
            font-size:14.5px;
            font-weight:600;
            font-family:inherit;
            letter-spacing:.3px;
            cursor:pointer;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            transition:background .16s ease,transform .1s ease,opacity .16s ease;
        }
        .btn:hover{background:var(--btn-hover)}
        .btn:active{transform:translateY(.5px)}
        .btn:focus-visible{outline:0;box-shadow:0 0 0 3.5px var(--ring)}
        .btn[disabled]{opacity:.62;cursor:default;transform:none}
        .btn .spin{
            width:14px;height:14px;
            border:2px solid currentColor;
            border-right-color:transparent;
            border-radius:50%;
            animation:spin .7s linear infinite;
            display:none;
        }
        .btn.is-loading .spin{display:block}
        @keyframes spin{to{transform:rotate(360deg)}}

        .foot{
            margin-top:20px;
            padding-top:18px;
            border-top:1px solid var(--divider);
            text-align:center;
        }
        .foot a{
            display:inline-flex;
            align-items:center;
            gap:6px;
            color:var(--text-sub);
            font-size:13px;
            text-decoration:none;
            transition:color .15s ease;
        }
        .foot a:hover{color:var(--text)}
        .foot a svg{width:14px;height:14px}

        .copyright{
            margin-top:18px;
            text-align:center;
            font-size:11.5px;
            color:var(--text-faint);
            letter-spacing:.2px;
        }

        @media (max-width:420px){
            body{padding:20px 14px;align-items:flex-start;padding-top:48px}
            .card{padding:26px 20px 22px;border-radius:15px}
            .card h1{font-size:19px}
        }
        @media (prefers-reduced-motion:reduce){
            *{animation:none!important;transition:none!important}
        }
    </style>
</head>
<body>
<div class="shell">
    <div class="brand">
        <span class="brand-mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6.5 18.5a4 4 0 0 1-.4-7.98A5.5 5.5 0 0 1 17 9.2a3.8 3.8 0 0 1 .6 7.55"/>
                <path d="M12 12v6.5"/>
                <path d="M9.6 16.1 12 18.5l2.4-2.4"/>
            </svg>
        </span>
        <span class="brand-name">{{ setting('site_name','OLAINDEX') }}</span>
    </div>

    <div class="card">
        <h1>欢迎回来</h1>
        <p class="sub">登录以进入管理控制台</p>

        @if ($errors->any())
            <div class="alert" role="alert">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 8v4.5"/>
                    <path d="M12 16h.01"/>
                </svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="" method="post" autocomplete="off" id="loginForm" novalidate>
            @csrf

            <label class="field">
                <span class="field-label">用户名</span>
                <span class="field-box @if($errors->has('name')) is-error @endif">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="8" r="3.6"/>
                        <path d="M4.8 20a7.2 7.2 0 0 1 14.4 0"/>
                    </svg>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                           placeholder="请输入用户名" required autofocus
                           autocomplete="username" spellcheck="false" autocapitalize="off">
                </span>
                @if($errors->has('name'))
                    <span class="field-hint">{{ $errors->first('name') }}</span>
                @endif
            </label>

            <label class="field">
                <span class="field-label">密码</span>
                <span class="field-box @if($errors->has('password')) is-error @endif">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="4.5" y="10.5" width="15" height="9.5" rx="2.6"/>
                        <path d="M8.2 10.5V7.8a3.8 3.8 0 0 1 7.6 0v2.7"/>
                    </svg>
                    <input type="password" id="password" name="password"
                           placeholder="请输入密码" required
                           autocomplete="current-password">
                    <button type="button" class="peek" id="peek" aria-label="显示密码" tabindex="-1">
                        <svg id="eyeOpen" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2.5 12S6 5.8 12 5.8 21.5 12 21.5 12 18 18.2 12 18.2 2.5 12 2.5 12Z"/>
                            <circle cx="12" cy="12" r="2.9"/>
                        </svg>
                    </button>
                </span>
                @if($errors->has('password'))
                    <span class="field-hint">{{ $errors->first('password') }}</span>
                @endif
            </label>

            <div class="row-between">
                <label class="check">
                    <input type="checkbox" name="remember" value="1" @if(old('remember')) checked @endif>
                    <span>记住设备</span>
                </label>
            </div>

            <button type="submit" class="btn" id="submitBtn">
                <span class="spin" aria-hidden="true"></span>
                <span id="btnText">登录</span>
            </button>
        </form>

        <div class="foot">
            <a href="{{ route('home') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14.5 6.5 9 12l5.5 5.5"/>
                </svg>
                返回首页
            </a>
        </div>
    </div>

    <div class="copyright">{{ setting('site_name','OLAINDEX') }} · Powered by OLAINDEX</div>
</div>

<script>
    (function () {
        var pwd = document.getElementById('password');
        var peek = document.getElementById('peek');
        if (pwd && peek) {
            peek.addEventListener('click', function () {
                var show = pwd.type === 'password';
                pwd.type = show ? 'text' : 'password';
                peek.setAttribute('aria-label', show ? '隐藏密码' : '显示密码');
                pwd.focus();
            });
        }
        var form = document.getElementById('loginForm');
        var btn = document.getElementById('submitBtn');
        var txt = document.getElementById('btnText');
        if (form && btn) {
            form.addEventListener('submit', function () {
                if (!form.checkValidity()) { return; }
                btn.disabled = true;
                btn.classList.add('is-loading');
                if (txt) { txt.textContent = '登录中'; }
            });
        }
    })();
</script>
</body>
</html>
