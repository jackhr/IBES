<?php
/*
 * Page header: <head>, logo and the menu. Each page sets before including this file:
 *   $page         short name: index, about, reservation, taxi, confirmation, contact, faq (also the <body> id)
 *   $title        the <title>
 *   $description  meta description
 *   $path         this page's URL, for the canonical tag ('' for the 404 page, which is noindex; so is every page
 *                 outside production)
 *   $styles       extra stylesheets in public/assets/css/ (optional), e.g. ['faq']
 *   $scripts      scripts from outside hosts (optional; each host must be allowed in config 'csp')
 *   $faqs         the FAQ list, on the FAQ page only (adds the FAQPage structured data)
 */
$company = (string) Core\Config::get('app.name');
$styles = $styles ?? [];
$scripts = $scripts ?? [];
$noindex = $path === '' || !Core\Config::isProduction();
$canonical = url($path === '' ? '/' : $path);
$ogImage = url('/assets/img/misc/optimized/Freepik-whiteSUV-Palms-SandyBeach-Couple-09-1800.jpg');
$base = url('/');
$graph = [[
    '@type' => 'WebPage',
    '@id' => $canonical . '#webpage',
    'url' => $canonical,
    'name' => $title,
    'description' => $description,
    'isPartOf' => ['@id' => $base . '#website'],
]];
if (isset($faqs)) {
    $graph[] = [
        '@type' => 'FAQPage',
        '@id' => $canonical . '#faq',
        'url' => $canonical,
        'mainEntity' => array_map(static fn (array $f): array => [
            '@type' => 'Question',
            'name' => $f[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
        ], $faqs),
    ];
}
$business = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'AutoRental',
            '@id' => $base . '#business',
            'name' => $company,
            'url' => $base,
            'telephone' => '+1-268-773-2900',
            'email' => 'irwinphilo390@gmail.com',
            'image' => url('/assets/img/logo.avif'),
            'logo' => url('/assets/img/logo.avif'),
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Coolidge', 'addressCountry' => 'AG'],
        ],
        [
            '@type' => 'WebSite',
            '@id' => $base . '#website',
            'url' => $base,
            'name' => $company,
            'publisher' => ['@id' => $base . '#business'],
        ],
    ],
];
$json = static fn (array $data): string => json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP);
$nav = ['/' => 'Home', '/reservation' => 'Book Now', '/taxi' => 'Taxi', '/about' => 'About', '/faq' => 'FAQ', '/contact' => 'Contact'];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($description) ?>">
    <meta name="robots" content="<?= $noindex ? 'noindex, nofollow' : 'index, follow' ?>">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($company) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($title) ?>">
    <meta name="twitter:description" content="<?= e($description) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">
    <meta name="twitter:url" content="<?= e($canonical) ?>">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <link rel="icon" type="image/png" href="<?= e(asset('img/favicon/favicon-32x32.png')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
<?php foreach ($styles as $style) { ?>
    <link rel="stylesheet" href="<?= e(asset('css/' . $style . '.css')) ?>">
<?php } ?>
    <script type="application/ld+json"><?= $json($business) ?></script>
    <script type="application/ld+json" id="route-structured-data"><?= $json(['@context' => 'https://schema.org', '@graph' => $graph]) ?></script>
    <script src="<?= e(asset('js/site.js')) ?>" defer></script>
<?php foreach ($scripts as $script) { ?>
    <script src="<?= e($script) ?>" async defer></script>
<?php } ?>
</head>
<body id="<?= e($page) ?>-page"<?= Core\Config::get('analytics.track_visitors') ? ' data-track-visit' : '' ?>>
<div class="header-overlay" aria-hidden="true"></div>
<header>
    <div class="inner">
        <a aria-label="<?= e($company) ?> Home" href="/"><img src="<?= e(asset('img/logo.avif')) ?>" alt="Website logo"></a>
        <nav>
<?php foreach ($nav as $href => $label) { ?>
            <a<?= $href === $path ? ' aria-current="page" class="active"' : '' ?> href="<?= e($href) ?>"><?= e($label) ?></a>
<?php } ?>
        </nav>
        <button id="hamburger-button" type="button" aria-label="Open navigation menu" aria-expanded="false">
            <div id="hamburger-icon">
                <div class="hamburger-line"></div>
                <div class="hamburger-line"></div>
                <div class="hamburger-line"></div>
            </div>
        </button>
        <div id="hamburger-nav" aria-hidden="true">
            <button id="close-hamburger" type="button" aria-label="Close menu"><?= icon('xmark') ?></button>
            <nav>
<?php foreach ($nav as $href => $label) { ?>
                <a<?= $href === $path ? ' aria-current="page" class="active"' : '' ?> href="<?= e($href) ?>"><?= e($label) ?></a>
<?php } ?>
            </nav>
        </div>
    </div>
</header>
<main>
