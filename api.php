<?php
/**
 * Quote Generator API
 * 
 * @package    QuoteGenerator
 * @author     RSK World <help@rskworld.in>
 * @copyright  2025 RSK World. All rights reserved.
 * @license    Commercial (See LICENSE for details)
 * @link       https://rskworld.in
 * @version    1.0.0
 */

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set default headers including contact information
header("X-Developer: RSK World <help@rskworld.in>");
header("X-License: Commercial - https://rskworld.in/license");

class QuoteAPI {
    private $dataDir;
    private $contact = [
        'email' => 'help@rskworld.in',
        'website' => 'https://rskworld.in',
        'developer' => 'RSK World',
        'location' => 'West Bengal, India'
    ];
    
    public function __construct() {
        $this->dataDir = __DIR__ . '/data';
    }
    
    public function handleRequest() {
        // Set CORS headers to allow requests from any origin (only for API requests)
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

        // Handle preflight requests
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        try {
            $requestMethod = $_SERVER['REQUEST_METHOD'];
            
            if ($requestMethod === 'GET') {
                $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
                $apiScriptFile = 'api.php';
                $pathPosition = strpos($requestUri, $apiScriptFile);

                if ($pathPosition !== false) {
                    $path = substr($requestUri, $pathPosition + strlen($apiScriptFile));
                } else {
                    $path = '';
                }
                $path = trim($path, '/');
                
                if (empty($path) || $path === 'api.php') {
                    // Handle root API endpoint
                    if (isset($_GET['categories'])) {
                        $this->sendResponse(200, $this->getAllCategories());
                    } elseif (isset($_GET['category'])) {
                        $category = $_GET['category'];
                        $quotes = $this->getAllQuotes($category);
                        $this->sendResponse(200, $quotes);
                    } else {
                        $this->sendResponse(200, $this->getRandomQuote());
                    }
                } elseif ($path === 'categories') {
                    $this->sendResponse(200, $this->getAllCategories());
                } elseif (strpos($path, 'search/') === 0) {
                    $query = substr($path, 7);
                    if (empty($query)) {
                        throw new Exception('Search query cannot be empty', 400);
                    }
                    $this->sendResponse(200, $this->searchQuotes(urldecode($query)));
                } else {
                    throw new Exception('Not found', 404);
                }
            } else {
                throw new Exception('Method not allowed', 405);
            }
        } catch (Exception $e) {
            $this->sendResponse($e->getCode() ?: 500, [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
        }
    }
    
    public function getAllCategories() {
        $categories = [];
        $files = glob($this->dataDir . '/*.json');
        
        foreach ($files as $file) {
            $category = basename($file, '.json');
            $categories[] = $category;
        }
        
        return $categories;
    }
    
    public function getAllQuotes($category = null) {
        if ($category) {
            $file = $this->dataDir . '/' . $category . '.json';
            if (!file_exists($file)) {
                throw new Exception('Category not found', 404);
            }
            $data = json_decode(file_get_contents($file), true);
            // Return the quotes array from the data
            return $data['quotes'] ?? [];
        }
        
        $allQuotes = [];
        $files = glob($this->dataDir . '/*.json');
        
        foreach ($files as $file) {
            $category = basename($file, '.json');
            $data = json_decode(file_get_contents($file), true);
            // Access quotes from the nested structure
            $quotes = $data['quotes'] ?? [];
            foreach ($quotes as $quote) {
                $quote['category'] = $category;
                $allQuotes[] = $quote;
            }
        }
        
        return $allQuotes;
    }
    
    public function getRandomQuote($category = null) {
        $quotes = $this->getAllQuotes($category);
        if (empty($quotes)) {
            throw new Exception('No quotes found' . ($category ? ' in category: ' . $category : ''), 404);
        }
        // Make sure we have an array of quotes
        if (isset($quotes['quotes'])) {
            $quotes = $quotes['quotes'];
        }
        return $quotes[array_rand($quotes)];
    }
    
    private function searchQuotes($query) {
        $quotes = $this->getAllQuotes();
        $query = strtolower($query);
        $results = [];
        
        foreach ($quotes as $quote) {
            if (stripos($quote['text'], $query) !== false || 
                stripos($quote['author'], $query) !== false) {
                $results[] = $quote;
            }
        }
        
        return $results;
    }
    
    private function sendResponse($statusCode, $data) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
}

// Instantiate and run the API
if (basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME'])) {
    $api = new QuoteAPI();
    $api->handleRequest();
}
?>