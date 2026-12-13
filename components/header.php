<?php
$site = siteData();
$copy = siteCopy();
$contact = $site['contact'];
$whatsappUrl = siteWhatsappUrl();
$instagramUrl = siteInstagramUrl();

$styles = $styles ?? [];
$scripts = $scripts ?? [];
$bodyClass = $bodyClass ?? '';
$pageTitle = $pageTitle ?? $site['seo']['title'];
$pageDescription = $pageDescription ?? $site['seo']['description'];

$logoUrl = asset($site['logo']);

$origin = '';
$currentUrl = '';
if (!empty($_SERVER['HTTP_HOST'])) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443');
    $origin = ($isHttps ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $currentUrl = $origin . $requestPath;
}
$logoAbsolute = $origin !== '' ? $origin . $logoUrl : $logoUrl;

$schema = [
    '@context'   => 'https://schema.org',
    '@type'      => 'HairSalon',
    'name'       => $site['name'],
    'description' => $site['seo']['description'],
    'image'      => $logoAbsolute,
    'logo'       => $logoAbsolute,
    'telephone'  => '+' . $contact['whatsapp']['number'],
    'sameAs'     => [$contact['instagram']['url']],
];
if ($currentUrl !== '') {
    $schema['url'] = $currentUrl;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle) ?></title>
    <meta name="description" content="<?= esc($pageDescription) ?>">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#070707">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= esc($pageTitle) ?>">
    <meta property="og:description" content="<?= esc($pageDescription) ?>">
    <meta property="og:site_name" content="<?= esc($site['name']) ?>">
    <meta property="og:locale" content="pt_BR">
    <?php if ($currentUrl !== ''): ?>
    <meta property="og:url" content="<?= esc($currentUrl) ?>">
    <link rel="canonical" href="<?= esc($currentUrl) ?>">
    <?php endif; ?>
    <meta property="og:image" content="<?= esc($logoAbsolute) ?>">
    <meta property="og:image:alt" content="<?= esc($site['name']) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= esc($pageTitle) ?>">
    <meta name="twitter:description" content="<?= esc($pageDescription) ?>">
    <meta name="twitter:image" content="<?= esc($logoAbsolute) ?>">

    <link rel="icon" type="image/jpeg" href="<?= esc($logoUrl) ?>">
    <link rel="apple-touch-icon" href="<?= esc($logoUrl) ?>">
    <link rel="preload" as="image" href="<?= esc($logoUrl) ?>" fetchpriority="high">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= esc(asset('css/site.css')) ?>">
    <?php foreach ($styles as $style): ?>
    <link rel="stylesheet" href="<?= esc(asset($style)) ?>">
    <?php endforeach; ?>

    <script>document.documentElement.classList.add('js');</script>
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
</head>
<body class="site-body<?= $bodyClass !== '' ? ' ' . esc($bodyClass) : '' ?>">
<a class="skip-link" href="#conteudo">Pular para o conteúdo</a>

<header class="site-header" data-site-header>
    <div class="container site-header__inner">
        <a class="brand" href="#inicio" aria-label="<?= esc($site['name']) ?> — início">
            <img class="brand__logo" src="<?= esc($logoUrl) ?>" alt="" width="1250" height="1250" fetchpriority="high" decoding="async">
            <span class="brand__name">
                <span class="brand__title"><?= esc($site['short_name']) ?></span>
                <span class="brand__subtitle"><?= esc($site['tagline']) ?></span>
            </span>
        </a>

        <nav class="site-nav" id="menu-principal" aria-label="Navegação principal">
            <ul class="site-nav__list">
                <?php foreach ($site['nav'] as $index => $item): ?>
                <li>
                    <a class="site-nav__link<?= $index === 0 ? ' is-active' : '' ?>" href="<?= esc($item['href']) ?>"<?= $index === 0 ? ' aria-current="location"' : '' ?>>
                        <?= esc($item['label']) ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
            <div class="site-nav__mobile-cta">
                <a class="btn btn--gold btn--block" href="<?= esc($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">
                    <?= socialIcon('whatsapp', 18) ?>
                    <span>Agendar pelo WhatsApp</span>
                </a>
            </div>
        </nav>

        <a class="btn btn--gold btn--header site-header__cta" href="<?= esc($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">
            <?= socialIcon('whatsapp', 17) ?>
            <span>Agendar</span>
        </a>

        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="menu-principal" aria-label="Abrir menu de navegação" data-menu-toggle>
            <span class="menu-toggle__box" aria-hidden="true">
                <span></span>
                <span></span>
                <span></span>
            </span>
        </button>
    </div>
</header>

<main id="conteudo" tabindex="-1">
