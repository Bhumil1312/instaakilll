<?php

namespace App\Support;

class Seo
{
    public static function url(string $path = '/'): string
    {
        return rtrim(config('seo.origin'), '/').'/'.ltrim($path, '/');
    }

    public static function route(string $name, array $parameters = []): string
    {
        return self::url(route($name, $parameters, false));
    }

    public static function graph(
        string $url,
        string $title,
        string $description,
        string $image,
        array $breadcrumbs = [],
        ?array $mainEntity = null,
        string $pageType = 'WebPage'
    ): array {
        $organization = self::url().'#organization';
        $website = self::url().'#website';

        $graph = [
            [
                '@type' => 'Organization',
                '@id' => $organization,
                'name' => 'Instaakilll Pesticide',
                'alternateName' => 'Instaakilll',
                'url' => self::url(),
                'logo' => self::url('assets/images/Instaakilll-logo.jpeg'),
                'description' => config('seo.description'),
                'telephone' => '+'.config('contact.phone_numeric'),
                'email' => config('contact.email'),
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Gopin Industrial Park, Segva-Sevni Road',
                    'addressRegion' => 'Gujarat',
                    'addressCountry' => 'IN',
                ],
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'contactType' => 'sales',
                    'telephone' => '+'.config('contact.phone_numeric'),
                    'email' => config('contact.email'),
                    'areaServed' => 'IN',
                    'availableLanguage' => ['en', 'hi'],
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $website,
                'url' => self::url(),
                'name' => config('seo.site_name'),
                'publisher' => ['@id' => $organization],
                'inLanguage' => 'en-IN',
            ],
        ];

        $page = [
            '@type' => $pageType,
            '@id' => $url.'#webpage',
            'url' => $url,
            'name' => $title,
            'description' => $description,
            'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $image],
            'isPartOf' => ['@id' => $website],
            'publisher' => ['@id' => $organization],
            'inLanguage' => 'en-IN',
        ];

        if ($breadcrumbs) {
            $page['breadcrumb'] = ['@id' => $url.'#breadcrumb'];
            $graph[] = [
                '@type' => 'BreadcrumbList',
                '@id' => $url.'#breadcrumb',
                'itemListElement' => array_map(
                    fn ($crumb, $i) => [
                        '@type' => 'ListItem',
                        'position' => $i + 1,
                        'name' => $crumb['name'],
                        'item' => self::url($crumb['path']),
                    ],
                    $breadcrumbs,
                    array_keys($breadcrumbs)
                ),
            ];
        }

        if ($mainEntity) {
            $mainEntity['@id'] = $url.'#entity';
            $page['mainEntity'] = ['@id' => $mainEntity['@id']];
            $graph[] = $mainEntity;
        }

        $graph[] = $page;

        return ['@context' => 'https://schema.org', '@graph' => $graph];
    }

    public static function product(array $item): array
    {
        $product = [
            '@type' => 'Product',
            'name' => $item['name'],
            'description' => $item['description'],
            'url' => self::url($item['path']),
            'category' => $item['category'],
            'brand' => ['@type' => 'Brand', 'name' => 'Instaakilll'],
            'manufacturer' => ['@id' => self::url().'#organization'],
        ];

        if (!empty($item['image'])) {
            $product['image'] = self::url($item['image']);
        }

        $properties = [];
        if (!empty($item['format'])) {
            $properties[] = ['@type' => 'PropertyValue', 'name' => 'Pack format', 'value' => $item['format']];
        }
        if (!empty($item['sizes'])) {
            $properties[] = ['@type' => 'PropertyValue', 'name' => 'Available pack sizes', 'value' => implode(', ', $item['sizes'])];
        }
        if ($properties) {
            $product['additionalProperty'] = $properties;
        }

        // This is a quotation-based catalogue. Prices, stock and ratings must
        // come from confirmed commercial data before adding them to the schema.
        return $product;
    }

    public static function itemList(array $items): array
    {
        $items = array_values($items);

        return [
            '@type' => 'ItemList',
            'itemListElement' => array_map(
                fn ($item, $i) => [
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $item['name'],
                    'url' => self::url($item['path']),
                ],
                $items,
                array_keys($items)
            ),
        ];
    }
}
