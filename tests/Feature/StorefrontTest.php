<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_and_product_catalog_are_separate_and_category_filters_share_one_page(): void
    {
        Product::create([
            'name' => 'Kriwil pedas',
            'slug' => 'kriwil-pedas',
            'category' => 'snack',
            'price' => 73000,
            'unit' => '1 ball',
            'stock' => 10,
            'is_active' => true,
        ]);
        Product::create([
            'name' => 'Tahu baso',
            'slug' => 'tahu-baso',
            'category' => 'frozen',
            'price' => 25000,
            'unit' => 'per pack',
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Camilan baik')
            ->assertSee('>Produk</a>', false)
            ->assertSee('aria-controls="main-nav"', false)
            ->assertSee('data-nav-toggle', false)
            ->assertSee('wa.me/6281222720099')
            ->assertDontSee('floating-whatsapp')
            ->assertDontSee('>Koleksi</a>', false)
            ->assertDontSee('collection-section');

        $this->get(route('catalog.index', ['q' => 'Kriwil']))
            ->assertOk()
            ->assertSee('hero-grid')
            ->assertSee('photo-1563245372-f21724e3856d')
            ->assertSee('Lihat produk')
            ->assertSee('Kriwil pedas')
            ->assertDontSee('Tahu baso');

        $this->get(route('catalog.index', ['kategori' => 'snack']))
            ->assertOk()
            ->assertSee('Kriwil pedas')
            ->assertDontSee('Tahu baso');

        $this->get(route('catalog.index', ['kategori' => 'frozen']))
            ->assertOk()
            ->assertSee('Tahu baso')
            ->assertDontSee('Kriwil pedas');

        $this->get(route('catalog.snack'))->assertRedirect(route('catalog.index', ['kategori' => 'snack']));
        $this->get(route('catalog.frozen'))->assertRedirect(route('catalog.index', ['kategori' => 'frozen']));

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Tentang kami')
            ->assertDontSee('collection-section');

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('Ceritakan rencanamu')
            ->assertSee('081222720099')
            ->assertDontSee('floating-whatsapp')
            ->assertSee('Peta lokasi Raja CCTV')
            ->assertSee('Instagram')
            ->assertSee('Facebook')
            ->assertSee('TikTok');
    }

    public function test_business_packages_page_shows_offer_prices_and_menu_items(): void
    {
        $response = $this->get(route('packages.index'));

        $response->assertOk()
            ->assertSee('Rp 5.000.000')
            ->assertSee('Rp 25.000.000')
            ->assertSee('Rp 15.000.000')
            ->assertSee('images/booth.png')
            ->assertSee('images/gerobak.png');

        foreach (['Siomay', 'Bapao', 'Ekado', 'Siomay Mercon', 'Kwotie', 'Lumpia Kulit Tahu'] as $product) {
            $response->assertSee($product);
        }
    }

    public function test_catalog_displays_the_reference_products_as_individual_products(): void
    {
        $this->seed(DatabaseSeeder::class);

        $expectedProducts = [
            ['Kriwil Pedas', '150 gram', 10000],
            ['Mix Sebring', '150 gram', 10000],
            ['Poken Keju', '150 gram', 10000],
            ['Kacang Thailand', '250 gram', 20000],
            ['Keripik Pisang', '250 gram', 18000],
            ['Lewo Ori/Pedas', '250 gram', 15000],
            ['Kacang Mix', '250 gram', 15000],
            ['Basreng', '250 gram', 18000],
            ['Soes Coklat', '250 gram', 18000],
            ['Kacang Thailand', '500 gram', 37000],
            ['Kriwil Pedas', '1 Ball', 83000],
            ['Kacang Thailand', '1 Ball', 171000],
            ['Soes Micky', '1 Ball', 142000],
            ['Poken Stik', '1 Ball', 97000],
            ['Pilus Surinah', '1 Ball', 58000],
            ['Telur Gabus', '1 Ball', 58000],
            ['Lewo Ori/Pedas', '1 Ball', 70000],
            ['Basreng', '1 Ball', 84000],
            ['Seblak Campur', '1 Ball', 92000],
            ['Makaroni Bantet', '1 Ball', 67000],
            ['Keripik Pisang Mutiara', '1 Ball', 72000],
            ['Sale Lidah', '200 gram', 15000],
            ['Tempe Sagu', '200 gram', 15000],
            ['Yupi Star', '1 kg', 75000],
            ['Keripik Singkok Rege', '200 gram', 15000],
            ['Basreng Ori/Pedas', '1 kg', 80000],
            ['Sale Lidah', '1 Ball', 180000],
            ['Tempe Sagu', '1 Ball', 110000],
            ['Keripik Singkok Rege', '1 Ball', 120000],
            ['Bungek Ori/Pedas', '1 Ball', 85000],
        ];

        $activeProducts = Product::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get()
            ->map(static fn (Product $product): array => [$product->name, $product->unit, $product->price])
            ->all();

        $this->assertSame($expectedProducts, $activeProducts);

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('product-grid')
            ->assertSee('Mix Sebring')
            ->assertSee('Rp 10.000')
            ->assertDontSee('DAFTAR HARGA AL NUSHA')
            ->assertDontSee('price-list-card');
    }

    public function test_partnership_form_redirects_to_whatsapp_with_validated_details(): void
    {
        $this->post(route('contact.partnership'), [
            'name' => 'Nusa Pelanggan',
            'business_name' => 'Toko Nusa',
            'phone' => '081234567890',
            'email' => 'nusa@example.com',
            'partnership_type' => 'reseller',
            'message' => 'Saya ingin menjadi reseller.',
        ])->assertRedirect('https://wa.me/6281222720099?text='.rawurlencode(
            "Halo Al Nusha, saya ingin mengajukan kerja sama.\n\nNama: Nusa Pelanggan\nUsaha: Toko Nusa\nNomor WhatsApp: 081234567890\nEmail: nusa@example.com\nJenis kerja sama: Reseller atau distributor\nDetail: Saya ingin menjadi reseller."
        ));
    }

    public function test_partnership_form_rejects_invalid_contact_details(): void
    {
        $this->from(route('contact'))
            ->post(route('contact.partnership'), [
                'name' => '',
                'phone' => '',
                'email' => 'not-an-email',
                'partnership_type' => 'unknown',
                'message' => '',
            ])
            ->assertRedirect(route('contact'))
            ->assertSessionHasErrors(['name', 'phone', 'email', 'partnership_type', 'message']);
    }

    public function test_product_details_are_available_without_cart_or_ordering_controls(): void
    {
        $product = Product::create([
            'name' => 'Tahu baso',
            'slug' => 'tahu-baso',
            'category' => 'frozen',
            'price' => 25000,
            'description' => 'Camilan gurih untuk keluarga.',
            'unit' => 'per pack',
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Tahu baso')
            ->assertSee('Rp 25.000')
            ->assertSee('Camilan gurih untuk keluarga.')
            ->assertSee('Tersedia · 5 per pack')
            ->assertDontSee('Tambah ke keranjang')
            ->assertDontSee('name="quantity"', false)
            ->assertDontSee('Keranjang')
            ->assertDontSee('Lacak Pesanan');

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('Lihat detail')
            ->assertDontSee('Tambah Tahu baso ke keranjang')
            ->assertDontSee('Keranjang');
    }

    public function test_public_cart_checkout_order_confirmation_and_tracking_routes_are_removed(): void
    {
        $this->get('/keranjang')->assertNotFound();
        $this->post('/keranjang/1/tambah')->assertNotFound();
        $this->patch('/keranjang/1')->assertNotFound();
        $this->delete('/keranjang/1')->assertNotFound();
        $this->get('/checkout')->assertNotFound();
        $this->post('/checkout')->assertNotFound();
        $this->get('/pesanan/AN-OLD-0001')->assertNotFound();
        $this->get('/lacak-pesanan')->assertNotFound();
        $this->post('/lacak-pesanan')->assertNotFound();
    }

    public function test_admin_dashboard_requires_an_admin_session(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_sign_in_and_view_the_dashboard(): void
    {
        config([
            'shop.admin_email' => 'admin@example.com',
            'shop.admin_password' => 'a-strong-test-password',
        ]);

        $this->post(route('admin.authenticate'), [
            'email' => 'admin@example.com',
            'password' => 'a-strong-test-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->authenticateAdmin();
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('RINGKASAN TOKO');
    }

    public function test_admin_access_requires_the_session_cookie_that_expires_when_the_browser_closes(): void
    {
        $response = $this->withSession([
            'is_admin' => true,
            'admin_session_token_hash' => hash('sha256', 'browser-session-token'),
        ])
            ->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'))
            ->assertSessionMissing('is_admin');
    }

    public function test_admin_login_page_does_not_restore_authentication_without_browser_cookie(): void
    {
        $response = $this->withSession([
            'is_admin' => true,
            'admin_session_token_hash' => hash('sha256', 'browser-session-token'),
        ])->get(route('admin.login'));

        $response->assertOk()
            ->assertSee('Masuk ke dashboard.')
            ->assertSessionMissing('is_admin');
    }

    public function test_admin_login_sets_a_http_only_browser_session_cookie_for_admin_pages(): void
    {
        config([
            'shop.admin_email' => 'admin@example.com',
            'shop.admin_password' => 'a-strong-test-password',
        ]);

        $response = $this->post(route('admin.authenticate'), [
            'email' => 'admin@example.com',
            'password' => 'a-strong-test-password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $adminCookie = collect($response->headers->getCookies())
            ->first(fn ($cookie): bool => $cookie->getName() === 'admin_session');

        $this->assertNotNull($adminCookie);
        $this->assertSame(0, $adminCookie->getExpiresTime());
        $this->assertSame('/admin', $adminCookie->getPath());
        $this->assertTrue($adminCookie->isHttpOnly());
    }

    public function test_admin_logout_expires_its_browser_session_cookie(): void
    {
        $response = $this->authenticateAdmin()
            ->post(route('admin.logout'));
        $response->assertRedirect(route('home'));

        $adminCookie = collect($response->headers->getCookies())
            ->first(fn ($cookie): bool => $cookie->getName() === 'admin_session');

        $this->assertNotNull($adminCookie);
        $this->assertLessThan(time(), $adminCookie->getExpiresTime());
    }

    public function test_admin_product_management_remains_without_order_or_customer_tools(): void
    {
        Product::create([
            'name' => 'Kriwil pedas',
            'slug' => 'kriwil-pedas',
            'category' => 'snack',
            'price' => 73000,
            'unit' => '1 ball',
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->authenticateAdmin()
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan')
            ->assertSee('Kelola katalog produk')
            ->assertDontSee('Daftar produk')
            ->assertDontSee('Pesanan')
            ->assertDontSee('Data pelanggan');

        $this->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Daftar produk')
            ->assertSee('Kriwil pedas');

        $this->get('/admin/pesanan')->assertNotFound();
        $this->patch('/admin/pesanan/1/pembayaran')->assertNotFound();
        $this->patch('/admin/pesanan/1')->assertNotFound();
        $this->get('/admin/pelanggan')->assertNotFound();
        $this->get('/admin/pelanggan/081234567890')->assertNotFound();
    }

    public function test_admin_can_upload_a_product_photo_visible_in_the_storefront(): void
    {
        Storage::fake('public');
        $product = Product::create([
            'name' => 'Basreng',
            'slug' => 'basreng',
            'category' => 'snack',
            'price' => 18000,
            'unit' => '250 gram',
            'stock' => 10,
            'image_url' => 'https://example.com/old-photo.jpg',
            'is_active' => true,
        ]);

        $this->authenticateAdmin()
            ->put(route('admin.products.update', $product), [
                'name' => $product->name,
                'category' => $product->category,
                'price' => $product->price,
                'unit' => $product->unit,
                'stock' => $product->stock,
                'is_active' => true,
                'image' => UploadedFile::fake()->createWithContent(
                    'basreng.png',
                    base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jf5kAAAAASUVORK5CYII='),
                ),
            ])
            ->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertStringStartsWith('/storage/products/', $product->image_url);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'image_url' => $product->image_url]);
        Storage::disk('public')->assertExists(substr($product->image_url, strlen('/storage/')));

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee($product->image_url);
    }

    public function test_admin_cannot_replace_a_product_photo_with_a_non_image_file(): void
    {
        Storage::fake('public');
        $product = Product::create([
            'name' => 'Basreng',
            'slug' => 'basreng',
            'category' => 'snack',
            'price' => 18000,
            'unit' => '250 gram',
            'stock' => 10,
            'image_url' => 'https://example.com/old-photo.jpg',
            'is_active' => true,
        ]);

        $this->authenticateAdmin()
            ->put(route('admin.products.update', $product), [
                'name' => $product->name,
                'category' => $product->category,
                'price' => $product->price,
                'unit' => $product->unit,
                'stock' => $product->stock,
                'image' => UploadedFile::fake()->createWithContent('notes.txt', 'not an image'),
            ])
            ->assertSessionHasErrors('image');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'image_url' => 'https://example.com/old-photo.jpg',
        ]);
        Storage::disk('public')->assertDirectoryEmpty('products');
    }

    private function authenticateAdmin(): static
    {
        $token = 'test-admin-session-token';

        return $this->withSession([
            'is_admin' => true,
            'admin_session_token_hash' => hash('sha256', $token),
        ])->withCookie('admin_session', $token);
    }
}
