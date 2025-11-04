<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ZohoDeskService
{
    protected $client;
    protected $baseUrl;
    protected $orgId;
    protected $departmentId;

    public function __construct()
    {
        $apiDomain = rtrim(config('zoho.desk.api_domain'), '/');
        $apiVersion = config('zoho.desk.api_version', 'v1');
        
        $this->baseUrl = "{$apiDomain}/api/{$apiVersion}";
        $this->orgId = config('zoho.desk.org_id');
        $this->departmentId = config('zoho.desk.department_id');
        
        $this->client = new Client([
            'http_errors' => false,
            'timeout' => 30,
        ]);

        Log::info('ZohoDeskService initialized', [
            'base_url' => $this->baseUrl,
        ]);
    }

    protected function getAccessToken(): string
    {
        return Cache::remember('zoho_desk_access_token', 3000, function () {
            $client = new Client();
            $response = $client->post('https://accounts.zoho.com/oauth/v2/token', [
                'form_params' => [
                    'refresh_token' => config('zoho.desk.refresh_token'),
                    'client_id' => config('zoho.desk.client_id'),
                    'client_secret' => config('zoho.desk.client_secret'),
                    'grant_type' => 'refresh_token',
                ],
            ]);

            $data = json_decode($response->getBody(), true);
            Log::info('Zoho access token generated');
            return $data['access_token'];
        });
    }

    public function testConnection(): ?string
    {
        try {
            return $this->getAccessToken();
        } catch (\Exception $e) {
            Log::error('Connection test failed: ' . $e->getMessage());
            return null;
        }
    }

    public function getOrCreateContact(array $contactData): ?string
    {
        try {
            $searchUrl = $this->baseUrl . '/contacts/search';
            
            $response = $this->client->get($searchUrl, [
                'headers' => [
                    'Authorization' => 'Zoho-oauthtoken ' . $this->getAccessToken(),
                    'orgId' => $this->orgId,
                ],
                'query' => ['email' => $contactData['email']],
            ]);

            Log::info('Contact search request', [
                'url' => $searchUrl,
                'status' => $response->getStatusCode()
            ]);

            if ($response->getStatusCode() === 200) {
                $body = json_decode($response->getBody(), true);
                if (!empty($body['data'])) {
                    Log::info('Found existing contact', ['id' => $body['data'][0]['id']]);
                    return $body['data'][0]['id'];
                }
            }

            $createUrl = $this->baseUrl . '/contacts';
            $nameParts = explode(' ', $contactData['name'], 2);
            
            $response = $this->client->post($createUrl, [
                'headers' => [
                    'Authorization' => 'Zoho-oauthtoken ' . $this->getAccessToken(),
                    'orgId' => $this->orgId,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'firstName' => $nameParts[0],
                    'lastName' => $nameParts[1] ?? '',
                    'email' => $contactData['email'],
                    'phone' => $contactData['phone'] ?? null,
                ],
            ]);

            if ($response->getStatusCode() === 200) {
                $contact = json_decode($response->getBody(), true);
                Log::info('Created new contact', ['id' => $contact['id']]);
                return $contact['id'] ?? null;
            }

            Log::error('Contact creation failed', [
                'status' => $response->getStatusCode(),
                'body' => $response->getBody()->getContents()
            ]);
            return null;

        } catch (\Exception $e) {
            Log::error('Contact error: ' . $e->getMessage());
            return null;
        }
    }

    public function createTicket(array $ticketData): ?array
    {
        try {
            $ticketUrl = $this->baseUrl . '/tickets';
            
            $response = $this->client->post($ticketUrl, [
                'headers' => [
                    'Authorization' => 'Zoho-oauthtoken ' . $this->getAccessToken(),
                    'orgId' => $this->orgId,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'departmentId' => $this->departmentId,
                    'contactId' => $ticketData['contact_id'],
                    'subject' => $ticketData['subject'],
                    'description' => $ticketData['description'],
                    'priority' => $ticketData['priority'] ?? 'Medium',
                    'status' => 'Open',
                ],
            ]);

            Log::info('Create ticket request', [
                'url' => $ticketUrl,
                'status' => $response->getStatusCode()
            ]);

            if ($response->getStatusCode() === 200) {
                $ticket = json_decode($response->getBody(), true);
                Log::info('Ticket created in Zoho', ['id' => $ticket['id']]);
                return $ticket;
            }

            Log::error('Ticket creation failed', [
                'status' => $response->getStatusCode(),
                'body' => $response->getBody()->getContents()
            ]);
            return null;

        } catch (\Exception $e) {
            Log::error('Create ticket error: ' . $e->getMessage());
            return null;
        }
    }

    public function getAgents(): array
    {
        try {
            $agentsUrl = $this->baseUrl . '/agents';
            
            $response = $this->client->get($agentsUrl, [
                'headers' => [
                    'Authorization' => 'Zoho-oauthtoken ' . $this->getAccessToken(),
                    'orgId' => $this->orgId,
                ],
            ]);

            if ($response->getStatusCode() === 200) {
                return json_decode($response->getBody(), true);
            }
            return [];
        } catch (\Exception $e) {
            Log::error('Get agents error: ' . $e->getMessage());
            return [];
        }
    }

    public function updateTicket(string $ticketId, array $data): ?array
    {
        try {
            $ticketUrl = $this->baseUrl . '/tickets/' . $ticketId;
            
            $response = $this->client->patch($ticketUrl, [
                'headers' => [
                    'Authorization' => 'Zoho-oauthtoken ' . $this->getAccessToken(),
                    'orgId' => $this->orgId,
                    'Content-Type' => 'application/json',
                ],
                'json' => $data,
            ]);

            Log::info('Update ticket request', [
                'url' => $ticketUrl,
                'status' => $response->getStatusCode()
            ]);

            if ($response->getStatusCode() === 200) {
                $ticket = json_decode($response->getBody(), true);
                Log::info('Ticket updated in Zoho', ['id' => $ticketId]);
                return $ticket;
            }

            Log::error('Ticket update failed', [
                'status' => $response->getStatusCode(),
                'body' => $response->getBody()->getContents()
            ]);
            return null;

        } catch (\Exception $e) {
            Log::error('Update ticket error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get products directly from Zoho Desk
     */
    public function getProductsDirect($limit = 50)
    {
        try {
            $response = $this->client->get($this->baseUrl . '/products', [
                'headers' => [
                    'Authorization' => 'Zoho-oauthtoken ' . $this->getAccessToken(),
                    'orgId' => $this->orgId,
                    'Accept' => 'application/json',
                ],
                'query' => [
                    'limit' => $limit,
                    'departmentId' => 0
                ]
            ]);

            Log::info('Zoho Products Direct API Response', [
                'status' => $response->getStatusCode(),
                'url' => $this->baseUrl . '/products?departmentId=0'
            ]);

            if ($response->getStatusCode() === 200) {
                $data = json_decode($response->getBody(), true);
                Log::info('Zoho Products Direct Raw Response', [
                    'data_count' => count($data['data'] ?? [])
                ]);
                return $data['data'] ?? [];
            }

            return [];

        } catch (\Exception $e) {
            Log::error('Get products direct error: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get a specific product by ID from Zoho Desk
     */
    public function getProduct($productId)
    {
        try {
            $response = $this->client->get($this->baseUrl . '/products/' . $productId, [
                'headers' => [
                    'Authorization' => 'Zoho-oauthtoken ' . $this->getAccessToken(),
                    'orgId' => $this->orgId,
                ]
            ]);

            if ($response->getStatusCode() === 200) {
                $data = json_decode($response->getBody(), true);
                return $data;
            }

            return null;

        } catch (\Exception $e) {
            Log::error('Get product error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get knowledge base articles directly from Zoho Desk
     */
    public function getKnowledgeBaseArticlesDirect($limit = 10, $offset = 0)
    {
        try {
            // Match exactly what works in testAllEndpoints
            $response = $this->client->get($this->baseUrl . '/articles', [
                'headers' => [
                    'Authorization' => 'Zoho-oauthtoken ' . $this->getAccessToken(),
                    'orgId' => $this->orgId,
                    'Accept' => 'application/json',
                ],
                'query' => [
                    'limit' => $limit
                    // DON'T send offset/from - Zoho is rejecting it with 422
                ]
            ]);

            Log::info('Zoho Articles Direct API Response', [
                'status' => $response->getStatusCode(),
                'url' => $this->baseUrl . '/articles'
            ]);

            if ($response->getStatusCode() === 200) {
                $data = json_decode($response->getBody(), true);
                Log::info('Zoho Articles Direct Raw Response', [
                    'data_count' => count($data['data'] ?? [])
                ]);
                return $data['data'] ?? [];
            }

            Log::error('Articles request failed', [
                'status' => $response->getStatusCode(),
                'body' => $response->getBody()->getContents()
            ]);

            return [];

        } catch (\Exception $e) {
            Log::error('Get articles direct error: ' . $e->getMessage());
            return [];
        }
    }

   /**
 * Search knowledge base directly
 */
public function searchKnowledgeBaseDirect($query, $limit = 10)
{
    try {
        // Use the same endpoint as getKnowledgeBaseArticlesDirect but with search parameter
        $response = $this->client->get($this->baseUrl . '/articles', [
            'headers' => [
                'Authorization' => 'Zoho-oauthtoken ' . $this->getAccessToken(),
                'orgId' => $this->orgId,
                'Accept' => 'application/json',
            ],
            'query' => [
                'limit' => $limit,
                // Just get all articles and we'll filter in PHP
            ]
        ]);

        Log::info('Zoho KB Search API Response', [
            'status' => $response->getStatusCode(),
            'query' => $query
        ]);

        if ($response->getStatusCode() === 200) {
            $data = json_decode($response->getBody(), true);
            $allArticles = $data['data'] ?? [];
            
            // Filter articles by search query
            $filteredArticles = array_filter($allArticles, function($article) use ($query) {
                $searchIn = strtolower(
                    ($article['title'] ?? '') . ' ' . 
                    ($article['summary'] ?? '') . ' ' .
                    ($article['category']['name'] ?? '')
                );
                return stripos($searchIn, strtolower($query)) !== false;
            });
            
            Log::info('Zoho KB Search Results', [
                'total_articles' => count($allArticles),
                'filtered_count' => count($filteredArticles)
            ]);
            
            return array_values($filteredArticles);
        }

        return [];

    } catch (\Exception $e) {
        Log::error('Search KB direct error: ' . $e->getMessage());
        return [];
    }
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
                    'content' => $article['summary'] ?? '', // Zoho uses 'summary' not 'answer'
                    'excerpt' => $this->generateExcerpt($article['summary'] ?? ''),
                    'views' => intval($article['viewCount'] ?? 0), // viewCount is a string in Zoho
                    'category' => $article['category']['name'] ?? 'General', // category is an object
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
                    'content' => $article['summary'] ?? '',
                    'excerpt' => $this->generateExcerpt($article['summary'] ?? ''),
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
 * Get a specific article by ID
 */
public function getArticle($articleId)
{
    try {
        // Try to get the specific article
        $response = $this->client->get($this->baseUrl . '/articles/' . $articleId, [
            'headers' => [
                'Authorization' => 'Zoho-oauthtoken ' . $this->getAccessToken(),
                'orgId' => $this->orgId,
                'Accept' => 'application/json',
            ]
        ]);

        Log::info('Get single article response', [
            'article_id' => $articleId,
            'status' => $response->getStatusCode()
        ]);

        if ($response->getStatusCode() === 200) {
            $data = json_decode($response->getBody(), true);
            return $data;
        }

        // If single article endpoint doesn't work, get from list
        Log::warning('Single article endpoint failed, fetching from list', [
            'article_id' => $articleId,
            'status' => $response->getStatusCode()
        ]);
        
        return $this->getArticleFromList($articleId);

    } catch (\Exception $e) {
        Log::error('Get article error: ' . $e->getMessage(), [
            'article_id' => $articleId
        ]);
        
        // Fallback to getting from list
        return $this->getArticleFromList($articleId);
    }
}

/**
 * Get full article details by ID
 */

public function getArticleDetails($articleId)
{
    try {
        $response = $this->client->get($this->baseUrl . '/articles/' . $articleId, [
            'headers' => [
                'Authorization' => 'Zoho-oauthtoken ' . $this->getAccessToken(),
                'orgId' => $this->orgId,
                'Accept' => 'application/json',
            ]
        ]);

        Log::info('Get article details response', [
            'article_id' => $articleId,
            'status' => $response->getStatusCode()
        ]);

        if ($response->getStatusCode() === 200) {
            $data = json_decode($response->getBody(), true);
            Log::info('Article has full content', [
                'has_answer' => !empty($data['answer']),
                'answer_length' => strlen($data['answer'] ?? '')
            ]);
            return $data;
        }

        return null;

    } catch (\Exception $e) {
        Log::error('Get article details error: ' . $e->getMessage());
        return null;
    }
}

/**
 * Fallback: Get article from the articles list
 */
private function getArticleFromList($articleId)
{
    try {
        $articles = $this->getKnowledgeBaseArticlesDirect(100);
        
        foreach ($articles as $article) {
            if ($article['id'] == $articleId) {
                Log::info('Found article in list', ['article_id' => $articleId]);
                return $article;
            }
        }
        
        Log::warning('Article not found in list', ['article_id' => $articleId]);
        return null;
        
    } catch (\Exception $e) {
        Log::error('Get article from list error: ' . $e->getMessage());
        return null;
    }
}
    public function testAllEndpoints()
{
    $endpoints = [
        // Try different product endpoints
        '/products' => 'Standard Products API',
        '/products?departmentId=0' => 'Products with all departments',
        
        // Try different article endpoints  
        '/articles' => 'Standard Articles API',
        '/articles?departmentId=0' => 'Articles with all departments',
    ];

    $results = [];

    foreach ($endpoints as $endpoint => $description) {
        try {
            $response = $this->client->get($this->baseUrl . $endpoint, [
                'headers' => [
                    'Authorization' => 'Zoho-oauthtoken ' . $this->getAccessToken(),
                    'orgId' => $this->orgId,
                    'Accept' => 'application/json',
                ],
                'query' => ['limit' => 5]
            ]);

            $results[$endpoint] = [
                'description' => $description,
                'status' => $response->getStatusCode(),
                'data_count' => 0
            ];

            if ($response->getStatusCode() === 200) {
                $data = json_decode($response->getBody(), true);
                $results[$endpoint]['data_count'] = count($data['data'] ?? []);
                $results[$endpoint]['sample'] = array_slice($data['data'] ?? [], 0, 2);
            } else {
                $results[$endpoint]['error'] = $response->getBody()->getContents();
            }

        } catch (\Exception $e) {
            $results[$endpoint] = [
                'description' => $description,
                'status' => 'error',
                'error' => $e->getMessage()
            ];
        }
    }

    return $results;
}
}