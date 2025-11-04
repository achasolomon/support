<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ZohoDirectDataService;
use Illuminate\Support\Facades\Log;

class KnowledgeBaseController extends Controller
{
    protected $zohoDirectDataService;

    public function __construct(ZohoDirectDataService $zohoDirectDataService)
    {
        $this->zohoDirectDataService = $zohoDirectDataService;
    }

    /**
     * Show a specific knowledge base article by Zoho article ID
     */
   /**
 * Show a specific knowledge base article by Zoho article ID
 */
public function show($articleId)
{
    try {
        Log::info('KnowledgeBaseController: Fetching article', ['id' => $articleId]);
        
        $article = $this->zohoDirectDataService->getArticle($articleId);
        
        if (!$article) {
            Log::warning('KnowledgeBaseController: Article not found', ['id' => $articleId]);
            abort(404, 'Article not found');
        }

        Log::info('KnowledgeBaseController: Article loaded', [
            'id' => $articleId,
            'title' => $article['title']
        ]);

        // Get related articles from the same category
        $relatedArticles = [];
        
        try {
            $relatedArticles = $this->zohoDirectDataService->searchKnowledgeBase($article['category'], 5);
            
            // Remove the current article from related
            $relatedArticles = collect($relatedArticles)
                ->reject(function ($item) use ($articleId) {
                    return $item['id'] == $articleId;
                })
                ->take(4)
                ->toArray();
        } catch (\Exception $e) {
            Log::error('Failed to get related articles: ' . $e->getMessage());
        }
        
        return view('articles.show', compact('article', 'relatedArticles'));
        
    } catch (\Exception $e) {
        Log::error('KnowledgeBaseController@show error: ' . $e->getMessage(), [
            'article_id' => $articleId,
            'trace' => $e->getTraceAsString()
        ]);
        abort(500, 'Unable to load article.');
    }
}

    /**
     * Mark an article as helpful (optional - for tracking)
     */
    public function markHelpful(Request $request, $articleId)
    {
        try {
            // Log the helpful feedback
            Log::info('Article marked as helpful', [
                'article_id' => $articleId,
                'ip' => $request->ip()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Thank you for your feedback!'
            ]);
            
        } catch (\Exception $e) {
            Log::error('KnowledgeBaseController@markHelpful error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Unable to process feedback'
            ], 500);
        }
    }
}