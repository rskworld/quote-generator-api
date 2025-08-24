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

if (!isset($quote_text)) {
    require_once __DIR__ . '/api.php';
    $quote_api = new QuoteAPI();
    $all_quotes = $quote_api->getAllQuotes();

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
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inspirational Quote Generator - RSKWORLD.IN</title>
    <meta name="description" content="Generate inspirational quotes by category, search quotes by author or text, and share them instantly. Enjoy a fast, mobile‑friendly, dark‑mode ready quote experience by RSKWORLD.IN.">
    <meta name="keywords" content="quotes, inspirational quotes, motivation, wisdom, quote generator, RSKWORLD, daily quotes, quote search">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?php echo htmlspecialchars(((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . strtok(($_SERVER['REQUEST_URI'] ?? '/'), '?'), ENT_QUOTES); ?>">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="RSKWORLD.IN">
    <meta property="og:title" content="Inspirational Quote Generator - RSKWORLD.IN">
    <meta property="og:description" content="Discover and share inspirational quotes. Browse by category, search by text or author, and share to social in one click.">
    <meta property="og:url" content="<?php echo htmlspecialchars(((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . strtok(($_SERVER['REQUEST_URI'] ?? '/'), '?'), ENT_QUOTES); ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="Inspirational Quote Generator - RSKWORLD.IN">
    <meta name="twitter:description" content="Search, browse, and share motivational quotes instantly. Dark mode supported.">
    <meta name="theme-color" content="#667eea">

    <script type="application/ld+json">
    <?php
        $baseUrl = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . strtok(($_SERVER['REQUEST_URI'] ?? '/'), '?');
        echo json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'Inspirational Quote Generator - RSKWORLD.IN',
            'url' => $baseUrl,
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => $baseUrl . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string'
            ]
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    ?>
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:ital,wght@0,400;0,700;1,400&family=Lato:wght@400;700&family=Roboto:wght@300;400;500;700&family=Open+Sans:wght@400;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Local Font Loading -->
    <style>
        /* Local Poppins Font Face Declarations */
        @font-face {
            font-family: 'Poppins';
            src: url('font/Poppins-Regular.ttf') format('truetype');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }
        
        @font-face {
            font-family: 'Poppins';
            src: url('font/Poppins-Medium.ttf') format('truetype');
            font-weight: 500;
            font-style: normal;
            font-display: swap;
        }
        
        @font-face {
            font-family: 'Poppins';
            src: url('font/Poppins-SemiBold.ttf') format('truetype');
            font-weight: 600;
            font-style: normal;
            font-display: swap;
        }
        
        @font-face {
            font-family: 'Poppins';
            src: url('font/Poppins-Bold.ttf') format('truetype');
            font-weight: 700;
            font-style: normal;
            font-display: swap;
        }
        
        /* Font Family Classes */
        .font-poppins {
            font-family: 'Poppins', sans-serif !important;
        }
        
        .font-merriweather {
            font-family: 'Merriweather', serif !important;
        }
        
        .font-lato {
            font-family: 'Lato', sans-serif !important;
        }
        
        .font-georgia {
            font-family: Georgia, serif !important;
        }
        
        .font-times {
            font-family: 'Times New Roman', serif !important;
        }
        
        .font-arial {
            font-family: Arial, sans-serif !important;
        }
        
        .font-helvetica {
            font-family: Helvetica, Arial, sans-serif !important;
        }
        
        .font-roboto {
            font-family: 'Roboto', sans-serif !important;
        }
        
        .font-open-sans {
            font-family: 'Open Sans', sans-serif !important;
        }
        
        .font-playfair {
            font-family: 'Playfair Display', serif !important;
        }
        
        .font-montserrat {
            font-family: 'Montserrat', sans-serif !important;
        }
        
        /* Font Weight Classes */
        .font-weight-light {
            font-weight: 300 !important;
        }
        
        .font-weight-normal {
            font-weight: 400 !important;
        }
        
        .font-weight-medium {
            font-weight: 500 !important;
        }
        
        .font-weight-semibold {
            font-weight: 600 !important;
        }
        
        .font-weight-bold {
            font-weight: 700 !important;
        }
        
        .font-weight-extrabold {
            font-weight: 800 !important;
        }
        
        /* Font Style Classes */
        .font-style-normal {
            font-style: normal !important;
        }
        
        .font-style-italic {
            font-style: italic !important;
        }
        
        /* Font Preview Styles */
        .font-preview {
            padding: 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .font-preview:hover {
            border-color: #667eea;
            background: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.1);
        }
        
        .font-preview.selected {
            border-color: #667eea;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        }
        
        .font-preview-name {
            font-size: 0.9rem;
            font-weight: 600;
            color: #495057;
            margin-bottom: 5px;
        }
        
        .font-preview-text {
            font-size: 1.1rem;
            line-height: 1.4;
            color: #212529;
        }
        
        body.dark-mode .font-preview {
            background: #2d3748;
            border-color: #4a5568;
        }
        
        body.dark-mode .font-preview:hover {
            background: #1a202c;
            border-color: #1e90ff;
        }
        
        body.dark-mode .font-preview.selected {
            background: linear-gradient(135deg, rgba(30, 144, 255, 0.1) 0%, rgba(0, 191, 255, 0.1) 100%);
            border-color: #1e90ff;
        }
        
        body.dark-mode .font-preview-name {
            color: #e2e8f0;
        }
        
        body.dark-mode .font-preview-text {
            color: #f7fafc;
        }
    </style>
    
    <style>
        :root {
            --bg-light: #f8f9fa;
            --text-light: #212529;
            --card-bg-light: #ffffff;
            --border-light: #dee2e6;
            --primary-color-light: #007bff;
            --secondary-color-light: #6c757d;

            --bg-dark: #121212;
            --text-dark: #e0e0e0;
            --card-bg-dark: #1e1e1e;
            --border-dark: #333;
            --primary-color-dark: #1e90ff;
            --secondary-color-dark: #8a9aab;

            /* Animation variables */
            --transition-speed: 0.3s;
            --bounce-timing: cubic-bezier(0.68, -0.55, 0.265, 1.55);
            --smooth-timing: cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Global animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }
            50% {
                opacity: 1;
                transform: scale(1.05);
            }
            70% {
                transform: scale(0.9);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes shimmer {
            0% {
                background-position: -200px 0;
            }
            100% {
                background-position: calc(200px + 100%) 0;
            }
        }

        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-light);
            transition: background-color var(--transition-speed), color var(--transition-speed);
            animation: fadeInUp 0.8s var(--smooth-timing);
        }

        body.dark-mode {
            background-color: var(--bg-dark);
            color: var(--text-dark);
        }

        .container {
            max-width: 960px;
            animation: fadeInScale 0.6s var(--smooth-timing);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 2rem 0;
            animation: slideInLeft 0.8s var(--smooth-timing);
        }

        .header h1 {
            font-family: 'Merriweather', serif;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: pulse 3s infinite;
        }

        .dark-mode .header h1 {
            background: linear-gradient(135deg, #1e90ff 0%, #00bfff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .dark-mode-toggle {
            display: flex;
            align-items: center;
            cursor: pointer;
            padding: 10px;
            border-radius: 50%;
            transition: all var(--transition-speed) var(--bounce-timing);
            animation: slideInRight 0.8s var(--smooth-timing);
        }

        .dark-mode-toggle:hover {
            background: rgba(0, 123, 255, 0.1);
            transform: rotate(180deg) scale(1.1);
        }

        .dark-mode-toggle .fa-sun,
        .dark-mode-toggle .fa-moon {
            font-size: 1.5rem;
            transition: all var(--transition-speed) var(--bounce-timing);
        }

        .dark-mode-toggle .fa-moon { display: none; }
        body.dark-mode .dark-mode-toggle .fa-moon { display: inline-block; }
        body.dark-mode .dark-mode-toggle .fa-sun { display: none; }

        .quote-container {
            background-color: var(--card-bg-light);
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all var(--transition-speed) var(--smooth-timing);
            animation: bounceIn 1s var(--bounce-timing);
            position: relative;
            overflow: hidden;
        }

        .quote-icon {
            text-align: center;
            margin-bottom: 1rem;
        }

        .quote-icon i {
            opacity: 0.7;
            transition: all var(--transition-speed) var(--bounce-timing);
        }

        .quote-container:hover .quote-icon i {
            opacity: 1;
            transform: scale(1.1);
        }

        .quote-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .quote-container:hover::before {
            left: 100%;
        }
        
        body.dark-mode .quote-container {
            background-color: var(--card-bg-dark);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .quote-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        #quote-text {
            font-family: 'Merriweather', serif;
            font-size: 2rem;
            font-style: italic;
            line-height: 1.6;
            margin-bottom: 2rem;
            animation: fadeInUp 1s var(--smooth-timing) 0.3s both;
        }

        #quote-author {
            font-weight: 700;
            color: var(--primary-color-light);
            animation: fadeInUp 1s var(--smooth-timing) 0.5s both;
        }
        body.dark-mode #quote-author {
            color: var(--primary-color-dark);
        }

        .quote-actions {
            margin-top: 2rem;
            display: flex;
            gap: 1rem;
            align-items: center;
            animation: fadeInUp 1s var(--smooth-timing) 0.7s both;
        }

        /* Enhanced Button Styles */
        .btn {
            transition: all var(--transition-speed) var(--bounce-timing);
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
            color: white;
        }

        .btn-outline-primary {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            border: none;
            color: white;
        }

        .btn-outline-primary:hover {
            background: linear-gradient(135deg, #0056b3 0%, #004085 100%);
            color: white;
        }

        /* Ensure all Bootstrap button variants have colored gradients */
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            border: none;
            color: #fff;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #5a6268 0%, #3f464c 100%);
            color: #fff;
        }

        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
            border: none;
            color: #fff;
        }

        .btn-success:hover { background: linear-gradient(135deg, #218838 0%, #19692c 100%); }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%);
            border: none;
            color: #fff;
        }

        .btn-danger:hover { background: linear-gradient(135deg, #c82333 0%, #a71d2a 100%); }

        .btn-warning {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
            border: none;
            color: #212529;
        }

        .btn-warning:hover { background: linear-gradient(135deg, #e0a800 0%, #c69500 100%); }

        .btn-info {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            border: none;
            color: #fff;
        }

        .btn-info:hover { background: linear-gradient(135deg, #138496 0%, #117a8b 100%); }

        .btn-light {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 1px solid #dee2e6;
            color: #212529;
        }

        .btn-light:hover { background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%); }

        .btn-dark {
            background: linear-gradient(135deg, #343a40 0%, #1d2124 100%);
            border: none;
            color: #fff;
        }

        .btn-dark:hover { background: linear-gradient(135deg, #23272b 0%, #0f1112 100%); }

        .btn-outline-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #545b62 100%);
            border: none;
            color: white;
        }

        .btn-outline-secondary:hover {
            background: linear-gradient(135deg, #545b62 0%, #495057 100%);
            color: white;
        }

        .btn-outline-info {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            border: none;
            color: white;
        }

        .btn-outline-info:hover {
            background: linear-gradient(135deg, #138496 0%, #117a8b 100%);
            color: white;
        }

        .btn-outline-success {
            background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
            border: none;
            color: white;
        }

        .btn-outline-success:hover {
            background: linear-gradient(135deg, #1e7e34 0%, #155724 100%);
            color: white;
        }

        .btn-outline-danger {
            background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%);
            border: none;
            color: #fff;
        }

        .btn-outline-danger:hover { background: linear-gradient(135deg, #c82333 0%, #a71d2a 100%); }

        .btn-outline-warning {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
            border: none;
            color: #212529;
        }

        .btn-outline-warning:hover { background: linear-gradient(135deg, #e0a800 0%, #c69500 100%); }

        .btn-outline-light {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 1px solid #dee2e6;
            color: #212529;
        }

        .btn-outline-light:hover { background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%); }

        .btn-outline-dark {
            background: linear-gradient(135deg, #343a40 0%, #1d2124 100%);
            border: none;
            color: #fff;
        }

        .btn-outline-dark:hover { background: linear-gradient(135deg, #23272b 0%, #0f1112 100%); }

        .search-container {
            max-width: 600px;
            margin: 0 auto 2rem;
            animation: fadeInUp 1s var(--smooth-timing) 0.2s both;
        }

        .search-container .input-group {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border-radius: 50px;
            overflow: hidden;
            transition: all var(--transition-speed) var(--smooth-timing);
        }

        .search-container .input-group:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }

        .search-container .form-control {
            border: none;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            transition: all var(--transition-speed) var(--smooth-timing);
        }

        .search-container .form-control:focus {
            box-shadow: none;
            transform: scale(1.02);
        }

        .search-container .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 0 50px 50px 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
        }

        .search-container .btn:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        }

        .quote-card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            animation: fadeInUp 1s var(--smooth-timing) 0.4s both;
        }

        .quote-card {
            background-color: var(--card-bg-light);
            padding: 1.5rem;
            border-radius: 15px;
            border-left: 5px solid var(--primary-color-light);
            transition: all var(--transition-speed) var(--bounce-timing);
            position: relative;
            overflow: hidden;
            animation: fadeInScale 0.6s var(--smooth-timing);
        }

        .quote-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            opacity: 0;
            transition: opacity var(--transition-speed);
        }

        .quote-card:hover::before {
            opacity: 1;
        }
        
        body.dark-mode .quote-card {
            background-color: var(--card-bg-dark);
            border-left-color: var(--primary-color-dark);
        }

        .quote-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        body.dark-mode .quote-card:hover {
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }

        .quote-card-text {
            font-family: 'Merriweather', serif;
            font-size: 1.2rem;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        .quote-card-author {
            font-weight: 700;
            color: var(--secondary-color-light);
            position: relative;
            z-index: 1;
        }
        
        body.dark-mode .quote-card-author {
            color: var(--secondary-color-dark);
        }

        .quote-card-category {
            font-size: 0.9rem;
            color: var(--text-light);
            position: relative;
            z-index: 1;
        }

        body.dark-mode .quote-card-category {
            color: var(--text-dark);
        }

        .quote-card-category {
            position: absolute;
            top: 10px;
            right: 10px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            text-transform: capitalize;
            font-weight: 600;
            transition: all var(--transition-speed) var(--bounce-timing);
        }

        .quote-card:hover .quote-card-category {
            transform: scale(1.1);
        }

        .dark-mode .quote-card-category {
            background: linear-gradient(135deg, rgba(30, 144, 255, 0.9) 0%, rgba(0, 191, 255, 0.9) 100%);
        }

        #search-results-tab:disabled {
            opacity: 0.5;
            pointer-events: none;
        }

        #no-results {
            text-align: center;
            padding: 3rem 0;
            color: var(--text-muted);
            animation: fadeInUp 1s var(--smooth-timing);
        }

        #no-results i {
            opacity: 0.5;
            margin-bottom: 1rem;
            animation: pulse 2s infinite;
        }

        .nav-tabs {
            border: none;
            animation: fadeInUp 1s var(--smooth-timing) 0.3s both;
        }

        .nav-tabs .nav-link {
            color: var(--text-color);
            border: none;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            position: relative;
            transition: all var(--transition-speed) var(--smooth-timing);
            border-radius: 8px;
            margin-right: 5px;
        }

        .nav-tabs .nav-link:hover {
            background: rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .nav-tabs .nav-link.active {
            color: white;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .nav-tabs .nav-link.active::after {
            display: none;
        }

        .footer {
            margin-top: 4rem;
            padding: 2rem 0;
            border-top: 1px solid var(--border-light);
            animation: fadeInUp 1s var(--smooth-timing) 0.8s both;
        }
        
        body.dark-mode .footer {
            border-top-color: var(--border-dark);
        }

        /* Card animations */
        .card {
            transition: all var(--transition-speed) var(--bounce-timing);
            border: none;
            border-radius: 15px;
            overflow: hidden;
            position: relative;
            animation: fadeInScale 0.6s var(--smooth-timing);
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .card:hover::before {
            left: 100%;
        }

        .card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .card-body {
            position: relative;
            z-index: 1;
        }

        /* Staggered card animations */
        .row .col:nth-child(1) .card { animation-delay: 0.1s; }
        .row .col:nth-child(2) .card { animation-delay: 0.2s; }
        .row .col:nth-child(3) .card { animation-delay: 0.3s; }
        .row .col:nth-child(4) .card { animation-delay: 0.4s; }
        .row .col:nth-child(5) .card { animation-delay: 0.5s; }
        .row .col:nth-child(6) .card { animation-delay: 0.6s; }

        /* Loading animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Success animation */
        .success-animation {
            animation: bounceIn 0.6s var(--bounce-timing);
        }

        /* Responsive animations */
        @media (max-width: 768px) {
            .quote-actions {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }
        }

        /* Dark mode specific animations */
        body.dark-mode .btn-primary {
            background: linear-gradient(135deg, #1e90ff 0%, #00bfff 100%);
        }

        body.dark-mode .btn-primary:hover {
            background: linear-gradient(135deg, #1e7fd8 0%, #00a6e6 100%);
        }

        body.dark-mode .nav-tabs .nav-link.active {
            background: linear-gradient(135deg, #1e90ff 0%, #00bfff 100%);
        }

        body.dark-mode .nav-tabs .nav-link:hover {
            background: rgba(30, 144, 255, 0.1);
        }

        /* Footer enhancements */
        .footer {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            border-top: 1px solid var(--border-light);
            position: relative;
            overflow: hidden;
        }

        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.3), transparent);
        }

        body.dark-mode .footer {
            background: linear-gradient(135deg, rgba(30, 144, 255, 0.05) 0%, rgba(0, 191, 255, 0.05) 100%);
            border-top-color: var(--border-dark);
        }

        body.dark-mode .footer::before {
            background: linear-gradient(90deg, transparent, rgba(30, 144, 255, 0.3), transparent);
        }

        .social-links .btn {
            transition: all var(--transition-speed) var(--bounce-timing);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 5px;
        }

        .social-links .btn:hover {
            transform: translateY(-3px) scale(1.1);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        /* Floating animation for social icons */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }

        .social-links .btn:nth-child(1) { animation: float 3s ease-in-out infinite; }
        .social-links .btn:nth-child(2) { animation: float 3s ease-in-out infinite 1s; }
        .social-links .btn:nth-child(3) { animation: float 3s ease-in-out infinite 2s; }

        /* Enhanced focus states */
        .btn:focus,
        .form-control:focus,
        .nav-link:focus {
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            outline: none;
        }

        body.dark-mode .btn:focus,
        body.dark-mode .form-control:focus,
        body.dark-mode .nav-link:focus {
            box-shadow: 0 0 0 0.2rem rgba(30, 144, 255, 0.25);
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-light);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        }

        body.dark-mode ::-webkit-scrollbar-track {
            background: var(--bg-dark);
        }

        body.dark-mode ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #1e90ff 0%, #00bfff 100%);
        }

        body.dark-mode ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #1e7fd8 0%, #00a6e6 100%);
        }

        /* Icon enhancements */
        .badge i {
            font-size: 0.8em;
        }

        .nav-link i {
            transition: transform var(--transition-speed) var(--bounce-timing), color var(--transition-speed) var(--smooth-timing);
        }

        .nav-link:hover i {
            transform: scale(1.1);
        }

        .btn i {
            transition: transform var(--transition-speed) var(--bounce-timing), color var(--transition-speed) var(--smooth-timing);
        }

        .btn:hover i {
            transform: scale(1.1);
        }

        /* Category emoji styling */
        select option {
            padding: 8px;
        }

        /* Stats cards */
        .stats-container {
            animation: fadeInUp 1s var(--smooth-timing) 0.1s both;
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border-radius: 15px;
            padding: 1.5rem;
            transition: all var(--transition-speed) var(--bounce-timing);
            border: 1px solid rgba(102, 126, 234, 0.2);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.2);
        }

        body.dark-mode .stat-card {
            background: linear-gradient(135deg, rgba(30, 144, 255, 0.1) 0%, rgba(0, 191, 255, 0.1) 100%);
            border-color: rgba(30, 144, 255, 0.2);
        }

        .stat-card h4 {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        body.dark-mode .stat-card h4 {
            background: linear-gradient(135deg, #1e90ff 0%, #00bfff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Quote meta styling */
        .quote-meta {
            border-top: 1px solid var(--border-light);
            padding-top: 1rem;
        }

        body.dark-mode .quote-meta {
            border-top-color: var(--border-dark);
        }

        /* Voice search button */
        #voice-search-btn {
            border-radius: 0 50px 50px 0;
            border-left: none;
        }

        #voice-search-btn.listening {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            animation: pulse 1s infinite;
        }

        /* Download button animation */
        @keyframes downloadPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .downloading {
            animation: downloadPulse 0.6s ease-in-out;
        }

        /* Favorites styling */
        .favorite-quote {
            border-left: 4px solid #dc3545;
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.05) 0%, rgba(200, 35, 51, 0.05) 100%);
        }

        body.dark-mode .favorite-quote {
            background: linear-gradient(135deg, rgba(255, 107, 107, 0.1) 0%, rgba(255, 107, 107, 0.05) 100%);
        }

        /* Like button animation */
        .liked {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%) !important;
            color: white !important;
        }

        .liked i {
            animation: bounceIn 0.6s var(--bounce-timing);
        }

        /* Quick Actions Bar */
        .quick-actions {
            animation: fadeInUp 1s var(--smooth-timing) 0.2s both;
        }

        .quick-actions .btn-group {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        .quick-actions .btn {
            border: none;
            padding: 0.75rem 1rem;
            font-weight: 600;
            transition: all var(--transition-speed) var(--bounce-timing);
        }

        .quick-actions .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        /* Auto-play button states */
        .auto-playing {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%) !important;
            color: white !important;
            animation: pulse 2s infinite;
        }

        /* Settings styling */
        .settings-container {
            animation: fadeInUp 1s var(--smooth-timing) 0.3s both;
        }

        .settings-container .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all var(--transition-speed) var(--smooth-timing);
        }

        .settings-container .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .settings-container .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            border: none;
        }

        body.dark-mode .settings-container .card-header {
            background: linear-gradient(135deg, #1e90ff 0%, #00bfff 100%);
        }

        /* Range slider styling */
        .form-range::-webkit-slider-thumb {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            box-shadow: 0 2px 10px rgba(102, 126, 234, 0.3);
        }

        .form-range::-moz-range-thumb {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            box-shadow: 0 2px 10px rgba(102, 126, 234, 0.3);
        }

        /* Font size classes */
        .font-size-small #quote-text {
            font-size: 1.5rem !important;
        }

        .font-size-large #quote-text {
            font-size: 2.5rem !important;
        }

        /* Import/Export modal styling */
        .modal-content {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            border: none;
        }

        body.dark-mode .modal-header {
            background: linear-gradient(135deg, #1e90ff 0%, #00bfff 100%);
        }

        /* Progress bar for auto-play */
        .auto-play-progress {
            height: 3px;
            background: rgba(102, 126, 234, 0.2);
            border-radius: 2px;
            overflow: hidden;
            margin-top: 10px;
        }

        .auto-play-progress-bar {
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
            transition: width 0.1s linear;
        }

        /* Quote counter */
        .quote-counter {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* Hidden timestamp */
        .timestamp-hidden .quote-meta {
            display: none;
        }

        /* Dynamic icon colors */
        .icon-color-primary { color: #667eea !important; }
        .icon-color-secondary { color: #6c757d !important; }
        .icon-color-success { color: #28a745 !important; }
        .icon-color-danger { color: #dc3545 !important; }
        .icon-color-warning { color: #ffc107 !important; }
        .icon-color-info { color: #17a2b8 !important; }
        .icon-color-purple { color: #6f42c1 !important; }
        .icon-color-pink { color: #e83e8c !important; }
        .icon-color-orange { color: #fd7e14 !important; }
        .icon-color-teal { color: #20c997 !important; }
        .icon-color-indigo { color: #6610f2 !important; }
        .icon-color-cyan { color: #0dcaf0 !important; }

        /* Dark mode icon colors */
        body.dark-mode .icon-color-primary { color: #1e90ff !important; }
        body.dark-mode .icon-color-secondary { color: #8a9aab !important; }
        body.dark-mode .icon-color-success { color: #00ff88 !important; }
        body.dark-mode .icon-color-danger { color: #ff6b6b !important; }
        body.dark-mode .icon-color-warning { color: #ffd93d !important; }
        body.dark-mode .icon-color-info { color: #4ecdc4 !important; }
        body.dark-mode .icon-color-purple { color: #a855f7 !important; }
        body.dark-mode .icon-color-pink { color: #ec4899 !important; }
        body.dark-mode .icon-color-orange { color: #fb923c !important; }
        body.dark-mode .icon-color-teal { color: #14b8a6 !important; }
        body.dark-mode .icon-color-indigo { color: #8b5cf6 !important; }
        body.dark-mode .icon-color-cyan { color: #06b6d4 !important; }

        /* Animated icon color changes */
        @keyframes iconColorPulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .icon-animated {
            animation: iconColorPulse 2s ease-in-out infinite;
        }
    </style>
</head>
<body>

    <div class="container">
        <header class="header">
            <h1><i class="fas fa-quote-left me-3"></i>Inspirational Quote Generator</h1>
            <div class="dark-mode-toggle" id="dark-mode-toggle" aria-label="Toggle dark mode" role="button" tabindex="0">
                <i class="fas fa-sun"></i>
                <i class="fas fa-moon"></i>
            </div>
        </header>

        <!-- Search Bar -->
        <div class="search-container mb-4">
            <div class="input-group">
                <span class="input-group-text bg-transparent border-0">
                    <i class="fas fa-search text-muted"></i>
                </span>
                <input type="text" class="form-control" id="search-input" placeholder="Search quotes by text or author..." aria-label="Search quotes">
                <button class="btn btn-primary" id="search-button" aria-label="Run search">
                    <i class="fas fa-search"></i> Search
                </button>
                <button class="btn btn-outline-secondary" id="voice-search-btn" aria-label="Voice search">
                    <i class="fas fa-microphone"></i>
                </button>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="stats-container mb-4">
            <div class="row text-center">
                <div class="col-md-3 col-6 mb-3">
                    <div class="stat-card">
                        <i class="fas fa-quote-left fa-2x mb-2"></i>
                        <h4 id="total-quotes">0</h4>
                        <p class="text-muted">Total Quotes</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="stat-card">
                        <i class="fas fa-folder fa-2x mb-2"></i>
                        <h4 id="total-categories">0</h4>
                        <p class="text-muted">Categories</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="stat-card">
                        <i class="fas fa-users fa-2x mb-2"></i>
                        <h4 id="total-authors">0</h4>
                        <p class="text-muted">Authors</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="stat-card">
                        <i class="fas fa-clock fa-2x mb-2"></i>
                        <h4 id="today-quotes">0</h4>
                        <p class="text-muted">Today's Quotes</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions Bar -->
        <div class="quick-actions mb-4">
            <div class="row">
                <div class="col-md-6">
                    <div class="btn-group w-100" role="group">
                        <button class="btn btn-outline-primary" id="auto-play-btn" aria-label="Auto play quotes">
                            <i class="fas fa-play me-2"></i>Auto Play
                        </button>
                        <button class="btn btn-outline-success" id="daily-quote-btn" aria-label="Get daily quote">
                            <i class="fas fa-calendar-day me-2"></i>Daily Quote
                        </button>
                        <button class="btn btn-outline-info" id="quote-of-hour-btn" aria-label="Quote of the hour">
                            <i class="fas fa-clock me-2"></i>Hourly
                        </button>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="btn-group w-100" role="group">
                        <button class="btn btn-outline-warning" id="export-favorites-btn" aria-label="Export favorites">
                            <i class="fas fa-file-export me-2"></i>Export
                        </button>
                        <button class="btn btn-outline-secondary" id="import-quotes-btn" aria-label="Import custom quotes">
                            <i class="fas fa-file-import me-2"></i>Import
                        </button>
                        <button class="btn btn-outline-dark" id="settings-btn" aria-label="Settings">
                            <i class="fas fa-cog me-2"></i>Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <ul class="nav nav-tabs mb-4" id="mainTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="browse-tab" data-bs-toggle="tab" data-bs-target="#browse" type="button" role="tab" aria-controls="browse" aria-selected="true">
                    <i class="fas fa-th-large me-2"></i>Browse All
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="random-tab" data-bs-toggle="tab" data-bs-target="#random" type="button" role="tab" aria-controls="random" aria-selected="false">
                    <i class="fas fa-dice me-2"></i>Random Quote
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="favorites-tab" data-bs-toggle="tab" data-bs-target="#favorites" type="button" role="tab" aria-controls="favorites" aria-selected="false">
                    <i class="fas fa-heart me-2"></i>Favorites
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings" type="button" role="tab" aria-controls="settings" aria-selected="false">
                    <i class="fas fa-cog me-2"></i>Settings
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="search-results-tab" data-bs-toggle="tab" data-bs-target="#search-results" type="button" role="tab" aria-controls="search-results" aria-selected="false" style="display: none;">
                    <i class="fas fa-filter me-2"></i>Search Results
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="mainTabsContent">
            <!-- Browse All Tab -->
            <div class="tab-pane fade show active" id="browse" role="tabpanel" aria-labelledby="browse-tab">
                <div id="browse-content">
                    <!-- Categories will be loaded here -->
                </div>
            </div>

            <!-- Random Quote Tab -->
            <div class="tab-pane fade" id="random" role="tabpanel" aria-labelledby="random-tab">
                <div class="quote-container" id="quote-display">
                    <div class="quote-icon mb-3">
                        <i class="fas fa-quote-left fa-2x text-primary"></i>
                    </div>
                    <div id="quote-text"><?php echo $quote_text; ?></div>
                    <div id="quote-author"><i class="fas fa-user me-2"></i>— <?php echo $quote_author; ?></div>
                    <div class="quote-meta mt-3">
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>Generated: <span id="quote-timestamp"><?php echo date('M j, Y g:i A'); ?></span>
                            <span class="mx-2">|</span>
                            <i class="fas fa-heart me-1"></i><span id="quote-likes">0</span> likes
                        </small>
                    </div>
                </div>
                <div class="quote-actions">
                    <button class="btn btn-primary" id="new-quote-btn" aria-label="Generate new quote">
                        <i class="fas fa-magic me-2"></i>New Quote
                    </button>
                    <div class="btn-group">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="fas fa-tags"></i>
                        </span>
                        <select class="form-select border-start-0" id="category-select" aria-label="Category filter">
                            <option value=""><i class="fas fa-list"></i> All Categories</option>
                        </select>
                    </div>
                    <button class="btn btn-outline-secondary" id="copy-quote-btn" aria-label="Copy quote">
                        <i class="fas fa-clipboard me-2"></i>Copy
                    </button>
                    <button class="btn btn-outline-danger" id="like-quote-btn" aria-label="Like quote">
                        <i class="far fa-heart me-2"></i>Like
                    </button>
                    <button class="btn btn-outline-warning" id="download-quote-btn" aria-label="Download quote as image">
                        <i class="fas fa-download me-2"></i>Download
                    </button>
                    <div class="btn-group" role="group" aria-label="Share options">
                        <a href="https://twitter.com/intent/tweet?text=<?php echo $encoded_quote; ?>" class="btn btn-outline-info" id="share-twitter" target="_blank" rel="noopener" aria-label="Share on Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $encoded_quote; ?>" class="btn btn-outline-primary" id="share-facebook" target="_blank" rel="noopener" aria-label="Share on Facebook">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="https://api.whatsapp.com/send?text=<?php echo $encoded_quote; ?>" class="btn btn-outline-success" id="share-whatsapp" target="_blank" rel="noopener" aria-label="Share on WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . $_SERVER['REQUEST_URI']); ?>" class="btn btn-outline-info" target="_blank" rel="noopener" aria-label="Share on LinkedIn">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    </div>
                    <button class="btn btn-outline-secondary" id="quick-font-btn" aria-label="Quick font selector">
                        <i class="fas fa-font me-2"></i>Font
                    </button>
                </div>
            </div>

            <!-- Favorites Tab -->
            <div class="tab-pane fade" id="favorites" role="tabpanel" aria-labelledby="favorites-tab">
                <div id="favorites-content">
                    <div class="text-center py-5">
                        <i class="fas fa-heart fa-3x text-muted mb-3"></i>
                        <h4>Your Favorite Quotes</h4>
                        <p class="text-muted">Quotes you've liked will appear here.</p>
                        <div class="btn-group">
                            <button class="btn btn-outline-primary" id="clear-favorites-btn">
                                <i class="fas fa-trash me-2"></i>Clear All
                            </button>
                            <button class="btn btn-outline-success" id="export-favorites-btn-tab">
                                <i class="fas fa-download me-2"></i>Export
                            </button>
                            <button class="btn btn-outline-info" id="share-favorites-btn">
                                <i class="fas fa-share me-2"></i>Share
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search Results Tab -->
            <div class="tab-pane fade" id="search-results" role="tabpanel" aria-labelledby="search-results-tab">
                <div id="search-results-content">
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Your search results will appear here.</p>
                    </div>
                </div>
            </div>

            <!-- Settings Tab -->
            <div class="tab-pane fade" id="settings" role="tabpanel" aria-labelledby="settings-tab">
                <div class="settings-container">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5><i class="fas fa-cog me-2"></i>Display Settings</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Auto-play Interval (seconds)</label>
                                        <input type="range" class="form-range" id="auto-play-interval" min="5" max="30" value="10">
                                        <small class="text-muted">Current: <span id="interval-value">10</span> seconds</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Quote Font Size</label>
                                        <select class="form-select" id="font-size-select">
                                            <option value="small">Small</option>
                                            <option value="medium" selected>Medium</option>
                                            <option value="large">Large</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="show-timestamp">
                                            <label class="form-check-label" for="show-timestamp">
                                                Show quote timestamp
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="auto-save-favorites">
                                            <label class="form-check-label" for="auto-save-favorites">
                                                Auto-save liked quotes
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Quote Background Color</label>
                                        <input type="color" class="form-control form-control-color" id="quote-bg-color-picker" value="#ffffff" title="Choose background color">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5><i class="fas fa-font me-2"></i>Font Settings</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Quote Font Family</label>
                                        <select class="form-select" id="font-family-select">
                                            <option value="merriweather">Merriweather (Serif)</option>
                                            <option value="poppins">Poppins (Local)</option>
                                            <option value="lato">Lato (Sans-serif)</option>
                                            <option value="georgia">Georgia (Serif)</option>
                                            <option value="times">Times New Roman (Serif)</option>
                                            <option value="arial">Arial (Sans-serif)</option>
                                            <option value="helvetica">Helvetica (Sans-serif)</option>
                                            <option value="roboto">Roboto (Sans-serif)</option>
                                            <option value="open-sans">Open Sans (Sans-serif)</option>
                                            <option value="playfair">Playfair Display (Serif)</option>
                                            <option value="montserrat">Montserrat (Sans-serif)</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Font Weight</label>
                                        <select class="form-select" id="font-weight-select">
                                            <option value="normal">Normal (400)</option>
                                            <option value="medium">Medium (500)</option>
                                            <option value="semibold">Semi Bold (600)</option>
                                            <option value="bold" selected>Bold (700)</option>
                                            <option value="extrabold">Extra Bold (800)</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Font Style</label>
                                        <select class="form-select" id="font-style-select">
                                            <option value="normal">Normal</option>
                                            <option value="italic" selected>Italic</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Font Preview</label>
                                        <div id="font-preview-container">
                                            <div class="font-preview selected" data-font="merriweather">
                                                <div class="font-preview-name">Merriweather</div>
                                                <div class="font-preview-text font-merriweather font-weight-bold font-style-italic">"The best way to predict the future is to create it."</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="alert alert-info">
                                            <small>
                                                <i class="fas fa-info-circle me-1"></i>
                                                <strong>Font Information:</strong><br>
                                                • <span class="text-success"><i class="fas fa-download me-1"></i>Poppins</span> - Local font (fastest loading)<br>
                                                • <span class="text-primary"><i class="fas fa-globe me-1"></i>Other fonts</span> - Web fonts (Google Fonts)
                                            </small>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div id="font-recommendation" class="alert alert-warning" style="display: none;">
                                            <small>
                                                <i class="fas fa-lightbulb me-1"></i>
                                                <strong>Font Recommendation:</strong><br>
                                                <span id="recommendation-text"></span>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5><i class="fas fa-database me-2"></i>Data Management</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">Export Format</label>
                                        <select class="form-select" id="export-format">
                                            <option value="json">JSON</option>
                                            <option value="csv">CSV</option>
                                            <option value="txt">Plain Text</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-outline-primary w-100" id="backup-data-btn">
                                            <i class="fas fa-save me-2"></i>Backup All Data
                                        </button>
                                    </div>
                                    <div class="mb-3">
                                        <button class="btn btn-outline-warning w-100" id="reset-data-btn">
                                            <i class="fas fa-undo me-2"></i>Reset All Data
                                        </button>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="analytics-enabled">
                                            <label class="form-check-label" for="analytics-enabled">
                                                Enable usage analytics
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="mb-3"><i class="fas fa-heart text-danger me-2"></i>Inspirational Quote Generator</h5>
                    <p class="text-muted mb-0"><i class="fas fa-lightbulb me-2"></i>Discover wisdom, motivation, and inspiration through carefully curated quotes from great minds.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="social-links">
                        <a href="#" class="btn btn-outline-primary btn-sm me-2" title="Follow us on Twitter" aria-label="Follow us on Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="btn btn-outline-primary btn-sm me-2" title="Like us on Facebook" aria-label="Like us on Facebook">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="btn btn-outline-primary btn-sm me-2" title="Follow us on Instagram" aria-label="Follow us on Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="btn btn-outline-primary btn-sm" title="Connect on LinkedIn" aria-label="Connect on LinkedIn">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    </div>
                    <p class="text-muted mt-2 mb-0"><i class="fas fa-copyright me-1"></i>2024 RSKWORLD.IN - All rights reserved</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Import Modal -->
    <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel">
                        <i class="fas fa-file-import me-2"></i>Import Custom Quotes
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="importFile" class="form-label">Select JSON file with quotes</label>
                        <input class="form-control" type="file" id="importFile" accept=".json">
                        <div class="form-text">File should contain an array of objects with 'text' and 'author' properties.</div>
                    </div>
                    <div class="mb-3">
                        <label for="importText" class="form-label">Or paste JSON directly</label>
                        <textarea class="form-control" id="importText" rows="5" placeholder='[{"text": "Your quote here", "author": "Author Name"}]'></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="importQuotesBtn">
                        <i class="fas fa-upload me-2"></i>Import Quotes
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Modal -->
    <div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exportModalLabel">
                        <i class="fas fa-file-export me-2"></i>Export Favorites
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="exportFormat" class="form-label">Export Format</label>
                        <select class="form-select" id="exportFormat">
                            <option value="json">JSON</option>
                            <option value="csv">CSV</option>
                            <option value="txt">Plain Text</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="includeMetadata" checked>
                            <label class="form-check-label" for="includeMetadata">
                                Include metadata (date added, etc.)
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success" id="exportQuotesBtn">
                        <i class="fas fa-download me-2"></i>Export
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Font Selector Modal -->
    <div class="modal fade" id="quickFontModal" tabindex="-1" aria-labelledby="quickFontModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="quickFontModalLabel">
                        <i class="fas fa-font me-2"></i>Quick Font Selector
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="mb-3">Font Family</h6>
                            <div id="quick-font-family-container">
                                <!-- Font family options will be populated here -->
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="mb-3">Font Weight & Style</h6>
                            <div class="mb-3">
                                <label class="form-label">Weight</label>
                                <select class="form-select" id="quick-font-weight">
                                    <option value="normal">Normal (400)</option>
                                    <option value="medium">Medium (500)</option>
                                    <option value="semibold">Semi Bold (600)</option>
                                    <option value="bold" selected>Bold (700)</option>
                                    <option value="extrabold">Extra Bold (800)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Style</label>
                                <select class="form-select" id="quick-font-style">
                                    <option value="normal">Normal</option>
                                    <option value="italic" selected>Italic</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h6 class="mb-3">Live Preview</h6>
                        <div class="quote-container">
                            <div class="quote-icon mb-3">
                                <i class="fas fa-quote-left fa-2x text-primary"></i>
                            </div>
                            <div id="quick-font-preview-text" class="font-merriweather font-weight-bold font-style-italic">"The best way to predict the future is to create it."</div>
                            <div class="mt-3"><i class="fas fa-user me-2"></i>— Peter Drucker</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="apply-quick-font">
                        <i class="fas fa-check me-2"></i>Apply Font
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script>
        window.ALL_QUOTES = <?php echo json_encode($all_quotes ?? []); ?>;

        document.addEventListener('DOMContentLoaded', function() {
            const quotes = window.ALL_QUOTES || [];

            const quoteTextEl = document.getElementById('quote-text');
            const quoteAuthorEl = document.getElementById('quote-author');
            const categorySelect = document.getElementById('category-select');
            const browseContent = document.getElementById('browse-content');
            const searchInput = document.getElementById('search-input');
            const searchButton = document.getElementById('search-button');
            const searchResultsTab = document.getElementById('search-results-tab');
            const searchResultsContent = document.getElementById('search-results-content');

            // Animation helper functions
            function animateElement(element, animation, duration = 1000) {
                element.style.animation = `${animation} ${duration}ms var(--bounce-timing)`;
                setTimeout(() => {
                    element.style.animation = '';
                }, duration);
            }

            function addLoadingState(button) {
                const originalText = button.innerHTML;
                button.innerHTML = '<span class="loading"></span> Loading...';
                button.disabled = true;
                return () => {
                    button.innerHTML = originalText;
                    button.disabled = false;
                };
            }

            function addSuccessAnimation(element) {
                element.classList.add('success-animation');
                setTimeout(() => {
                    element.classList.remove('success-animation');
                }, 600);
            }

            // Dynamic icon color functions
            const iconColors = [
                'icon-color-primary', 'icon-color-secondary', 'icon-color-success', 
                'icon-color-danger', 'icon-color-warning', 'icon-color-info', 
                'icon-color-purple', 'icon-color-pink', 'icon-color-orange', 
                'icon-color-teal', 'icon-color-indigo', 'icon-color-cyan'
            ];

            function getRandomIconColor() {
                return iconColors[Math.floor(Math.random() * iconColors.length)];
            }

            function getIconColorByQuery(query) {
                const queryLower = query.toLowerCase();
                
                // Define color mappings based on keywords and categories
                const colorMappings = {
                    // Love and relationships
                    'love': 'icon-color-pink',
                    'heart': 'icon-color-pink',
                    'romance': 'icon-color-pink',
                    'friendship': 'icon-color-pink',
                    'friend': 'icon-color-pink',
                    'relationship': 'icon-color-pink',
                    
                    // Success and achievement
                    'success': 'icon-color-success',
                    'win': 'icon-color-success',
                    'achieve': 'icon-color-success',
                    'victory': 'icon-color-success',
                    'triumph': 'icon-color-success',
                    
                    // Motivation and energy
                    'motivation': 'icon-color-orange',
                    'inspire': 'icon-color-orange',
                    'energy': 'icon-color-orange',
                    'passion': 'icon-color-orange',
                    'drive': 'icon-color-orange',
                    
                    // Wisdom and knowledge
                    'wisdom': 'icon-color-indigo',
                    'knowledge': 'icon-color-indigo',
                    'learn': 'icon-color-indigo',
                    'education': 'icon-color-indigo',
                    'intelligence': 'icon-color-indigo',
                    
                    // Peace and calm
                    'peace': 'icon-color-teal',
                    'calm': 'icon-color-teal',
                    'tranquil': 'icon-color-teal',
                    'serenity': 'icon-color-teal',
                    'mindfulness': 'icon-color-teal',
                    
                    // Courage and strength
                    'courage': 'icon-color-danger',
                    'brave': 'icon-color-danger',
                    'strength': 'icon-color-danger',
                    'bold': 'icon-color-danger',
                    'fearless': 'icon-color-danger',
                    
                    // Happiness and joy
                    'happiness': 'icon-color-warning',
                    'joy': 'icon-color-warning',
                    'smile': 'icon-color-warning',
                    'laugh': 'icon-color-warning',
                    'cheerful': 'icon-color-warning',
                    
                    // Hope and dreams
                    'hope': 'icon-color-cyan',
                    'dream': 'icon-color-cyan',
                    'future': 'icon-color-cyan',
                    'aspire': 'icon-color-cyan',
                    'vision': 'icon-color-cyan',
                    
                    // Life and experience
                    'life': 'icon-color-primary',
                    'live': 'icon-color-primary',
                    'experience': 'icon-color-primary',
                    'journey': 'icon-color-primary',
                    'adventure': 'icon-color-primary',
                    
                    // Category-specific mappings
                    'adventure': 'icon-color-orange',
                    'change': 'icon-color-purple',
                    'creativity': 'icon-color-pink',
                    'dreams': 'icon-color-cyan',
                    'forgiveness': 'icon-color-teal',
                    'gratitude': 'icon-color-warning',
                    'growth': 'icon-color-success',
                    'humor': 'icon-color-warning',
                    'inspiration': 'icon-color-orange',
                    'kindness': 'icon-color-pink',
                    'leadership': 'icon-color-indigo',
                    'learning': 'icon-color-indigo',
                    'nature': 'icon-color-success',
                    'perseverance': 'icon-color-danger',
                    'positivity': 'icon-color-warning',
                    'resilience': 'icon-color-danger',
                    'simplicity': 'icon-color-teal',
                    'time': 'icon-color-cyan'
                };

                // Check for exact matches first
                for (const [keyword, color] of Object.entries(colorMappings)) {
                    if (queryLower.includes(keyword)) {
                        return color;
                    }
                }

                // If no match found, return random color
                return getRandomIconColor();
            }

            function updateIconColors(query = '') {
                const icons = document.querySelectorAll('i');
                const colorClass = query ? getIconColorByQuery(query) : getRandomIconColor();
                
                icons.forEach(icon => {
                    // Remove existing color classes
                    iconColors.forEach(colorClass => {
                        icon.classList.remove(colorClass);
                    });
                    
                    // Add new color class
                    icon.classList.add(colorClass);
                });
            }

            function startRandomIconColorChange() {
                setInterval(() => {
                    updateIconColors();
                }, 5000); // Change colors every 5 seconds
            }

            // Favorites functionality
            let favorites = JSON.parse(localStorage.getItem('favorites') || '[]');
            let todayQuotes = JSON.parse(localStorage.getItem('todayQuotes') || '[]');
            let currentQuote = null;

            function addToFavorites(quote) {
                const quoteId = `${quote.text}-${quote.author}`;
                if (!favorites.find(f => `${f.text}-${f.author}` === quoteId)) {
                    favorites.push({
                        ...quote,
                        addedAt: new Date().toISOString(),
                        id: quoteId
                    });
                    localStorage.setItem('favorites', JSON.stringify(favorites));
                    updateFavoritesCount();
                    showNotification('Quote added to favorites!', 'success');
                }
            }

            function removeFromFavorites(quoteId) {
                favorites = favorites.filter(f => f.id !== quoteId);
                localStorage.setItem('favorites', JSON.stringify(favorites));
                updateFavoritesCount();
                loadFavorites();
                showNotification('Quote removed from favorites!', 'info');
            }

            function updateFavoritesCount() {
                const favoritesTab = document.getElementById('favorites-tab');
                const count = favorites.length;
                if (count > 0) {
                    favoritesTab.innerHTML = `<i class="fas fa-heart me-2"></i>Favorites <span class="badge bg-danger ms-1">${count}</span>`;
                } else {
                    favoritesTab.innerHTML = `<i class="fas fa-heart me-2"></i>Favorites`;
                }
            }

            function loadFavorites() {
                const favoritesContent = document.getElementById('favorites-content');
                if (favorites.length === 0) {
                    favoritesContent.innerHTML = `
                        <div class="text-center py-5">
                            <i class="fas fa-heart fa-3x text-muted mb-3"></i>
                            <h4>No Favorite Quotes Yet</h4>
                            <p class="text-muted">Like some quotes to see them here!</p>
                        </div>
                    `;
                    return;
                }

                let favoritesHtml = `<div class="row row-cols-1 row-cols-md-2 g-4">`;
                favorites.forEach(quote => {
                    const encoded = encodeURIComponent(`"${quote.text}" — ${quote.author}`);
                    favoritesHtml += `
                        <div class="col">
                            <div class="card h-100 shadow-sm favorite-quote">
                                <div class="card-body">
                                    <div class="quote-icon mb-2">
                                        <i class="fas fa-quote-left text-primary"></i>
                                    </div>
                                    <p class="card-text">"${quote.text}"</p>
                                    <p class="card-subtitle text-muted mb-2"><i class="fas fa-user me-1"></i>— ${quote.author}</p>
                                    <small class="text-muted d-block mb-3">
                                        <i class="fas fa-calendar me-1"></i>Added: ${new Date(quote.addedAt).toLocaleDateString()}
                                    </small>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-outline-secondary btn-copy-quote" data-quote="${quote.text}" data-author="${quote.author}" aria-label="Copy quote">
                                            <i class="fas fa-clipboard"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger remove-favorite" data-id="${quote.id}" aria-label="Remove from favorites">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        <a class="btn btn-sm btn-outline-info" href="https://twitter.com/intent/tweet?text=${encoded}" target="_blank" rel="noopener" aria-label="Share on Twitter">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                        <a class="btn btn-sm btn-outline-primary" href="https://www.facebook.com/sharer/sharer.php?u=${encoded}" target="_blank" rel="noopener" aria-label="Share on Facebook">
                                            <i class="fab fa-facebook"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
                favoritesHtml += `</div>`;
                favoritesContent.innerHTML = favoritesHtml;
            }

            // Voice search functionality
            function initVoiceSearch() {
                if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
                    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
                    const recognition = new SpeechRecognition();
                    recognition.continuous = false;
                    recognition.interimResults = false;
                    recognition.lang = 'en-US';

                    recognition.onstart = () => {
                        const voiceBtn = document.getElementById('voice-search-btn');
                        voiceBtn.classList.add('listening');
                        voiceBtn.innerHTML = '<i class="fas fa-microphone-slash"></i>';
                        showNotification('Listening... Speak now!', 'info');
                    };

                    recognition.onresult = (event) => {
                        const transcript = event.results[0][0].transcript;
                        document.getElementById('search-input').value = transcript;
                        performSearch(transcript);
                    };

                    recognition.onend = () => {
                        const voiceBtn = document.getElementById('voice-search-btn');
                        voiceBtn.classList.remove('listening');
                        voiceBtn.innerHTML = '<i class="fas fa-microphone"></i>';
                    };

                    recognition.onerror = (event) => {
                        showNotification('Voice recognition error. Please try again.', 'error');
                        const voiceBtn = document.getElementById('voice-search-btn');
                        voiceBtn.classList.remove('listening');
                        voiceBtn.innerHTML = '<i class="fas fa-microphone"></i>';
                    };

                    document.getElementById('voice-search-btn').addEventListener('click', () => {
                        recognition.start();
                    });
                } else {
                    document.getElementById('voice-search-btn').style.display = 'none';
                }
            }

            // Download quote as image
            function downloadQuoteAsImage() {
                const quoteContainer = document.getElementById('quote-display');
                const downloadBtn = document.getElementById('download-quote-btn');
                
                downloadBtn.classList.add('downloading');
                downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generating...';
                
                html2canvas(quoteContainer, {
                    backgroundColor: document.body.classList.contains('dark-mode') ? '#121212' : '#ffffff',
                    scale: 2,
                    useCORS: true
                }).then(canvas => {
                    const link = document.createElement('a');
                    link.download = `quote-${Date.now()}.png`;
                    link.href = canvas.toDataURL();
                    link.click();
                    
                    downloadBtn.classList.remove('downloading');
                    downloadBtn.innerHTML = '<i class="fas fa-download me-2"></i>Download';
                    showNotification('Quote downloaded successfully!', 'success');
                }).catch(error => {
                    downloadBtn.classList.remove('downloading');
                    downloadBtn.innerHTML = '<i class="fas fa-download me-2"></i>Download';
                    showNotification('Download failed. Please try again.', 'error');
                });
            }

            // Statistics functionality
            function updateStats() {
                const uniqueAuthors = [...new Set(quotes.map(q => q.author))];
                const today = new Date().toDateString();
                
                if (!todayQuotes.includes(today)) {
                    todayQuotes.push(today);
                    localStorage.setItem('todayQuotes', JSON.stringify(todayQuotes));
                }

                document.getElementById('total-quotes').textContent = quotes.length;
                document.getElementById('total-categories').textContent = categories.length;
                document.getElementById('total-authors').textContent = uniqueAuthors.length;
                document.getElementById('today-quotes').textContent = todayQuotes.length;
            }

            // Font usage tracking
            function trackFontUsage(fontFamily) {
                let fontStats = JSON.parse(localStorage.getItem('fontStats') || '{}');
                fontStats[fontFamily] = (fontStats[fontFamily] || 0) + 1;
                localStorage.setItem('fontStats', JSON.stringify(fontStats));
            }

            function getMostUsedFont() {
                const fontStats = JSON.parse(localStorage.getItem('fontStats') || '{}');
                let mostUsed = 'merriweather';
                let maxUsage = 0;
                
                Object.entries(fontStats).forEach(([font, usage]) => {
                    if (usage > maxUsage) {
                        maxUsage = usage;
                        mostUsed = font;
                    }
                });
                
                return mostUsed;
            }

            function showFontRecommendation() {
                const mostUsed = getMostUsedFont();
                const currentFont = document.getElementById('font-family-select').value;
                const recommendationDiv = document.getElementById('font-recommendation');
                const recommendationText = document.getElementById('recommendation-text');
                if (mostUsed && mostUsed !== currentFont && fontConfigs[mostUsed]) {
                    recommendationText.innerHTML = `You often use <b>${fontConfigs[mostUsed].name}</b>. Consider switching to it for consistency!`;
                    recommendationDiv.style.display = '';
                } else {
                    recommendationDiv.style.display = 'none';
                }
            }

            // Notification system
            function showNotification(message, type = 'info') {
                const notification = document.createElement('div');
                notification.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed`;
                notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                notification.innerHTML = `
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.remove();
                    }
                }, 5000);
            }

            // Auto-play functionality
            let autoPlayInterval = null;
            let autoPlayProgress = null;
            let isAutoPlaying = false;

            function startAutoPlay() {
                const interval = parseInt(document.getElementById('auto-play-interval').value) * 1000;
                const autoPlayBtn = document.getElementById('auto-play-btn');
                
                isAutoPlaying = true;
                autoPlayBtn.classList.add('auto-playing');
                autoPlayBtn.innerHTML = '<i class="fas fa-pause me-2"></i>Stop Auto';
                
                // Add progress bar
                const progressContainer = document.createElement('div');
                progressContainer.className = 'auto-play-progress';
                progressContainer.innerHTML = '<div class="auto-play-progress-bar" style="width: 0%"></div>';
                document.getElementById('quote-display').appendChild(progressContainer);
                
                autoPlayProgress = progressContainer.querySelector('.auto-play-progress-bar');
                
                function updateProgress() {
                    const elapsed = Date.now() - startTime;
                    const progress = (elapsed / interval) * 100;
                    autoPlayProgress.style.width = Math.min(progress, 100) + '%';
                }
                
                const startTime = Date.now();
                const progressInterval = setInterval(updateProgress, 100);
                
                autoPlayInterval = setInterval(() => {
                    loadRandomQuote();
                    startTime = Date.now();
                    autoPlayProgress.style.width = '0%';
                }, interval);
                
                showNotification('Auto-play started!', 'success');
            }

            function stopAutoPlay() {
                if (autoPlayInterval) {
                    clearInterval(autoPlayInterval);
                    autoPlayInterval = null;
                }
                
                const autoPlayBtn = document.getElementById('auto-play-btn');
                isAutoPlaying = false;
                autoPlayBtn.classList.remove('auto-playing');
                autoPlayBtn.innerHTML = '<i class="fas fa-play me-2"></i>Auto Play';
                
                // Remove progress bar
                const progressBar = document.querySelector('.auto-play-progress');
                if (progressBar) {
                    progressBar.remove();
                }
                
                showNotification('Auto-play stopped!', 'info');
            }

            // Daily and hourly quotes
            function getDailyQuote() {
                const today = new Date().toDateString();
                const seed = today.split('').reduce((a, b) => a + b.charCodeAt(0), 0);
                const dailyIndex = seed % quotes.length;
                const dailyQuote = quotes[dailyIndex];
                
                currentQuote = {
                    ...dailyQuote,
                    id: `${dailyQuote.text}-${dailyQuote.author}`
                };
                
                quoteTextEl.textContent = dailyQuote.text;
                quoteAuthorEl.textContent = `— ${dailyQuote.author}`;
                updateShareLinks(dailyQuote.text, dailyQuote.author);
                
                document.getElementById('quote-timestamp').textContent = new Date().toLocaleString();
                showNotification('Daily quote loaded!', 'success');
            }

            function getHourlyQuote() {
                const now = new Date();
                const hour = now.getHours();
                const seed = (now.toDateString() + hour).split('').reduce((a, b) => a + b.charCodeAt(0), 0);
                const hourlyIndex = seed % quotes.length;
                const hourlyQuote = quotes[hourlyIndex];
                
                currentQuote = {
                    ...hourlyQuote,
                    id: `${hourlyQuote.text}-${hourlyQuote.author}`
                };
                
                quoteTextEl.textContent = hourlyQuote.text;
                quoteAuthorEl.textContent = `— ${hourlyQuote.author}`;
                updateShareLinks(hourlyQuote.text, hourlyQuote.author);
                
                document.getElementById('quote-timestamp').textContent = new Date().toLocaleString();
                showNotification('Hourly quote loaded!', 'success');
            }

            // Import/Export functionality
            function exportFavorites(format = 'json', includeMetadata = true) {
                if (favorites.length === 0) {
                    showNotification('No favorites to export!', 'warning');
                    return;
                }

                let data, filename, mimeType;

                switch (format) {
                    case 'json':
                        data = includeMetadata ? JSON.stringify(favorites, null, 2) : 
                               JSON.stringify(favorites.map(f => ({ text: f.text, author: f.author })), null, 2);
                        filename = `favorites-${Date.now()}.json`;
                        mimeType = 'application/json';
                        break;
                    case 'csv':
                        const csvData = includeMetadata ? 
                            ['text,author,addedAt\n'] :
                            ['text,author\n'];
                        
                        favorites.forEach(quote => {
                            if (includeMetadata) {
                                csvData.push(`"${quote.text}","${quote.author}","${quote.addedAt}"\n`);
                            } else {
                                csvData.push(`"${quote.text}","${quote.author}"\n`);
                            }
                        });
                        
                        data = csvData.join('');
                        filename = `favorites-${Date.now()}.csv`;
                        mimeType = 'text/csv';
                        break;
                    case 'txt':
                        data = favorites.map(quote => 
                            `"${quote.text}" — ${quote.author}${includeMetadata ? ` (Added: ${new Date(quote.addedAt).toLocaleDateString()})` : ''}`
                        ).join('\n\n');
                        filename = `favorites-${Date.now()}.txt`;
                        mimeType = 'text/plain';
                        break;
                }

                const blob = new Blob([data], { type: mimeType });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = filename;
                link.click();
                URL.revokeObjectURL(url);
                
                showNotification(`Favorites exported as ${format.toUpperCase()}!`, 'success');
            }

            function importQuotes(fileContent) {
                try {
                    const importedQuotes = JSON.parse(fileContent);
                    
                    if (!Array.isArray(importedQuotes)) {
                        throw new Error('Data must be an array');
                    }
                    
                    const validQuotes = importedQuotes.filter(quote => 
                        quote.text && quote.author && 
                        typeof quote.text === 'string' && 
                        typeof quote.author === 'string'
                    );
                    
                    if (validQuotes.length === 0) {
                        throw new Error('No valid quotes found');
                    }
                    
                    // Add imported quotes to favorites
                    validQuotes.forEach(quote => {
                        const quoteId = `${quote.text}-${quote.author}`;
                        if (!favorites.find(f => f.id === quoteId)) {
                            favorites.push({
                                ...quote,
                                addedAt: new Date().toISOString(),
                                id: quoteId
                            });
                        }
                    });
                    
                    localStorage.setItem('favorites', JSON.stringify(favorites));
                    updateFavoritesCount();
                    loadFavorites();
                    
                    showNotification(`${validQuotes.length} quotes imported successfully!`, 'success');
                } catch (error) {
                    showNotification(`Import failed: ${error.message}`, 'error');
                }
            }

            // Font management functionality
            const fontConfigs = {
                'merriweather': { name: 'Merriweather', class: 'font-merriweather' },
                'poppins': { name: 'Poppins', class: 'font-poppins' },
                'lato': { name: 'Lato', class: 'font-lato' },
                'georgia': { name: 'Georgia', class: 'font-georgia' },
                'times': { name: 'Times New Roman', class: 'font-times' },
                'arial': { name: 'Arial', class: 'font-arial' },
                'helvetica': { name: 'Helvetica', class: 'font-helvetica' },
                'roboto': { name: 'Roboto', class: 'font-roboto' },
                'open-sans': { name: 'Open Sans', class: 'font-open-sans' },
                'playfair': { name: 'Playfair Display', class: 'font-playfair' },
                'montserrat': { name: 'Montserrat', class: 'font-montserrat' }
            };

            function updateFontPreview() {
                const fontFamily = document.getElementById('font-family-select').value;
                const fontWeight = document.getElementById('font-weight-select').value;
                const fontStyle = document.getElementById('font-style-select').value;
                
                const previewContainer = document.getElementById('font-preview-container');
                const fontConfig = fontConfigs[fontFamily];
                
                if (fontConfig) {
                    previewContainer.innerHTML = `
                        <div class="font-preview selected" data-font="${fontFamily}">
                            <div class="font-preview-name">${fontConfig.name}</div>
                            <div class="font-preview-text ${fontConfig.class} font-weight-${fontWeight} font-style-${fontStyle}">"The best way to predict the future is to create it."</div>
                        </div>
                    `;
                }
            }

            function applyFontSettings() {
                const fontFamily = document.getElementById('font-family-select').value;
                const fontWeight = document.getElementById('font-weight-select').value;
                const fontStyle = document.getElementById('font-style-select').value;
                
                const quoteText = document.getElementById('quote-text');
                const fontConfig = fontConfigs[fontFamily];
                
                if (quoteText && fontConfig) {
                    // Remove all existing font classes
                    Object.values(fontConfigs).forEach(config => {
                        quoteText.classList.remove(config.class);
                    });
                    quoteText.classList.remove('font-weight-light', 'font-weight-normal', 'font-weight-medium', 'font-weight-semibold', 'font-weight-bold', 'font-weight-extrabold');
                    quoteText.classList.remove('font-style-normal', 'font-style-italic');
                    
                    // Add new font classes
                    quoteText.classList.add(fontConfig.class, `font-weight-${fontWeight}`, `font-style-${fontStyle}`);
                    
                    // Show font loading indicator for web fonts
                    if (fontFamily !== 'poppins') {
                        showFontLoadingIndicator(fontFamily);
                    }
                }
            }

            function showFontLoadingIndicator(fontFamily) {
                const quoteText = document.getElementById('quote-text');
                if (quoteText) {
                    // Add a subtle loading animation
                    quoteText.style.opacity = '0.7';
                    quoteText.style.transition = 'opacity 0.3s ease';
                    
                    // Check if font is loaded
                    setTimeout(() => {
                        quoteText.style.opacity = '1';
                    }, 500);
                }
            }

            // Settings functionality
            function loadSettings() {
                const settings = JSON.parse(localStorage.getItem('settings') || '{}');
                
                document.getElementById('auto-play-interval').value = settings.autoPlayInterval || 10;
                document.getElementById('interval-value').textContent = settings.autoPlayInterval || 10;
                document.getElementById('font-size-select').value = settings.fontSize || 'medium';
                document.getElementById('show-timestamp').checked = settings.showTimestamp !== false;
                document.getElementById('auto-save-favorites').checked = settings.autoSaveFavorites !== false;
                document.getElementById('analytics-enabled').checked = settings.analyticsEnabled || false;
                
                // Load font settings
                document.getElementById('font-family-select').value = settings.fontFamily || 'merriweather';
                document.getElementById('font-weight-select').value = settings.fontWeight || 'bold';
                document.getElementById('font-style-select').value = settings.fontStyle || 'italic';
                
                // Apply settings
                applySettings();
                updateFontPreview();
                showFontRecommendation();
            }

            function saveSettings() {
                const settings = {
                    autoPlayInterval: parseInt(document.getElementById('auto-play-interval').value),
                    fontSize: document.getElementById('font-size-select').value,
                    showTimestamp: document.getElementById('show-timestamp').checked,
                    autoSaveFavorites: document.getElementById('auto-save-favorites').checked,
                    analyticsEnabled: document.getElementById('analytics-enabled').checked,
                    fontFamily: document.getElementById('font-family-select').value,
                    fontWeight: document.getElementById('font-weight-select').value,
                    fontStyle: document.getElementById('font-style-select').value
                };
                
                localStorage.setItem('settings', JSON.stringify(settings));
                applySettings();
                applyFontSettings();
                
                // Track font usage
                trackFontUsage(settings.fontFamily);
                
                showNotification('Settings saved!', 'success');
            }

            function applySettings() {
                const fontSize = document.getElementById('font-size-select').value;
                const showTimestamp = document.getElementById('show-timestamp').checked;
                
                // Apply font size
                document.body.classList.remove('font-size-small', 'font-size-medium', 'font-size-large');
                document.body.classList.add(`font-size-${fontSize}`);
                
                // Apply timestamp visibility
                if (showTimestamp) {
                    document.body.classList.remove('timestamp-hidden');
                } else {
                    document.body.classList.add('timestamp-hidden');
                }
                
                // Apply font settings
                applyFontSettings();
            }

            // Backup and reset functionality
            function backupAllData() {
                const backupData = {
                    favorites: favorites,
                    todayQuotes: todayQuotes,
                    settings: JSON.parse(localStorage.getItem('settings') || '{}'),
                    timestamp: new Date().toISOString()
                };
                
                const data = JSON.stringify(backupData, null, 2);
                const blob = new Blob([data], { type: 'application/json' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = `quote-generator-backup-${Date.now()}.json`;
                link.click();
                URL.revokeObjectURL(url);
                
                showNotification('All data backed up successfully!', 'success');
            }

            function resetAllData() {
                if (confirm('Are you sure you want to reset all data? This cannot be undone!')) {
                    localStorage.clear();
                    favorites = [];
                    todayQuotes = [];
                    
                    updateFavoritesCount();
                    loadFavorites();
                    loadSettings();
                    
                    showNotification('All data has been reset!', 'info');
                }
            }

            // --- Data Processing ---
            const quotesByCategory = {};
            quotes.forEach(quote => {
                if (!quotesByCategory[quote.category]) {
                    quotesByCategory[quote.category] = [];
                }
                quotesByCategory[quote.category].push(quote);
            });
            const categories = Object.keys(quotesByCategory).sort();

            // --- Functions ---

            function updateShareLinks(text, author) {
                const quote = `"${text}" — ${author}`;
                const encodedQuote = encodeURIComponent(quote);
                document.getElementById('share-twitter').href = `https://twitter.com/intent/tweet?text=${encodedQuote}`;
                document.getElementById('share-facebook').href = `https://www.facebook.com/sharer/sharer.php?u=${encodedQuote}`;
                document.getElementById('share-whatsapp').href = `https://api.whatsapp.com/send?text=${encodedQuote}`;
            }

            function populateCategoryDropdown() {
                categories.forEach(category => {
                    const option = document.createElement('option');
                    option.value = category;
                    option.textContent = `📁 ${category.charAt(0).toUpperCase() + category.slice(1)}`;
                    categorySelect.appendChild(option);
                });
            }

            // --- Browse All Tab Permission Alert ---
            function renderBrowseAllPermissionAlert() {
                const userQuotes = getUserQuotes();
                const browseContent = document.getElementById('browse-content');
                if (!browseContent) return;
                let alertId = 'browse-all-permission-alert';
                let existing = document.getElementById(alertId);
                if (userQuotes.length >= 20) {
                    if (!existing) {
                        const alert = document.createElement('div');
                        alert.className = 'alert alert-warning mb-3';
                        alert.id = alertId;
                        alert.innerHTML = 'You have reached the maximum of 20 custom quotes. Please delete one to add more.';
                        browseContent.parentElement.insertBefore(alert, browseContent);
                    }
                } else if (existing) {
                    existing.remove();
                }
            }
            // Call this after rendering browse content
            const origLoadAllQuotes = loadAllQuotes;
            window.loadAllQuotes = function() {
                origLoadAllQuotes.apply(this, arguments);
                renderBrowseAllPermissionAlert();
                enforceBrowseAllLimit();
            };

            function loadAllQuotes() {
                if (quotes.length === 0) {
                    browseContent.innerHTML = `<div class="alert alert-info">No quotes found.</div>`;
                    return;
                }

                let tabsHtml = '<ul class="nav nav-tabs mb-4" id="categoryTabs" role="tablist">';
                let tabContentHtml = '<div class="tab-content" id="categoryContents">';
                let firstTab = true;

                for (const category of categories) {
                    const tabId = `${category}-tab`;
                    const paneId = `${category}-pane`;
                    const activeClass = firstTab ? 'active' : '';
                    const showClass = firstTab ? 'show active' : '';
                    
                    tabsHtml += `
                        <li class="nav-item" role="presentation">
                            <button class="nav-link ${activeClass}" id="${tabId}" data-bs-toggle="tab" 
                                    data-bs-target="#${paneId}" type="button" role="tab" 
                                    aria-controls="${paneId}" aria-selected="${firstTab}">
                                <i class="fas fa-folder me-2"></i>${category.charAt(0).toUpperCase() + category.slice(1)}
                            </button>
                        </li>
                    `;
                    
                    let quotesHtml = '';
                    quotesByCategory[category].forEach(quote => {
                        const safeText = quote.text || 'No quote text available';
                        const safeAuthor = quote.author || 'Unknown';
                        const encoded = encodeURIComponent(`"${safeText}" — ${safeAuthor}`);
                        quotesHtml += `
                            <div class="col">
                                <div class="card h-100 shadow-sm">
                                    <div class="card-body">
                                        <div class="quote-icon mb-2">
                                            <i class="fas fa-quote-left text-primary"></i>
                                        </div>
                                        <p class="card-text">"${safeText}"</p>
                                        <p class="card-subtitle text-muted mb-2"><i class="fas fa-user me-1"></i>— ${safeAuthor}</p>
                                        <div class="d-flex gap-2 mt-2">
                                            <button class="btn btn-sm btn-outline-secondary btn-copy-quote" data-quote="${safeText}" data-author="${safeAuthor}" aria-label="Copy quote">
                                                <i class="fas fa-clipboard"></i>
                                            </button>
                                            <a class="btn btn-sm btn-outline-info" href="https://twitter.com/intent/tweet?text=${encoded}" target="_blank" rel="noopener" aria-label="Share on Twitter">
                                                <i class="fab fa-twitter"></i>
                                            </a>
                                            <a class="btn btn-sm btn-outline-primary" href="https://www.facebook.com/sharer/sharer.php?u=${encoded}" target="_blank" rel="noopener" aria-label="Share on Facebook">
                                                <i class="fab fa-facebook"></i>
                                            </a>
                                            <a class="btn btn-sm btn-outline-success" href="https://api.whatsapp.com/send?text=${encoded}" target="_blank" rel="noopener" aria-label="Share on WhatsApp">
                                                <i class="fab fa-whatsapp"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });

                    tabContentHtml += `
                        <div class="tab-pane fade ${showClass}" id="${paneId}" role="tabpanel" aria-labelledby="${tabId}">
                            <div class="row row-cols-1 row-cols-md-2 g-4">${quotesHtml}</div>
                        </div>
                    `;
                    
                    firstTab = false;
                }
                
                tabsHtml += '</ul>';
                tabContentHtml += '</div>';
                browseContent.innerHTML = tabsHtml + tabContentHtml;
                
                const tabEls = document.querySelectorAll('#categoryTabs .nav-link');
                if (tabEls.length > 0) {
                    tabEls.forEach(tabEl => new bootstrap.Tab(tabEl));
                }
            }

            function loadRandomQuote() {
                const selectedCategory = categorySelect.value;
                let quotesToUse = selectedCategory ? quotesByCategory[selectedCategory] : quotes;

                if (!quotesToUse || quotesToUse.length === 0) {
                    quoteTextEl.textContent = 'No quotes available for this category.';
                    quoteAuthorEl.textContent = '';
                    return;
                }

                // Add fade out animation
                quoteTextEl.style.opacity = '0';
                quoteAuthorEl.style.opacity = '0';
                
                setTimeout(() => {
                    const randomQuote = quotesToUse[Math.floor(Math.random() * quotesToUse.length)];
                    currentQuote = {
                        ...randomQuote,
                        id: `${randomQuote.text}-${randomQuote.author}`
                    };
                    
                    quoteTextEl.textContent = randomQuote.text;
                    quoteAuthorEl.textContent = `— ${randomQuote.author}`;
                    updateShareLinks(randomQuote.text, randomQuote.author);
                    
                    // Update timestamp and likes
                    document.getElementById('quote-timestamp').textContent = new Date().toLocaleString();
                    document.getElementById('quote-likes').textContent = '0';
                    
                    // Reset like button state
                    const likeBtn = document.getElementById('like-quote-btn');
                    likeBtn.classList.remove('liked');
                    likeBtn.innerHTML = '<i class="far fa-heart me-2"></i>Like';
                    
                    // Check if quote is in favorites
                    if (favorites.find(f => f.id === currentQuote.id)) {
                        likeBtn.classList.add('liked');
                        likeBtn.innerHTML = '<i class="fas fa-heart me-2"></i>Liked';
                        document.getElementById('quote-likes').textContent = '1';
                    }
                    
                    // Add fade in animation
                    quoteTextEl.style.opacity = '1';
                    quoteAuthorEl.style.opacity = '1';
                    animateElement(quoteTextEl, 'fadeInUp', 800);
                    animateElement(quoteAuthorEl, 'fadeInUp', 800);
                }, 300);
            }

            function performSearch(searchTerm) {
                if (!searchTerm.trim()) {
                    document.querySelector('#browse-tab').click();
                    return;
                }

                // Update icon colors based on search query
                updateIconColors(searchTerm);

                const searchTermLower = searchTerm.toLowerCase();
                const searchResults = quotes.filter(quote => 
                    (quote.text && quote.text.toLowerCase().includes(searchTermLower)) ||
                    (quote.author && quote.author.toLowerCase().includes(searchTermLower))
                );

                searchResultsTab.style.display = 'block';
                const searchTab = new bootstrap.Tab(searchResultsTab);
                searchTab.show();

                if (searchResults.length === 0) {
                    searchResultsContent.innerHTML = `
                        <div class="text-center py-5">
                            <i class="fas fa-search fa-3x mb-3 text-muted"></i>
                            <h4>No quotes found</h4>
                            <p class="text-muted">No quotes match your search for "${searchTerm}"</p>
                        </div>
                    `;
                } else {
                    const resultsByCategory = {};
                    searchResults.forEach(quote => {
                        if (!resultsByCategory[quote.category]) {
                            resultsByCategory[quote.category] = [];
                        }
                        resultsByCategory[quote.category].push(quote);
                    });
                    
                    let resultsHtml = `<div class="mb-4"><div class="d-flex justify-content-between align-items-center mb-4"><h4 class="mb-0"><i class="fas fa-search me-2"></i>Search Results</h4><span class="badge bg-primary"><i class="fas fa-quote-right me-1"></i>${searchResults.length} ${searchResults.length === 1 ? 'quote' : 'quotes'} found</span></div>`;
                    
                    for (const [category, categoryQuotes] of Object.entries(resultsByCategory)) {
                        const categoryName = category.charAt(0).toUpperCase() + category.slice(1);
                        resultsHtml += `<div class="category-section mb-5"><h5 class="text-primary mb-3"><i class="fas fa-folder-open me-2"></i>${categoryName}<span class="badge bg-secondary ms-2">${categoryQuotes.length}</span></h5><div class="row row-cols-1 row-cols-md-2 g-4">`;
                        categoryQuotes.forEach(quote => {
                            const safeText = quote.text || 'No quote text available';
                            const safeAuthor = quote.author || 'Unknown';
                            const encoded = encodeURIComponent(`"${safeText}" — ${safeAuthor}`);
                            resultsHtml += `<div class="col"><div class="card h-100 shadow-sm"><div class="card-body"><div class="quote-icon mb-2"><i class="fas fa-quote-left text-primary"></i></div><p class="card-text">"${safeText}"</p><p class="card-subtitle text-muted mb-2"><i class="fas fa-user me-1"></i>— ${safeAuthor}</p><div class="d-flex gap-2 mt-2"><button class="btn btn-sm btn-outline-secondary btn-copy-quote" data-quote="${safeText}" data-author="${safeAuthor}" aria-label="Copy quote"><i class="fas fa-clipboard"></i></button><a class="btn btn-sm btn-outline-info" href="https://twitter.com/intent/tweet?text=${encoded}" target="_blank" rel="noopener" aria-label="Share on Twitter"><i class="fab fa-twitter"></i></a><a class="btn btn-sm btn-outline-primary" href="https://www.facebook.com/sharer/sharer.php?u=${encoded}" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fab fa-facebook"></i></a><a class="btn btn-sm btn-outline-success" href="https://api.whatsapp.com/send?text=${encoded}" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="fab fa-whatsapp"></i></a></div></div></div>`;
                        });
                        resultsHtml += `</div></div>`;
                    }
                    
                    resultsHtml += '</div>';
                    searchResultsContent.innerHTML = resultsHtml;
                }
            }

            // --- Event Listeners ---
            document.getElementById('new-quote-btn').addEventListener('click', () => {
                const button = document.getElementById('new-quote-btn');
                const removeLoading = addLoadingState(button);
                
                // Change icon colors randomly when generating new quote
                updateIconColors();
                
                setTimeout(() => {
                    loadRandomQuote();
                    removeLoading();
                    addSuccessAnimation(button);
                }, 500);
            });
            
            categorySelect.addEventListener('change', () => {
                animateElement(categorySelect, 'fadeInScale', 600);
                // Change icon colors based on selected category
                const selectedCategory = categorySelect.value;
                updateIconColors(selectedCategory);
                setTimeout(loadRandomQuote, 200);
            });

            document.getElementById('copy-quote-btn').addEventListener('click', () => {
                const textToCopy = `${quoteTextEl.textContent} ${quoteAuthorEl.textContent}`;
                const copyButton = document.getElementById('copy-quote-btn');
                
                navigator.clipboard.writeText(textToCopy).then(() => {
                    addSuccessAnimation(copyButton);
                    copyButton.innerHTML = '<i class="fas fa-check me-2"></i>Copied!';
                    copyButton.style.background = 'linear-gradient(135deg, #28a745 0%, #1e7e34 100%)';
                    
                    setTimeout(() => {
                        copyButton.innerHTML = '<i class="far fa-copy me-2"></i>Copy';
                        copyButton.style.background = 'linear-gradient(135deg, #6c757d 0%, #545b62 100%)';
                    }, 2000);
                });
            });
            
            // Delegated handler for per-card copy buttons
            document.addEventListener('click', (e) => {
                const btn = e.target.closest('.btn-copy-quote');
                if (!btn) return;
                const text = btn.getAttribute('data-quote') || '';
                const author = btn.getAttribute('data-author') || '';
                const toCopy = `"${text}" — ${author}`;
                
                navigator.clipboard.writeText(toCopy).then(() => {
                    addSuccessAnimation(btn);
                    const originalHtml = btn.innerHTML;
                    const originalBackground = btn.style.background;
                    
                    btn.innerHTML = '<i class="fas fa-check"></i>';
                    btn.style.background = 'linear-gradient(135deg, #28a745 0%, #1e7e34 100%)';
                    
                    setTimeout(() => { 
                        btn.innerHTML = originalHtml; 
                        btn.style.background = originalBackground;
                    }, 1500);
                });
            });
            
            function updateUrlWithQuery(q) {
                const url = new URL(window.location.href);
                if (q && q.trim()) {
                    url.searchParams.set('q', q.trim());
                } else {
                    url.searchParams.delete('q');
                }
                window.history.replaceState({}, '', url.toString());
            }

            searchButton.addEventListener('click', () => {
                const removeLoading = addLoadingState(searchButton);
                const q = searchInput.value;
                updateUrlWithQuery(q);
                setTimeout(() => {
                    performSearch(q);
                    removeLoading();
                }, 300);
            });
            
            let searchTimeout;
            searchInput.addEventListener('input', () => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    const q = searchInput.value;
                    updateUrlWithQuery(q);
                    performSearch(q);
                }, 300); // 300ms delay for real-time search
            });
            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    clearTimeout(searchTimeout); // Clear timeout if Enter is pressed
                    const q = searchInput.value;
                    updateUrlWithQuery(q);
                    performSearch(q);
                }
            });
            
            document.getElementById('dark-mode-toggle').addEventListener('click', function() {
                const toggle = this;
                animateElement(toggle, 'bounceIn', 600);
                
                setTimeout(() => {
                    document.body.classList.toggle('dark-mode');
                    localStorage.setItem('darkMode', document.body.classList.contains('dark-mode'));
                    // Update icon colors after dark mode toggle
                    updateIconColors();
                }, 300);
            });
            
            // --- Initial Load ---
            if (localStorage.getItem('darkMode') === 'true') {
                document.body.classList.add('dark-mode');
            }
            populateCategoryDropdown();
            loadAllQuotes();

            // Start random icon color changes
            startRandomIconColorChange();

            // Add tab switching color changes
            document.querySelectorAll('#mainTabs .nav-link').forEach(tab => {
                tab.addEventListener('click', () => {
                    setTimeout(() => {
                        updateIconColors();
                    }, 300);
                });
            });

            // Initialize new features
            initVoiceSearch();
            updateStats();
            updateFavoritesCount();
            loadSettings();

            // Event listeners for new features
            document.getElementById('like-quote-btn').addEventListener('click', () => {
                if (currentQuote) {
                    const likeBtn = document.getElementById('like-quote-btn');
                    const likesSpan = document.getElementById('quote-likes');
                    
                    if (likeBtn.classList.contains('liked')) {
                        likeBtn.classList.remove('liked');
                        likeBtn.innerHTML = '<i class="far fa-heart me-2"></i>Like';
                        likesSpan.textContent = parseInt(likesSpan.textContent) - 1;
                        removeFromFavorites(currentQuote.id);
                    } else {
                        likeBtn.classList.add('liked');
                        likeBtn.innerHTML = '<i class="fas fa-heart me-2"></i>Liked';
                        likesSpan.textContent = parseInt(likesSpan.textContent) + 1;
                        addToFavorites(currentQuote);
                    }
                }
            });

            document.getElementById('download-quote-btn').addEventListener('click', downloadQuoteAsImage);

            // Auto-play functionality
            document.getElementById('auto-play-btn').addEventListener('click', () => {
                if (isAutoPlaying) {
                    stopAutoPlay();
                } else {
                    startAutoPlay();
                }
            });

            // Daily and hourly quotes
            document.getElementById('daily-quote-btn').addEventListener('click', getDailyQuote);
            document.getElementById('quote-of-hour-btn').addEventListener('click', getHourlyQuote);

            // Export functionality
            document.getElementById('export-favorites-btn').addEventListener('click', () => {
                const format = document.getElementById('export-format').value;
                exportFavorites(format, true);
            });

            document.getElementById('export-favorites-btn-tab').addEventListener('click', () => {
                const format = document.getElementById('export-format').value;
                exportFavorites(format, true);
            });

            // Import functionality
            document.getElementById('import-quotes-btn').addEventListener('click', () => {
                const importModal = new bootstrap.Modal(document.getElementById('importModal'));
                importModal.show();
            });

            document.getElementById('importQuotesBtn').addEventListener('click', () => {
                const fileInput = document.getElementById('importFile');
                const textInput = document.getElementById('importText');
                
                if (fileInput.files.length > 0) {
                    const file = fileInput.files[0];
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        importQuotes(e.target.result);
                        bootstrap.Modal.getInstance(document.getElementById('importModal')).hide();
                    };
                    reader.readAsText(file);
                } else if (textInput.value.trim()) {
                    importQuotes(textInput.value);
                    bootstrap.Modal.getInstance(document.getElementById('importModal')).hide();
                } else {
                    showNotification('Please select a file or enter JSON data!', 'warning');
                }
            });

            // Settings functionality
            document.getElementById('settings-btn').addEventListener('click', () => {
                document.getElementById('settings-tab').click();
            });

            // Settings controls
            document.getElementById('auto-play-interval').addEventListener('input', (e) => {
                document.getElementById('interval-value').textContent = e.target.value;
            });

            document.getElementById('font-size-select').addEventListener('change', saveSettings);
            document.getElementById('show-timestamp').addEventListener('change', saveSettings);
            document.getElementById('auto-save-favorites').addEventListener('change', saveSettings);
            document.getElementById('analytics-enabled').addEventListener('change', saveSettings);
            
            // Font settings event listeners
            document.getElementById('font-family-select').addEventListener('change', () => {
                updateFontPreview();
                saveSettings();
                showFontRecommendation();
            });
            
            document.getElementById('font-weight-select').addEventListener('change', () => {
                updateFontPreview();
                saveSettings();
            });
            
            document.getElementById('font-style-select').addEventListener('change', () => {
                updateFontPreview();
                saveSettings();
            });

            // Quick font selector functionality
            function populateQuickFontSelector() {
                const container = document.getElementById('quick-font-family-container');
                let html = '';
                
                Object.entries(fontConfigs).forEach(([key, config]) => {
                    const isSelected = key === document.getElementById('font-family-select').value;
                    html += `
                        <div class="font-preview ${isSelected ? 'selected' : ''}" data-font-key="${key}">
                            <div class="font-preview-name">${config.name}</div>
                            <div class="font-preview-text ${config.class} font-weight-bold font-style-italic">"The best way to predict the future is to create it."</div>
                        </div>
                    `;
                });
                
                container.innerHTML = html;
                
                // Add click handlers
                container.querySelectorAll('.font-preview').forEach(preview => {
                    preview.addEventListener('click', () => {
                        container.querySelectorAll('.font-preview').forEach(p => p.classList.remove('selected'));
                        preview.classList.add('selected');
                        updateQuickFontPreview();
                    });
                });
            }

            function updateQuickFontPreview() {
                const selectedFont = document.querySelector('#quick-font-family-container .font-preview.selected');
                const fontWeight = document.getElementById('quick-font-weight').value;
                const fontStyle = document.getElementById('quick-font-style').value;
                
                if (selectedFont) {
                    const fontKey = selectedFont.getAttribute('data-font-key');
                    const fontConfig = fontConfigs[fontKey];
                    const previewText = document.getElementById('quick-font-preview-text');
                    
                    // Remove all existing font classes
                    Object.values(fontConfigs).forEach(config => {
                        previewText.classList.remove(config.class);
                    });
                    previewText.classList.remove('font-weight-light', 'font-weight-normal', 'font-weight-medium', 'font-weight-semibold', 'font-weight-bold', 'font-weight-extrabold');
                    previewText.classList.remove('font-style-normal', 'font-style-italic');
                    
                    // Add new font classes
                    previewText.classList.add(fontConfig.class, `font-weight-${fontWeight}`, `font-style-${fontStyle}`);
                }
            }

            // Quick font modal event listeners
            document.getElementById('quick-font-btn').addEventListener('click', () => {
                const modal = new bootstrap.Modal(document.getElementById('quickFontModal'));
                populateQuickFontSelector();
                
                // Set current values
                const currentFont = document.getElementById('font-family-select').value;
                const currentWeight = document.getElementById('font-weight-select').value;
                const currentStyle = document.getElementById('font-style-select').value;
                
                document.getElementById('quick-font-weight').value = currentWeight;
                document.getElementById('quick-font-style').value = currentStyle;
                
                // Select current font in quick selector
                document.querySelectorAll('#quick-font-family-container .font-preview').forEach(preview => {
                    if (preview.getAttribute('data-font-key') === currentFont) {
                        preview.classList.add('selected');
                    } else {
                        preview.classList.remove('selected');
                    }
                });
                
                updateQuickFontPreview();
                modal.show();
            });

            document.getElementById('quick-font-weight').addEventListener('change', updateQuickFontPreview);
            document.getElementById('quick-font-style').addEventListener('change', updateQuickFontPreview);

            document.getElementById('apply-quick-font').addEventListener('click', () => {
                const selectedFont = document.querySelector('#quick-font-family-container .font-preview.selected');
                const fontWeight = document.getElementById('quick-font-weight').value;
                const fontStyle = document.getElementById('quick-font-style').value;
                
                if (selectedFont) {
                    const fontKey = selectedFont.getAttribute('data-font-key');
                    
                    // Update main font selectors
                    document.getElementById('font-family-select').value = fontKey;
                    document.getElementById('font-weight-select').value = fontWeight;
                    document.getElementById('font-style-select').value = fontStyle;
                    
                    // Apply and save
                    updateFontPreview();
                    saveSettings();
                    
                    // Close modal
                    bootstrap.Modal.getInstance(document.getElementById('quickFontModal')).hide();
                    
                    showNotification('Font applied successfully!', 'success');
                }
            });

            // Backup and reset
            document.getElementById('backup-data-btn').addEventListener('click', backupAllData);
            document.getElementById('reset-data-btn').addEventListener('click', resetAllData);

            // Share favorites
            document.getElementById('share-favorites-btn').addEventListener('click', () => {
                if (favorites.length === 0) {
                    showNotification('No favorites to share!', 'warning');
                    return;
                }
                
                const shareText = favorites.map(f => `"${f.text}" — ${f.author}`).join('\n\n');
                const encodedText = encodeURIComponent(shareText);
                
                // Create share URL
                const shareUrl = `https://twitter.com/intent/tweet?text=${encodedText.substring(0, 200)}...`;
                window.open(shareUrl, '_blank');
            });

            document.getElementById('clear-favorites-btn').addEventListener('click', () => {
                if (confirm('Are you sure you want to clear all favorites?')) {
                    favorites = [];
                    localStorage.setItem('favorites', JSON.stringify(favorites));
                    updateFavoritesCount();
                    loadFavorites();
                    showNotification('All favorites cleared!', 'info');
                }
            });

            // Delegated event listener for remove favorite buttons
            document.addEventListener('click', (e) => {
                if (e.target.closest('.remove-favorite')) {
                    const btn = e.target.closest('.remove-favorite');
                    const quoteId = btn.getAttribute('data-id');
                    removeFromFavorites(quoteId);
                }
            });

            // Prefill search from URL ?q= param and run search
            const params = new URLSearchParams(window.location.search);
            const q = params.get('q');
            if (q) {
                searchInput.value = q;
                performSearch(q);
            }

            // --- User Quotes Feature ---
            function getUserQuotes() {
                return JSON.parse(localStorage.getItem('userQuotes') || '[]');
            }
            function saveUserQuotes(quotes) {
                localStorage.setItem('userQuotes', JSON.stringify(quotes));
            }
            function renderUserQuotesList() {
                const userQuotes = getUserQuotes();
                const listDiv = document.getElementById('user-quotes-list');
                if (!listDiv) return;
                if (userQuotes.length === 0) {
                    listDiv.innerHTML = '<div class="alert alert-secondary">No user quotes added yet.</div>';
                    return;
                }
                let html = '<ul class="list-group">';
                userQuotes.forEach((q, idx) => {
                    html += `<li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>"${q.text}" <span class="text-muted">— ${q.author}</span></span>
                        <button class="btn btn-sm btn-danger delete-user-quote" data-idx="${idx}"><i class="fas fa-trash"></i></button>
                    </li>`;
                });
                html += '</ul>';
                listDiv.innerHTML = html;
            }
            // Add quote form handler
            const addQuoteForm = document.getElementById('add-quote-form');
            const addQuoteBtn = addQuoteForm ? addQuoteForm.querySelector('button[type="submit"]') : null;
            function updateAddQuoteBtnState() {
                if (!addQuoteBtn) return;
                const userQuotes = getUserQuotes();
                if (userQuotes.length >= 20) {
                    addQuoteBtn.disabled = true;
                    addQuoteBtn.innerHTML = '<i class="fas fa-ban me-2"></i>Limit Reached';
                } else {
                    addQuoteBtn.disabled = false;
                    addQuoteBtn.innerHTML = '<i class="fas fa-plus me-2"></i>Add Quote';
                }
            }
            if (addQuoteForm) {
                addQuoteForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    let userQuotes = getUserQuotes();
                    if (userQuotes.length >= 20) {
                        showNotification('You have reached the maximum of 20 custom quotes. Please delete one to add more.', 'warning');
                        updateAddQuoteBtnState();
                        return;
                    }
                    const text = document.getElementById('user-quote-text').value.trim();
                    const author = document.getElementById('user-quote-author').value.trim() || 'Anonymous';
                    if (!text) {
                        showNotification('Quote text is required!', 'warning');
                        return;
                    }
                    userQuotes.push({ text, author, category: 'custom', id: `user-${Date.now()}` });
                    saveUserQuotes(userQuotes);
                    document.getElementById('user-quote-text').value = '';
                    document.getElementById('user-quote-author').value = '';
                    renderUserQuotesList();
                    updateAddQuoteBtnState();
                    // Add to main quotes array and update UI
                    if (window.ALL_QUOTES) {
                        window.ALL_QUOTES.push({ text, author, category: 'custom', id: `user-${Date.now()}` });
                    }
                    showNotification('Your quote was added!', 'success');
                });
                updateAddQuoteBtnState();
            }
            // When user deletes a quote, re-enable add button if under limit
            if (document.getElementById('user-quotes-list')) {
                document.getElementById('user-quotes-list').addEventListener('click', function(e) {
                    if (e.target.closest('.delete-user-quote')) {
                        setTimeout(updateAddQuoteBtnState, 100); // after deletion
                    }
                });
            }
            // Delete user quote handler
            if (document.getElementById('user-quotes-list')) {
                document.getElementById('user-quotes-list').addEventListener('click', function(e) {
                    if (e.target.closest('.delete-user-quote')) {
                        const idx = parseInt(e.target.closest('.delete-user-quote').getAttribute('data-idx'));
                        let userQuotes = getUserQuotes();
                        userQuotes.splice(idx, 1);
                        saveUserQuotes(userQuotes);
                        renderUserQuotesList();
                        showNotification('User quote deleted.', 'info');
                    }
                });
            }
            // Integrate user quotes into main quotes array on load
            (function mergeUserQuotes() {
                const userQuotes = getUserQuotes();
                if (userQuotes.length && window.ALL_QUOTES) {
                    userQuotes.forEach(q => {
                        if (!window.ALL_QUOTES.find(qq => qq.text === q.text && qq.author === q.author)) {
                            window.ALL_QUOTES.push(q);
                        }
                    });
                }
            })();
            // Render user quotes list on load
            renderUserQuotesList();

            // --- User Quotes Export/Import ---
            document.getElementById('export-user-quotes-btn').addEventListener('click', function() {
                const userQuotes = getUserQuotes();
                if (!userQuotes.length) {
                    showNotification('No user quotes to export!', 'warning');
                    return;
                }
                const data = JSON.stringify(userQuotes, null, 2);
                const blob = new Blob([data], { type: 'application/json' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = `user-quotes-${Date.now()}.json`;
                link.click();
                URL.revokeObjectURL(url);
                showNotification('User quotes exported!', 'success');
            });
            document.getElementById('import-user-quotes-btn').addEventListener('click', function() {
                document.getElementById('import-user-quotes-input').click();
            });
            document.getElementById('import-user-quotes-input').addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = function(evt) {
                    try {
                        const imported = JSON.parse(evt.target.result);
                        if (!Array.isArray(imported)) throw new Error('Invalid format');
                        let userQuotes = getUserQuotes();
                        let added = 0;
                        imported.forEach(q => {
                            if (q.text && q.author && !userQuotes.find(uq => uq.text === q.text && uq.author === q.author)) {
                                userQuotes.push({ text: q.text, author: q.author, category: 'custom', id: q.id || `user-${Date.now()}-${Math.random()}` });
                                added++;
                            }
                        });
                        saveUserQuotes(userQuotes);
                        renderUserQuotesList();
                        showNotification(`${added} user quotes imported!`, added ? 'success' : 'info');
                    } catch (err) {
                        showNotification('Import failed: ' + err.message, 'danger');
                    }
                };
                reader.readAsText(file);
                e.target.value = '';
            });

            // --- User Quotes Feature ---
            function getFavoriteUserQuotes() {
                return JSON.parse(localStorage.getItem('favoriteUserQuotes') || '[]');
            }
            function saveFavoriteUserQuotes(ids) {
                localStorage.setItem('favoriteUserQuotes', JSON.stringify(ids));
            }
            function renderUserQuotesList(filterFavorites = false) {
                const userQuotes = getUserQuotes();
                const favoriteIds = getFavoriteUserQuotes();
                const listDiv = document.getElementById('user-quotes-list');
                if (!listDiv) return;
                let quotesToShow = userQuotes;
                if (filterFavorites) {
                    quotesToShow = userQuotes.filter(q => favoriteIds.includes(q.id));
                }
                if (quotesToShow.length === 0) {
                    listDiv.innerHTML = '<div class="alert alert-secondary">No user quotes added yet.</div>';
                    return;
                }
                let html = '<ul class="list-group">';
                quotesToShow.forEach((q, idx) => {
                    const isFav = favoriteIds.includes(q.id);
                    html += `<li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>"${q.text}" <span class="text-muted">— ${q.author}</span></span>
                        <span>
                            <button class="btn btn-sm btn-warning me-2 toggle-fav-user-quote" data-id="${q.id}" title="Favorite">
                                <i class="${isFav ? 'fas' : 'far'} fa-star"></i>
                            </button>
                            <button class="btn btn-sm btn-danger delete-user-quote" data-idx="${idx}"><i class="fas fa-trash"></i></button>
                        </span>
                    </li>`;
                });
                html += '</ul>';
                listDiv.innerHTML = html;
            }
            // Add filter favorites button
            if (!document.getElementById('filter-fav-user-quotes-btn')) {
                const filterBtn = document.createElement('button');
                filterBtn.className = 'btn btn-outline-warning mb-2';
                filterBtn.id = 'filter-fav-user-quotes-btn';
                filterBtn.innerHTML = '<i class="fas fa-star me-2"></i>Show Only Favorites';
                document.getElementById('user-quotes-list').parentElement.insertBefore(filterBtn, document.getElementById('user-quotes-list'));
            }
            let showOnlyFavs = false;
            document.getElementById('filter-fav-user-quotes-btn').addEventListener('click', function() {
                showOnlyFavs = !showOnlyFavs;
                this.innerHTML = showOnlyFavs ? '<i class="fas fa-star me-2"></i>Show All' : '<i class="fas fa-star me-2"></i>Show Only Favorites';
                renderUserQuotesList(showOnlyFavs);
            });
            // Update event delegation for favorite toggle
            if (document.getElementById('user-quotes-list')) {
                document.getElementById('user-quotes-list').addEventListener('click', function(e) {
                    if (e.target.closest('.delete-user-quote')) {
                        const idx = parseInt(e.target.closest('.delete-user-quote').getAttribute('data-idx'));
                        let userQuotes = getUserQuotes();
                        userQuotes.splice(idx, 1);
                        saveUserQuotes(userQuotes);
                        renderUserQuotesList(showOnlyFavs);
                        showNotification('User quote deleted.', 'info');
                    } else if (e.target.closest('.toggle-fav-user-quote')) {
                        const id = e.target.closest('.toggle-fav-user-quote').getAttribute('data-id');
                        let favs = getFavoriteUserQuotes();
                        if (favs.includes(id)) {
                            favs = favs.filter(fid => fid !== id);
                        } else {
                            favs.push(id);
                        }
                        saveFavoriteUserQuotes(favs);
                        renderUserQuotesList(showOnlyFavs);
                    }
                });
            }

            // --- Quote Background Color ---
            function applyQuoteBgColor() {
                const color = localStorage.getItem('quoteBgColor') || '#ffffff';
                document.querySelectorAll('.quote-container').forEach(el => {
                    el.style.backgroundColor = color;
                });
                document.getElementById('quote-bg-color-picker').value = color;
            }
            document.getElementById('quote-bg-color-picker').addEventListener('input', function() {
                localStorage.setItem('quoteBgColor', this.value);
                applyQuoteBgColor();
            });
            // Apply on load
            applyQuoteBgColor();

            // --- Browse User Quotes Tab ---
            function renderBrowseUserQuotes(page = 1, search = '') {
                const userQuotes = getUserQuotes();
                const favoriteIds = getFavoriteUserQuotes();
                const perPage = 6;
                let filtered = userQuotes;
                if (search) {
                    const s = search.toLowerCase();
                    filtered = userQuotes.filter(q => q.text.toLowerCase().includes(s) || q.author.toLowerCase().includes(s));
                }
                const total = filtered.length;
                const totalPages = Math.ceil(total / perPage) || 1;
                page = Math.max(1, Math.min(page, totalPages));
                const start = (page - 1) * perPage;
                const end = start + perPage;
                const pageQuotes = filtered.slice(start, end);
                const contentDiv = document.getElementById('browse-user-quotes-content');
                const searchBox = document.getElementById('user-quotes-search');
                if (!contentDiv) return;
                // Permission alert
                let alertHtml = '';
                if (userQuotes.length >= 20) {
                    alertHtml = '<div class="alert alert-warning mb-3">You have reached the maximum of 20 custom quotes. Please delete one to add more.</div>';
                }
                if (searchBox) {
                    searchBox.parentElement.insertAdjacentHTML('afterbegin', alertHtml);
                    // Remove duplicate alerts
                    const alerts = searchBox.parentElement.querySelectorAll('.alert-warning');
                    if (alerts.length > 1) {
                        for (let i = 1; i < alerts.length; i++) alerts[i].remove();
                    }
                }
                if (total === 0) {
                    contentDiv.innerHTML = '<div class="alert alert-secondary">No user quotes found.</div>';
                } else {
                    let html = '<div class="row row-cols-1 row-cols-md-2 g-4">';
                    pageQuotes.forEach((q, idx) => {
                        const isFav = favoriteIds.includes(q.id);
                        html += `<div class="col"><div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <div class="quote-icon mb-2"><i class="fas fa-quote-left text-primary"></i></div>
                                <p class="card-text">"${q.text}"</p>
                                <p class="card-subtitle text-muted mb-2"><i class="fas fa-user me-1"></i>— ${q.author}</p>
                                <div class="d-flex gap-2 mt-2">
                                    <button class="btn btn-sm btn-warning toggle-fav-user-quote" data-id="${q.id}" title="Favorite"><i class="${isFav ? 'fas' : 'far'} fa-star"></i></button>
                                    <button class="btn btn-sm btn-danger delete-user-quote" data-idx="${userQuotes.indexOf(q)}"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        </div></div>`;
                    });
                    html += '</div>';
                    contentDiv.innerHTML = html;
                }
                // Pagination
                const pagDiv = document.getElementById('user-quotes-pagination');
                if (pagDiv) {
                    let pagHtml = '';
                    for (let i = 1; i <= totalPages; i++) {
                        pagHtml += `<li class="page-item${i === page ? ' active' : ''}"><a class="page-link user-quotes-page-link" href="#" data-page="${i}">${i}</a></li>`;
                    }
                    pagDiv.innerHTML = pagHtml;
                }
            }
            // Search and pagination handlers
            if (document.getElementById('user-quotes-search')) {
                document.getElementById('user-quotes-search').addEventListener('input', function() {
                    renderBrowseUserQuotes(1, this.value);
                });
            }
            if (document.getElementById('user-quotes-pagination')) {
                document.getElementById('user-quotes-pagination').addEventListener('click', function(e) {
                    if (e.target.classList.contains('user-quotes-page-link')) {
                        e.preventDefault();
                        const page = parseInt(e.target.getAttribute('data-page'));
                        renderBrowseUserQuotes(page, document.getElementById('user-quotes-search').value);
                    }
                });
            }
            // Tab show event to render on open
            if (document.getElementById('browse-user-quotes-tab')) {
                document.getElementById('browse-user-quotes-tab').addEventListener('shown.bs.tab', function() {
                    renderBrowseUserQuotes();
                });
            }

            // --- Browse All Tab: Limit to 20 Quotes ---
            function enforceBrowseAllLimit() {
                const browseContent = document.getElementById('browse-content');
                if (!browseContent) return;
                // Find the main tab content structure
                const tabs = browseContent.querySelector('#categoryTabs');
                const tabContents = browseContent.querySelector('#categoryContents');
                if (!tabContents) return;
                // Gather all quote cards
                const allCards = tabContents.querySelectorAll('.quote-card, .col .card');
                let shown = 0;
                for (let i = 0; i < allCards.length; i++) {
                    if (shown < 20) {
                        allCards[i].style.display = '';
                        shown++;
                    } else {
                        allCards[i].style.display = 'none';
                    }
                }
                // Show/hide warning
                let warnId = 'browse-all-limit-warning';
                let existing = document.getElementById(warnId);
                if (allCards.length > 20) {
                    if (!existing) {
                        const warn = document.createElement('div');
                        warn.className = 'alert alert-warning mt-4';
                        warn.id = warnId;
                        warn.innerHTML = 'You need permission to browse more than 20 quotes.';
                        tabContents.parentElement.appendChild(warn);
                    }
                } else if (existing) {
                    existing.remove();
                }
                // Hide any pagination if present
                const pag = browseContent.querySelector('.pagination');
                if (pag) pag.style.display = 'none';
            }
            // Patch loadAllQuotes to enforce limit
            const origLoadAllQuotes2 = window.loadAllQuotes;
            window.loadAllQuotes = function() {
                origLoadAllQuotes2.apply(this, arguments);
                renderBrowseAllPermissionAlert();
                enforceBrowseAllLimit();
            };

            // --- Browse All Tab Filters ---
            function getAllCategoriesFromQuotes() {
                const allQuotes = window.ALL_QUOTES || [];
                const cats = new Set();
                allQuotes.forEach(q => { if (q.category) cats.add(q.category); });
                return Array.from(cats).sort();
            }
            function populateBrowseAllCategoryFilter() {
                const select = document.getElementById('browse-all-category-filter');
                if (!select) return;
                const cats = getAllCategoriesFromQuotes();
                select.innerHTML = '<option value="">All Categories</option>' + cats.map(c => `<option value="${c}">${c.charAt(0).toUpperCase() + c.slice(1)}</option>`).join('');
            }
            function filterBrowseAllQuotes() {
                const search = document.getElementById('browse-all-search').value.trim().toLowerCase();
                const cat = document.getElementById('browse-all-category-filter').value;
                const sort = document.getElementById('browse-all-sort') ? document.getElementById('browse-all-sort').value : 'default';
                const allQuotes = window.ALL_QUOTES || [];
                let filtered = allQuotes;
                if (cat) filtered = filtered.filter(q => q.category === cat);
                if (search) filtered = filtered.filter(q => (q.text && q.text.toLowerCase().includes(search)) || (q.author && q.author.toLowerCase().includes(search)));
                // Sorting
                if (sort === 'author') filtered = filtered.slice().sort((a, b) => (a.author || '').localeCompare(b.author || ''));
                else if (sort === 'quote') filtered = filtered.slice().sort((a, b) => (a.text || '').localeCompare(b.text || ''));
                else if (sort === 'category') filtered = filtered.slice().sort((a, b) => (a.category || '').localeCompare(b.category || ''));
                // Favorites filter
                const favIds = getFavoriteAllQuotes();
                if (showOnlyFavsAll) filtered = filtered.filter(q => favIds.includes(q.id));
                // Limit to 20
                filtered = filtered.slice(0, 20);
                // Re-render the quotes grid
                const browseContent = document.getElementById('browse-content');
                if (!browseContent) return;
                const grid = browseContent.querySelector('.quote-card-grid');
                if (grid) {
                    grid.innerHTML = '';
                    filtered.forEach(q => {
                        const isFav = favIds.includes(q.id);
                        const encoded = encodeURIComponent(`"${q.text}" — ${q.author}`);
                        grid.innerHTML += `<div class="quote-card">
                            <div class="quote-icon mb-2"><i class="fas fa-quote-left text-primary"></i></div>
                            <div class="quote-card-text">"${q.text}"</div>
                            <div class="quote-card-author"><i class="fas fa-user me-1"></i>— ${q.author}</div>
                            <div class="quote-card-category">${q.category ? q.category.charAt(0).toUpperCase() + q.category.slice(1) : ''}</div>
                            <div class="d-flex gap-2 mt-2">
                                <button class="btn btn-sm btn-warning toggle-fav-all-quote" data-id="${q.id}" title="Favorite"><i class="${isFav ? 'fas' : 'far'} fa-star"></i></button>
                                <button class="btn btn-sm btn-outline-secondary copy-all-quote" data-quote="${q.text}" data-author="${q.author}" title="Copy"><i class="fas fa-copy"></i></button>
                                <a class="btn btn-sm btn-outline-info" href="https://twitter.com/intent/tweet?text=${encoded}" target="_blank" rel="noopener" title="Share on Twitter"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>`;
                    });
                }
            }
            // Populate filters on load
            if (document.getElementById('browse-all-category-filter')) {
                populateBrowseAllCategoryFilter();
            }
            // Add event listeners
            if (document.getElementById('browse-all-search')) {
                document.getElementById('browse-all-search').addEventListener('input', filterBrowseAllQuotes);
            }
            if (document.getElementById('browse-all-category-filter')) {
                document.getElementById('browse-all-category-filter').addEventListener('change', filterBrowseAllQuotes);
            }
            if (document.getElementById('browse-all-sort')) {
                document.getElementById('browse-all-sort').addEventListener('change', filterBrowseAllQuotes);
            }

            // ... existing code ...
            function getFavoriteAllQuotes() {
                return JSON.parse(localStorage.getItem('favoriteAllQuotes') || '[]');
            }
            function saveFavoriteAllQuotes(ids) {
                localStorage.setItem('favoriteAllQuotes', JSON.stringify(ids));
            }
            // Add filter favorites button to Browse All
            if (!document.getElementById('filter-fav-all-quotes-btn')) {
                const filterBtn = document.createElement('button');
                filterBtn.className = 'btn btn-outline-warning mb-2';
                filterBtn.id = 'filter-fav-all-quotes-btn';
                filterBtn.innerHTML = '<i class="fas fa-star me-2"></i>Show Only Favorites';
                const filtersRow = document.getElementById('browse-all-filters-row');
                if (filtersRow) filtersRow.appendChild(filterBtn);
            }
            let showOnlyFavsAll = false;
            document.getElementById('filter-fav-all-quotes-btn').addEventListener('click', function() {
                showOnlyFavsAll = !showOnlyFavsAll;
                this.innerHTML = showOnlyFavsAll ? '<i class="fas fa-star me-2"></i>Show All' : '<i class="fas fa-star me-2"></i>Show Only Favorites';
                filterBrowseAllQuotes();
            });
            // Update filterBrowseAllQuotes to support favorites, copy, and share
            function filterBrowseAllQuotes() {
                const search = document.getElementById('browse-all-search').value.trim().toLowerCase();
                const cat = document.getElementById('browse-all-category-filter').value;
                const sort = document.getElementById('browse-all-sort') ? document.getElementById('browse-all-sort').value : 'default';
                const allQuotes = window.ALL_QUOTES || [];
                let filtered = allQuotes;
                if (cat) filtered = filtered.filter(q => q.category === cat);
                if (search) filtered = filtered.filter(q => (q.text && q.text.toLowerCase().includes(search)) || (q.author && q.author.toLowerCase().includes(search)));
                // Sorting
                if (sort === 'author') filtered = filtered.slice().sort((a, b) => (a.author || '').localeCompare(b.author || ''));
                else if (sort === 'quote') filtered = filtered.slice().sort((a, b) => (a.text || '').localeCompare(b.text || ''));
                else if (sort === 'category') filtered = filtered.slice().sort((a, b) => (a.category || '').localeCompare(b.category || ''));
                // Favorites filter
                const favIds = getFavoriteAllQuotes();
                if (showOnlyFavsAll) filtered = filtered.filter(q => favIds.includes(q.id));
                // Limit to 20
                filtered = filtered.slice(0, 20);
                // Re-render the quotes grid
                const browseContent = document.getElementById('browse-content');
                if (!browseContent) return;
                const grid = browseContent.querySelector('.quote-card-grid');
                if (grid) {
                    grid.innerHTML = '';
                    filtered.forEach(q => {
                        const isFav = favIds.includes(q.id);
                        const encoded = encodeURIComponent(`"${q.text}" — ${q.author}`);
                        grid.innerHTML += `<div class="quote-card">
                            <div class="quote-icon mb-2"><i class="fas fa-quote-left text-primary"></i></div>
                            <div class="quote-card-text">"${q.text}"</div>
                            <div class="quote-card-author"><i class="fas fa-user me-1"></i>— ${q.author}</div>
                            <div class="quote-card-category">${q.category ? q.category.charAt(0).toUpperCase() + q.category.slice(1) : ''}</div>
                            <div class="d-flex gap-2 mt-2">
                                <button class="btn btn-sm btn-warning toggle-fav-all-quote" data-id="${q.id}" title="Favorite"><i class="${isFav ? 'fas' : 'far'} fa-star"></i></button>
                                <button class="btn btn-sm btn-outline-secondary copy-all-quote" data-quote="${q.text}" data-author="${q.author}" title="Copy"><i class="fas fa-copy"></i></button>
                                <a class="btn btn-sm btn-outline-info" href="https://twitter.com/intent/tweet?text=${encoded}" target="_blank" rel="noopener" title="Share on Twitter"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>`;
                    });
                }
            }
            // Event delegation for favorite and copy in Browse All
            if (document.getElementById('browse-content')) {
                document.getElementById('browse-content').addEventListener('click', function(e) {
                    if (e.target.closest('.toggle-fav-all-quote')) {
                        const id = e.target.closest('.toggle-fav-all-quote').getAttribute('data-id');
                        let favs = getFavoriteAllQuotes();
                        if (favs.includes(id)) {
                            favs = favs.filter(fid => fid !== id);
                        } else {
                            favs.push(id);
                        }
                        saveFavoriteAllQuotes(favs);
                        filterBrowseAllQuotes();
                    } else if (e.target.closest('.copy-all-quote')) {
                        const btn = e.target.closest('.copy-all-quote');
                        const text = btn.getAttribute('data-quote') || '';
                        const author = btn.getAttribute('data-author') || '';
                        const toCopy = `"${text}" — ${author}`;
                        navigator.clipboard.writeText(toCopy).then(() => {
                            showNotification('Quote copied!', 'success');
                        });
                    }
                });
            }
            // ... existing code ...
        });
    </script>
</body>
</html>