<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ZohoDirectDataService;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    protected $zohoDirectDataService;

    public function __construct(ZohoDirectDataService $zohoDirectDataService)
    {
        $this->zohoDirectDataService = $zohoDirectDataService;
    }

    /**
     * Display all products
     */
    public function index()
    {
        try {
            $products = $this->zohoDirectDataService->getProducts();
            
            Log::info('ProductController: Products loaded', [
                'count' => count($products)
            ]);
            
            return view('products.index', compact('products'));
            
        } catch (\Exception $e) {
            Log::error('ProductController@index error: ' . $e->getMessage());
            return view('products.index', ['products' => []])
                ->with('error', 'Unable to load products.');
        }
    }

    /**
     * Show product by Zoho product ID (numeric)
     */
    public function show($productId)
    {
        try {
            $product = $this->zohoDirectDataService->getProduct($productId);
            
            if (!$product) {
                Log::warning('ProductController: Product not found', ['id' => $productId]);
                abort(404, 'Product not found');
            }

            // Get related articles (if needed)
            $relatedArticles = $this->zohoDirectDataService->searchKnowledgeBase($product['name'], 5);
            
            return view('products.show', compact('product', 'relatedArticles'));
            
        } catch (\Exception $e) {
            Log::error('ProductController@show error: ' . $e->getMessage(), [
                'product_id' => $productId
            ]);
            abort(500, 'Unable to load product details.');
        }
    }

    /**
     * Show product by slug (backward compatibility)
     */
    public function showBySlug($slug)
    {
        try {
            $products = $this->zohoDirectDataService->getProducts();
            
            // Find product by slug
            $product = collect($products)->firstWhere('slug', $slug);
            
            if (!$product) {
                Log::warning('ProductController: Product not found by slug', ['slug' => $slug]);
                abort(404, 'Product not found');
            }

            // Get related articles
            $relatedArticles = $this->zohoDirectDataService->searchKnowledgeBase($product['name'], 5);
            
            return view('products.show', compact('product', 'relatedArticles'));
            
        } catch (\Exception $e) {
            Log::error('ProductController@showBySlug error: ' . $e->getMessage(), [
                'slug' => $slug
            ]);
            abort(500, 'Unable to load product details.');
        }
    }
}