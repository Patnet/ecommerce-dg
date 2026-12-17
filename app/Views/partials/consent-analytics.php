<?php
$gaId = \App\Models\Setting::get('analytics_ga_id', '');
$metaPixelId = \App\Models\Setting::get('analytics_meta_pixel_id', '');
if ($gaId === '' && $metaPixelId === '') {
    return;
}
?>
<script>
(() => {
    const gaId = <?= json_encode($gaId) ?>;
    const metaPixelId = <?= json_encode($metaPixelId) ?>;
    let loaded = false;

    const load = () => {
        if (loaded || document.documentElement.dataset.cookieChoice !== 'newsletter') return;
        loaded = true;

        if (gaId) {
            const script = document.createElement('script');
            script.async = true;
            script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(gaId);
            document.head.appendChild(script);
            window.dataLayer = window.dataLayer || [];
            window.gtag = function () { window.dataLayer.push(arguments); };
            window.gtag('js', new Date());
            window.gtag('config', gaId, { anonymize_ip: true });
        }

        if (metaPixelId) {
            /* eslint-disable */
            !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
            n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
            document,'script','https://connect.facebook.net/en_US/fbevents.js');
            /* eslint-enable */
            window.fbq('init', metaPixelId);
            window.fbq('track', 'PageView');
        }
    };

    if (document.documentElement.dataset.cookieChoice === 'newsletter') {
        load();
    }
    document.addEventListener('dg:cookie-choice', (event) => {
        if (event.detail?.choice === 'newsletter') load();
    });
})();
</script>
