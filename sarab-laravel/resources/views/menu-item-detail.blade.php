@extends('layouts.master')

@section('content')

<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 300px; display: flex; align-items: center;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="text-white mb-3" style="font-family: 'Playfair Display', serif; font-size: 3.5rem; font-weight: 700;">{{ $menuItem->name }}</h1>
                <p class="text-white-50 fs-5">
                    <a href="/" class="text-white-50" style="text-decoration: none;">Home</a>
                    <span class="mx-2">›</span>
                    <a href="/#menu" class="text-white-50" style="text-decoration: none;">Menu</a>
                    <span class="mx-2">›</span>
                    <span class="text-white">{{ $menuItem->name }}</span>
                </p>
            </div>
        </div>
    </div>
</section>

<div class="py-5" style="background: #f8f9fa;">
    <div class="container">
        <div class="row g-5">
            <!-- Image Column -->
            <div class="col-lg-6">
                <div class="position-relative mb-4">
                    @php
                        $imgSrc = $menuItem->image_path
                            ? asset('storage/' . $menuItem->image_path)
                            : asset('img/menu/1.jpg');
                    @endphp
                    <img src="{{ $imgSrc }}" alt="{{ $menuItem->name }}" class="img-fluid rounded-4" style="box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                    
                    @if($menuItem->is_featured)
                        <div class="position-absolute top-3 start-3" style="background: #ff6b6b; color: white; padding: 8px 16px; border-radius: 20px;">
                            <i class="fas fa-star"></i> Featured
                        </div>
                    @elseif($menuItem->is_spicy)
                        <div class="position-absolute top-3 start-3" style="background: #ff6b6b; color: white; padding: 8px 16px; border-radius: 20px;">
                            <i class="fas fa-pepper-hot"></i> Spicy
                        </div>
                    @endif
                </div>
            </div>

            <!-- Details Column -->
            <div class="col-lg-6">
                <!-- Category & Title -->
                <div class="mb-4">
                    <span class="badge bg-warning text-dark mb-2" style="font-size: .9rem; padding: 8px 12px;">
                        {{ optional($menuItem->category)->name ?? 'Menu' }}
                    </span>
                </div>

                <!-- Price Section -->
                <div class="mb-4">
                    <div class="d-flex align-items-end gap-3 mb-3">
                        <h2 class="mb-0" style="color: #667eea; font-weight: 700;">
                            ${{ number_format($menuItem->price, 2) }}
                        </h2>
                        @if($menuItem->compare_at_price)
                            <span style="color: #999; text-decoration: line-through; font-size: 1.1rem;">
                                ${{ number_format($menuItem->compare_at_price, 2) }}
                            </span>
                        @endif
                    </div>
                    
                    <!-- Rating -->
                    <div class="mb-3">
                        <span style="color: #ffc107;">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </span>
                        <span class="ms-2" style="color: #999;">(0 reviews)</span>
                    </div>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <h5 class="mb-3">Description</h5>
                    <p style="line-height: 1.8; color: #666;">
                        {{ $menuItem->description ?? 'A delicious item from our kitchen.' }}
                    </p>
                </div>

                <!-- Info Grid -->
                <div class="row mb-4">
                    @if($menuItem->calories)
                        <div class="col-6 mb-3">
                            <div class="p-3" style="background: #fff; border-radius: 8px; border-left: 4px solid #667eea;">
                                <div style="font-size: .85rem; color: #999; text-transform: uppercase;">Calories</div>
                                <div style="font-size: 1.5rem; font-weight: 700; color: #667eea;">{{ $menuItem->calories }}</div>
                            </div>
                        </div>
                    @endif
                    
                    @if($menuItem->preparation_minutes)
                        <div class="col-6 mb-3">
                            <div class="p-3" style="background: #fff; border-radius: 8px; border-left: 4px solid #667eea;">
                                <div style="font-size: .85rem; color: #999; text-transform: uppercase;">Prep Time</div>
                                <div style="font-size: 1.5rem; font-weight: 700; color: #667eea;">{{ $menuItem->preparation_minutes }} min</div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Tags -->
                <div class="mb-4">
                    <div class="d-flex flex-wrap gap-2">
                        @if($menuItem->is_vegetarian)
                            <span class="badge bg-success">Vegetarian</span>
                        @endif
                        @if($menuItem->is_spicy)
                            <span class="badge bg-danger">Spicy</span>
                        @endif
                        @if($menuItem->is_featured)
                            <span class="badge bg-warning text-dark">Featured</span>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-3 mb-4">
                    <button type="button" class="btn btn-lg add-to-cart-btn" data-item-id="{{ $menuItem->id }}" style="background: #667eea; color: white; border: none; padding: 12px 30px; border-radius: 8px; font-weight: 600;">
                        <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                    </button>
                    <button type="button" class="btn btn-lg" style="background: #f0f0f0; color: #667eea; border: none; padding: 12px 30px; border-radius: 8px; font-weight: 600;">
                        <i class="far fa-heart"></i>
                    </button>
                </div>

                <!-- Availability -->
                <div class="p-3" style="background: #e8f5e9; border-radius: 8px; border-left: 4px solid #4caf50;">
                    @if($menuItem->is_available)
                        <i class="fas fa-check-circle" style="color: #4caf50;"></i>
                        <span style="color: #2e7d32; font-weight: 600;">In Stock</span>
                    @else
                        <i class="fas fa-times-circle" style="color: #f44336;"></i>
                        <span style="color: #c62828; font-weight: 600;">Out of Stock</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Related Items Section -->
