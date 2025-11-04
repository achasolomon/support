@extends('layouts.article')

@section('title', 'Search Results')

@section('hero-title', 'Search Knowledge Base')
@section('hero-subtitle')
    @if(!empty($query))
        Showing results for: "{{ $query }}"
    @else
        Find answers to your questions
    @endif
@endsection

@section('content')
<div class="container" style="padding: 3rem 1.5rem;">
    <div style="max-width: 900px; margin: 0 auto;">
        <!-- Search Form -->
        <div style="background: white; border: 1px solid #e8eaed; border-radius: 12px; padding: 2rem; margin-bottom: 2rem;">
            <form action="{{ route('support.search') }}" method="GET">
                <div style="display: flex; gap: 0.75rem;">
                    <input 
                        type="text" 
                        name="q" 
                        placeholder="Search for articles, guides, and more..." 
                        value="{{ $query ?? '' }}"
                        required
                        style="flex: 1; padding: 0.875rem 1.25rem; border: 1px solid #e8eaed; border-radius: 8px; font-size: 1rem; outline: none; transition: border 0.2s;"
                        onfocus="this.style.borderColor=' #07515bff;'"
                        onblur="this.style.borderColor='#e8eaed'"
                    >
                    <button type="submit" 
                            style="padding: 0.875rem 2rem; background:  #07515bff;; color: white; border: none; border-radius: 8px; font-weight: 500; cursor: pointer; white-space: nowrap; transition: background 0.2s;"
                            onmouseover="this.style.background='#0f766e'"
                            onmouseout="this.style.background=' #07515bff;'">
                        🔍 Search
                    </button>
                </div>
            </form>
        </div>

        <!-- Results Section -->
        @if(!empty($query))
            @if(empty($results))
                <!-- No Results -->
                <div style="background: white; border: 1px solid #e8eaed; border-radius: 12px; padding: 3rem 2rem; text-align: center;">
                    <div style="font-size: 4rem; margin-bottom: 1rem;">🔍</div>
                    <h2 style="color: #202124; margin-bottom: 0.75rem; font-size: 1.5rem; font-weight: 600;">No results found</h2>
                    <p style="color: #5f6368; margin-bottom: 2rem; font-size: 1rem;">
                        We couldn't find any articles matching "<strong>{{ $query }}</strong>"
                    </p>
                    
                    <!-- Search Tips -->
                    <div style="background: #f8f9fa; border-radius: 8px; padding: 1.5rem; margin: 2rem auto; max-width: 500px; text-align: left;">
                        <h3 style="color: #202124; margin-bottom: 1rem; font-size: 1rem; font-weight: 600;">💡 Search Tips:</h3>
                        <ul style="color: #5f6368; font-size: 0.875rem; line-height: 1.6; padding-left: 1.5rem;">
                            <li>Try different keywords or spelling</li>
                            <li>Use more general terms</li>
                            <li>Check the spelling of your keywords</li>
                            <li>Try using fewer keywords</li>
                        </ul>
                    </div>

                    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 2rem;">
                        <a href="{{ route('support.index') }}" 
                           style="padding: 0.75rem 2rem; background:  #07515bff;; color: white; text-decoration: none; border-radius: 6px; font-weight: 500; transition: background 0.2s;"
                           onmouseover="this.style.background='#0f766e'"
                           onmouseout="this.style.background=' #07515bff;'">
                            Back to Home
                        </a>
                        <a href="{{ route('products.index') }}" 
                           style="padding: 0.75rem 2rem; background: #f8f9fa; color: #3c4043; text-decoration: none; border-radius: 6px; font-weight: 500; border: 1px solid #e8eaed; transition: all 0.2s;"
                           onmouseover="this.style.background='#ecfdf5'; this.style.borderColor=' #07515bff;'"
                           onmouseout="this.style.background='#f8f9fa'; this.style.borderColor='#e8eaed'">
                            Browse Products
                        </a>
                    </div>
                </div>
            @else
                <!-- Results Count -->
                <div style="margin-bottom: 1.5rem; padding: 1rem 1.5rem; background: #f8f9fa; border-radius: 8px;">
                    <p style="color: #5f6368; font-size: 0.938rem; margin: 0;">
                        Found <strong style="color: #202124;">{{ count($results) }}</strong> 
                        {{ Str::plural('result', count($results)) }}
                    </p>
                </div>

                <!-- Results List -->
                <div style="display: grid; gap: 1rem;">
                    @foreach($results as $article)
                        <a href="{{ route('articles.show', $article['id']) }}" 
                           style="display: block; background: white; border: 1px solid #e8eaed; border-radius: 12px; padding: 1.5rem; text-decoration: none; transition: all 0.2s;"
                           onmouseover="this.style.borderColor=' #07515bff;'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.12)'"
                           onmouseout="this.style.borderColor='#e8eaed'; this.style.boxShadow='none'">
                            
                            <div style="display: flex; gap: 1rem; align-items: start;">
                                <div style="flex: 1;">
                                    <!-- Title -->
                                    <h3 style="color: #202124; margin-bottom: 0.5rem; font-size: 1.125rem; font-weight: 500; line-height: 1.4;">
                                        {{ $article['title'] }}
                                    </h3>
                                    
                                    <!-- Excerpt -->
                                    <p style="color: #5f6368; margin-bottom: 0.75rem; line-height: 1.6; font-size: 0.938rem;">
                                        {{ $article['excerpt'] }}
                                    </p>
                                    
                                    <!-- Meta Info -->
                                    <div style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
                                        @if(!empty($article['category']))
                                        <span style="display: inline-flex; align-items: center; padding: 0.25rem 0.75rem; background: #d1fae5; color: #065f46; border-radius: 12px; font-size: 0.75rem; font-weight: 500;">
                                            {{ $article['category'] }}
                                        </span>
                                        @endif
                                        
                                        @if(!empty($article['views']))
                                        <span style="color: #9aa0a6; font-size: 0.813rem; display: flex; align-items: center; gap: 0.25rem;">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            {{ number_format($article['views']) }}
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Arrow Icon -->
                                <div style="color:  #07515bff;; font-size: 1.25rem; flex-shrink: 0; margin-top: 0.25rem;">
                                    →
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <!-- End of Results -->
                <div style="text-align: center; margin-top: 2rem; padding: 1.5rem; background: #f8f9fa; border-radius: 8px;">
                    <p style="color: #9aa0a6; font-size: 0.875rem; margin: 0;">
                        ✓ End of results
                    </p>
                </div>
            @endif
        @else
            <!-- No Search Query -->
            <div style="background: white; border: 1px solid #e8eaed; border-radius: 12px; padding: 3rem 2rem; text-align: center;">
                <div style="font-size: 4rem; margin-bottom: 1rem;">🔎</div>
                <h2 style="color: #202124; margin-bottom: 0.75rem; font-size: 1.5rem; font-weight: 600;">Start Your Search</h2>
                <p style="color: #5f6368; margin-bottom: 2rem; font-size: 1rem;">
                    Enter keywords above to search our knowledge base
                </p>
                
                <!-- Quick Links -->
                <div style="display: grid; gap: 1rem; max-width: 450px; margin: 0 auto;">
                    <a href="{{ route('support.index') }}" 
                       style="display: flex; align-items: center; justify-content: space-between; padding: 1.25rem 1.5rem; background: #f8f9fa; border: 1px solid #e8eaed; border-radius: 8px; text-decoration: none; color: #202124; transition: all 0.2s;"
                       onmouseover="this.style.background='#ecfdf5'; this.style.borderColor=' #07515bff;'"
                       onmouseout="this.style.background='#f8f9fa'; this.style.borderColor='#e8eaed'">
                        <span style="display: flex; align-items: center; gap: 1rem;">
                            <span style="font-size: 1.5rem;">🏠</span>
                            <span style="font-weight: 500;">Browse All Articles</span>
                        </span>
                        <span style="color:  #07515bff;; font-size: 1.25rem;">→</span>
                    </a>
                    
                    <a href="{{ route('products.index') }}" 
                       style="display: flex; align-items: center; justify-content: space-between; padding: 1.25rem 1.5rem; background: #f8f9fa; border: 1px solid #e8eaed; border-radius: 8px; text-decoration: none; color: #202124; transition: all 0.2s;"
                       onmouseover="this.style.background='#ecfdf5'; this.style.borderColor=' #07515bff;'"
                       onmouseout="this.style.background='#f8f9fa'; this.style.borderColor='#e8eaed'">
                        <span style="display: flex; align-items: center; gap: 1rem;">
                            <span style="font-size: 1.5rem;">📦</span>
                            <span style="font-weight: 500;">Browse by Product</span>
                        </span>
                        <span style="color:  #07515bff;; font-size: 1.25rem;">→</span>
                    </a>
                    
                    <a href="{{ route('support.contact') }}" 
                       style="display: flex; align-items: center; justify-content: space-between; padding: 1.25rem 1.5rem; background: #f8f9fa; border: 1px solid #e8eaed; border-radius: 8px; text-decoration: none; color: #202124; transition: all 0.2s;"
                       onmouseover="this.style.background='#ecfdf5'; this.style.borderColor=' #07515bff;'"
                       onmouseout="this.style.background='#f8f9fa'; this.style.borderColor='#e8eaed'">
                        <span style="display: flex; align-items: center; gap: 1rem;">
                            <span style="font-size: 1.5rem;">💬</span>
                            <span style="font-weight: 500;">Contact Support</span>
                        </span>
                        <span style="color:  #07515bff;; font-size: 1.25rem;">→</span>
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection