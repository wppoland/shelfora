<?php
/**
 * PRO upsell content, generated from the plogins.com registry by
 * scripts/gen-pro-upsell.mjs. The admin upsell renders this; curate the
 * feature list to fit this plugin's settings screen (do not invent features).
 *
 * @package shelfora-pro
 */

defined('ABSPATH') || exit;

return [
    'name'       => 'Shelfora Pro',
    'url'        => 'https://plogins.com/shelfora-pro/pricing/',
    'sellable'   => true,
    'price_from' => 29,
    'currency'   => 'EUR',
    'lead'       => [
        'en' => 'Catalog Pro is feature-complete: scheduled windows, per-role visibility, quote forms and per-rule CTA buttons.',
        'pl' => 'Catalog Pro jest feature-complete: harmonogram, widoczność per rola, formularz wyceny i CTA per reguła.',
    ],
    'features'   => [
        [
            'en' => ['title' => 'Per-role visibility', 'desc' => 'Override hide price, hide add-to-cart and the price notice per customer role, e.g. guest vs wholesale.'],
            'pl' => ['title' => 'Widoczność zależna od roli', 'desc' => 'Nadpisz ukrywanie ceny, przycisku koszyka i komunikat zastępczy osobno dla każdej roli klienta, np. inaczej dla gościa, inaczej dla hurtownika.'],
        ],
        [
            'en' => ['title' => 'Request a quote', 'desc' => 'A built-in quote form in place of add-to-cart: each request covers the product the form sits on and a quantity, emailed to your team.'],
            'pl' => ['title' => 'Zapytanie o wycenę', 'desc' => 'Wbudowany formularz wyceny zamiast koszyka. Jedno zapytanie obejmuje produkt, na którego stronie stoi formularz, oraz podaną ilość i trafia e-mailem do zespołu.'],
        ],
        [
            'en' => ['title' => 'Scheduled catalog windows', 'desc' => 'Turn catalog mode on or off automatically on a schedule.'],
            'pl' => ['title' => 'Harmonogramy trybu katalogu', 'desc' => 'Automatyczne włączanie i wyłączanie trybu katalogu według harmonogramu.'],
        ],
        [
            'en' => ['title' => 'Per-rule CTA', 'desc' => 'Different call-to-action buttons per role, such as contact sales, apply for wholesale or request access.'],
            'pl' => ['title' => 'Własne przyciski dla ról', 'desc' => 'Różne przyciski wezwania do działania dla poszczególnych ról, np. kontakt ze sprzedażą, formularz hurtowy albo prośba o dostęp.'],
        ],
    ],
];
