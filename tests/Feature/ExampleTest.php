<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use App\Mail\OrderPaidMail;
use App\Models\Order;
use App\Services\PresetPackBuilder;
use Database\Seeders\ProductSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_catalog_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_the_admin_login_page_is_available(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Masuk Admin');
    }

    public function test_visitors_can_switch_between_indonesian_and_english(): void
    {
        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('<html lang="id"', false)
            ->assertSee('Katalog');

        $this->post(route('language.update'), [
            'locale' => 'en',
            'return_to' => route('catalog.index'),
        ])->assertRedirect(route('catalog.index'));

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('<html lang="en"', false)
            ->assertSee('Catalog');
    }

    public function test_language_switch_rejects_unsupported_locales_and_external_redirects(): void
    {
        $this->from(route('catalog.index'))
            ->post(route('language.update'), ['locale' => 'fr'])
            ->assertRedirect(route('catalog.index'))
            ->assertSessionHasErrors('locale');

        $this->get(route('catalog.index'))
            ->assertSee('Pilihan bahasa tidak valid.');

        $this->post(route('language.update'), [
            'locale' => 'en',
            'return_to' => '//example.com',
        ])->assertRedirect('/');
    }

    public function test_language_and_theme_controls_are_available(): void
    {
        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('id="language-picker"', false)
            ->assertSee('id="theme-picker"', false)
            ->assertSee('value="system"', false)
            ->assertSee('value="light"', false)
            ->assertSee('value="dark"', false)
            ->assertSee('css/theme.css')
            ->assertSee('presetstudio.theme');
    }

    public function test_checkout_preserves_the_selected_language_for_order_emails(): void
    {
        $product = Product::create([
            'name' => 'Preset Email',
            'category' => 'Warm',
            'price' => 25000,
            'is_active' => true,
        ]);
        $this->withSession([
            'locale' => 'en',
            'cart' => [$product->id => ['id' => $product->id]],
        ])->post(route('checkout.store'), [
            'buyer_name' => 'Customer',
            'buyer_email' => 'customer@example.com',
        ])->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame('en', $order->locale);
        $mail = new OrderPaidMail($order);
        $this->assertSame('en', $mail->locale);

        $order->update([
            'status' => Order::PAID,
            'paid_at' => now(),
            'download_expires_at' => now()->addDay(),
        ]);
        $order->items()->create(['product_id' => $product->id, 'price' => 25000]);
        $order->load('items.product');
        app()->setLocale('en');

        $this->assertSame('Payment successful - ' . $order->order_number, $mail->envelope()->subject);
        $this->assertStringContainsString(
            'Thank you! We have received your payment for order',
            $mail->render(),
        );
    }

    public function test_compare_controls_only_appear_on_catalog_pages(): void
    {
        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('id="compare-bar"', false);

        $this->get(route('catalog.info'))
            ->assertOk()
            ->assertDontSee('id="compare-bar"', false);
    }

    public function test_adding_a_product_stores_it_in_the_session_cart(): void
    {
        $product = Product::create([
            'name' => 'Preset Keranjang',
            'category' => 'Cerah',
            'description' => 'Preset untuk pengujian keranjang.',
            'price' => 25000,
            'is_active' => true,
        ]);

        $this->from(route('catalog.index'))
            ->post(route('cart.add', $product))
            ->assertRedirect(route('catalog.index'));

        $this->assertArrayHasKey($product->id, session('cart', []));
    }

    public function test_catalog_card_links_to_cart_when_product_is_already_added(): void
    {
        $product = Product::create([
            'name' => 'Preset Keranjang',
            'category' => 'Cerah',
            'price' => 25000,
            'is_active' => true,
        ]);
        $this->withSession(['cart' => [
            $product->id => ['id' => $product->id, 'name' => $product->name, 'price' => 25000, 'image' => ''],
        ]]);

        $this->get(route('catalog.index'))
            ->assertSee('Ditambahkan ke keranjang')
            ->assertSee('aria-label="Buka keranjang"', false);
    }

    public function test_product_detail_shows_cart_add_control(): void
    {
        $product = Product::create([
            'name' => 'Warm Aesthetic Pack',
            'category' => 'Warm',
            'description' => 'Preset untuk pengujian keranjang.',
            'price' => 25000,
            'image_url' => 'https://example.com/main.jpg',
            'is_active' => true,
        ]);
        $this->withSession(['cart' => [
            $product->id => ['id' => $product->id, 'name' => $product->name, 'price' => 25000, 'image' => ''],
        ]]);

        $this->get(route('catalog.show', $product))
            ->assertSee('Ditambahkan ke keranjang')
            ->assertSee('aria-label="Buka keranjang"', false)
            ->assertSee('class="js-compare', false)
            ->assertSee('src="https://example.com/main.jpg"', false)
            ->assertSee('data-preset-style="warm"', false);
    }

    public function test_admin_adds_a_preset_preview_from_a_single_source_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($user)->get(route('admin.products.create'))->assertOk();
        $this->assertMatchesRegularExpression(
            '/<input type="checkbox" name="is_new" value="1"[^>]*checked/s',
            $response->getContent(),
        );

        $this->actingAs($user)
            ->post(route('admin.products.store'), [
                'name' => 'Preset Upload',
                'category' => 'Warm',
                'price' => '25000',
                'preset_count' => '2',
                'gallery' => [
                    ['source' => UploadedFile::fake()->image('source.jpg')],
                ],
            ])
            ->assertRedirect(route('admin.products.index'));

        $image = ProductImage::firstOrFail();
        $this->assertSame($image->before_url, $image->after_url);
        $this->assertTrue(Storage::disk('public')->exists(str_replace('storage/', '', $image->before_url)));
        $this->assertTrue($image->product->is_active);
        $this->assertTrue($image->product->is_new);
        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('Preset Upload');
    }

    public function test_admin_can_create_a_preset_as_inactive_when_requested(): void
    {
        $user = User::factory()->create(['is_admin' => true]);

        $this->actingAs($user)
            ->post(route('admin.products.store'), [
                'name' => 'Preset Draft',
                'category' => 'Warm',
                'price' => '25000',
                'preset_count' => '1',
                'is_active' => '0',
                'is_new' => '0',
            ])
            ->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'Preset Draft')->firstOrFail();
        $this->assertFalse($product->is_active);
        $this->assertFalse($product->is_new);
    }

    public function test_product_images_have_a_local_fallback_and_testimonial_paths_are_public_urls(): void
    {
        $product = new Product;
        $this->assertSame(asset('images/image-placeholder.svg'), $product->image);

        $comparisonProduct = new Product;
        $comparisonProduct->setRelation('images', collect([
            new ProductImage([
                'before_url' => 'https://example.com/source.jpg',
                'after_url' => 'https://example.com/other-photo.jpg',
            ]),
        ]));
        $this->assertSame('https://example.com/source.jpg', $comparisonProduct->image);

        $testimonial = new \App\Models\Testimonial(['image_url' => 'storage/testimonials/customer.jpg']);
        $this->assertSame(asset('storage/testimonials/customer.jpg'), $testimonial->image_url);
    }

    public function test_admin_product_prices_and_counts_reject_non_integer_values(): void
    {
        $user = User::factory()->create(['is_admin' => true]);

        $this->actingAs($user)
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'name' => 'Preset Test',
                'category' => 'Warm',
                'price' => '10+2',
                'preset_count' => '-1',
            ])
            ->assertRedirect(route('admin.products.create'))
            ->assertSessionHasErrors(['price', 'preset_count']);
    }

    public function test_simulated_payment_instructions_and_qr_are_demo_only(): void
    {
        config(['shop.payment_driver' => 'simulation']);

        $product = Product::create([
            'name' => 'Test Preset',
            'category' => 'Cerah',
            'price' => 25000,
            'is_active' => true,
        ]);
        $order = $product->orders()->create([
            'order_number' => 'INV-TEST-QR',
            'access_token' => str_repeat('b', 40),
            'product_name' => $product->name,
            'buyer_name' => 'Pembeli',
            'buyer_email' => 'buyer@example.com',
            'amount' => 25000,
            'status' => 'pending',
        ]);

        $this->get(route('checkout.pay', $order->access_token))
            ->assertOk()
            ->assertSee('Lanjut ke pembayaran')
            ->assertSee('name="method" value="qris"', false)
            ->assertDontSee('Mode simulasi')
            ->assertDontSee('demo');

        $this->get(route('checkout.instructions', ['token' => $order->access_token, 'method' => 'qris']))
            ->assertOk()
            ->assertSee('Pindai kode QRIS di bawah ini')
            ->assertDontSee('simulasi')
            ->assertDontSee('demo');

        $this->get(route('checkout.instructions', ['token' => $order->access_token, 'method' => 'virtual_account']))
            ->assertOk()
            ->assertSee('Pilih bank yang Anda gunakan')
            ->assertSee('BCA')
            ->assertSee('Transfer tepat sebesar Rp 25.000 ke nomor ini.');

        $this->get(route('checkout.qris', $order->access_token))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/svg+xml')
            ->assertSee('aria-label="Kode QR pembayaran"', false);

        config(['shop.payment_driver' => 'midtrans']);
        $this->get(route('checkout.qris', $order->access_token))->assertNotFound();
        $this->post(route('checkout.simulate', $order->access_token), ['method' => 'qris'])->assertNotFound();

        $order->update(['status' => 'paid']);
        config(['shop.payment_driver' => 'simulation']);
        $this->get(route('checkout.qris', $order->access_token))->assertNotFound();
    }

    public function test_paid_orders_get_a_signed_download_url(): void
    {
        $product = Product::create([
            'name' => 'Test Preset',
            'category' => 'Cerah',
            'price' => 25000,
            'is_active' => true,
        ]);

        $order = $product->orders()->create([
            'order_number' => 'INV-TEST-1',
            'access_token' => str_repeat('a', 40),
            'product_name' => $product->name,
            'buyer_name' => 'Pembeli',
            'buyer_email' => 'buyer@example.com',
            'amount' => 25000,
            'status' => 'paid',
            'paid_at' => now(),
            'download_expires_at' => now()->addDays(7),
        ]);

        $this->assertStringContainsString('/unduh/', $order->downloadUrl());
        $this->assertStringContainsString('signature=', $order->downloadUrl());
        $this->assertTrue($order->isDownloadActive());
    }

    public function test_paid_order_download_serves_the_generated_xmp_archive(): void
    {
        Storage::fake('local');

        $downloadPath = app(PresetPackBuilder::class)->build('Warm Aesthetic Pack', 2);
        $product = Product::create([
            'name' => 'Warm Aesthetic Pack',
            'category' => 'Warm',
            'price' => 30000,
            'download_url' => $downloadPath,
            'is_active' => true,
        ]);
        $order = $product->orders()->create([
            'order_number' => 'INV-TEST-XMP',
            'access_token' => str_repeat('c', 40),
            'product_name' => $product->name,
            'buyer_name' => 'Pembeli',
            'buyer_email' => 'buyer@example.com',
            'amount' => 30000,
            'status' => 'paid',
            'paid_at' => now(),
            'download_expires_at' => now()->addDays(7),
        ]);
        $item = $order->items()->create([
            'product_id' => $product->id,
            'price' => 30000,
        ]);

        $this->get(route('download.item', ['order' => $order->order_number, 'item' => $item->id]))
            ->assertOk()
            ->assertDownload('warm-aesthetic-pack.zip');
    }

    public function test_non_admin_cannot_open_admin_area(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->get('/admin/produk')
            ->assertForbidden();
    }

    public function test_product_seeder_is_repeatable_and_uses_fixed_images(): void
    {
        Storage::fake('local');

        $seeder = new ProductSeeder;
        $seeder->run();
        $seeder->run();

        $this->assertSame(1, Product::where('name', 'Warm Aesthetic Pack')->count());
        $this->assertSame(6, Product::active()->count());

        $product = Product::where('name', 'Warm Aesthetic Pack')->firstOrFail();
        $this->assertSame('https://picsum.photos/id/1018/800/600', $product->image_url);
        $this->assertSame(1, $product->images()->count());
        $this->assertSame($product->images->first()->before_url, $product->images->first()->after_url);
        $this->assertSame('XMP (ZIP)', $product->file_format);
        $this->assertSame('presets/warm-aesthetic-pack.zip', $product->download_url);
        $this->assertCount(6, Storage::disk('local')->files('presets'));

        $archive = new \ZipArchive;
        $this->assertTrue($archive->open(Storage::disk('local')->path($product->download_url)));
        $this->assertSame(15, $archive->numFiles);
        $xmp = $archive->getFromName('Presets/warm-aesthetic-pack-01.xmp');
        $archive->close();

        $this->assertIsString($xmp);
        $this->assertNotFalse(simplexml_load_string($xmp, \SimpleXMLElement::class, LIBXML_NONET));
        $this->assertStringContainsString('crs:Exposure2012=', $xmp);

        $image = $product->images->first();
        $sourceUrl = $image->before_src;
        $image->update(['after_url' => 'https://picsum.photos/id/9999/800/600']);

        $response = $this->get(route('catalog.show', $product))
            ->assertOk()
            ->assertSee('https://picsum.photos/id/1018/800/600')
            ->assertSee('Sebelum')
            ->assertSee('Sesudah preset')
            ->assertSee('data-preset-style="warm"', false)
            ->assertSee('filter: sepia(.12) saturate(1.25) hue-rotate(-6deg) brightness(1.04) contrast(1.03)', false);

        $response->assertDontSee('src="https://picsum.photos/id/9999/800/600" alt="Pratinjau efek preset"', false);
        $this->assertSame(2, substr_count($response->getContent(), $sourceUrl));
    }
}
