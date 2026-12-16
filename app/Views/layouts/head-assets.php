	<link rel="stylesheet" href="/assets/css/shipment.css">
	<!-- Meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
	<meta name="description" content="<?= htmlspecialchars($metaDescription ?? \App\Core\Lang::t('meta.default_description')) ?>">
	<meta name="robots" content="<?= htmlspecialchars($robots ?? 'index, follow') ?>">
	<meta name="author" content="The Grace Collections by D&amp;G">
	<?php if (isset($canonicalPath)): ?>
	<link rel="canonical" href="<?= htmlspecialchars(config('app.url') . $canonicalPath) ?>">
	<link rel="alternate" hreflang="en" href="<?= htmlspecialchars(config('app.url') . ($alternatePathEn ?? '/en')) ?>">
	<link rel="alternate" hreflang="fr" href="<?= htmlspecialchars(config('app.url') . ($alternatePathFr ?? '/fr')) ?>">
	<link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars(config('app.url') . ($alternatePathEn ?? '/en')) ?>">
	<?php endif; ?>
	<!-- Open Graph / Social -->
	<meta property="og:site_name" content="The Grace Collections by D&amp;G">
	<meta property="og:type" content="website">
	<meta property="og:title" content="<?= htmlspecialchars($title ?? config('app.name')) ?>">
	<meta property="og:description" content="<?= htmlspecialchars($metaDescription ?? \App\Core\Lang::t('meta.default_description')) ?>">
	<meta property="og:locale" content="<?= \App\Core\Lang::current() === 'fr' ? 'fr_FR' : 'en_GB' ?>">
	<?php if (isset($canonicalPath)): ?>
	<meta property="og:url" content="<?= htmlspecialchars(config('app.url') . $canonicalPath) ?>">
	<?php endif; ?>
	<meta property="og:image" content="<?= htmlspecialchars(config('app.url') . ($metaImage ?? '/assets/images/og-image.jpg')) ?>">
	<meta property="og:image:type" content="image/jpeg">
	<meta property="og:image:width" content="1200">
	<meta property="og:image:height" content="630">
	<meta property="og:image:alt" content="The Grace Collections by D&amp;G">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="<?= htmlspecialchars($title ?? config('app.name')) ?>">
	<meta name="twitter:description" content="<?= htmlspecialchars($metaDescription ?? \App\Core\Lang::t('meta.default_description')) ?>">
	<meta name="twitter:image" content="<?= htmlspecialchars(config('app.url') . ($metaImage ?? '/assets/images/og-image.jpg')) ?>">
	<meta name="twitter:image:alt" content="The Grace Collections by D&amp;G">
	<!-- Favicon Icon -->
	<link rel="icon" type="image/png" sizes="192x192" href="/assets/images/favicon.png?v=2">
    <!-- Google Fonts Css-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bai+Jamjuree:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;1,200;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">
	<!-- Bootstrap Css -->
	<link href="/assets/css/bootstrap.min.css" rel="stylesheet" media="screen">
	<!-- SlickNav Css -->
	<link href="/assets/css/slicknav.min.css" rel="stylesheet">
	<!-- Swiper Css -->
	<link rel="stylesheet" href="/assets/css/swiper-bundle.min.css">
	<!-- Font Awesome Icon Css-->
	<link href="/assets/css/all.min.css" rel="stylesheet" media="screen">
	<!-- Animated Css -->
	<link href="/assets/css/animate.css" rel="stylesheet">
    <script>
    (() => {
        const root = document.documentElement;
        root.classList.add('is-loading');

        const finishLoading = () => root.classList.remove('is-loading');
        const fallback = window.setTimeout(finishLoading, 4000);
        window.addEventListener('load', () => {
            window.clearTimeout(fallback);
            finishLoading();
        }, { once: true });
        window.addEventListener('pageshow', finishLoading);

        document.addEventListener('click', (event) => {
            const option = event.target.closest('.language-option');
            if (!option || event.defaultPrevented || event.button !== 0 ||
                event.metaKey || event.ctrlKey || event.shiftKey || event.altKey ||
                option.hasAttribute('aria-current')) {
                return;
            }

            root.classList.add('is-loading');
        });
    })();
    </script>
	<!-- Main Custom Css -->
	<link href="/assets/css/custom.css?v=account-sidebar-ivory" rel="stylesheet" media="screen">

<script src="/assets/js/cta-pending.js" defer></script>

<link rel="stylesheet" href="/assets/css/notifications.css?v=3">
<script src="/assets/js/notifications.js?v=1" defer></script>
<script src="/assets/js/password-visibility.js" defer></script>
