{{-- Book page-turn + bouncing logo loader --}}
<div class="sx-auth-loader" id="sxAuthLoader" aria-live="polite" aria-busy="false">
    <span class="sx-logo-bounce" aria-hidden="true">
        <img src="{{ asset('shule.png') }}" alt="ShuleXpert">
    </span>
    <div class="sx-auth-loader__text" id="sxAuthLoaderText">Loading...</div>
</div>
<script>
(function () {
    var LOGO = @json(asset('shule.png'));
    var card = document.querySelector('.sx-login-unique__card');
    var BOOK_MS = 260;

    function playBookIn() {
        if (!card) return;
        try {
            if (sessionStorage.getItem('sx_book_in') === '1') {
                sessionStorage.removeItem('sx_book_in');
                card.classList.remove('book-open-out');
                // force reflow so animation restarts
                void card.offsetWidth;
                card.classList.add('book-open-in');
            }
        } catch (e) {}
    }

    window.sxBookNavigate = function (url) {
        if (!url) return;
        if (!card) {
            window.location.href = url;
            return;
        }
        try { sessionStorage.setItem('sx_book_in', '1'); } catch (e) {}
        card.classList.remove('book-open-in');
        void card.offsetWidth;
        card.classList.add('book-open-out');
        setTimeout(function () {
            window.location.href = url;
        }, BOOK_MS);
    };

    window.sxLogoBounceHtml = function () {
        return '<span class="sx-logo-bounce" aria-hidden="true"><img src="' + LOGO + '" alt=""></span>';
    };

    window.sxShowAuthLoader = function (text) {
        var el = document.getElementById('sxAuthLoader');
        var label = document.getElementById('sxAuthLoaderText');
        if (label) label.textContent = text || 'Loading...';
        if (el) {
            el.classList.add('is-on');
            el.setAttribute('aria-busy', 'true');
        }
    };

    window.sxHideAuthLoader = function () {
        var el = document.getElementById('sxAuthLoader');
        if (el) {
            el.classList.remove('is-on');
            el.setAttribute('aria-busy', 'false');
        }
    };

    document.addEventListener('DOMContentLoaded', function () {
        playBookIn();
        document.querySelectorAll('[data-book-nav]').forEach(function (el) {
            el.addEventListener('click', function (e) {
                var href = el.getAttribute('href');
                if (!href || href === '#' || el.getAttribute('target') === '_blank') return;
                e.preventDefault();
                window.sxBookNavigate(href);
            });
        });
    });
})();
</script>
