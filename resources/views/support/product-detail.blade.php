@extends('layouts.app')

@section('title', $product->name . ' - Support')

@section('content')
<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 3rem 0;">
    <div class="container" style="text-align: center;">
        <div style="width: 100px; height: 100px; background: white; border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 3rem;">
            @if($product->image)
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: contain; border-radius: 16px;">
            @else
        
            @endif
        </div>
        <h1 style="margin-bottom: 0.5rem;">{{ $product->name }}</h1>
        <p style="font-size: 1.1rem; opacity: 0.9;">{{ $product->description }}</p>
    </div>
</div>

<div class="main-content">
    <div class="container">
        <div style="margin-bottom: 2rem;">
            <a href="{{ route('products.index') }}" style="color: #05616dff; text-decoration: none;">
                ← Back to All Products
            </a>
        </div>

        @if($articles->count() > 0)
            <h2 style="margin-bottom: 2rem;">Support Articles for {{ $product->name }}</h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 1.5rem;">
                @foreach($articles as $article)
                    <a href="{{ route('articles.show', $article->slug) }}" style="background: white; border-radius: 8px; padding: 1.5rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-decoration: none; color: inherit; display: block;">
                        @if($article->category)
                            <span style="display: inline-block; padding: 0.25rem 0.75rem; background: #f0f4ff; color: #05616dff; border-radius: 4px; font-size: 0.85rem; margin-bottom: 0.5rem;">
                                {{ $article->category }}
                            </span>
                        @endif
                        <h4 style="color: #333; margin-bottom: 0.5rem;">{{ $article->title }}</h4>
                        <p style="color: #666; font-size: 0.9rem; margin-bottom: 0.5rem;">
                            {{ Str::limit($article->excerpt ?? $article->content, 120) }}
                        </p>
                        <small style="color: #999;">{{ $article->views }} views • {{ $article->helpful_count }} helpful</small>
                    </a>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 3rem; background: white; border-radius: 12px;">
                <p style="color: #666; margin-bottom: 1.5rem;">No articles available yet for this product.</p>
                <a href="{{ route('assistant.start') }}" style="display: inline-block; padding: 0.75rem 2rem; background: #05616dff; color: white; text-decoration: none; border-radius: 6px; font-weight: 600;">
                    Contact Support
                </a>
            </div>
        @endif

        <div style="margin-top: 3rem; padding: 2rem; background: #f0f4ff; border-radius: 12px; text-align: center;">
            <h3 style="margin-bottom: 1rem;">Still need help?</h3>
            <p style="color: #666; margin-bottom: 1.5rem;">Our support team is here to assist you</p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('assistant.start') }}" style="display: inline-block; padding: 0.75rem 2rem; background: #05616dff; color: white; text-decoration: none; border-radius: 6px; font-weight: 600;">
                    Talk to Assistant
                </a>
                <a href="{{ route('support.contact') }}" style="display: inline-block; padding: 0.75rem 2rem; background: #5f6368; color: white; text-decoration: none; border-radius: 6px; font-weight: 600;">
                    Contact Support
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
