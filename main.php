<?php
/**
 * Quote Generator - Main Entry Point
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

// Contact information
$contact = [
    'email' => 'help@rskworld.in',
    'website' => 'https://rskworld.in',
    'license_url' => 'https://rskworld.in/license',
    'developer' => 'RSK World',
    'location' => 'West Bengal, India'
];

// Set CORS and other headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header("X-Developer: {$contact['developer']} <{$contact['email']}>");
header("X-License: Commercial - {$contact['license_url']}");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Include the API class
require_once __DIR__ . '/api.php';

// Get the request path
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = trim($request_uri, '/');

if (strpos($path, 'api.php') !== false) {
    $api = new QuoteAPI();
    $api->handleRequest();
    exit();
}

// If it\'s a direct file request that exists, serve it
$file_path = __DIR__ . '/' . $path;
if (is_file($file_path) && $path !== 'index.php' && $path !== '.htaccess') {
    $mime_types = [
        'html' => 'text/html',
        'css'  => 'text/css',
        'js'   => 'application/javascript',
        'json' => 'application/json',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif'  => 'image/gif',
        'svg'  => 'image/svg+xml',
    ];

    $ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
    if (isset($mime_types[$ext])) {
        header('Content-Type: ' . $mime_types[$ext]);
    }
    
    readfile($file_path);
    exit();
}

$quote_api = new QuoteAPI();
$all_quotes = $quote_api->getAllQuotes();

// Get a random quote for initial display
if (!empty($all_quotes)) {
    $random_quote = $all_quotes[array_rand($all_quotes)];
    $quote_text = $random_quote['text'];
    $quote_author = $random_quote['author'];
    $encoded_quote = urlencode("\"$quote_text\" — $quote_author");
} else {
    $quote_text = 'No quotes found.';
    $quote_author = 'System';
    $encoded_quote = urlencode($quote_text);
    $all_quotes = [];
}

// Serve the main HTML file, making the variables available to it
require __DIR__ . '/index.php';

?>