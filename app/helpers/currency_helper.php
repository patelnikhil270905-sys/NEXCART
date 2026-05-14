<?php
// app/helpers/currency_helper.php

/**
 * Currency Helper
 * Provides logic to fetch real-time INR to USD exchange rates
 * and format prices accordingly.
 */

/**
 * Get real-time exchange rate (INR to USD) using a free API (open.er-api.com).
 * Caches the rate for 12 hours to optimize performance and avoid API rate limits.
 * Default fallback to 0.012 if API fails.
 */
function get_usd_exchange_rate() {
    $cache_dir = __DIR__ . '/../../logs';
    if (!is_dir($cache_dir)) {
        @mkdir($cache_dir, 0755, true);
    }
    
    $cache_file = $cache_dir . '/exchange_rate.json';
    $cache_time = 3600 * 12; // Cache for 12 hours

    // Return cached rate if valid
    if (file_exists($cache_file) && (time() - filemtime($cache_file)) < $cache_time) {
        $data = json_decode(file_get_contents($cache_file), true);
        if (isset($data['rates']['USD'])) {
            return (float) $data['rates']['USD'];
        }
    }

    // Fetch from Free API
    $api_url = 'https://open.er-api.com/v6/latest/INR';
    
    // Using @ to suppress warnings in case of connection issues
    $response = @file_get_contents($api_url);
    if ($response) {
        $data = json_decode($response, true);
        if (isset($data['rates']['USD'])) {
            // Save valid response to cache
            @file_put_contents($cache_file, $response);
            return (float) $data['rates']['USD'];
        }
    }

    // Fallback static rate in case API fails
    return 0.012; 
}

/**
 * Formats the price based on current selected currency.
 * Rounds to 2 decimal places and adds respective currency symbol.
 *
 * @param float|int $price_inr Price in INR
 * @return string Formatted price string (e.g. ₹999.00 or $11.99)
 */
function format_price($price_inr) {
    if (!is_numeric($price_inr)) {
        $price_inr = 0;
    }
    
    // Default system currency is INR, but user can toggle to USD
    $currency = $_SESSION['currency'] ?? 'INR';

    if ($currency === 'USD') {
        $rate = get_usd_exchange_rate();
        $price_usd = $price_inr * $rate;
        return '$' . number_format($price_usd, 2);
    }

    // Default INR format
    return '₹' . number_format($price_inr, 2);
}
