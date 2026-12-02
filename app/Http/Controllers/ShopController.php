<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        return view('shop.home', [
            'featuredProducts' => Product::query()->where('is_active', true)->where('is_featured', true)->take(4)->get(),
            'snackCount' => Product::query()->where('is_active', true)->where('category', 'snack')->count(),
            'frozenCount' => Product::query()->where('is_active', true)->where('category', 'frozen')->count(),
        ]);
    }

    public function catalog(Request $request): View
    {
        return $this->catalogView($request);
    }

    public function about(): View
    {
        return view('shop.about');
    }

    public function packages(): View
    {
        return view('shop.packages');
    }

    public function contact(): View
    {
        return view('shop.contact');
    }

    public function submitPartnership(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'business_name' => ['nullable', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:180'],
            'partnership_type' => ['required', 'in:reseller,supplier,other'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $partnershipTypes = [
            'reseller' => 'Reseller atau distributor',
            'supplier' => 'Penawaran sebagai pemasok',
            'other' => 'Lainnya',
        ];
        $message = implode("\n", [
            'Halo Al Nusha, saya ingin mengajukan kerja sama.',
            '',
            'Nama: '.$validated['name'],
            'Usaha: '.($validated['business_name'] ?: '-'),
            'Nomor WhatsApp: '.$validated['phone'],
            'Email: '.($validated['email'] ?: '-'),
            'Jenis kerja sama: '.$partnershipTypes[$validated['partnership_type']],
            'Detail: '.$validated['message'],
        ]);

        return redirect()->away('https://wa.me/'.config('shop.whatsapp_number').'?text='.rawurlencode($message));
    }

    private function catalogView(Request $request, ?string $category = null): View
    {
        $category = in_array($request->query('kategori'), ['snack', 'frozen'], true)
            ? $request->query('kategori')
            : $category;
        $search = trim((string) $request->query('q', ''));
        $products = Product::query()
            ->where('is_active', true)
            ->when($category !== null, fn ($query) => $query->where('category', $category))
            ->when($search !== '', fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('shop.catalog', [
            'products' => $products,
            'category' => $category,
            'search' => $search,
            'snackCount' => Product::query()->where('is_active', true)->where('category', 'snack')->count(),
            'frozenCount' => Product::query()->where('is_active', true)->where('category', 'frozen')->count(),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        return view('shop.product', [
            'product' => $product,
            'relatedProducts' => Product::query()
                ->where('is_active', true)
                ->where('category', $product->category)
                ->whereKeyNot($product->id)
                ->take(4)
                ->get(),
        ]);
    }
}
