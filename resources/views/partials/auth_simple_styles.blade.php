{{-- Shared simple auth card styles (login / student portal / forgot password) --}}
<style>
:root {
    --sx-brand: #940000;
    --sx-brand-deep: #7a0000;
}
.sx-login-unique {
    position: relative;
    min-height: calc(100vh - 180px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 36px 16px 48px;
    overflow: hidden;
    background-color: #1a0a0a;
    background-image: var(--sx-login-bg);
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}
.sx-login-unique.is-standalone {
    min-height: 100vh;
}
.sx-login-unique::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(20, 0, 0, .35);
    pointer-events: none;
}
.sx-login-unique__shell {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 420px;
    perspective: 1200px;
}
.sx-login-unique__card {
    background: #fff;
    border: 0;
    border-radius: 0;
    padding: 32px 28px 24px;
    box-shadow: 0 12px 36px rgba(0,0,0,.18);
    transform-style: preserve-3d;
    backface-visibility: hidden;
}
.sx-login-unique__head {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding-bottom: 14px;
    margin-bottom: 18px;
    border-bottom: 1px solid #e8e8e8;
    text-align: center;
}
.sx-login-unique__head i {
    color: var(--sx-brand);
    font-size: 1.35rem;
}
.sx-login-unique__head h1 {
    margin: 0;
    color: var(--sx-brand);
    font-size: 1.15rem;
    font-weight: 800;
    letter-spacing: .04em;
    text-transform: uppercase;
    font-family: "Century Gothic", Arial, sans-serif;
}
.sx-login-label {
    display: block;
    color: #111;
    font-weight: 800;
    font-size: .78rem;
    letter-spacing: .04em;
    text-transform: uppercase;
    margin: 0 0 8px;
    font-family: "Century Gothic", Arial, sans-serif;
}
.sx-login-label + .sx-login-input,
.sx-login-label + .sx-login-pass-wrap {
    margin-bottom: 16px;
}
.sx-login-input {
    width: 100%;
    border-radius: 0 !important;
    border: 1px solid #d0d0d0 !important;
    min-height: 44px;
    padding: 10px 12px;
    color: #111 !important;
    background: #fff !important;
    box-shadow: none !important;
    font-family: "Century Gothic", Arial, sans-serif;
    font-size: 1rem;
}
.sx-login-input:focus {
    border-color: var(--sx-brand) !important;
    box-shadow: 0 0 0 2px rgba(148,0,0,.12) !important;
    outline: none;
}
.sx-login-pass-wrap {
    position: relative;
    margin-bottom: 16px;
}
.sx-login-pass-wrap .sx-login-input {
    padding-right: 48px;
    margin-bottom: 0;
}
.sx-toggle-pass {
    position: absolute;
    right: 0;
    top: 0;
    bottom: 0;
    width: 44px;
    border: 1px solid #d0d0d0;
    border-left: 0;
    background: #f7f7f7;
    color: #555;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.sx-toggle-pass:hover { color: var(--sx-brand); }
.sx-login-remember-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin: 4px 0 18px;
}
.sx-login-remember {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #111;
    font-size: .9rem;
    font-weight: 600;
    margin: 0;
    cursor: pointer;
}
.sx-login-remember input {
    width: 16px;
    height: 16px;
    accent-color: var(--sx-brand);
}
.sx-login-forgot {
    color: var(--sx-brand) !important;
    font-size: .82rem;
    font-weight: 700;
    text-decoration: none !important;
}
.btn-sx-auth {
    width: 100%;
    background: var(--sx-brand) !important;
    color: #fff !important;
    border: 0 !important;
    border-radius: 0 !important;
    font-weight: 800 !important;
    min-height: 46px;
    text-transform: uppercase;
    letter-spacing: .03em;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    cursor: pointer;
    font-family: "Century Gothic", Arial, sans-serif;
}
.btn-sx-auth:hover,
.btn-sx-auth:focus {
    background: var(--sx-brand-deep) !important;
    color: #fff !important;
}
.btn-sx-auth:disabled {
    opacity: .85;
    cursor: wait;
}
.sx-login-unique__foot {
    margin-top: 18px;
    padding-top: 14px;
    border-top: 1px solid #e8e8e8;
    text-align: center;
    font-size: .82rem;
}
.sx-login-unique__foot a {
    color: var(--sx-brand) !important;
    font-weight: 700;
    text-decoration: none !important;
}
.sx-login-dot { color: #999; margin: 0 6px; }
.sx-login-hint {
    color: #555;
    font-size: .84rem;
    line-height: 1.45;
    text-align: center;
    margin: 0 0 16px;
}
.sx-login-alert {
    margin-bottom: 14px;
    padding: 10px 12px;
    border: 1px solid #f0c2c2;
    background: #fff5f5;
    color: #6b0000;
    font-size: .86rem;
}
.sx-login-alert.is-success {
    border-color: #b9e3c2;
    background: #eefaf0;
    color: #1b7a34;
}
.sx-otp-panel {
    border: 1px solid #f0dada;
    overflow: hidden;
    background: #fff8f8;
}
.sx-otp-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--sx-brand);
    color: #fff;
    padding: 10px 14px;
}
.sx-otp-head h6 { margin: 0; color: #fff; font-weight: 800; }
.sx-otp-boxes .form-control,
.sx-otp-boxes input {
    text-align: center;
    font-weight: 800;
    border-radius: 0;
    min-height: 44px;
    border: 1px solid #d0d0d0;
}
.sx-login-powered {
    margin-top: 16px;
    text-align: center;
    color: rgba(255,255,255,.78);
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .14em;
    text-transform: uppercase;
}

/* Book page-turn (fast) */
.sx-login-unique__card.book-open-in {
    animation: sxBookOpenIn .28s ease-out both;
    transform-origin: left center;
}
.sx-login-unique__card.book-open-out {
    animation: sxBookOpenOut .28s ease-in both;
    transform-origin: left center;
}
@keyframes sxBookOpenIn {
    from { opacity: 0; transform: perspective(1100px) rotateY(-72deg); }
    to { opacity: 1; transform: perspective(1100px) rotateY(0deg); }
}
@keyframes sxBookOpenOut {
    from { opacity: 1; transform: perspective(1100px) rotateY(0deg); }
    to { opacity: 0; transform: perspective(1100px) rotateY(72deg); }
}

/* Logo bounce loader (button + overlay) */
.sx-logo-bounce {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    vertical-align: middle;
}
.sx-logo-bounce img {
    width: 32px;
    height: 32px;
    object-fit: contain;
    display: block;
    position: relative;
    animation: sxLogoBounceY .65s ease-in-out infinite !important;
    transform: none !important;
}
@keyframes sxLogoBounceY {
    0%, 100% { top: 0; }
    50% { top: -14px; }
}
.sx-auth-loader {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: none;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 14px;
    background: rgba(20, 0, 0, .45);
    backdrop-filter: blur(2px);
    perspective: none;
}
.sx-auth-loader.is-on { display: flex; }
.sx-auth-loader .sx-logo-bounce {
    width: 88px;
    height: 110px;
    align-items: flex-end;
}
.sx-auth-loader .sx-logo-bounce img {
    width: 72px;
    height: 72px;
}
.sx-auth-loader__text {
    color: #fff;
    font-family: "Century Gothic", Arial, sans-serif;
    font-weight: 800;
    font-size: .95rem;
    letter-spacing: .04em;
    text-transform: uppercase;
}

@media (max-width: 991.98px) {
    .sx-login-unique { padding: 28px 14px 80px; min-height: auto; }
    .sx-login-unique.is-standalone { min-height: 100vh; padding-bottom: 48px; }
}
</style>