@if($relatedItems->count() > 0)
    <section class="py-5" style="background: #fff;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 style="font-family: 'Playfair Display', serif; font-size: 2.5rem; font-weight: 700;">
                    Try Similar <span style="color: #667eea;">Items</span>
                </h2>
            </div>

            <div class="row g-4">
                @foreach($relatedItems as $item)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100" style="border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.1); border-radius: 12px; transition: transform 0.3s;">
                            <a href="{{ route('menu-items.show', $item) }}" style="text-decoration: none; color: inherit; display: block;">
                                @php
                                    $relatedImg = $item->image_path
                                        ? asset('storage/' . $item->image_path)
                                        : asset('img/menu/1.jpg');
                                @endphp
                                <img src="{{ $relatedImg }}" class="card-img-top" alt="{{ $item->name }}" style="height: 200px; object-fit: cover; border-radius: 12px 12px 0 0;">
                                <div class="card-body">
                                    <h5 class="card-title mb-2">{{ $item->name }}</h5>
                                    <p class="card-text mb-3" style="color: #999;">{{ Str::limit($item->description, 60) }}</p>
                                </div>
                            </a>
                            <div class="card-footer bg-transparent border-0 pt-0 d-flex justify-content-between align-items-center">
                                <span style="color: #667eea; font-weight: 700; font-size: 1.2rem;">
                                    ${{ number_format($item->price, 2) }}
                                </span>
                                <button type="button" class="btn btn-sm add-to-cart-btn" data-item-id="{{ $item->id }}" style="background: #667eea; color: white; border: none;">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

<div id="cart-data" data-add-cart-url="{{ route('cart.add') }}" data-cart-index-url="{{ route('cart.index') }}"></div>
<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var cartData = document.getElementById('cart-data');
        var addCartUrl = cartData ? cartData.dataset.addCartUrl : '';
        var cartIndexUrl = cartData ? cartData.dataset.cartIndexUrl : '';
        var csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        document.querySelectorAll('.add-to-cart-btn').forEach(function(button) {
            button.addEventListener('click', function(event) {
                event.preventDefault();
                event.stopPropagation();

                var itemId = this.dataset.itemId;
                if (!itemId) {
                    return;
                }

                fetch(addCartUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        item_id: itemId,
                        quantity: 1
                    })
                })
                .then(function(response) { return response.json(); })
                .then(function(data) {
                    if (data.success) {
                        window.location.href = cartIndexUrl;
                    } else {
                        alert(data.message || 'Unable to add item to cart.');
                    }
                })
                .catch(function(error) {
                    console.error('Add to cart error:', error);
                    alert('Unable to add item to cart.');
                });
            });
        });
    });
</script>

@endsection
