@extends('layouts.app')

@section('title', 'Support Portal - Home')

@section('content')
<div class="hero">
    <div class="container">
        <h1>How can we help you?</h1>
        <p>Search our knowledge base or browse products for support</p>
        <form action="{{ route('support.search') }}" method="GET" class="search-bar">
            <input 
                type="text" 
                name="q" 
                placeholder="Search for articles, guides, and more..." 
                required
            >
            <button type="submit">Search</button>
        </form>
    </div>
</div>

<div class="main-content">
    <div class="container">
        <h2 style="font-size: 2rem; margin-bottom: 2rem; text-align: center;">Browse by Product</h2>
        
       <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
    @forelse($products as $product)
        @php
            // Handle both array and object data structures
            $productId = is_array($product) ? ($product['id'] ?? $product['productId'] ?? null) : $product->id;
            $productName = is_array($product) ? ($product['name'] ?? $product['productName'] ?? 'Unknown Product') : $product->name;
            $productDescription = is_array($product) ? ($product['description'] ?? '') : $product->description;
            $productImage = is_array($product) ? ($product['image'] ?? null) : $product->image;
            $productSlug = is_array($product) ? ($product['slug'] ?? Str::slug($productName)) : $product->slug;
            
            // Use Zoho product ID for the route, or fallback to slug
            $productRoute = is_array($product) ? 
                route('products.show', $productId) : 
                route('products.show', $product->slug);
            
            // Generate a consistent color based on product name for visual variety
            $colors = ['#07515bff', '#07515bff', '#07515bff', '#07515bff', '#07515bff', '#07515bff'];
            $colorIndex = abs(crc32($productName)) % count($colors);
            $accentColor = $colors[$colorIndex];
        @endphp

        <a href="{{ $productRoute }}" 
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
                    Explore this product to learn more
                </p>
            @endif
            
            <!-- View Product Link -->
            <div style="display: flex; align-items: center; gap: 0.5rem; color: {{ $accentColor }}; font-size: 0.875rem; font-weight: 500; margin-top: auto; padding-top: 1rem;">
                <span>View Details</span>
                <span style="transition: transform 0.2s;">→</span>
            </div>
        </a>
    @empty
        <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 2rem;">
            <div style="max-width: 400px; margin: 0 auto; background: white; border: 1px solid #e8eaed; border-radius: 12px; padding: 3rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">📦</div>
                <h3 style="color: #202124; margin-bottom: 0.5rem; font-size: 1.125rem;">No products available</h3>
                <p style="color: #5f6368; font-size: 0.938rem;">Check back later for new products.</p>
            </div>
        </div>
    @endforelse
</div>



        <h2 style="font-size: 2rem; margin-bottom: 2rem; text-align: center;">Popular Articles</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 1.5rem;">
            @forelse($popularArticles as $article)
                @php
                    // Handle both array and object data structures for articles
                    $articleId = is_array($article) ? ($article['id'] ?? $article['articleId'] ?? null) : $article->id;
                    $articleTitle = is_array($article) ? ($article['title'] ?? 'Untitled Article') : $article->title;
                    $articleContent = is_array($article) ? ($article['content'] ?? $article['answer'] ?? '') : $article->content;
                    $articleExcerpt = is_array($article) ? ($article['excerpt'] ?? Str::limit(strip_tags($articleContent), 150)) : ($article->excerpt ?? Str::limit(strip_tags($article->content), 150));
                    $articleViews = is_array($article) ? ($article['views'] ?? $article['viewCount'] ?? 0) : $article->views;
                    $articleSlug = is_array($article) ? ($article['slug'] ?? Str::slug($articleTitle)) : $article->slug;
                    
                    // Use Zoho article ID for the route, or fallback to slug
                    $articleRoute = is_array($article) ? 
                        (isset($article['id']) ? route('articles.show', $article['id']) : '#') : 
                        route('articles.show', $article->slug);
                @endphp

                <a href="{{ $articleRoute }}" style="background: white; border-radius: 8px; padding: 1.5rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-decoration: none; color: inherit; display: block; transition: box-shadow 0.2s;">
                    <h4 style="color: #05616dff; margin-bottom: 0.5rem;">{{ $articleTitle }}</h4>
                    <p style="color: #666; font-size: 0.9rem;">{{ $articleExcerpt }}</p>
                    <small style="color: #999;">{{ $articleViews }} views</small>
                </a>
            @empty
                <p>No articles available yet.</p>
            @endforelse
        </div>

        <div style="text-align: center; margin-top: 3rem;">
            <a href="{{ route('support.contact') }}" style="display: inline-block; padding: 0.75rem 2rem; background: #5f6368; color: white; text-decoration: none; border-radius: 6px; font-weight: 600;">
                Contact Support
            </a>
        </div>
</div>

@push('styles')
<style>
.product-card-hover:hover span:last-child {
    transform: translateX(4px);
}
</style>
@endpush
@endsection