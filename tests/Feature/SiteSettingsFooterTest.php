<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingsFooterTest extends TestCase
{
    use RefreshDatabase;

    public function test_footer_show_newsletter_is_normalized_as_boolean(): void
    {
        SiteSetting::set('footer_show_newsletter', '0', 'boolean', 'footer');

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('site.footer.show_newsletter', false)
            );

        SiteSetting::set('footer_show_newsletter', 'false', 'boolean', 'footer');

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('site.footer.show_newsletter', false)
            );

        SiteSetting::set('footer_show_newsletter', '1', 'boolean', 'footer');

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('site.footer.show_newsletter', true)
            );
    }

    public function test_idempotent_init_preserves_existing_production_settings(): void
    {
        SiteSetting::set('footer_type', 'small', 'text', 'footer');
        SiteSetting::set('footer_tagline', 'Tagline producción', 'text', 'footer');
        SiteSetting::set('footer_copyright', '© 2026 Producción', 'text', 'footer');
        SiteSetting::set('footer_address', 'Elche/Alicante', 'text', 'footer');
        SiteSetting::set('footer_email', 'contacto@jmsync.es', 'text', 'footer');
        SiteSetting::set('footer_phone', '', 'text', 'footer');

        $this->artisan('jmsync:init-settings')
            ->assertSuccessful();

        $this->assertSame('small', SiteSetting::where('key', 'footer_type')->value('value'));
        $this->assertSame('Tagline producción', SiteSetting::where('key', 'footer_tagline')->value('value'));
        $this->assertSame('© 2026 Producción', SiteSetting::where('key', 'footer_copyright')->value('value'));
        $this->assertSame('Elche/Alicante', SiteSetting::where('key', 'footer_address')->value('value'));
        $this->assertSame('contacto@jmsync.es', SiteSetting::where('key', 'footer_email')->value('value'));
        $this->assertSame('', SiteSetting::where('key', 'footer_phone')->value('value'));
        $this->assertDatabaseHas('site_settings', ['key' => 'footer_show_newsletter']);

        // Running a second time creates 0 new records
        $createdSecondRun = SiteSetting::ensureDefaults();
        $this->assertSame(0, $createdSecondRun);
    }
}

