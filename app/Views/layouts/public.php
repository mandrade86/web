<?php
/** @var string $content */
use App\Core\SeoMarkup;

$b = $branding ?? [];
$s = $settings ?? [];
$pageTitle = $pageTitle ?? ($b['site_name'] ?? 'Lares');
$metaDesc = $metaDescription ?? ($s['site_description'] ?? '');
$primary = $b['primary_color'] ?? '#0f2744';
$secondary = $b['secondary_color'] ?? '#f5f3ef';
$accent = $b['accent_color'] ?? '#c9a962';
$btn = $b['button_color'] ?? '#0f2744';
$link = $b['link_color'] ?? '#0f2744';
$footerBg = $b['footer_color'] ?? '#0a1a2e';
$fontMain = $b['primary_font'] ?? 'Montserrat';
$fontAlt = $b['secondary_font'] ?? 'Montserrat';
$gf = google_fonts_href($fontMain, $fontAlt);
$customFont = trim((string) ($b['custom_font_css_url'] ?? ''));
$wa = $s['whatsapp_float_enabled'] ?? 1;
$waNum = $s['whatsapp_number'] ?? '';
$waMsg = $s['whatsapp_default_message'] ?? '';
$og = $ogImage ?? ($b['primary_logo'] ?? null);
$canonicalUrl = $canonicalUrl ?? seo_canonical_url();
$metaRobots = $metaRobots ?? 'index, follow';
$ogType = $ogType ?? 'website';
$breadcrumbs = $breadcrumbs ?? null;
$schemaArticle = $schemaArticle ?? null;
$articlePublishedAt = $articlePublishedAt ?? null;
$articleModifiedAt = $articleModifiedAt ?? null;
$twCard = $og ? 'summary_large_image' : 'summary';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> — <?= e($b['site_name'] ?? 'Lares Inmobiliaria') ?></title>
    <meta name="description" content="<?= e($metaDesc) ?>">
    <meta name="robots" content="<?= e($metaRobots) ?>">
    <meta name="theme-color" content="<?= e($primary) ?>">
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <link rel="alternate" hreflang="es-HN" href="<?= e($canonicalUrl) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($metaDesc) ?>">
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
    <meta property="og:site_name" content="<?= e($b['site_name'] ?? 'Lares Inmobiliaria') ?>">
    <meta property="og:locale" content="es_HN">
    <?php if ($og): ?>
    <meta property="og:image" content="<?= e(upload_url($og)) ?>">
    <meta property="og:image:alt" content="<?= e($pageTitle) ?>">
    <?php endif; ?>
    <meta property="og:type" content="<?= e($ogType) ?>">
    <?php if ($ogType === 'article' && $articlePublishedAt): ?>
    <meta property="article:published_time" content="<?= e((string) $articlePublishedAt) ?>">
    <?php endif; ?>
    <?php if ($ogType === 'article' && $articleModifiedAt): ?>
    <meta property="article:modified_time" content="<?= e((string) $articleModifiedAt) ?>">
    <?php endif; ?>
    <meta name="twitter:card" content="<?= e($twCard) ?>">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($metaDesc) ?>">
    <?php if ($og): ?>
    <meta name="twitter:image" content="<?= e(upload_url($og)) ?>">
    <?php endif; ?>
    <?php if (!empty($b['favicon'])): ?>
    <link rel="icon" href="<?= e(upload_url($b['favicon'])) ?>">
    <?php endif; ?>
    <?php if ($customFont !== ''): ?>
    <link rel="stylesheet" href="<?= e($customFont) ?>">
    <?php elseif ($gf): ?>
    <link rel="stylesheet" href="<?= e($gf) ?>">
    <?php endif; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/public.css')) ?>">
    <style>
      :root {
        --lares-primary: <?= e($primary) ?>;
        --lares-secondary: <?= e($secondary) ?>;
        --lares-accent: <?= e($accent) ?>;
        --lares-btn: <?= e($btn) ?>;
        --lares-link: <?= e($link) ?>;
        --lares-footer: <?= e($footerBg) ?>;
        --lares-font-main: '<?= e($fontMain) ?>', system-ui, sans-serif;
        --lares-font-alt: '<?= e($fontAlt) ?>', system-ui, sans-serif;
      }
    </style>
</head>
<body class="lares-body">
<?php require dirname(__DIR__) . '/partials/public/header.php'; ?>

<main>
  <?= $content ?>
</main>

<?php require dirname(__DIR__) . '/partials/public/footer.php'; ?>

<?php if ($wa && $waNum): ?>
<a class="lares-wa-float" href="<?= e(whatsapp_link($waNum, $waMsg)) ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
  <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
</a>
<?php endif; ?>

<?php
try {
    echo '<script type="application/ld+json">';
    echo SeoMarkup::publicGraphJson($b, $s, $breadcrumbs, $schemaArticle);
    echo "</script>\n";
} catch (Throwable) {
}
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset('js/public.js')) ?>" defer></script>
</body>
</html>
