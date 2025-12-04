{{-- resources/views/front/partials/products.blade.php --}}

@foreach($groupedProducts as $categoryName => $products)
  @if($products->isNotEmpty())

    <section class="category-section">
      <div class="category-header">
        <h2 class="category-title">{{ $categoryName }}</h2>
      </div>

      <div class="products-grid">
        @foreach($products as $product)
          <div class="product-card" data-id="{{ $product->id }}">

            {{-- product image --}}
            <img class="product-image" src="{{ asset('images/product_images/' . $product->featured_image) }}"
              alt="{{ $product->product_name }}">

            {{-- title --}}
            <div class="product-title">{{ $product->product_name }}</div>

            {{-- price --}}
            @if($product->variant_type == 'simple')
              <div class="product-price">AED {{ $product->s_price }}</div>
            @else
              <div class="product-price">
                From AED {{ $product->Productvariants->min('price') }}
              </div>
            @endif

            {{-- default qty --}}
            <input type="hidden" class="product-qty" value="1">

            {{-- default weight --}}
            <input type="hidden" class="product-weight" value="Default">

            {{-- Add to Cart (FIXED — REMOVED onclick) --}}
            <button class="add-cart-btn">
              <i class="fas fa-cart-plus"></i> Add to Cart
            </button>
          </div>
        @endforeach
      </div>
    </section>

  @endif
@endforeach