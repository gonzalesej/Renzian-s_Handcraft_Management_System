<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up — Renzian's Handcraft</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fef6f0;
            font-family: 'Segoe UI', Arial, sans-serif;
            position: relative;
            overflow: hidden;
            padding: 20px;
        }

        .bg-svg {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        .petal {
            position: fixed;
            border-radius: 50% 0 50% 0;
            opacity: 0;
            animation: floatPetal linear infinite;
            pointer-events: none;
            z-index: 1;
        }

        @keyframes floatPetal {
            0%   { opacity: 0;   transform: translateY(-20px) rotate(0deg); }
            10%  { opacity: 0.7; }
            90%  { opacity: 0.5; }
            100% { opacity: 0;   transform: translateY(110vh) rotate(320deg); }
        }

        .card {
            position: relative;
            z-index: 10;
            background: rgba(255, 255, 255, 0.92);
            border-radius: 22px;
            padding: 40px 44px 36px;
            width: 100%;
            max-width: 380px;
            box-shadow: 0 8px 48px rgba(120, 40, 60, 0.12);
            animation: slideUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(36px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .form-title {
            font-size: 26px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 6px;
            animation: fadeIn 0.6s 0.2s both;
        }

        .form-subtitle {
            font-size: 13px;
            color: #888;
            margin-bottom: 24px;
            animation: fadeIn 0.6s 0.25s both;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .error-message {
            background-color: #fee2e2;
            color: #dc2626;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 12.5px;
            margin-bottom: 18px;
            animation: fadeIn 0.4s both;
        }
        .error-message div { margin-bottom: 3px; }
        .error-message div:last-child { margin-bottom: 0; }

        .field { margin-bottom: 16px; animation: fadeIn 0.6s both; }
        .field:nth-child(1) { animation-delay: 0.3s; }
        .field:nth-child(2) { animation-delay: 0.35s; }
        .field:nth-child(3) { animation-delay: 0.4s; }
        .field:nth-child(4) { animation-delay: 0.45s; }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #444;
            margin-bottom: 7px;
        }

        .field-wrap {
            display: flex;
            align-items: center;
            border: 1.5px solid #e8e8e8;
            border-radius: 12px;
            background: #fafafa;
            padding: 0 16px;
            transition: border 0.2s, background 0.2s, box-shadow 0.2s;
        }

        .field-wrap:focus-within {
            border-color: #6b1a2a;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(107, 26, 42, 0.08);
        }

        .field-wrap i {
            font-size: 17px;
            color: #ccc;
            margin-right: 11px;
            flex-shrink: 0;
            transition: color 0.2s;
        }

        .field-wrap:focus-within i { color: #6b1a2a; }

        .field-wrap input {
            border: none;
            outline: none;
            background: transparent;
            font-size: 14px;
            color: #333;
            width: 100%;
            padding: 13px 0;
        }

        .field-wrap input::placeholder { color: #c8c8c8; }

        .register-btn {
            width: 100%;
            background: #6b1a2a;
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            letter-spacing: 0.03em;
            margin-top: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background 0.18s, transform 0.12s, box-shadow 0.18s;
            animation: fadeIn 0.6s 0.55s both;
        }

        .register-btn:hover {
            background: #8a2238;
            box-shadow: 0 6px 20px rgba(107, 26, 42, 0.25);
        }

        .register-btn:active { transform: scale(0.98); }
        .register-btn i { font-size: 17px; }
    </style>
</head>
<body>

    {{-- Floral SVG Background --}}
    <svg class="bg-svg" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <filter id="fb" x="-40%" y="-40%" width="180%" height="180%"><feGaussianBlur stdDeviation="18"/></filter>
            <filter id="fm" x="-25%" y="-25%" width="150%" height="150%"><feGaussianBlur stdDeviation="9"/></filter>
            <filter id="fs" x="-15%" y="-15%" width="130%" height="130%"><feGaussianBlur stdDeviation="5"/></filter>
        </defs>
        {{-- Background blobs --}}
        <ellipse cx="180"  cy="160"  rx="320" ry="250" fill="#fadadd" opacity="0.55" filter="url(#fb)"/>
        <ellipse cx="1280" cy="140"  rx="280" ry="230" fill="#fde8d0" opacity="0.5"  filter="url(#fb)"/>
        <ellipse cx="1300" cy="760"  rx="280" ry="220" fill="#e8d5f0" opacity="0.45" filter="url(#fb)"/>
        <ellipse cx="140"  cy="780"  rx="260" ry="210" fill="#d0e8f8" opacity="0.45" filter="url(#fb)"/>
        {{-- Top-left flower --}}
        <g filter="url(#fm)" opacity="0.9">
            <circle cx="100" cy="120" r="55" fill="#fadadd"/>
            <circle cx="100" cy="120" r="38" fill="#f7c5ca"/>
            <circle cx="100" cy="120" r="22" fill="#f4b0b8"/>
            <ellipse cx="52"  cy="97"  rx="32" ry="20" fill="#fadadd" transform="rotate(-30,52,97)"/>
            <ellipse cx="148" cy="95"  rx="32" ry="20" fill="#fadadd" transform="rotate(30,148,95)"/>
            <ellipse cx="82"  cy="60"  rx="28" ry="18" fill="#fee8ea" transform="rotate(-10,82,60)"/>
            <ellipse cx="118" cy="60"  rx="26" ry="17" fill="#fee8ea" transform="rotate(12,118,60)"/>
            <ellipse cx="54"  cy="150" rx="30" ry="18" fill="#fadadd" transform="rotate(-20,54,150)"/>
            <ellipse cx="146" cy="150" rx="27" ry="18" fill="#fadadd" transform="rotate(20,146,150)"/>
        </g>
        {{-- Top-right flower --}}
        <g filter="url(#fm)" opacity="0.88">
            <circle cx="1360" cy="90"  r="50" fill="#fde0c8"/>
            <circle cx="1360" cy="90"  r="34" fill="#fbd0b0"/>
            <circle cx="1360" cy="90"  r="20" fill="#f8c098"/>
            <ellipse cx="1316" cy="70" rx="28" ry="17" fill="#fde0c8" transform="rotate(-25,1316,70)"/>
            <ellipse cx="1404" cy="70" rx="28" ry="17" fill="#fde0c8" transform="rotate(25,1404,70)"/>
            <ellipse cx="1344" cy="48" rx="25" ry="16" fill="#feecd8" transform="rotate(-10,1344,48)"/>
            <ellipse cx="1376" cy="48" rx="23" ry="15" fill="#feecd8" transform="rotate(10,1376,48)"/>
            <ellipse cx="1316" cy="118" rx="26" ry="16" fill="#fde0c8" transform="rotate(-18,1316,118)"/>
            <ellipse cx="1404" cy="118" rx="24" ry="16" fill="#fde0c8" transform="rotate(18,1404,118)"/>
        </g>
        {{-- Bottom-left flower --}}
        <g filter="url(#fm)" opacity="0.88">
            <circle cx="120" cy="800" r="52" fill="#cce4f8"/>
            <circle cx="120" cy="800" r="36" fill="#b8d8f4"/>
            <circle cx="120" cy="800" r="21" fill="#a0c8ee"/>
            <ellipse cx="76"  cy="778" rx="28" ry="17" fill="#cce4f8" transform="rotate(-26,76,778)"/>
            <ellipse cx="164" cy="778" rx="28" ry="17" fill="#cce4f8" transform="rotate(26,164,778)"/>
            <ellipse cx="104" cy="756" rx="25" ry="16" fill="#ddeefb" transform="rotate(-10,104,756)"/>
            <ellipse cx="136" cy="756" rx="22" ry="15" fill="#ddeefb" transform="rotate(10,136,756)"/>
            <ellipse cx="76"  cy="826" rx="26" ry="15" fill="#cce4f8" transform="rotate(-16,76,826)"/>
            <ellipse cx="164" cy="826" rx="24" ry="15" fill="#cce4f8" transform="rotate(16,164,826)"/>
        </g>
        {{-- Bottom-right flower --}}
        <g filter="url(#fm)" opacity="0.88">
            <circle cx="1340" cy="810" r="56" fill="#e8d8f4"/>
            <circle cx="1340" cy="810" r="38" fill="#d8c0ec"/>
            <circle cx="1340" cy="810" r="22" fill="#c8a8e4"/>
            <ellipse cx="1294" cy="787" rx="30" ry="19" fill="#e8d8f4" transform="rotate(-28,1294,787)"/>
            <ellipse cx="1386" cy="787" rx="30" ry="19" fill="#e8d8f4" transform="rotate(28,1386,787)"/>
            <ellipse cx="1322" cy="764" rx="27" ry="17" fill="#f2ecfa" transform="rotate(-10,1322,764)"/>
            <ellipse cx="1358" cy="764" rx="25" ry="17" fill="#f2ecfa" transform="rotate(10,1358,764)"/>
            <ellipse cx="1294" cy="836" rx="29" ry="17" fill="#e8d8f4" transform="rotate(-18,1294,836)"/>
            <ellipse cx="1386" cy="836" rx="27" ry="17" fill="#e8d8f4" transform="rotate(18,1386,836)"/>
        </g>
        {{-- Leaf accents --}}
        <ellipse cx="170"  cy="192" rx="38" ry="14" fill="#c8e8c0" opacity="0.55" transform="rotate(-35,170,192)" filter="url(#fs)"/>
        <ellipse cx="36"   cy="158" rx="32" ry="12" fill="#b8deb0" opacity="0.5"  transform="rotate(22,36,158)"   filter="url(#fs)"/>
        <ellipse cx="1310" cy="158" rx="34" ry="13" fill="#c8e8c0" opacity="0.5"  transform="rotate(28,1310,158)" filter="url(#fs)"/>
        <ellipse cx="1400" cy="170" rx="30" ry="12" fill="#b8deb0" opacity="0.45" transform="rotate(-14,1400,170)" filter="url(#fs)"/>
        <ellipse cx="48"   cy="760" rx="34" ry="13" fill="#c8e8c0" opacity="0.48" transform="rotate(20,48,760)"   filter="url(#fs)"/>
        <ellipse cx="196"  cy="840" rx="32" ry="12" fill="#b8deb0" opacity="0.44" transform="rotate(-24,196,840)" filter="url(#fs)"/>
        <ellipse cx="1380" cy="756" rx="34" ry="13" fill="#c8e8c0" opacity="0.48" transform="rotate(-20,1380,756)" filter="url(#fs)"/>
        <ellipse cx="1260" cy="858" rx="30" ry="12" fill="#b8deb0" opacity="0.44" transform="rotate(14,1260,858)"  filter="url(#fs)"/>
        {{-- Small accent dots --}}
        <g filter="url(#fs)" opacity="0.4">
            <circle cx="320"  cy="320" r="14" fill="#fadadd"/>
            <circle cx="1120" cy="300" r="13" fill="#fde8d0"/>
            <circle cx="280"  cy="620" r="13" fill="#cce4f8"/>
            <circle cx="1160" cy="600" r="14" fill="#e8d8f4"/>
            <circle cx="140"  cy="460" r="11" fill="#e8d8f4"/>
            <circle cx="1300" cy="440" r="11" fill="#fde8d0"/>
        </g>
    </svg>

    {{-- Falling Petals --}}
    <div class="petal" style="width:10px;height:14px;background:#f7c5ca;left:8%;animation-duration:9s;animation-delay:0s;"></div>
    <div class="petal" style="width:8px;height:11px;background:#fde0c8;left:18%;animation-duration:11s;animation-delay:-3s;"></div>
    <div class="petal" style="width:11px;height:15px;background:#d8c0ec;left:30%;animation-duration:13s;animation-delay:-7s;"></div>
    <div class="petal" style="width:9px;height:12px;background:#b8d8f4;left:72%;animation-duration:10s;animation-delay:-2s;"></div>
    <div class="petal" style="width:10px;height:13px;background:#f7c5ca;left:82%;animation-duration:12s;animation-delay:-5s;"></div>
    <div class="petal" style="width:8px;height:11px;background:#fde0c8;left:91%;animation-duration:14s;animation-delay:-9s;"></div>
    <div class="petal" style="width:12px;height:16px;background:#e8d8f4;left:55%;animation-duration:15s;animation-delay:-4s;"></div>
    <div class="petal" style="width:7px;height:10px;background:#cce4f8;left:45%;animation-duration:8s;animation-delay:-1s;"></div>

    {{-- Register Card --}}
    <div class="card">
        <div class="form-title">Create an account</div>
        <div class="form-subtitle">Join Renzian's Handcraft</div>

        @if($errors->any())
        <div class="error-message">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
        @endif

        <form method="POST" action="/customer/register">
            @csrf

            <div class="field">
                <label>Full Name</label>
                <div class="field-wrap">
                    <i class="ti ti-user"></i>
                    <input type="text" name="name" placeholder="e.g. Juan Dela Cruz" value="{{ old('name') }}" required>
                </div>
            </div>

            <div class="field">
                <label>Username</label>
                <div class="field-wrap">
                    <i class="ti ti-at"></i>
                    <input type="text" name="username" placeholder="Choose a username" value="{{ old('username') }}" required>
                </div>
            </div>

            <div class="field">
                <label>Password</label>
                <div class="field-wrap">
                    <i class="ti ti-lock"></i>
                    <input type="password" name="password" placeholder="At least 6 characters" required>
                </div>
            </div>

            <div class="field">
                <label>Confirm Password</label>
                <div class="field-wrap">
                    <i class="ti ti-lock-check"></i>
                    <input type="password" name="password_confirmation" placeholder="Repeat your password" required>
                </div>
            </div>

            <button type="submit" class="register-btn">
                <i class="ti ti-user-plus"></i> Create Account
            </button>
        </form>

        <div style="text-align:center; margin-top:16px; font-size:13px; color:#888;">
            Already have an account? <a href="/login" style="color:#5d1c2a;font-weight:700;">Sign in</a>
        </div>
    </div>

</body>
</html>