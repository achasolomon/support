<?php

namespace App\Services;

use App\Models\KnowledgeBase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class KnowledgeBaseService
{
    protected ZohoDeskService $zohoDeskService;

    public function __construct(ZohoDeskService $zohoDeskService)
    {
        $this->zohoDeskService = $zohoDeskService;
    }

    /**
     * Search for knowledge base articles locally, and fall back to Zoho Desk if empty.
     */
    public function search(string $query, ?int $productId = null, int $limit = 10)
    {
        $articles = KnowledgeBase::published()
            ->search($query)
            ->when($productId, function ($q) use ($productId) {
                return $q->where('product_id', $productId);
            })
            ->limit($limit)
            ->get();

        // If no local results, search in Zoho Desk
        if ($articles->isEmpty()) {
            try {
                $zohoResults = $this->zohoDeskService->searchKnowledgeBase($query, $limit);

                // Optional: Cache Zoho results or convert to local structure
                if (!empty($zohoResults['data'])) {
                    Cache::put("kb_search_{$query}", $zohoResults['data'], 3600);
                    return collect($zohoResults['data']);
                }

                return collect();
            } catch (\Exception $e) {
                Log::error('Zoho KB Search Error: ' . $e->getMessage());
                return collect();
            }
        }

        return $articles;
    }

    /**
     * Get most popular local articles based on views.
     */
    public function getPopularArticles(int $limit = 5)
    {
        return Cache::remember('popular_articles', 3600, function () use ($limit) {
            return KnowledgeBase::published()
                ->orderBy('views', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Retrieve knowledge base articles by category (optionally filtered by product).
     */
    public function getArticlesByCategory(string $category, ?int $productId = null)
    {
        return KnowledgeBase::published()
            ->where('category', $category)
            ->when($productId, function ($q) use ($productId) {
                return $q->where('product_id', $productId);
            })
            ->orderBy('helpful_count', 'desc')
            ->get();
    }

    /**
     * Sync Knowledge Base articles from Zoho Desk into the local database.
     */
    public function syncFromZoho(): void
    {
        try {
            $zohoArticles = $this->zohoDeskService->searchKnowledgeBase('');

            if (empty($zohoArticles['data'])) {
                Log::info('No articles found in Zoho Desk to sync.');
                return;
            }

            foreach ($zohoArticles['data'] as $article) {
                KnowledgeBase::updateOrCreate(
                    ['zoho_article_id' => $article['id']],
                    [
                        'title' => $article['title'],
                        'slug' => \Str::slug($article['title']),
                        'content' => $article['content'] ?? '',
                        'excerpt' => substr(strip_tags($article['content'] ?? ''), 0, 200),
                        'category' => $article['category'] ?? 'General',
                        'is_published' => $article['isPublished'] ?? true,
                        'views' => $article['viewCount'] ?? 0,
                        'helpful_count' => $article['helpfulCount'] ?? 0,
                    ]
                );
            }

            Log::info('Knowledge base sync from Zoho completed successfully.');
        } catch (\Exception $e) {
            Log::error('Knowledge Base Sync Error: ' . $e->getMessage());
        }
    }
}
