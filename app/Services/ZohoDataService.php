<?php
// app/Services/ZohoDataService.php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ZohoDataService
{
    protected ZohoDeskService $zohoDeskService;

    public function __construct(ZohoDeskService $zohoDeskService)
    {
        $this->zohoDeskService = $zohoDeskService;
    }

    /**
     * Get products from Zoho Desk with caching
     */
   public function getProducts($limit = 50)
{
    return Cache::remember('zoho_portal_products', 3600, function () use ($limit) {
        try {
            $products = $this->zohoDeskService->getProducts($limit);
            
            Log::info('ZohoDataService: Raw portal products', ['count' => count($products)]);
            
            if (empty($products)) {
                Log::warning('ZohoDataService: No products returned from Zoho Desk Portal');
                return [];
            }

            // Transform portal product data
            $transformedProducts = collect($products)->map(function ($product) {
                return [
                    'id' => $product['id'] ?? null,
                    'name' => $product['name'] ?? $product['productName'] ?? 'Unknown Product',
                    'description' => $product['description'] ?? '',
                    'category' => $product['category'] ?? null,
                    'is_active' => true, // Portal only returns active products
                    'image' => $product['image'] ?? null,
                    'slug' => \Str::slug($product['name'] ?? 'product'),
                ];
            })->filter(function ($product) {
                return !empty($product['id']) && !empty($product['name']);
            })->toArray();

            Log::info('ZohoDataService: Transformed portal products', ['count' => count($transformedProducts)]);
            
            return $transformedProducts;
            
        } catch (\Exception $e) {
            Log::error('ZohoDataService getProducts error: ' . $e->getMessage());
            return [];
        }
    });
}

    /**
         * Get popular articles from Zoho Desk with caching
         */
    public function getPopularArticles($limit = 5)
    {
        return Cache::remember('zoho_portal_popular_articles', 1800, function () use ($limit) {
            try {
                $articles = $this->zohoDeskService->getPopularArticles($limit);
                
                return collect($articles)->map(function ($article) {
                    return [
                        'id' => $article['id'],
                        'title' => $article['title'] ?? 'Untitled Article',
                        'content' => $article['answer'] ?? $article['content'] ?? '',
                        'excerpt' => $this->generateExcerpt($article['answer'] ?? $article['content'] ?? ''),
                        'views' => $article['viewCount'] ?? $article['views'] ?? 0,
                        'category' => $article['category'] ?? 'General',
                        'created_time' => $article['createdTime'] ?? now()->toISOString(),
                        'slug' => \Str::slug($article['title'] ?? 'article'),
                    ];
                })->toArray();
            } catch (\Exception $e) {
                Log::error('ZohoDataService getPopularArticles error: ' . $e->getMessage());
                return [];
            }
        });
    }
   

    /**
     * Search knowledge base in Zoho Desk
     */
    public function searchKnowledgeBase($query, $limit = 10)
    {
        $cacheKey = 'zoho_kb_search_' . md5($query . '_' . $limit);
        
        return Cache::remember($cacheKey, 1800, function () use ($query, $limit) {
            $articles = $this->zohoDeskService->searchKnowledgeBase($query, $limit);
            
            return collect($articles)->map(function ($article) {
                return [
                    'id' => $article['id'],
                    'title' => $article['title'] ?? 'Untitled Article',
                    'slug' => \Str::slug($article['title'] ?? 'untitled'),
                    'content' => $article['answer'] ?? $article['content'] ?? '',
                    'excerpt' => $this->generateExcerpt($article['answer'] ?? $article['content'] ?? ''),
                    'category' => $article['category'] ?? 'General',
                    'views' => $article['viewCount'] ?? 0,
                    'helpful_count' => $article['helpfulCount'] ?? 0,
                    'created_time' => $article['createdTime'] ?? now()->toISOString(),
                ];
            })->toArray();
        });
    }

    /**
     * Get all knowledge base categories from Zoho
     */
    public function getCategories()
    {
        return Cache::remember('zoho_kb_categories', 3600, function () {
            $articles = $this->zohoDeskService->getKnowledgeBaseArticles(100);
            
            $categories = collect($articles)
                ->pluck('category')
                ->filter()
                ->unique()
                ->values()
                ->toArray();
            
            return array_merge(['All'], $categories);
        });
    }

    /**
     * Helper method to generate excerpt from content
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
 * Get a single article by ID with full content
 */

    
}