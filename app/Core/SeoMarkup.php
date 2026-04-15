<?php

declare(strict_types=1);

namespace App\Core;

/**
 * JSON-LD para resultados enriquecidos (Organization, WebSite, Article, BreadcrumbList).
 */
final class SeoMarkup
{
    /**
     * @param array<string, mixed> $branding
     * @param array<string, mixed> $settings
     * @param list<array{name:string, url:string}>|null $breadcrumbs
     * @param array<string, mixed>|null $article Schema.org Article (campos ya resueltos)
     */
    public static function publicGraphJson(
        array $branding,
        array $settings,
        ?array $breadcrumbs,
        ?array $article,
    ): string {
        $base = rtrim(\url('/'), '/') ?: \url('/');
        $graph = [];

        $sameAs = array_values(array_filter([
            trim((string) ($settings['facebook_url'] ?? '')),
            trim((string) ($settings['instagram_url'] ?? '')),
            trim((string) ($settings['linkedin_url'] ?? '')),
            trim((string) ($settings['youtube_url'] ?? '')),
        ], static fn (string $u): bool => $u !== ''));

        $org = [
            '@type' => 'Organization',
            '@id' => $base . '#organization',
            'name' => (string) ($branding['site_name'] ?? 'Lares Inmobiliaria'),
            'url' => $base . '/',
            'description' => (string) ($settings['site_description'] ?? ''),
        ];
        if (!empty($branding['primary_logo'])) {
            $org['logo'] = [
                '@type' => 'ImageObject',
                'url' => \upload_url((string) $branding['primary_logo']),
            ];
        }
        if ($sameAs !== []) {
            $org['sameAs'] = $sameAs;
        }
        $addr = trim((string) ($settings['address'] ?? ''));
        if ($addr !== '') {
            $org['address'] = [
                '@type' => 'PostalAddress',
                'streetAddress' => $addr,
                'addressCountry' => 'HN',
            ];
        }
        $graph[] = $org;

        $graph[] = [
            '@type' => 'WebSite',
            '@id' => $base . '#website',
            'name' => (string) ($branding['site_name'] ?? 'Lares Inmobiliaria'),
            'url' => $base . '/',
            'publisher' => ['@id' => $base . '#organization'],
        ];

        if ($breadcrumbs !== null && $breadcrumbs !== []) {
            $items = [];
            foreach ($breadcrumbs as $i => $crumb) {
                $items[] = [
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $crumb['name'],
                    'item' => $crumb['url'],
                ];
            }
            $graph[] = [
                '@type' => 'BreadcrumbList',
                '@id' => $base . '#breadcrumb',
                'itemListElement' => $items,
            ];
        }

        if ($article !== null && $article !== []) {
            if (!isset($article['publisher'])) {
                $article['publisher'] = ['@id' => $base . '#organization'];
            }
            $graph[] = $article;
        }

        $payload = [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];

        return json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
    }
}
