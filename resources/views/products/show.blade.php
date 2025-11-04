@extends('layouts.article')

@section('title', $product['name'])

@php
    $headerClass = 'sticky';
@endphp

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="{{ route('support.index') }}">Home</a></li>
            <li><span class="breadcrumb-separator">/</span></li>
            <li><a href="{{ route('products.index') }}">Products</a></li>
            <li><span class="breadcrumb-separator">/</span></li>
            <li>{{ $product['name'] }}</li>
        </ul>
    </div>
</div>

<!-- Product Page -->
<div class="main-content">
    <div class="container" style="max-width: 1200px;">
        <div style="display: grid; grid-template-columns: 1fr 350px; gap: 3rem;">
            <!-- Main Content -->
            <div>
                <!-- Product Header -->
                <div style="background: white; border-radius: 12px; padding: 2.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 2rem;">
                    <div style="display: flex; align-items: start; gap: 2rem;">
                        <div style="width: 80px; height: 80px; background: #d1fae5; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 3rem; flex-shrink: 0;">
                            📦
                        </div>
                        <div style="flex: 1;">
                            <h1 style="font-size: 2rem; font-weight: 600; color: #202124; margin-bottom: 0.5rem;">
                                {{ $product['name'] }}
                            </h1>
                            @if(!empty($product['product_code']))
                            <p style="color: #5f6368; font-size: 0.875rem;">
                                Product Code: <strong>{{ $product['product_code'] }}</strong>
                            </p>
                            @endif
                        </div>
                    </div>

                    @if(!empty($product['description']))
                    <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e8eaed;">
                        <p style="color: #3c4043; line-height: 1.6;">{{ $product['description'] }}</p>
                    </div>
                    @endif

                    @if(!empty($product['unit_price']) && $product['unit_price'] !== '0.0')
                    <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e8eaed;">
                        <span style="color: #5f6368; font-size: 0.875rem;">Starting at</span>
                        <p style="font-size: 1.5rem; font-weight: 600; color:  #07515bff;; margin-top: 0.25rem;">
                            ${{ number_format($product['unit_price'], 2) }}
                        </p>
                    </div>
                    @endif
                </div>

                <!-- Related Articles -->
                @if(!empty($relatedArticles))
                <div style="background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <h2 style="font-size: 1.5rem; font-weight: 600; color: #202124; margin-bottom: 1.5rem;">
                        📚 {{ $product['name'] }} Resources
                    </h2>
                    <div style="display: grid; gap: 1rem;">
                        @foreach($relatedArticles as $article)
                        <a href="{{ route('articles.show', $article['id']) }}" 
                           style="display: block; padding: 1.25rem; border: 1px solid #e8eaed; border-radius: 8px; text-decoration: none; transition: all 0.2s;"
                           onmouseover="this.style.borderColor=' #07515bff;'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)'"
                           onmouseout="this.style.borderColor='#e8eaed'; this.style.boxShadow='none'">
                            <h3 style="color: #202124; font-weight: 500; font-size: 1rem; margin-bottom: 0.5rem;">
                                {{ $article['title'] }}
                            </h3>
                            <p style="color: #5f6368; font-size: 0.875rem; line-height: 1.4;">
                                {{ $article['excerpt'] }}
                            </p>
                            <div style="display: flex; gap: 1rem; margin-top: 0.75rem; font-size: 0.75rem; color: #9aa0a6;">
                                @if(isset($article['category']))
                                <span>📁 {{ $article['category'] }}</span>
                                @endif
                                @if(isset($article['views']))
                                <span>👁️ {{ number_format($article['views']) }} views</span>
                                @endif
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @else
                <div style="background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1); text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">📝</div>
                    <h3 style="color: #202124; margin-bottom: 0.5rem;">No articles yet</h3>
                    <p style="color: #5f6368;">Check back later for guides and resources about {{ $product['name'] }}.</p>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <aside>
                <!-- Need Help Card -->
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem;">
                    <h3 style="font-size: 1.125rem; font-weight: 600; color: #202124; margin-bottom: 0.75rem;">
                        💬 Need Help?
                    </h3>
                    <p style="font-size: 0.875rem; color: #3c4043; margin-bottom: 1rem;">
                        Have questions about {{ $product['name'] }}? Our support team is here to help.
                    </p>
                    <a href="{{ route('support.contact') }}" class="btn" style="display: block; text-align: center; text-decoration: none;">
                        Contact Support
                    </a>
                </div>

                <!-- Quick Actions -->
                <div style="background: white; border: 1px solid #e8eaed; border-radius: 12px; padding: 1.5rem;">
                    <h3 style="font-size: 1rem; font-weight: 600; color: #202124; margin-bottom: 1rem;">
                        Quick Actions
                    </h3>
                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        <a href="{{ route('support.search') }}?q={{ urlencode($product['name']) }}" 
                           style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem; border: 1px solid #e8eaed; border-radius: 6px; text-decoration: none; color: #3c4043; transition: all 0.2s;"
                           onmouseover="this.style.borderColor=' #07515bff;'; this.style.background='#f0fdfa'"
                           onmouseout="this.style.borderColor='#e8eaed'; this.style.background='white'">
                            <span style="font-size: 1.25rem;">🔍</span>
                            <span style="font-size: 0.875rem;">Search Articles</span>
                        </a>
                        
                        <button onclick="document.getElementById('openChat').click()"
                           style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem; border: 1px solid #e8eaed; border-radius: 6px; background: white; color: #3c4043; cursor: pointer; transition: all 0.2s; width: 100%;"
                           onmouseover="this.style.borderColor=' #07515bff;'; this.style.background='#f0fdfa'"
                           onmouseout="this.style.borderColor='#e8eaed'; this.style.background='white'">
                            <span style="font-size: 1.25rem;">💬</span>
                            <span style="font-size: 0.875rem;">Start Live Chat</span>
                        </button>

                        <a href="{{ route('products.index') }}" 
                           style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem; border: 1px solid #e8eaed; border-radius: 6px; text-decoration: none; color: #3c4043; transition: all 0.2s;"
                           onmouseover="this.style.borderColor=' #07515bff;'; this.style.background='#f0fdfa'"
                           onmouseout="this.style.borderColor='#e8eaed'; this.style.background='white'">
                            <span style="font-size: 1.25rem;">📦</span>
                            <span style="font-size: 0.875rem;">View All Products</span>
                        </a>
                    </div>
                </div>

                <!-- Product Info -->
                <div style="background: white; border: 1px solid #e8eaed; border-radius: 12px; padding: 1.5rem; margin-top: 1.5rem;">
                    <h3 style="font-size: 1rem; font-weight: 600; color: #202124; margin-bottom: 1rem;">
                        Product Information
                    </h3>
                    <div style="display: flex; flex-direction: column; gap: 0.75rem; font-size: 0.875rem;">
                        @if(!empty($product['product_code']))
                        <div>
                            <div style="color: #9aa0a6; margin-bottom: 0.25rem;">Product Code</div>
                            <div style="color: #3c4043; font-weight: 500;">{{ $product['product_code'] }}</div>
                        </div>
                        @endif
                        
                        <div>
                            <div style="color: #9aa0a6; margin-bottom: 0.25rem;">Status</div>
                            <div>
                                <span style="display: inline-flex; align-items: center; padding: 0.25rem 0.75rem; background: {{ $product['is_active'] ? '#d1fae5' : '#fee2e2' }}; color: {{ $product['is_active'] ? '#065f46' : '#991b1b' }}; border-radius: 12px; font-size: 0.75rem; font-weight: 500;">
                                    {{ $product['is_active'] ? '✓ Active' : '✗ Inactive' }}
                                </span>
                            </div>
                        </div>

                        @if(!empty($product['unit_price']) && $product['unit_price'] !== '0.0')
                        <div>
                            <div style="color: #9aa0a6; margin-bottom: 0.25rem;">Base Price</div>
                            <div style="color:  #07515bff;; font-weight: 600; font-size: 1rem;">
                                ${{ number_format($product['unit_price'], 2) }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection