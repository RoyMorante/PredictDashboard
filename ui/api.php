<?php
// ============================================
// PHP API Proxy for School Enrollment Prediction
// This file can be used if you need PHP to handle API calls
// ============================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

// Configuration
define('API_BASE_URL', 'http://localhost:5000');

/**
 * Make API request to Flask backend
 */
function callAPI($endpoint) {
    $url = API_BASE_URL . $endpoint;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return json_encode([
            'status' => 'error',
            'message' => 'API connection failed: ' . $error
        ]);
    }
    
    return $response;
}

// Handle requests
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'predict':
        $year = isset($_GET['year']) ? intval($_GET['year']) : 2027;
        echo callAPI("/api/predict/all?year={$year}");
        break;
        
    case 'forecast':
        $startYear = isset($_GET['start_year']) ? intval($_GET['start_year']) : 2027;
        $years = isset($_GET['years']) ? intval($_GET['years']) : 5;
        echo callAPI("/api/forecast/all?start_year={$startYear}&years={$years}");
        break;
        
    case 'historical':
        echo callAPI('/api/historical');
        break;
        
    case 'grades':
        echo callAPI('/api/grades');
        break;
        
    default:
        echo json_encode([
            'status' => 'info',
            'message' => 'School Enrollment Prediction API Proxy',
            'actions' => [
                'predict' => '?action=predict&year=2027',
                'forecast' => '?action=forecast&start_year=2027&years=5',
                'historical' => '?action=historical',
                'grades' => '?action=grades'
            ]
        ]);
}
?>
