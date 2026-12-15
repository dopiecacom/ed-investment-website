<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomepageTest extends TestCase
{
    public function test_homepage_renders_hero_section(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('ED Investment Sp. z o.o.', false);
        $response->assertSee('Doradztwo', false);
        $response->assertSee('Inwestycje', false);
        $response->assertSee('Finanse', false);
        $response->assertSee('Nasze usługi', false);
        $response->assertSee('+48 607 679 317', false);
    }

    public function test_homepage_renders_about_section(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Kompleksowe', false);
        $response->assertSee('rozwiązania', false);
        $response->assertSee('20+', false);
        $response->assertSee('50+', false);
        $response->assertSee('lat doświadczenia', false);
        $response->assertSee('Damian Gorzawski', false);
        $response->assertSee('Prezes Zarządu', false);
        $response->assertSee('Kierownictwo', false);
    }

    public function test_homepage_renders_services_section(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Co oferujemy', false);
        $response->assertSee('Pozyskiwanie Finansowania', false);
        $response->assertSee('Doradztwo Inwestycyjne', false);
        $response->assertSee('Doradztwo w Zarządzaniu Gospodarką Odpadami', false);
        $response->assertSee('Finansowanie kapitałowe', false);
        $response->assertSee('Fuzje i przejęcia (M&amp;A)', false);
        $response->assertSee('Wsparcie JST', false);
    }

    public function test_homepage_renders_portfolio_section(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Wybrane projekty', false);
        $response->assertSee('GetInfo S.A.', false);
        $response->assertSee('SunCash', false);
        $response->assertSee('Energo Eko I S.A.', false);
        $response->assertSee('Waste Management Systems', false);
        $response->assertSee('Concreate Sp. z o.o.', false);
        $response->assertSee('Spectraling Sp. z o.o.', false);
        $response->assertSee('Summa Lingua S.A.', false);
    }

    public function test_homepage_renders_timeline_section(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Wybrane zrealizowane projekty i transakcje', false);
        $response->assertSee('2001', false);
        $response->assertSee('Algorithmics', false);
        $response->assertSee('2006 – 2008', false);
        $response->assertSee('Suncash Sp. z o.o.', false);
        $response->assertSee('images/damian_gorzawski.webp', false);
        $response->assertSee('images/background.webp', false);
    }

    public function test_homepage_renders_contact_and_footer(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Skontaktuj się', false);
        $response->assertSee('z nami', false);
        $response->assertSee('sekretariat@ed-investment.pl', false);
        $response->assertSee('ul. Samuela Bogumiła Lindego 1c, 30-148 Kraków', false);
        $response->assertSee('Wyślij wiadomość', false);
        $response->assertSee('Designed by', false);
        $response->assertSee('Emsit.pl', false);
        $response->assertSee('Wszelkie prawa zastrzeżone', false);
    }
}
