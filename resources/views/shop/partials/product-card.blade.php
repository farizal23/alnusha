<article class="product-card">
    <a class="product-image" href="{{ route('products.show', $product) }}">
        <span class="product-badge">{{ $product->category === 'frozen' ? 'FROZEN' : 'FAVORIT' }}</span>
        <img src="{{ $product->image_url ?: 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=900&q=85' }}" alt="{{ $product->name }}" loading="lazy">
        <span class="quick-view">Lihat produk <span>↗</span></span>
    </a>
    <div class="product-info">
        <div class="product-title-row"><a href="{{ route('products.show', $product) }}"><h3>{{ $product->name }}</h3></a><span class="product-category">{{ $product->category === 'frozen' ? 'Frozen' : 'Snack' }}</span></div>
        <p class="product-unit">{{ $product->unit }}</p>
        <div class="product-price-row"><strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
            <a class="detail-link" href="{{ route('products.show', $product) }}">Lihat detail</a>
        </div>
    </div>
</article>
