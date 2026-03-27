<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" id="html-root">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%237c3aed'%3E%3Cpath d='M0 1.5A.5.5 0 0 1 .5 1H14a.5.5 0 0 1 0 1H.5A.5.5 0 0 1 0 1.5M0 14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2a2 2 0 0 0-2 2zm8.5-1.5a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0 0 1h3a.5.5 0 0 0 .5-.5M2 5.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5m0 3a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5M2 11.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5'/%3E%3C/svg%3E">

    <title>{{ config('app.name', 'Kasyntra') }} — Login</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        :root{
            --accent:#7c3aed;--accent2:#a78bfa;
            --bg1:#f5f3ff;
            --glass:rgba(255,255,255,0.55);--glass-border:rgba(124,58,237,0.18);
            --glass-hover:rgba(255,255,255,0.72);
            --text:#1e1b4b;--text2:#6d6a8a;--text3:#a5a3c0;
            --card-shadow:0 4px 24px rgba(124,58,237,0.08);
            --orb-opacity:.35;
        }
        html.dark{
            --bg1:#0d0b1a;
            --glass:rgba(255,255,255,0.05);--glass-border:rgba(167,139,250,0.15);
            --glass-hover:rgba(255,255,255,0.09);
            --text:#ede9fe;--text2:#a5a3c0;--text3:#6d6a8a;
            --card-shadow:0 4px 24px rgba(0,0,0,0.5);
            --orb-opacity:.15;
        }
        body{
            font-family:'Figtree','Segoe UI',sans-serif;
            background:var(--bg1);
            color:var(--text);
            font-size:15px;
            transition:background .4s,color .4s;
            min-height:100vh;
            overflow-x:hidden;
            position:relative;
        }
        .orbs{position:fixed;inset:0;pointer-events:none;z-index:0;overflow:hidden}
        .orb{position:absolute;border-radius:50%;filter:blur(80px);opacity:var(--orb-opacity);transition:opacity .4s}
        .o1{width:500px;height:500px;background:#7c3aed;top:-100px;left:-80px;animation:float1 8s ease-in-out infinite}
        .o2{width:350px;height:350px;background:#4f46e5;bottom:0;right:80px;animation:float2 10s ease-in-out infinite}
        .o3{width:250px;height:250px;background:#a78bfa;top:40%;left:35%;animation:float3 12s ease-in-out infinite}
        @keyframes float1{0%,100%{transform:translate(0,0)}50%{transform:translate(30px,30px)}}
        @keyframes float2{0%,100%{transform:translate(0,0)}50%{transform:translate(-20px,-30px)}}
        @keyframes float3{0%,100%{transform:translate(0,0)}50%{transform:translate(20px,-20px)}}
        .login-container{
            min-height:100vh;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            padding:24px;
            position:relative;
            z-index:1;
        }
        .login-card{
            background:var(--glass);
            backdrop-filter:blur(20px);
            -webkit-backdrop-filter:blur(20px);
            border:0.5px solid var(--glass-border);
            border-radius:24px;
            padding:40px;
            width:100%;
            max-width:420px;
            box-shadow:var(--card-shadow);
            transition:all .3s ease;
        }
        .login-card:hover{
            transform:translateY(-2px);
            box-shadow:0 8px 32px rgba(124,58,237,0.12);
        }
        .logo-section{
            text-align:center;
            margin-bottom:32px;
        }
        .logo-icon{
            width:60px;height:60px;
            border-radius:16px;
            background:linear-gradient(135deg,#7c3aed,#4f46e5);
            display:flex;
            align-items:center;
            justify-content:center;
            margin:0 auto 16px;
            font-size:24px;
            color:#fff;
            box-shadow:0 8px 24px rgba(124,58,237,0.3);
        }
        .logo-title{
            font-size:24px;
            font-weight:700;
            color:var(--text);
            margin-bottom:4px;
        }
        .logo-subtitle{
            font-size:14px;
            color:var(--text2);
        }
        .form-group{
            margin-bottom:20px;
        }
        .form-label{
            display:block;
            font-size:14px;
            font-weight:600;
            color:var(--text);
            margin-bottom:8px;
        }
        .form-input{
            width:100%;
            padding:12px 16px;
            border-radius:12px;
            border:0.5px solid var(--glass-border);
            background:var(--glass);
            color:var(--text);
            font-size:14px;
            transition:all .2s ease;
            outline:none;
        }
        .form-input:focus{
            border-color:var(--accent);
            box-shadow:0 0 0 3px rgba(124,58,237,0.1);
        }
        .form-input::placeholder{
            color:var(--text3);
        }
        .form-error{
            font-size:12px;
            color:#ef4444;
            margin-top:6px;
        }
        .checkbox-group{
            display:flex;
            align-items:center;
            gap:8px;
            margin:16px 0;
        }
        .checkbox-input{
            width:18px;
            height:18px;
            accent-color:var(--accent);
            cursor:pointer;
        }
        .checkbox-label{
            font-size:14px;
            color:var(--text2);
            cursor:pointer;
        }
        .btn-login{
            width:100%;
            padding:14px;
            border-radius:12px;
            border:none;
            background:linear-gradient(135deg,#7c3aed,#4f46e5);
            color:#fff;
            font-size:15px;
            font-weight:600;
            cursor:pointer;
            transition:all .2s ease;
            display:flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            margin-top:24px;
        }
        .btn-login:hover{
            transform:translateY(-1px);
            box-shadow:0 8px 24px rgba(124,58,237,0.4);
        }
        .btn-login:active{
            transform:translateY(0);
        }
        .form-footer{
            text-align:center;
            margin-top:24px;
            padding-top:20px;
            border-top:0.5px solid var(--glass-border);
        }
        .form-footer a{
            font-size:14px;
            color:var(--accent2);
            text-decoration:none;
            transition:color .2s;
        }
        .form-footer a:hover{
            color:var(--accent);
        }
        .theme-toggle{
            position:fixed;
            top:20px;
            right:20px;
            width:44px;
            height:44px;
            border-radius:12px;
            border:0.5px solid var(--glass-border);
            background:var(--glass);
            backdrop-filter:blur(16px);
            -webkit-backdrop-filter:blur(16px);
            display:flex;
            align-items:center;
            justify-content:center;
            cursor:pointer;
            transition:all .2s ease;
            color:var(--text2);
            z-index:100;
        }
        .theme-toggle:hover{
            background:var(--glass-hover);
            color:var(--text);
        }
        .session-status{
            padding:12px 16px;
            border-radius:12px;
            background:rgba(16,185,129,0.1);
            border:0.5px solid rgba(16,185,129,0.2);
            color:#10b981;
            font-size:14px;
            margin-bottom:20px;
        }
        .input-wrapper{
            position:relative;
        }
        .input-icon{
            position:absolute;
            left:16px;
            top:50%;
            transform:translateY(-50%);
            color:var(--text3);
            font-size:16px;
        }
        .input-with-icon{
            padding-left:44px;
        }
        @media(max-width:640px){
            .login-card{
                padding:28px 24px;
            }
            .logo-icon{
                width:50px;
                height:50px;
                font-size:20px;
            }
            .logo-title{
                font-size:20px;
            }
        }
        @media(max-width:380px){
            .login-container{
                padding:12px;
            }
            .login-card{
                padding:20px 16px;
                border-radius:16px;
            }
            .logo-icon{
                width:44px;
                height:44px;
                font-size:18px;
            }
            .logo-title{
                font-size:18px;
            }
            .logo-subtitle{
                font-size:12px;
            }
            .form-input{
                padding:10px 12px;
                font-size:13px;
            }
            .btn-login{
                padding:12px;
                font-size:14px;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Orbs -->
    <div class="orbs">
        <div class="orb o1"></div>
        <div class="orb o2"></div>
        <div class="orb o3"></div>
    </div>

    <!-- Theme Toggle -->
    <button class="theme-toggle" onclick="toggleDark()" title="Toggle tema">
        <i class="bi bi-sun" id="theme-ico" style="font-size:18px"></i>
    </button>

    <div class="login-container">
        <div class="login-card">
            {{ $slot }}
        </div>
    </div>

    <script>
        const html = document.getElementById('html-root');
        const saved = localStorage.getItem('kasyntra-theme');
        if (saved === 'dark') { 
            html.classList.add('dark'); 
            document.getElementById('theme-ico').className = 'bi bi-moon'; 
        }

        function toggleDark() {
            const isDark = html.classList.toggle('dark');
            localStorage.setItem('kasyntra-theme', isDark ? 'dark' : 'light');
            document.getElementById('theme-ico').className = isDark ? 'bi bi-moon' : 'bi bi-sun';
        }
    </script>
</body>
</html>