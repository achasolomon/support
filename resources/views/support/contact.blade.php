@extends('layouts.article')

@section('title', 'Contact Support')

@section('hero-title', 'Contact Support')
@section('hero-subtitle', 'We\'re here to help! Choose how you\'d like to reach us')

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb">
    <div class="container">
        <ul class="breadcrumb-list">
            <li><a href="{{ route('support.index') }}">Home</a></li>
            <li><span class="breadcrumb-separator">/</span></li>
            <li>Contact</li>
        </ul>
    </div>
</div>

<div class="container" style="padding: 3rem 1.5rem;">
    <div style="max-width: 1000px; margin: 0 auto;">
        <!-- Contact Options Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 3rem;">

            <!-- Live Chat -->
            <div class="card" style="text-align: center; cursor: pointer;" onclick="document.getElementById('openChat').click()">
                <div style="width: 80px; height: 80px; background: #ecfdf5; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 3rem;">
                    👥
                </div>
                <h3 style="font-size: 1.25rem; margin-bottom: 0.75rem; color: #202124;">Live Chat</h3>
                <p style="color: #5f6368; margin-bottom: 1.5rem;">Connect with a support agent in real-time</p>
                <button onclick="event.stopPropagation(); document.getElementById('openChat').click()" 
                        style="width: 100%; padding: 0.75rem; background:  #07515bff;; color: white; border: none; border-radius: 6px; font-weight: 500; cursor: pointer; font-size: 1rem;">
                    Start Live Chat
                </button>
            </div>

            <!-- Email Support -->
            <div class="card" style="text-align: center;">
                <div style="width: 80px; height: 80px; background: #ecfdf5; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 3rem;">
                    📧
                </div>
                <h3 style="font-size: 1.25rem; margin-bottom: 0.75rem; color: #202124;">Email Support</h3>
                <p style="color: #5f6368; margin-bottom: 1.5rem;">Send us an email and we'll respond within 24 hours</p>
                <a href="mailto:support@example.com" 
                   style="display: block; width: 100%; padding: 0.75rem; background:  #07515bff;; color: white; text-decoration: none; border-radius: 6px; font-weight: 500; text-align: center;">
                    Email Us
                </a>
            </div>

            <!-- Phone Support -->
            <div class="card" style="text-align: center;">
                <div style="width: 80px; height: 80px; background: #ecfdf5; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 3rem;">
                    📞
                </div>
                <h3 style="font-size: 1.25rem; margin-bottom: 0.75rem; color: #202124;">Phone Support</h3>
                <p style="color: #5f6368; margin-bottom: 1.5rem;">Call us for urgent matters</p>
                <a href="tel:+1234567890" 
                   style="display: block; width: 100%; padding: 0.75rem; background:  #07515bff;; color: white; text-decoration: none; border-radius: 6px; font-weight: 500; text-align: center;">
                    +1 (234) 567-890
                </a>
            </div>
        </div>

        <!-- Divider -->
        <hr style="border: none; border-top: 1px solid #e8eaed; margin: 3rem 0;">

        <!-- Before You Contact -->
        <div style="text-align: center; padding: 2rem 0;">
            <h2 style="font-size: 1.75rem; margin-bottom: 1rem; color: #202124;">Before you contact us...</h2>
            <p style="color: #5f6368; margin-bottom: 2rem;">Check out our knowledge base for quick answers</p>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; max-width: 800px; margin: 0 auto;">
                <a href="{{ route('support.index') }}" class="card" style="text-decoration: none; color: inherit; padding: 1.5rem; display: flex; align-items: center; gap: 1rem;">
                    <span style="font-size: 2rem;">📚</span>
                    <div style="text-align: left;">
                        <div style="font-weight: 600; color: #202124; margin-bottom: 0.25rem;">Knowledge Base</div>
                        <div style="font-size: 0.875rem; color: #5f6368;">Browse all articles</div>
                    </div>
                </a>

                <a href="{{ route('products.index') }}" class="card" style="text-decoration: none; color: inherit; padding: 1.5rem; display: flex; align-items: center; gap: 1rem;">
                    <span style="font-size: 2rem;">📦</span>
                    <div style="text-align: left;">
                        <div style="font-weight: 600; color: #202124; margin-bottom: 0.25rem;">Products</div>
                        <div style="font-size: 0.875rem; color: #5f6368;">Browse by product</div>
                    </div>
                </a>

                <a href="{{ route('support.search') }}" class="card" style="text-decoration: none; color: inherit; padding: 1.5rem; display: flex; align-items: center; gap: 1rem;">
                    <span style="font-size: 2rem;">🔍</span>
                    <div style="text-align: left;">
                        <div style="font-weight: 600; color: #202124; margin-bottom: 0.25rem;">Search</div>
                        <div style="font-size: 0.875rem; color: #5f6368;">Find answers</div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Support Hours -->
        <div class="card" style="text-align: center; margin-top: 3rem; background: #f8f9fa;">
            <h3 style="font-size: 1.125rem; margin-bottom: 1.5rem; color: #202124;">⏰ Support Hours</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1.5rem;">
                <div>
                    <div style="font-size: 0.875rem; color: #9aa0a6; margin-bottom: 0.5rem;">Email & Chat</div>
                    <div style="font-weight: 600; color: #202124;">24/7 Available</div>
                </div>
                <div>
                    <div style="font-size: 0.875rem; color: #9aa0a6; margin-bottom: 0.5rem;">Phone Support</div>
                    <div style="font-weight: 600; color: #202124;">Mon-Fri 9AM-5PM</div>
                </div>
                <div>
                    <div style="font-size: 0.875rem; color: #9aa0a6; margin-bottom: 0.5rem;">Response Time</div>
                    <div style="font-weight: 600; color: #202124;">Within 24 hours</div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.card {
    background: white;
    border: 1px solid #e8eaed;
    border-radius: 12px;
    padding: 2rem;
    transition: all 0.2s;
}

.card:hover {
    border-color:  #07515bff;;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

button:hover,
a[href^="mailto"]:hover,
a[href^="tel"]:hover {
    background: #0f766e !important;
}
</style>
@endpush
@endsection