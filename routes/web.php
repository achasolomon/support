<?php

use App\Http\Controllers\{
    SupportController,
    KnowledgeBaseController,
    ProductController,
    TicketController,
    VirtualAssistantController,
    ChatController
};
use Illuminate\Support\Facades\Route;

// Support Portal Routes
Route::get('/', [SupportController::class, 'index'])->name('support.index');
Route::get('/search', [SupportController::class, 'search'])->name('support.search');
Route::get('/contact', [SupportController::class, 'contact'])->name('support.contact');

// Products - Support both Zoho product IDs and legacy slugs
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// Main product route for Zoho product IDs (numeric)
Route::get('/products/{productId}', [ProductController::class, 'show'])
    ->name('products.show')
    ->where('productId', '[0-9]+');

// Legacy product route for slugs (backward compatibility)
Route::get('/products/{slug}', [ProductController::class, 'showBySlug'])
    ->name('products.show.slug')
    ->where('slug', '[a-z0-9-]+');

// Knowledge Base - Handle Zoho article IDs
Route::get('/articles/{articleId}', [KnowledgeBaseController::class, 'show'])
    ->name('articles.show')
    ->where('articleId', '[0-9]+');

Route::post('/articles/{articleId}/helpful', [KnowledgeBaseController::class, 'markHelpful'])
    ->name('articles.helpful')
    ->where('articleId', '[0-9]+');

// Tickets - Using Zoho Desk API
Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
Route::get('/tickets/{ticketNumber}', [TicketController::class, 'show'])->name('tickets.show');

// Virtual Assistant
Route::get('/assistant', [VirtualAssistantController::class, 'index'])->name('assistant.start');
Route::post('/assistant/process', [VirtualAssistantController::class, 'processStep'])
    ->name('assistant.process');

