<?php
/**
 * PRO upsell content, generated from the plogins.com registry by
 * scripts/gen-pro-upsell.mjs. The admin upsell renders this; curate the
 * feature list to fit this plugin's settings screen (do not invent features).
 *
 * @package plogins-sale-stock-badges-pro
 */

defined('ABSPATH') || exit;

return [
    'name'       => 'Marks Pro',
    'url'        => 'https://plogins.com/plogins-sale-stock-badges-pro/pricing/',
    'campaign'   => 'plogins-sale-stock-badges',
    'locales'    => ['pl', 'de', 'es'],
    'sellable'   => true,
    'price_from' => 19,
    'currency'   => 'EUR',
    'lead'       => [
        'en' => 'All PRO roadmap features ship in the current release.',
        'pl' => 'Wszystkie funkcje PRO z roadmapy są dostępne w bieżącym wydaniu.',
    ],
    'features'   => [
        [
            'en' => ['title' => 'Scheduled campaign badges', 'desc' => 'Sale & Stock Badges > Scheduled Badges: label, background and text colours, optional start/end window and targeting by product, category or tag. No dates means always on; no targets means store-wide.'],
            'pl' => ['title' => 'Odznaki kampanijne', 'desc' => '"Sale & Stock Badges > Scheduled Badges": etykieta, kolory tła i tekstu, opcjonalny okres od-do oraz wybór produktów, kategorii lub znaczników. Bez dat odznaka działa zawsze, bez wyboru obejmuje cały sklep.'],
        ],
        [
            'en' => ['title' => 'Conditional rules', 'desc' => 'Sale & Stock Badges screen: store-wide rules by category, price threshold or low stock, label and colour style on matching products.'],
            'pl' => ['title' => 'Reguły warunkowe', 'desc' => 'Ekran "Sale & Stock Badges": reguły dla całego sklepu według kategorii, progu ceny lub niskiego stanu magazynowego, z etykietą i stylem koloru na pasujących produktach.'],
        ],
        [
            'en' => ['title' => 'Image badges', 'desc' => 'Product editor Badges tab: image URL (PNG/SVG), certification or brand logo at 24px height on listings and product pages.'],
            'pl' => ['title' => 'Odznaki obrazkowe', 'desc' => 'Zakładka "Badges" w edycji produktu: URL obrazu (PNG/SVG), logo certyfikatu lub marki, 24 px wysokości na listach i stronie produktu.'],
        ],
        [
            'en' => ['title' => 'A/B label sets', 'desc' => 'Sale & Stock Badges screen: each visitor gets one of the competing label variants for 30 days, and the admin counts one impression per visitor per browser session.'],
            'pl' => ['title' => 'Testy A/B etykiet', 'desc' => 'Ekran "Sale & Stock Badges": każdy odwiedzający dostaje jeden z konkurujących wariantów etykiety na 30 dni, a panel liczy jedno wyświetlenie na odwiedzającego w sesji.'],
        ],
    ],
];
