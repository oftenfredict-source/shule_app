<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transport PASS - {{ $pass['full_name'] }}</title>
    <style>
        :root {
            --brand: #940000;
            --brand-dark: #6e0000;
            --black: #111;
            --white: #fff;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 28px 16px 40px;
            font-family: "Century Gothic", Arial, Helvetica, sans-serif;
            background: #eaeaea;
            color: var(--black);
        }
        .toolbar {
            max-width: 780px;
            margin: 0 auto 16px;
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }
        .toolbar .btn {
            border: 1px solid #ccc;
            background: #fff;
            color: #000;
            padding: 8px 14px;
            cursor: pointer;
            font-family: inherit;
            font-weight: 700;
            text-decoration: none;
        }
        .toolbar .btn-print {
            background: var(--brand);
            border-color: var(--brand);
            color: #fff;
        }
        .pass-sheet {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 24px;
        }
        .pass-label {
            width: 390px;
            margin-bottom: -12px;
            font-size: 0.72rem;
            font-weight: 700;
            color: #777;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .pass-card {
            width: 390px;
            height: 235px;
            border-radius: 14px;
            overflow: hidden;
            position: relative;
            background: var(--white);
            box-shadow: 0 10px 26px rgba(0,0,0,0.12);
        }
        .side-panel {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 34%;
            background: linear-gradient(165deg, var(--brand), var(--brand-dark));
            clip-path: polygon(28% 0, 100% 0, 100% 100%, 0 100%);
            z-index: 1;
        }

        /* FRONT */
        .header-band {
            position: absolute;
            left: 0;
            top: 0;
            width: 72%;
            height: 70px;
            background: var(--black);
            clip-path: polygon(0 0, 100% 0, 91% 100%, 0 100%);
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 16px 0 12px;
            z-index: 3;
        }
        .photo-ring {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            border: 2px solid var(--brand);
            overflow: hidden;
            background: #fff;
            flex-shrink: 0;
        }
        .photo-ring img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .header-text .name {
            color: #fff;
            font-weight: 800;
            font-size: 1rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 190px;
        }
        .header-text .role {
            color: #ffb4b4;
            font-size: 0.74rem;
            font-weight: 650;
            margin-top: 2px;
        }

        .logo-bubble {
            position: absolute;
            right: 18px;
            top: 48px;
            width: 78px;
            height: 78px;
            border-radius: 50%;
            background: #fff;
            z-index: 4;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            overflow: hidden;
            padding: 8px;
        }
        .logo-bubble img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .main-block {
            position: absolute;
            left: 14px;
            top: 88px;
            width: 55%;
            z-index: 3;
        }
        .id-line {
            font-size: 0.78rem;
            font-weight: 700;
            color: #222;
            margin-bottom: 10px;
        }
        .route-sign {
            border: 2px solid #111;
            border-radius: 4px;
            overflow: hidden;
            background: #0b3d91;
            margin-bottom: 10px;
        }
        .route-sign .sign-top {
            background: #111;
            color: #fff;
            font-size: 0.5rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-align: center;
            padding: 3px 6px;
            text-transform: uppercase;
        }
        .route-sign .sign-body {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 7px 8px;
            color: #fff;
        }
        .route-sign .sign-arrow {
            width: 0;
            height: 0;
            border-top: 6px solid transparent;
            border-bottom: 6px solid transparent;
            border-left: 9px solid #ffd200;
            flex-shrink: 0;
        }
        .route-sign .sign-name {
            font-size: 0.78rem;
            font-weight: 800;
            text-transform: uppercase;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .pickup-line {
            font-size: 0.74rem;
            font-weight: 650;
            color: #333;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .footer-band {
            position: absolute;
            left: 0;
            bottom: 0;
            width: 60%;
            height: 34px;
            background: var(--black);
            clip-path: polygon(0 0, 88% 0, 100% 100%, 0 100%);
            z-index: 3;
            display: flex;
            align-items: center;
            padding: 0 12px;
            color: #fff;
            font-size: 0.62rem;
            font-weight: 650;
        }
        .footer-band span {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .qr-slot {
            position: absolute;
            right: 14px;
            bottom: 12px;
            width: 74px;
            height: 74px;
            background: #fff;
            border: 2px solid #111;
            z-index: 4;
            padding: 3px;
        }
        .qr-slot .qr-box,
        .qr-slot img,
        .qr-slot canvas {
            width: 100% !important;
            height: 100% !important;
        }

        /* BACK */
        .pass-back .side-panel {
            width: 30%;
            clip-path: polygon(34% 0, 100% 0, 100% 100%, 0 100%);
        }
        .back-brand {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 34px;
            width: 70%;
            z-index: 3;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 16px;
        }
        .back-brand img {
            width: 54px;
            height: 54px;
            object-fit: contain;
            margin-bottom: 8px;
        }
        .back-brand .school {
            color: var(--brand);
            font-weight: 800;
            font-size: 0.9rem;
            text-transform: uppercase;
            line-height: 1.2;
            max-width: 220px;
        }
        .back-brand .meta {
            margin-top: 6px;
            font-size: 0.72rem;
            font-weight: 700;
            color: #555;
        }
        .back-brand .code {
            margin-top: 12px;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.03em;
            color: #111;
        }
        .status-pill {
            margin-top: 10px;
            display: inline-block;
            background: {{ $pass['pass_status'] === 'Active' ? '#198754' : '#6c757d' }};
            color: #fff !important;
            font-size: 0.68rem;
            font-weight: 800;
            padding: 4px 12px;
            text-transform: uppercase;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .toolbar, .pass-label { display: none !important; }
            .pass-card {
                box-shadow: none;
                page-break-after: always;
                margin: 12mm auto;
            }
            .pass-card:last-child { page-break-after: auto; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a class="btn" href="{{ route('admin.transport.students') }}">Back</a>
        <button type="button" class="btn btn-print" onclick="window.print()">Print PASS</button>
    </div>

    <div class="pass-sheet">
        <div class="pass-label">Front</div>
        <div class="pass-card">
            <div class="side-panel"></div>
            <div class="header-band">
                <div class="photo-ring">
                    <img src="{{ $pass['photo'] }}" alt="Student">
                </div>
                <div class="header-text">
                    <div class="name">{{ $pass['full_name'] }}</div>
                    <div class="role">{{ $pass['class_name'] }} · Transport Pass</div>
                </div>
            </div>
            <div class="logo-bubble">
                <img src="{{ $pass['school_logo'] }}" alt="School">
            </div>
            <div class="main-block">
                <div class="id-line">{{ $pass['admission_number'] }}</div>
                <div class="route-sign">
                    <div class="sign-top">Route</div>
                    <div class="sign-body">
                        <span class="sign-arrow"></span>
                        <span class="sign-name">{{ $pass['route_name'] }}</span>
                    </div>
                </div>
                <div class="pickup-line">{{ $pass['pickup_name'] }}</div>
            </div>
            <div class="footer-band">
                <span>{{ $pass['school_address'] }}</span>
            </div>
            <div class="qr-slot">
                <div class="qr-box" id="passQrFront"></div>
            </div>
        </div>

        <div class="pass-label">Back</div>
        <div class="pass-card pass-back">
            <div class="side-panel"></div>
            <div class="back-brand">
                <img src="{{ $pass['school_logo'] }}" alt="School">
                <div class="school">{{ $pass['school_name'] }}</div>
                <div class="meta">Transport Pass · {{ $pass['academic_year'] }}</div>
                <div class="code">{{ $pass['pass_code'] }}</div>
                <div class="status-pill">{{ $pass['pass_status'] }}</div>
            </div>
            <div class="footer-band">
                <span>{{ $pass['school_address'] }}</span>
            </div>
            <div class="qr-slot">
                <div class="qr-box" id="passQrBack"></div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        (function() {
            var payload = @json($pass['qr_payload']);
            function makeQr(id) {
                var el = document.getElementById(id);
                if (!el || !window.QRCode) return;
                new QRCode(el, {
                    text: payload,
                    width: 66,
                    height: 66,
                    correctLevel: QRCode.CorrectLevel.M
                });
            }
            makeQr('passQrFront');
            makeQr('passQrBack');
        })();
    </script>
</body>
</html>
