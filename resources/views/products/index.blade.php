@extends('layouts.article')

@section('title', 'Products')

@section('hero-title', 'Our Products')
@section('hero-subtitle', 'Browse all our products and find the help you need')

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="{{ route('support.index') }}">Home</a></li>
            <li><span class="breadcrumb-separator">/</span></li>
            <li>Products</li>
        </ul>
    </div>
</div>

<div class="container" style="padding: 3rem 1.5rem;">
    @if(!empty($products))
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem; max-width: 1200px; margin: 0 auto;">
            @foreach($products as $product)
                @php
                    // Handle both array and object data structures
                    $productId = is_array($product) ? ($product['id'] ?? $product['productId'] ?? null) : $product->id;
                    $productName = is_array($product) ? ($product['name'] ?? $product['productName'] ?? 'Unknown Product') : $product->name;
                    $productDescription = is_array($product) ? ($product['description'] ?? '') : $product->description;
                    $productImage = is_array($product) ? ($product['image'] ?? null) : ($product->image ?? null);
                    $productCode = is_array($product) ? ($product['product_code'] ?? null) : ($product->product_code ?? null);
                    $unitPrice = is_array($product) ? ($product['unit_price'] ?? null) : ($product->unit_price ?? null);
                    
                    // Generate a consistent color based on product name for visual variety
                    $colors = ['#07515bff', '#07515bff', '#07515bff', '#07515bff', '#07515bff', '#07515bff'];
                    $colorIndex = abs(crc32($productName)) % count($colors);
                    $accentColor = $colors[$colorIndex];
                @endphp

                <a href="{{ route('products.show', $productId) }}" 
                   style="background: white; border: 1px solid #e8eaed; border-radius: 12px; padding: 2rem; transition: all 0.2s; cursor: pointer; text-decoration: none; color: inherit; display: block; position: relative; overflow: hidden;"
                   class="product-card-hover"
                   onmouseover="this.style.borderColor='{{ $accentColor }}'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.1)'; this.style.transform='translateY(-4px)'"
                   onmouseout="this.style.borderColor='#e8eaed'; this.style.boxShadow='none'; this.style.transform='translateY(0)'">
                    
                    <!-- Decorative gradient bar at top -->
                    <div style="position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, {{ $accentColor }} 0%, {{ $accentColor }}99 100%);"></div>
                    
                    @if($productImage)
                        <!-- Product Image -->
                        <div style="width: 100%; height: 150px; border-radius: 8px; margin-bottom: 1.5rem; overflow: hidden; background: #f8f9fa;">
                            <img src="{{ asset($productImage) }}" 
                                 alt="{{ $productName }}" 
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    @else
                        <!-- No image - just elegant spacing with color accent -->
                        <div style="width: 40px; height: 4px; background: {{ $accentColor }}; border-radius: 2px; margin-bottom: 1.5rem;"></div>
                    @endif
                    
                    <!-- Product Name -->
                    <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.75rem; color: #202124; line-height: 1.3;">
                        {{ $productName }}
                    </h3>
                    
                    <!-- Product Description -->
                    @if($productDescription)
                        <p style="color: #5f6368; font-size: 0.938rem; line-height: 1.5; margin-bottom: 1rem;">
                            {{ Str::limit($productDescription, 100) }}
                        </p>
                    @else
                        <p style="color: #9aa0a6; font-size: 0.875rem; font-style: italic;">
                            Find guides and resources for this product
                        </p>
                    @endif
                    
                  
                    <!-- View Product Link -->
                    <div style="display: flex; align-items: center; gap: 0.5rem; color: {{ $accentColor }}; font-size: 0.875rem; font-weight: 500; margin-top: 1rem; padding-top: 1rem;">
                        <span>View Details</span>
                        <span style="transition: transform 0.2s;">→</span>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Additional Info -->
        <div style="max-width: 1200px; margin: 3rem auto 0; text-align: center;">
            <div style="background: #f8f9fa; border-radius: 12px; padding: 2rem;">
                <h3 style="font-size: 1.125rem; font-weight: 600; color: #202124; margin-bottom: 0.75rem;">
                    Need help with a specific product?
                </h3>
                <p style="color: #5f6368; margin-bottom: 1.5rem;">
                    Click on any product to view related articles and resources
                </p>
                <a href="{{ route('support.contact') }}" 
                   style="display: inline-block; padding: 0.75rem 2rem; background: #07515bff; color: white; text-decoration: none; border-radius: 6px; font-weight: 500; transition: background 0.2s;"
                   onmouseover="this.style.background='#0f766e'"
                   onmouseout="this.style.background='#07515bff'">
                    Contact Support
                </a>
            </div>
        </div>
    @else
        <!-- Empty State -->
        <div style="max-width: 600px; margin: 0 auto; text-align: center; padding: 4rem 2rem;">
            <div style="background: white; border: 1px solid #e8eaed; border-radius: 12px; padding: 3rem;">
                <div style="font-size: 4rem; margin-bottom: 1.5rem;">📦</div>
                <h2 style="font-size: 1.5rem; font-weight: 600; color: #202124; margin-bottom: 0.75rem;">
                    No Products Available
                </h2>
                <p style="color: #5f6368; margin-bottom: 2rem; font-size: 1rem;">
                    Check back later for our product catalog.
                </p>
                <a href="{{ route('support.index') }}" 
                   style="display: inline-block; padding: 0.75rem 2rem; background: #07515bff; color: white; text-decoration: none; border-radius: 6px; font-weight: 500; transition: background 0.2s;"
                   onmouseover="this.style.background='#0f766e'"
                   onmouseout="this.style.background='#07515bff'">
                    Browse Knowledge Base
                </a>
            </div>
        </div>
    @endif
</div>
@endsection