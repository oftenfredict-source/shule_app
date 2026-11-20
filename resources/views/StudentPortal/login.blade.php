<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, follow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Student Portal | ShuleXpert</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    @include('partials.auth_simple_styles')
</head>
<body class="sp-login" style="margin:0;background:#1a0a0a;">
    <section class="sx-login-unique is-standalone" style="--sx-login-bg: url('{{ asset('images/login-school-night.jpg') }}')">
        <div class="sx-login-unique__shell">
            <div class="sx-login-unique__card">
                <div class="sx-login-unique__head">
                    <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                    <h1>Student Portal</h1>
                </div>

                <p class="sx-login-hint">Use the admission number issued by your school. No password required.</p>

                @if(session('error'))
                    <div class="sx-login-alert" role="alert">{{ session('error') }}</div>
                @endif

                <form id="studentPortalForm" method="POST" action="{{ route('student_portal.login.submit') }}">
                    @csrf
                    <label class="sx-login-label" for="admission_number">Admission number</label>
                    <input
                        id="admission_number"
                        name="admission_number"
                        type="text"
                        class="sx-login-input"
                        value="{{ old('admission_number') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="e.g. SCH001/001/2026"
                    >
                    @error('admission_number')
                        <div class="sx-login-alert" style="margin-top:8px;">{{ $message }}</div>
                    @enderror

                    <button class="btn-sx-auth" type="submit" id="studentPortalBtn" style="margin-top:8px;">
                        <i class="fa fa-sign-in" aria-hidden="true"></i>
                        <span>Continue</span>
                    </button>
                </form>

                <div class="sx-login-unique__foot">
                    <a href="{{ route('login') }}" data-book-nav>Staff login</a>
                </div>
            </div>
        </div>
    </section>

    @include('partials.auth_book_nav')
    <script>
    (function () {
        var form = document.getElementById('studentPortalForm');
        var btn = document.getElementById('studentPortalBtn');
        if (!form || !btn) return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            btn.disabled = true;
            btn.innerHTML = (typeof sxLogoBounceHtml === 'function' ? sxLogoBounceHtml() : '') + '<span>Please wait...</span>';
            if (typeof sxShowAuthLoader === 'function') {
                sxShowAuthLoader('Loading...');
            }
            // Keep bounce visible briefly, then submit
            setTimeout(function () {
                form.submit();
            }, 700);
        });
    })();
    </script>
</body>
</html>
