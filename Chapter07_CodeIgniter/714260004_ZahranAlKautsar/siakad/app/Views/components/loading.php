<style {csp-style-nonce}>
    .page-loader {
        position: fixed;
        z-index: 9999;
        inset: 0;
        display: grid;
        place-items: center;
        background: var(--canvas, #edf1f4);
        transition: opacity .18s ease, visibility .18s ease;
    }
    .page-loader.is-hidden {
        visibility: hidden;
        opacity: 0;
        pointer-events: none;
    }
    .loader-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 14px;
        color: var(--ink, #1f2933);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }
    .loader-spinner {
        width: 38px;
        height: 38px;
        border: 3px solid #cbd2d8;
        border-top-color: var(--accent, #c75d35);
        border-radius: 50%;
        animation: loader-spin .75s linear infinite;
    }
    @keyframes loader-spin {
        to { transform: rotate(360deg); }
    }
    @media (prefers-reduced-motion: reduce) {
        .loader-spinner { animation-duration: 1.5s; }
        .page-loader { transition: none; }
    }
</style>

<div class="page-loader" id="page-loader" role="status" aria-live="polite" aria-label="Memuat halaman">
    <div class="loader-content">
        <span class="loader-spinner" aria-hidden="true"></span>
        <span>Memuat...</span>
    </div>
</div>

<script {csp-script-nonce}>
    (() => {
        const loader = document.getElementById('page-loader');

        const showLoader = () => {
            loader.classList.remove('is-hidden');
        };

        window.addEventListener('load', () => {
            window.requestAnimationFrame(() => loader.classList.add('is-hidden'));
        });

        document.addEventListener('submit', (event) => {
            if (event.target instanceof HTMLFormElement && event.target.checkValidity()) {
                showLoader();
            }
        });

        document.addEventListener('click', (event) => {
            const link = event.target.closest('a[href]');

            if (
                link
                && !link.hasAttribute('download')
                && link.target !== '_blank'
                && !event.ctrlKey
                && !event.metaKey
                && !event.shiftKey
                && !event.altKey
                && link.origin === window.location.origin
                && !link.href.includes('#')
            ) {
                showLoader();
            }
        });
    })();
</script>
