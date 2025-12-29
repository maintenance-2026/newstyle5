<?php
header('Content-Type: application/json');

// List of your IPQualityScore API keys
$api_keys = ['9T0UQFugJssLzrAsA9LIwZhiVGDYxwvQ', 'uUAb7Ieit0tPRxMVbzBu1hUHAB9yrEvr', 'PcPdK56Ry5hoo3pw82iqqXs4xlZD13Lo', 'zoIdZmzxVEnkgyjgydqaykMpzNiguV1n', 'PBY5EghwzDsENABFCMEeeNRRB4Z9FBvF', 'IcTVyNKIcWsYbZqu0MYfQtvw2BQ5VG6L', 'dBsVDcyORhRfWAmrmrkznqhEIrJ0aQnP', 'XPzxOPO5UX3tbjhTu725uWQXGwunXLBN']; // Add your keys to the list

$ip_address = $_SERVER['REMOTE_ADDR'];
$referring_page = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'Not available';
$user_agent = $_SERVER['HTTP_USER_AGENT'];

$error_log = []; // Array to store error details

// List of allowed country codes
$allowed_countries = ['CH', 'EG', 'AE', 'DE', 'AT', 'BE'];

foreach ($api_keys as $api_key) {
    // Make a request to the IPQualityScore API
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://www.ipqualityscore.com/api/json/ip/$api_key/$ip_address");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $result = curl_exec($ch);
    $response_code = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);

    // Checking if the API request was successful
    $response = json_decode($result, true);
    if ($response['success'] === true) {
        // Extract the details
        $vpn = $response['vpn'];
        $tor = $response['tor'];
        $active_vpn = $response['active_vpn'];
        $active_tor = $response['active_tor'];
        $recent_abuse = $response['recent_abuse'];
        $is_crawler = $response['is_crawler'];
        $bot_status = $response['bot_status'];
        $fraud_score = $response['fraud_score'];
        $ISP = $response['ISP'];
        $host = $response['host'];
        $country_code = $response['country_code'];
        $city = $response['city'];

        // Perform actions based on details
        if ($tor || $vpn || $bot_status || $fraud_score > 35 ||  $active_vpn || $active_tor || $recent_abuse || $is_crawler || !in_array($country_code, $allowed_countries)) {
            // Writing bot info to the log file
            $visitor_status = "Bot";
        } else {
            $visitor_status = "Not Bot";
        }

        $time = date("Y-m-d H:i:s");
        $log_entry = "Time: $time | IP: $ip_address | Country: $country_code | City: $city | Status: $visitor_status | Fraud Score: $fraud_score | Host: $host | ISP: $ISP\n";

        // Log entry saved to visitor.log
        file_put_contents('visitor.txt', $log_entry, FILE_APPEND);

        // Save to log_.txt
        $reason = ""; // Initialize the reason variable
        if ($response['success'] === true) {
            $reason = "";
            if ($tor) $reason .= "Tor ,";
            if ($vpn) $reason .= "VPN ,";
            if ($fraud_score > 10) $reason .= " High fraud ,";
            if ($active_vpn) $reason .= " Active VPN ,";
            if ($active_tor) $reason .= " Active Tor ,";
            if ($recent_abuse) $reason .= " Recent abuse ,";
            if ($is_crawler) $reason .= " Crawler ,";
            if (!in_array($country_code, $allowed_countries)) $reason .= " Wrong country ,";
            $reason = rtrim($reason, ", "); // Remove trailing comma and space

            // Additional information to be logged
            $additional_info = "IP: $ip_address | Country: $country_code | Status : $reason | ISP: $ISP | Host: $host | Referr: $referring_page | Agent: $user_agent\n";

            error_log($additional_info, 3, 'log_.txt'); // Write to log file
        }

        // Redirect based on visitor status
        if ($visitor_status === "Bot") {
            header("HTTP/1.0 404 Not Found");
            exit();
        } else {
            header("Location: w");
            exit();
        }
    } else {
        // Save error details to the error log array
        $error_log[] = [
            'Time' => date("Y-m-d H:i:s"),
            'IP' => $ip_address,
            'API Key' => $api_key,
            'Response Code' => $response_code,
            'API Response' => $result,
        ];
    }
}

// Save error log to error.txt
if (!empty($error_log)) {
    $error_log_entry = json_encode($error_log, JSON_PRETTY_PRINT);
    file_put_contents('error.txt', $error_log_entry, FILE_APPEND);
}

// Handle API request failure after trying all keys
echo json_encode(array("error" => "All API requests unsuccessful. Please try again later."));
?>