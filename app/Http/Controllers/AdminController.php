<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\Cookie;

class AdminController extends Controller
{
    public function login(Request $request): View|RedirectResponse
    {
        $adminCookie = $request->cookie('admin_session');
        $sessionTokenHash = $request->session()->get('admin_session_token_hash');

        if (
            (bool) $request->session()->get('is_admin', false)
            && is_string($adminCookie)
            && is_string($sessionTokenHash)
            && hash_equals($sessionTokenHash, hash('sha256', $adminCookie))
        ) {
            return redirect()->route('admin.dashboard');
        }

        $request->session()->forget(['is_admin', 'admin_session_token_hash']);

        return view('admin.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $adminEmail = (string) config('shop.admin_email');
        $adminPassword = (string) config('shop.admin_password');

        if ($adminEmail === '' || $adminPassword === '' ||
            ! hash_equals($adminEmail, $credentials['email']) ||
            ! hash_equals($adminPassword, $credentials['password'])) {
            return back()->withErrors(['email' => 'Email atau kata sandi admin tidak cocok.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->session()->put('is_admin', true);
        $adminToken = Str::random(64);
        $request->session()->put('admin_session_token_hash', hash('sha256', $adminToken));

        return redirect()->intended(route('admin.dashboard'))
            ->withCookie(Cookie::create(
                'admin_session',
                $adminToken,
                0,
                '/admin',
                null,
                $request->isSecure(),
                true,
                false,
                Cookie::SAMESITE_LAX,
            ));
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->withCookie(Cookie::create(
                'admin_session',
                '',
                now()->subYear(),
                '/admin',
                null,
                $request->isSecure(),
                true,
                false,
                Cookie::SAMESITE_LAX,
            ));
    }

    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'products' => Product::count(),
                'low_stock' => Product::where('stock', '<', 10)->count(),
            ],
        ]);
    }

    public function products(Request $request): View
    {
        $category = $request->query('kategori');
        $search = trim((string) $request->query('q', ''));

        return view('admin.products', [
            'products' => Product::query()
                ->when(in_array($category, ['snack', 'frozen'], true), fn ($query) => $query->where('category', $category))
                ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
                ->orderBy('category')
                ->orderBy('name')
                ->paginate(15)
                ->withQueryString(),
            'category' => $category,
            'search' => $search,
        ]);
    }

    public function createProduct(): View
    {
        return view('admin.product-form', ['product' => new Product]);
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $this->validatedProduct($request);
        $validated['slug'] = $this->uniqueSlug($validated['name']);
        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function editProduct(Product $product): View
    {
        return view('admin.product-form', compact('product'));
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validatedProduct($request);
        $validated['slug'] = $this->uniqueSlug($validated['name'], $product->id);
        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Perubahan produk berhasil disimpan.');
    }

    public function deleteProduct(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function validatedProduct(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'category' => ['required', Rule::in(['snack', 'frozen'])],
            'price' => ['required', 'integer', 'min:1', 'max:999999999'],
            'unit' => ['required', 'string', 'max:80'],
            'stock' => ['required', 'integer', 'min:0', 'max:999999'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_active' => ['sometimes', 'boolean'],
            'is_featured' => ['sometimes', 'boolean'],
        ]);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->storePublicly('products', 'public');

            if ($path === false) {
                throw new RuntimeException('Foto produk gagal disimpan. Silakan coba lagi.');
            }

            $validated['image_url'] = '/storage/'.$path;
        }

        return $validated;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $baseSlug = $slug;
        $suffix = 2;

        while (Product::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
