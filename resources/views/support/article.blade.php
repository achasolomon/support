@extends('layouts.app')

@section('title', $article->title)

@section('content')
<div style="background: white; padding: 3rem 0;">
    <div class="container" style="max-width: 800px;">
        @if($article->product)
            <a href="{{ route('products.show', $article->product->slug) }}" 
               style="color: #05616dff; text-decoration: none; display: inline-block; margin-bottom: 1rem;">
                ← Back to {{ $article->product->name }}
            </a>
        @endif
        
        <h1 style="margin: 1rem 0 2rem; font-size: 2.5rem;">{{ $article->title }}</h1>
        
        <div style="color: #666; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid #e1e8ed;">
            <span>{{ $article->views }} views</span>
            <span style="margin: 0 1rem;">•</span>
            <span>{{ $article->updated_at->format('M d, Y') }}</span>
            @if($article->category)
                <span style="margin: 0 1rem;">•</span>
                <span>{{ $article->category }}</span>
            @endif
        </div>

        <div style="line-height: 1.8; font-size: 1.1rem;">
            {!! nl2br(e($article->content)) !!}
        </div>

        <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid #e1e8ed;">
            <p style="font-weight: 600; margin-bottom: 1rem;">Was this article helpful?</p>
            <button 
                onclick="markHelpful({{ $article->id }})" 
                style="display: inline-block; padding: 0.75rem 2rem; background: #05616dff; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; margin-right: 1rem;"
                id="helpfulBtn"
            >
                👍 Yes ({{ $article->helpful_count }})
            </button>
            <a href="{{ route('support.contact') }}" style="display: inline-block; padding: 0.75rem 2rem; background: #5f6368; color: white; text-decoration: none; border-radius: 6px; font-weight: 600;">
                Contact Support
            </a>
        </div>

        @if($relatedArticles->count() > 0)
            <div style="margin-top: 3rem;">
                <h3 style="margin-bottom: 1rem;">Related Articles</h3>
                <div style="display: grid; gap: 1rem;">
                    @foreach($relatedArticles as $related)
                        <a href="{{ route('articles.show', $related->slug) }}" 
                           style="display: block; padding: 1rem; background: #f8f9fa; border-radius: 8px; text-decoration: none; color: inherit;">
                            <h4 style="color: #05616dff; margin-bottom: 0.5rem;">{{ $related->title }}</h4>
                            <p style="color: #666; font-size: 0.9rem;">
                                {{ Str::limit($related->excerpt ?? $related->content, 100) }}
                            </p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    function markHelpful(articleId) {
        fetch(`/articles/${articleId}/helpful`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const btn = document.getElementById('helpfulBtn');
                btn.innerHTML = `👍 Yes (${data.helpful_count})`;
                btn.disabled = true;
                btn.style.opacity = '0.6';
                btn.style.cursor = 'not-allowed';
            }
        })
        .catch(error => console.error('Error:', error));
    }
</script>
@endpush
@endsection