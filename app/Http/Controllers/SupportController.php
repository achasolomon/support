<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ZohoDirectDataService;
use Illuminate\Support\Facades\Log;

class SupportController extends Controller
{
    protected $zohoDirectDataService;

    public function __construct(ZohoDirectDataService $zohoDirectDataService)
    {
        $this->zohoDirectDataService = $zohoDirectDataService;
    }

    /**
     * Display the support homepage with products and top articles.
     */
    public function index()
    {
        try {
            Log::info('SupportController: Fetching products and articles directly from Zoho');
            
            // Get products directly from Zoho Desk
            $products = $this->zohoDirectDataService->getProducts();
            $popularArticles = $this->zohoDirectDataService->getPopularArticles(6);

            Log::info('SupportController: Direct fetch results', [
                'products_count' => count($products),
                'articles_count' => count($popularArticles)
            ]);

            return view('support.index', compact('products', 'popularArticles'));
            
        } catch (\Exception $e) {
            Log::error('SupportController@index error: ' . $e->getMessage());
            
            // Fallback to empty arrays
            return view('support.index', [
                'products' => [],
                'popularArticles' => []
            ])->with('error', 'Unable to load content from support system.');
        }
    }

    /**
     * Search the knowledge base directly
     */
    public function search(Request $request)
    {
        $query = trim($request->input('q'));

        if (empty($query)) {
            return view('support.search', [
                'results' => [],
                'query' => ''
            ]);
        }

        try {
            $results = $this->zohoDirectDataService->searchKnowledgeBase($query, 20);
            
            Log::info('SupportController: Search results', [
                'query' => $query,
                'count' => count($results)
            ]);
            
            return view('support.search', compact('results', 'query'));
            
        } catch (\Exception $e) {
            Log::error('SupportController@search error: ' . $e->getMessage());
            return view('support.search', [
                'results' => [],
                'query' => $query
            ])->with('error', 'Search temporarily unavailable.');
        }
    }

    /**
     * Contact support page
     */
    public function contact()
    {
        try {
            $products = $this->zohoDirectDataService->getProducts();
            return view('support.contact', compact('products'));
        } catch (\Exception $e) {
            Log::error('SupportController@contact error: ' . $e->getMessage());
            return view('support.contact', ['products' => []])
                ->with('warning', 'Product list temporarily unavailable.');
        }
    }
}