// Live Chat
Route::post('/chat/initiate', [ChatController::class, 'initiate'])->name('chat.initiate');
Route::post('/chat/message', [ChatController::class, 'sendMessage'])->name('chat.message');
Route::post('/chat/end', [ChatController::class, 'endChat'])->name('chat.end');

    // Cache management routes (optional - protect with auth middleware in production)
    Route::prefix('zoho')->name('zoho.')->group(function () {
        Route::get('/sync/products', function () {
            try {
                $service = app(\App\Services\ZohoDirectDataService::class);
                $service->clearProductsCache();
                return response()->json(['message' => 'Products cache cleared successfully']);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        })->name('sync.products');

        Route::get('/sync/articles', function () {
            try {
                $service = app(\App\Services\ZohoDirectDataService::class);
                $service->clearArticlesCache();
                return response()->json(['message' => 'Articles cache cleared successfully']);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
            })->name('sync.articles');
        });

// Debug/Test Routes (remove in production or protect with middleware)
    Route::get('/test-zoho', function () {
        try {
            $zohoService = app(\App\Services\ZohoDeskService::class);
            $zohoDirectDataService = app(\App\Services\ZohoDirectDataService::class);
            
            echo "<h1>Zoho Desk API Debug Test</h1>";
            
            // Test access token
            $token = $zohoService->testConnection();
            echo "<h2>Access Token: " . ($token ? '✅ Valid' : '❌ Invalid') . "</h2>";
            
            // Test configuration
            echo "<h2>Configuration:</h2>";
            echo "<pre>";
            echo "Base URL: " . config('zoho.desk.api_domain') . "\n";
            echo "Org ID: " . config('zoho.desk.org_id') . "\n"; 
            echo "Department ID: " . config('zoho.desk.department_id') . "\n";
            echo "</pre>";
            
            // Test products direct
            echo "<h3>Testing Products Direct:</h3>";
            $products = $zohoService->getProductsDirect(5);
            echo "Products Count: " . count($products) . "<br>";
            echo "Products Data: <pre>" . json_encode($products, JSON_PRETTY_PRINT) . "</pre>";
            
            // Test articles direct
            echo "<h3>Testing Articles Direct:</h3>";
            $articles = $zohoService->getKnowledgeBaseArticlesDirect(5);
            echo "Articles Count: " . count($articles) . "<br>";
            echo "Articles Data: <pre>" . json_encode($articles, JSON_PRETTY_PRINT) . "</pre>";
            
            // Test through data service (with caching)
            echo "<h2>Testing Through Direct Data Service (with caching):</h2>";
            
            $cachedProducts = $zohoDirectDataService->getProducts(5);
            echo "Cached Products Count: " . count($cachedProducts) . "<br>";
            echo "Cached Products: <pre>" . json_encode($cachedProducts, JSON_PRETTY_PRINT) . "</pre>";
            
            $cachedArticles = $zohoDirectDataService->getPopularArticles(3);
            echo "Cached Articles Count: " . count($cachedArticles) . "<br>";
            echo "Cached Articles: <pre>" . json_encode($cachedArticles, JSON_PRETTY_PRINT) . "</pre>";
            
        } catch (\Exception $e) {
            echo "<h2>Error:</h2>";
            echo "<pre>" . $e->getMessage() . "</pre>";
            echo "<h2>Stack Trace:</h2>";
            echo "<pre>" . $e->getTraceAsString() . "</pre>";
        }
    });

    Route::get('/test-endpoints', function() {
        $service = app(\App\Services\ZohoDeskService::class);
        dd($service->testAllEndpoints());
    });

    Route::get('/compare-methods', function () {
        try {
            $zohoService = app(\App\Services\ZohoDeskService::class);
            
            echo "<style>
                body { font-family: monospace; margin: 20px; }
                .success { color: green; }
                .error { color: red; }
                table { border-collapse: collapse; width: 100%; margin: 20px 0; }
                th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
                th { background: #f0f0f0; }
                pre { background: #f5f5f5; padding: 10px; overflow-x: auto; }
            </style>";
            
            echo "<h1>Method Comparison Test</h1>";
            
            $baseUrl = rtrim(config('zoho.desk.api_domain'), '/') . '/api/' . config('zoho.desk.api_version', 'v1');
            $orgId = config('zoho.desk.org_id');
            
            echo "<h2>Configuration</h2>";
            echo "<pre>";
            echo "Base URL: {$baseUrl}\n";
            echo "Org ID: {$orgId}\n";
            echo "</pre>";
            
            echo "<h2>Method 1: testAllEndpoints() style (WORKING)</h2>";
            
            $client = new \GuzzleHttp\Client(['http_errors' => false]);
            $response1 = $client->get($baseUrl . '/articles', [
                'headers' => [
                    'Authorization' => 'Zoho-oauthtoken ',
                    'orgId' => $orgId,
                    'Accept' => 'application/json',
                ],
                'query' => ['limit' => 5]
            ]);
            
            echo "<p>Status: <strong>" . $response1->getStatusCode() . "</strong></p>";
            $body1 = $response1->getBody()->getContents();
            $data1 = json_decode($body1, true);
            echo "<p>Count: <strong>" . count($data1['data'] ?? []) . "</strong></p>";
            if (!empty($data1['data'])) {
                echo "<p class='success'>✅ WORKING</p>";
                echo "<pre>" . json_encode(array_slice($data1['data'], 0, 1), JSON_PRETTY_PRINT) . "</pre>";
            }
            
            echo "<hr>";
            
            echo "<h2>Method 2: getKnowledgeBaseArticlesDirect() (YOUR METHOD)</h2>";
            
            $articles = $zohoService->getKnowledgeBaseArticlesDirect(5);
            echo "<p>Count: <strong>" . count($articles) . "</strong></p>";
            
            if (count($articles) > 0) {
                echo "<p class='success'>✅ WORKING</p>";
                echo "<pre>" . json_encode(array_slice($articles, 0, 1), JSON_PRETTY_PRINT) . "</pre>";
            } else {
                echo "<p class='error'>❌ NOT WORKING - Check logs</p>";
            }
            
            echo "<hr>";
            
            echo "<h2>Raw Comparison</h2>";
            echo "<table>";
            echo "<tr><th>Aspect</th><th>testAllEndpoints</th><th>getKnowledgeBaseArticlesDirect</th></tr>";
            echo "<tr><td>Status</td><td>" . $response1->getStatusCode() . "</td><td>Check logs</td></tr>";
            echo "<tr><td>Data Count</td><td>" . count($data1['data'] ?? []) . "</td><td>" . count($articles) . "</td></tr>";
            echo "<tr><td>Result</td><td class='success'>✅</td><td>" . (count($articles) > 0 ? "<span class='success'>✅</span>" : "<span class='error'>❌</span>") . "</td></tr>";
            echo "</table>";
            
            echo "<h2>Check Laravel Logs</h2>";
            echo "<p>Run: <code>tail -f storage/logs/laravel.log</code></p>";
            
        } catch (\Exception $e) {
            echo "<h2 class='error'>Error</h2>";
            echo "<pre>" . $e->getMessage() . "</pre>";
            echo "<pre>" . $e->getTraceAsString() . "</pre>";
        }
    });

    Route::get('/debug-article/{id}', function($id) {
    $service = app(\App\Services\ZohoDeskService::class);
    $article = $service->getArticleDetails($id);
    dd($article);
});