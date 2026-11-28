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
            'en' => ['title' => 'Scheduled campaign badges', 'desc' => 'Marks > Scheduled Badges: label, background and text colours, optional start/end window and targeting by product, category or tag. Empty schedule = always on; empty targets = store-wide.'],
            'pl' => ['title' => 'Odznaki kampanijne', 'desc' => 'Marks > Scheduled Badges: etykieta, kolory tła i tekstu, opcjonalne okno start/koniec oraz targetowanie po produkcie, kategorii lub tagu. Puste okno = zawsze aktywne; puste targety = cały sklep.'],
        ],
        [
            'en' => ['title' => 'Conditional rules', 'desc' => 'Marks > Settings: store-wide rules by category, price threshold or low stock, label and colour style on matching products.'],
            'pl' => ['title' => 'Reguły warunkowe', 'desc' => 'Marks > Settings: reguły sklepowe po kategorii, progu ceny lub niskim stanie magazynowym, etykieta i styl koloru na pasujących produktach.'],
        ],
        [
            'en' => ['title' => 'Image badges', 'desc' => 'Product editor Badges tab: image URL (PNG/SVG), certification or brand logo at 24px height on listings and product pages.'],
            'pl' => ['title' => 'Odznaki obrazkowe', 'desc' => 'Karta produktu Badges: URL obrazu (PNG/SVG), logo certyfikatu lub marki, 24 px wysokości na listach i stronie produktu.'],
        ],
        [
            'en' => ['title' => 'A/B label sets', 'desc' => 'Marks > Settings: each visitor gets one of the competing label variants for 30 days, and the admin counts one impression per visitor per browser session.'],
            'pl' => ['title' => 'Testy A/B etykiet', 'desc' => 'Marks > Settings: każdy odwiedzający dostaje jeden z konkurujących wariantów etykiety na 30 dni, a panel liczy jedno wyświetlenie na odwiedzającego w sesji.'],
        ],
    ],
];
