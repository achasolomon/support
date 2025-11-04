<?php

namespace App\Http\Controllers;

use App\Services\ZohoDataService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VirtualAssistantController extends Controller
{
    protected ZohoDataService $zohoDataService;

    public function __construct(ZohoDataService $zohoDataService)
    {
        $this->zohoDataService = $zohoDataService;
    }

    /**
     * Display the chat assistant interface.
     */
    public function index()
    {
        try {
            // Get products from Zoho Desk instead of local database
            $products = $this->zohoDataService->getProducts();
            return view('chat.assistant', compact('products'));
        } catch (\Exception $e) {
            Log::error('VirtualAssistantController@index error: ' . $e->getMessage());
            
            // Fallback to local products if Zoho fails
            $products = \App\Models\Product::active()->get();
            return view('chat.assistant', compact('products'))
                ->with('warning', 'Using cached product data.');
        }
    }

    /**
     * Process user input and move to the next chat step.
     */
    public function processStep(Request $request)
    {
        $step = $request->input('step');
        $data = $request->input('data', []);

        try {
            $response = match ($step) {
                'welcome'         => $this->handleWelcome(),
                'collect_name'    => $this->handleName($data),
                'collect_email'   => $this->handleEmail($data),
                'collect_phone'   => $this->handlePhone($data),
                'select_product'  => $this->handleProduct($data),
                'describe_issue'  => $this->handleIssue($data),
                'route_ticket'    => $this->handleRouting($data),
                default           => $this->handleRestart(),
            };

            return response()->json($response);

        } catch (\Throwable $e) {
            Log::error("Virtual Assistant Error [{$step}]: " . $e->getMessage());

            return response()->json([
                'next_step' => 'welcome',
                'message' => 'Oops! Something went wrong. Let\'s start over.',
            ], 500);
        }
    }

    /**
     * Handle the welcome message.
     */
    protected function handleWelcome(): array
    {
        return [
            'next_step' => 'collect_name',
            'message'   => '👋 Welcome to our support! I\'m here to help you today. May I know your name?',
        ];
    }

    /**
     * Handle name collection.
     */
    protected function handleName(array $data): array
    {
        $name = $data['input'] ?? $data['name'] ?? 'there';
        return [
            'next_step' => 'collect_email',
            'message'   => "Nice to meet you, {$name}! 😊 What's your email address?",
        ];
    }

    /**
     * Handle email collection.
     */
    protected function handleEmail(array $data): array
    {
        $email = $data['input'] ?? '';
        
        // Basic email validation
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'next_step' => 'collect_email',
                'message'   => 'Please enter a valid email address:',
            ];
        }

        return [
            'next_step' => 'collect_phone',
            'message'   => 'Great! Could you provide your phone number? (Type "skip" if you prefer not to)',
        ];
    }

    /**
     * Handle phone number and show products.
     */
    protected function handlePhone(array $data): array
    {
        try {
            // Get products from Zoho Desk
            $products = $this->zohoDataService->getProducts();

            if (empty($products)) {
                // Fallback to local products if Zoho returns empty
                $products = \App\Models\Product::active()->get(['id', 'name', 'slug'])
                    ->map(function ($product) {
                        return [
                            'id' => $product->id,
                            'name' => $product->name,
                            'description' => $product->description,
                        ];
                    })
                    ->toArray();
            }

            return [
                'next_step' => 'select_product',
                'message'   => 'Which product do you need help with?',
                'products'  => $products,
            ];

        } catch (\Exception $e) {
            Log::error('VirtualAssistantController@handlePhone error: ' . $e->getMessage());
            
            // Fallback to local products
            $products = \App\Models\Product::active()->get(['id', 'name', 'slug'])
                ->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'description' => $product->description,
                    ];
                })
                ->toArray();

            return [
                'next_step' => 'select_product',
                'message'   => 'Which product do you need help with?',
                'products'  => $products,
            ];
        }
    }

    /**
     * Handle product selection.
     */
    protected function handleProduct(array $data): array
    {
        $productId = $data['product_id'] ?? $data['input'] ?? null;
        
        if (!$productId) {
            return [
                'next_step' => 'select_product',
                'message'   => 'Please select a product from the list:',
                'products'  => $this->zohoDataService->getProducts(),
            ];
        }

        try {
            // Try to get product name from Zoho products first
            $products = $this->zohoDataService->getProducts();
            $productName = 'the product';
            
            foreach ($products as $product) {
                if ($product['id'] == $productId) {
                    $productName = $product['name'];
                    break;
                }
            }
            
            // If not found in Zoho, try local database as fallback
            if ($productName === 'the product') {
                $localProduct = \App\Models\Product::find($productId);
                $productName = $localProduct->name ?? 'the product';
            }

        } catch (\Exception $e) {
            Log::error('VirtualAssistantController@handleProduct error: ' . $e->getMessage());
            $productName = 'the product';
        }

        return [
            'next_step' => 'describe_issue',
            'message'   => "Got it! What issue are you facing with {$productName}?",
        ];
    }

    /**
     * Handle issue description.
     */
    protected function handleIssue(array $data): array
    {
        $issueDescription = $data['input'] ?? '';
        
        if (empty($issueDescription)) {
            return [
                'next_step' => 'describe_issue',
                'message'   => 'Please describe the issue you\'re experiencing:',
            ];
        }

        return [
            'next_step' => 'route_ticket',
            'message'   => 'Thanks for sharing that. I\'ll create a support ticket for you right away. Please hold on…',
        ];
    }

    /**
     * Handle ticket routing completion.
     */
    protected function handleRouting(array $data): array
    {
        // You could trigger ticket creation logic here if needed
        // The actual ticket creation happens in the frontend JavaScript
        
        $ticketData = [
            'name' => $data['name'] ?? '',
            'email' => $data['email'] ?? '',
            'phone' => $data['phone'] ?? '',
            'product_id' => $data['product_id'] ?? '',
            'product_name' => $data['product_name'] ?? '',
            'description' => $data['description'] ?? '',
        ];

        return [
            'next_step'   => 'complete',
            'message'     => '✅ Your ticket has been created successfully! Our support team will contact you soon.',
            'ticket_data' => $ticketData,
        ];
    }

    /**
     * Handle fallback / restart.
     */
    protected function handleRestart(): array
    {
        return [
            'next_step' => 'welcome',
            'message'   => 'Let\'s start over. What\'s your name?',
        ];
    }
}