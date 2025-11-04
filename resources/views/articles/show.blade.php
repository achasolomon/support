@extends('layouts.article')

@section('title', $article['title'])

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="{{ route('support.index') }}">Home</a></li>
            <li><span class="breadcrumb-separator">/</span></li>
            <li><a href="{{ route('support.index') }}">Knowledge Base</a></li>
            <li><span class="breadcrumb-separator">/</span></li>
            @if(isset($article['category']))
            <li>{{ $article['category'] }}</li>
            @endif
        </ul>
    </div>
</div>

<!-- Article Layout -->
<div class="container">
    <div class="article-layout">
        <!-- Left Sidebar - Table of Contents -->
        <aside class="left-sidebar">
            <div class="sidebar-section">
                <h3 class="sidebar-title">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                    </svg>
                    On this page
                </h3>
                <nav id="table-of-contents">
                    <p style="color: #9aa0a6; font-size: 0.813rem;">No sections available</p>
                </nav>
            </div>

            <div class="sidebar-section">
                <h3 class="sidebar-title">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Support
                </h3>
                <a href="{{ route('support.contact') }}" class="toc-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14" style="display: inline-block; margin-right: 0.25rem;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    {{ $article['title'] }}
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <article class="article-container">
                <!-- Article Header -->
                <div class="article-header-section">
                    <div class="article-meta">
                        @if(isset($article['category']))
                        <span class="category-badge">{{ $article['category'] }}</span>
                        @endif
                        
                        @if(isset($article['views']))
                        <span class="meta-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            {{ number_format($article['views']) }} views
                        </span>
                        @endif

                        @if(isset($article['modified_time']))
                        <span class="meta-item">
                            Updated {{ \Carbon\Carbon::parse($article['modified_time'])->diffForHumans() }}
                        </span>
                        @endif
                    </div>

                    <!-- <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <h1 class="article-title">{{ $article['title'] }}</h1>
                        <button class="follow-btn">Follow</button>
                    </div> -->

                    <div class="article-actions">
                        <button class="action-btn" title="Download PDF">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </button>
                        <button class="action-btn" title="Print">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                        </button>
                        <button class="action-btn" title="Reader Mode">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                            </svg>
                        </button>
                    </div>
                </div>

           <!-- Article Body -->
            <div class="article-body" id="article-content">
                @if(!empty($article['content']))
                    {!! $article['content'] !!}
                @else
                    <div style="text-align: center; padding: 3rem; color: #9aa0a6;">
                        <p>📄 No content available for this article.</p>
                        @if(!empty($article['summary']))
                            <div style="margin-top: 1rem; text-align: left; padding: 1.5rem; background: #f8f9fa; border-radius: 8px;">
                                <p style="color: #3c4043;">{{ $article['summary'] }}</p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

                <!-- Article Footer -->
                <div class="article-footer">
                    <div class="helpful-section">
                        <p class="helpful-title">Was this article helpful?</p>
                        <div class="helpful-buttons">
                            <button class="helpful-btn yes" onclick="markHelpful({{ $article['id'] }}, true)">
                                <svg fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z"/>
                                </svg>
                                Yes
                            </button>
                            <button class="helpful-btn no" onclick="markHelpful({{ $article['id'] }}, false)">
                                <svg fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M18 9.5a1.5 1.5 0 11-3 0v-6a1.5 1.5 0 013 0v6zM14 9.667v-5.43a2 2 0 00-1.105-1.79l-.05-.025A4 4 0 0011.055 2H5.64a2 2 0 00-1.962 1.608l-1.2 6A2 2 0 004.44 12H8v4a2 2 0 002 2 1 1 0 001-1v-.667a4 4 0 01.8-2.4l1.4-1.866a4 4 0 00.8-2.4z"/>
                                </svg>
                                No
                            </button>
                        </div>
                    </div>

                     <!-- @if(isset($article['portal_url']))
                    <a href="{{ $article['portal_url'] }}" target="_blank" class="portal-link">
                        View in Portal
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                    @endif  -->
                </div>
            </article>

            <!-- Related Articles -->
            @if(!empty($relatedArticles))
            <div class="related-articles">
                <h3 class="related-title">Related Articles</h3>
                @foreach($relatedArticles as $related)
                <a href="{{ route('articles.show', $related['id']) }}" class="related-article">
                    <div class="related-article-title">{{ $related['title'] }}</div>
                    <div class="related-article-excerpt">{{ $related['excerpt'] }}</div>
                    <div class="related-article-meta">
                        @if(isset($related['category']))
                        <span>{{ $related['category'] }}</span>
                        @endif
                        @if(isset($related['views']))
                        <span>{{ number_format($related['views']) }} views</span>
                        @endif
                    </div>
                </a>
                @endforeach
            </div>
            @endif
        </main>

        <!-- Right Sidebar -->
        <aside class="right-sidebar">
            <div class="support-card">
                <h3>Still need help?</h3>
                <p>Can't find what you're looking for? Our support team is here to help.</p>
                <a href="{{ route('support.contact') }}" class="contact-btn">Contact Support</a>
            </div>
        </aside>
    </div>
</div>

<script>
// Generate Table of Contents
document.addEventListener('DOMContentLoaded', function() {
    const content = document.getElementById('article-content');
    const toc = document.getElementById('table-of-contents');
    
    if (content && toc) {
        const headings = content.querySelectorAll('h2, h3');
        
        if (headings.length > 0) {
            toc.innerHTML = '';
            headings.forEach((heading, index) => {
                const id = `section-${index}`;
                heading.id = id;
                
                const link = document.createElement('a');
                link.href = `#${id}`;
                link.className = heading.tagName === 'H2' ? 'toc-link' : 'toc-link nested';
                link.textContent = heading.textContent;
                
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    heading.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
                
                toc.appendChild(link);
            });
        }
    }
});

// Mark article as helpful
function markHelpful(articleId, isHelpful) {
    fetch(`/articles/${articleId}/helpful`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ helpful: isHelpful })
    })
    .then(response => response.json())
    .then(data => {
        const message = document.createElement('div');
        message.style.cssText = 'position: fixed; bottom: 20px; right: 20px; background:  #07515bff;; color: white; padding: 1rem 1.5rem; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); z-index: 1000;';
        message.textContent = data.message || 'Thank you for your feedback!';
        document.body.appendChild(message);
        
        setTimeout(() => message.remove(), 3000);
    })
    .catch(error => console.error('Error:', error));
}
</script>
@endsection