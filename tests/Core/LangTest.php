<?php

use App\Core\Lang;
use PHPUnit\Framework\TestCase;

class LangTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Lang::set('en');
    }

    public function test_default_language_is_english(): void
    {
        $this->assertSame('en', Lang::current());
    }

    public function test_set_changes_current_language(): void
    {
        Lang::set('fr');
        $this->assertSame('fr', Lang::current());
    }

    public function test_set_rejects_unsupported_language(): void
    {
        Lang::set('de');
        $this->assertSame('en', Lang::current());
    }

    public function test_t_returns_translated_string_in_current_language(): void
    {
        Lang::set('fr');
        $this->assertSame('Accueil', Lang::t('nav.home'));

        Lang::set('en');
        $this->assertSame('Home', Lang::t('nav.home'));
    }

    public function test_t_falls_back_to_key_when_missing(): void
    {
        $this->assertSame('nav.does_not_exist', Lang::t('nav.does_not_exist'));
    }

    public function test_url_prefixes_path_with_current_language(): void
    {
        Lang::set('fr');
        $this->assertSame('/fr/boutique', Lang::url('/boutique'));

        Lang::set('en');
        $this->assertSame('/en/boutique', Lang::url('/boutique'));
    }

    public function test_url_does_not_double_slash_the_homepage(): void
    {
        Lang::set('fr');
        $this->assertSame('/fr', Lang::url('/'));

        Lang::set('en');
        $this->assertSame('/en', Lang::url('/'));
    }

    public function test_switch_url_swaps_language_prefix_in_given_path(): void
    {
        $this->assertSame('/fr/boutique', Lang::switchUrl('/en/boutique', 'fr'));
        $this->assertSame('/en/a-propos', Lang::switchUrl('/fr/a-propos', 'en'));
    }

    public function test_language_from_path_extracts_prefix(): void
    {
        $this->assertSame('fr', Lang::languageFromPath('/fr/boutique'));
        $this->assertSame('en', Lang::languageFromPath('/en/boutique'));
        $this->assertNull(Lang::languageFromPath('/boutique'));
    }

    public function test_format_date_uses_english_month_name_by_default(): void
    {
        $this->assertSame('3 November 2026', Lang::formatDate('2026-11-03 09:00:00'));
    }

    public function test_format_date_uses_french_month_name_when_set(): void
    {
        Lang::set('fr');
        $this->assertSame('3 novembre 2026', Lang::formatDate('2026-11-03 09:00:00'));
    }

    public function test_canonical_path_keeps_an_already_prefixed_path_unchanged(): void
    {
        $this->assertSame('/fr/boutique', Lang::canonicalPath('/fr/boutique'));
        $this->assertSame('/en/boutique', Lang::canonicalPath('/en/boutique'));
    }

    public function test_canonical_path_adds_the_english_prefix_to_a_bare_path(): void
    {
        $this->assertSame('/en/boutique', Lang::canonicalPath('/boutique'));
    }

    public function test_canonical_path_adds_the_english_prefix_to_the_bare_homepage(): void
    {
        $this->assertSame('/en', Lang::canonicalPath('/'));
    }
}
