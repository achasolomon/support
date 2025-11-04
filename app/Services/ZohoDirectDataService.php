<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ZohoDirectDataService
{
    protected ZohoDeskService $zohoDeskService;

    public function __construct(ZohoDeskService $zohoDeskService)
    {
        $this->zohoDeskService = $zohoDeskService;
    }

    /**
     * Get products directly from Zoho Desk (with caching)
     */
    public function getProducts($limit = 50)
    {
        return Cache::remember('zoho_direct_products', 3600, function () use ($limit) {
            try {
                $products = $this->zohoDeskService->getProductsDirect($limit);
                
                Log::info('ZohoDirectDataService: Raw products', ['count' => count($products)]);
                
                if (empty($products)) {
                    Log::warning('ZohoDirectDataService: No products returned from Zoho Desk');
                    return [];
                }

                // Transform to match your expected format
                return collect($products)->map(function ($product) {
                    return [
                        'id' => $product['id'] ?? null,
                        'name' => $product['productName'] ?? $product['name'] ?? 'Unknown Product',
                        'description' => $product['description'] ?? '',
                        'product_code' => $product['productCode'] ?? null,
                        'unit_price' => $product['unitPrice'] ?? '0.0',
                        'is_active' => isset($product['status']) ? ($product['status'] === 'active') : true,
                        'image' => $product['image'] ?? null,
                        'slug' => \Str::slug($product['productName'] ?? $product['name'] ?? 'product'),
                    ];
                })->filter(function ($product) {
                    return !empty($product['id']) && !empty($product['name']);
                })->values()->toArray();
                
            } catch (\Exception $e) {
                Log::error('ZohoDirectDataService getProducts error: ' . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * Get a single product by ID
     */
    public function getProduct($productId)
    {
        $cacheKey = 'zoho_direct_product_' . $productId;
        
        return Cache::remember($cacheKey, 3600, function () use ($productId) {
            try {
                $product = $this->zohoDeskService->getProduct($productId);
                
                if (empty($product)) {
                    return null;
                }

                return [
                    'id' => $product['id'] ?? null,
                    'name' => $product['productName'] ?? $product['name'] ?? 'Unknown Product',
                    'description' => $product['description'] ?? '',
                    'product_code' => $product['productCode'] ?? null,
                    'unit_price' => $product['unitPrice'] ?? '0.0',
                    'is_active' => isset($product['status']) ? ($product['status'] === 'active') : true,
                    'image' => $product['image'] ?? null,
                    'slug' => \Str::slug($product['productName'] ?? $product['name'] ?? 'product'),
                ];
                
            } catch (\Exception $e) {
                Log::error('ZohoDirectDataService getProduct error: ' . $e->getMessage());
                return null;
            }
        });
    }

    /**
     * Get popular articles directly from Zoho Desk (with caching)
     */
    public function getPopularArticles($limit = 5)
    {
        return Cache::remember('zoho_direct_popular_articles', 1800, function () use ($limit) {
            try {
                $articles = $this->zohoDeskService->getKnowledgeBaseArticlesDirect($limit);
                
                Log::info('ZohoDirectDataService: Raw articles', ['count' => count($articles)]);
                
                if (empty($articles)) {
                    Log::warning('ZohoDirectDataService: No articles returned from Zoho Desk');
                    return [];
                }
                
                return collect($articles)->map(function ($article) {
                    return [
                        'id' => $article['id'],
                        'title' => $article['title'] ?? 'Untitled Article',
                        'content' => $article['answer'] ?? $article['summary'] ?? '',
                        'excerpt' => $this->generateExcerpt($article['summary'] ?? $article['answer'] ?? ''),
                        'views' => intval($article['viewCount'] ?? 0),
                        'category' => $article['category']['name'] ?? 'General',
                        'category_id' => $article['categoryId'] ?? null,
                        'created_time' => $article['createdTime'] ?? now()->toISOString(),
                        'modified_time' => $article['modifiedTime'] ?? null,
                        'permalink' => $article['permalink'] ?? \Str::slug($article['title'] ?? 'article'),
                        'portal_url' => $article['portalUrl'] ?? null,
                        'status' => $article['status'] ?? 'Published',
                    ];
                })->values()->toArray();
            } catch (\Exception $e) {
                Log::error('ZohoDirectDataService getPopularArticles error: ' . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * Get a single article by ID with full content
     */
    public function getArticle($articleId)
    {
        $cacheKey = 'zoho_direct_article_' . $articleId;
        
        return Cache::remember($cacheKey, 1800, function () use ($articleId) {
            try {
                Log::info('ZohoDirectDataService: Getting article', ['id' => $articleId]);
                
                // Get full article details with 'answer' field
                $article = $this->zohoDeskService->getArticleDetails($articleId);
                
                if (empty($article)) {
                    Log::warning('ZohoDirectDataService: Article not found', ['id' => $articleId]);
                    return null;
                }

                Log::info('ZohoDirectDataService: Article retrieved', [
                    'id' => $articleId,
                    'title' => $article['title'] ?? 'Unknown',
                    'has_answer' => !empty($article['answer']),
                    'answer_length' => strlen($article['answer'] ?? ''),
                    'has_summary' => !empty($article['summary'])
                ]);

                // The 'answer' field contains the full HTML content
                $fullContent = $article['answer'] ?? '';
                $summary = $article['summary'] ?? '';

                return [
                    'id' => $article['id'],
                    'title' => $article['title'] ?? 'Untitled Article',
                    'content' => $fullContent, // Full HTML content from 'answer'
                    'summary' => $summary,
                    'excerpt' => $this->generateExcerpt($summary),
                    'views' => intval($article['viewCount'] ?? 0),
                    'category' => $article['category']['name'] ?? 'General',
                    'category_id' => $article['categoryId'] ?? null,
                    'created_time' => $article['createdTime'] ?? now()->toISOString(),
                    'modified_time' => $article['modifiedTime'] ?? null,
                    'permalink' => $article['permalink'] ?? \Str::slug($article['title'] ?? 'article'),
                    'portal_url' => $article['portalUrl'] ?? null,
                    'status' => $article['status'] ?? 'Published',
                    'author' => $article['author']['name'] ?? null,
                    'like_count' => intval($article['likeCount'] ?? 0),
                    'dislike_count' => intval($article['dislikeCount'] ?? 0),
                ];
            } catch (\Exception $e) {
                Log::error('ZohoDirectDataService getArticle error: ' . $e->getMessage(), [
                    'article_id' => $articleId,
                ]);
                return null;
            }
        });
    }
   

    /**
     * Search knowledge base directly
     */
    public function searchKnowledgeBase($query, $limit = 10)
    {
        $cacheKey = 'zoho_direct_kb_search_' . md5($query . '_' . $limit);
        
        return Cache::remember($cacheKey, 1800, function () use ($query, $limit) {
            try {
                $articles = $this->zohoDeskService->searchKnowledgeBaseDirect($query, $limit);
                
                return collect($articles)->map(function ($article) {
                    return [
                        'id' => $article['id'],
                        'title' => $article['title'] ?? 'Untitled Article',
                        'content' => $article['answer'] ?? $article['summary'] ?? '',
                        'excerpt' => $this->generateExcerpt($article['summary'] ?? $article['answer'] ?? ''),
                        'category' => $article['category']['name'] ?? 'General',
                        'category_id' => $article['categoryId'] ?? null,
                        'views' => intval($article['viewCount'] ?? 0),
                        'created_time' => $article['createdTime'] ?? now()->toISOString(),
                        'modified_time' => $article['modifiedTime'] ?? null,
                        'permalink' => $article['permalink'] ?? \Str::slug($article['title'] ?? 'article'),
                        'portal_url' => $article['portalUrl'] ?? null,
                        'status' => $article['status'] ?? 'Published',
                    ];
                })->values()->toArray();
            } catch (\Exception $e) {
                Log::error('ZohoDirectDataService searchKnowledgeBase error: ' . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * Helper method to generate excerpt
     */
    private function generateExcerpt($content, $length = 150)
    {
        $text = strip_tags($content);
        if (strlen($text) <= $length) {
            return $text;
        }
        return substr($text, 0, $length) . '...';
    }

    /**
     * Clear product cache
     */
    public function clearProductsCache()
    {
        Cache::forget('zoho_direct_products');
        Log::info('ZohoDirectDataService: Products cache cleared');
    }

    /**
     * Clear articles cache
     */
    public function clearArticlesCache()
    {
        Cache::forget('zoho_direct_popular_articles');
        Log::info('ZohoDirectDataService: Articles cache cleared');
    }

    /**
     * Clear all Zoho caches
     */
    public function clearAllCache()
    {
        $this->clearProductsCache();
        $this->clearArticlesCache();
        
        // Clear individual product and article caches
        // Note: This is a simplified version. In production, you might want to track cache keys
        Log::info('ZohoDirectDataService: All caches cleared');
    }

}