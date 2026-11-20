@php
    $skipSplash = true;
    $seo = [
        'title' => 'Forgot Password | ShuleXpert',
        'description' => 'Reset your ShuleXpert school account password. A new password is sent to your registered phone. Powered by EmCa Techonology.',
        'keywords' => 'ShuleXpert forgot password, reset password, EmCa Techonology',
        'canonical' => url('/forgot-password'),
        'robots' => 'noindex, follow',
    ];
@endphp
@extends('layouts.site')

@section('content')
<section class="sx-login-unique" style="--sx-login-bg: url('{{ asset('images/login-school-night.jpg') }}')">
    <div class="sx-login-unique__shell">
        <div class="sx-login-unique__card">
            <div class="sx-login-unique__head">
                <i class="fa fa-key" aria-hidden="true"></i>
                <h1>Forgot Password</h1>
            </div>

            <p class="sx-login-hint">Enter your username. A new password will be sent to your registered phone number.</p>

            <div id="fpAlert"></div>

            <form id="forgotPasswordForm" method="POST" action="{{ route('auth.forgot_password') }}">
                @csrf
                <label class="sx-login-label" for="fp_username">Username</label>
                <input type="text" id="fp_username" name="username" class="form-control sx-login-input" placeholder="Enter your username" required autocomplete="username">

                <button type="submit" class="btn btn-sx-auth" id="fpSubmitBtn" style="margin-top:8px;">
                    <i class="fa fa-paper-plane" aria-hidden="true"></i>
                    <span>Get Password</span>
                </button>
            </form>

            <div class="sx-login-unique__foot">
                <a href="{{ route('login') }}" data-book-nav>Back to Login</a>
                <span class="sx-login-dot">·</span>
                <a href="{{ route('site.contact') }}">Contact support</a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
@include('partials.auth_simple_styles')
@endpush

@push('scripts')
@include('partials.auth_book_nav')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fpForm = document.getElementById('forgotPasswordForm');
    if (!fpForm) return;

    fpForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        const btn = document.getElementById('fpSubmitBtn');
        const alertBox = document.getElementById('fpAlert');

        btn.disabled = true;
        btn.innerHTML = (typeof sxLogoBounceHtml === 'function' ? sxLogoBounceHtml() : '') + '<span>Sending...</span>';
        if (typeof sxShowAuthLoader === 'function') sxShowAuthLoader('Sending...');
        alertBox.innerHTML = '';

        try {
            const fd = new FormData(this);
            const res = await fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: fd
            });
            const data = await res.json();
            if (data && data.success) {
                alertBox.innerHTML = `<div class="sx-login-alert is-success">${data.message}</div>`;
                this.reset();
            } else {
                alertBox.innerHTML = `<div class="sx-login-alert">${data.message || 'Something went wrong. Please try again.'}</div>`;
            }
        } catch (err) {
            alertBox.innerHTML = `<div class="sx-login-alert">Network error. Please try again.</div>`;
        } finally {
            if (typeof sxHideAuthLoader === 'function') sxHideAuthLoader();
            btn.disabled = false;
            btn.innerHTML = '<i class="fa fa-paper-plane" aria-hidden="true"></i><span>Get Password</span>';
        }
    });
});
</script>
@endpush
