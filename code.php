<?php
header('Content-Type: application/json');

$endpoint = 'https://test.icorp.uz/private/interview.php';
// server api url
$callbackUrl = "https://your-domain.com/api.php";


// Validate input
if (empty($_GET['message'])) {
    echo json_encode(['success' => false, 'message' => 'Message parameter is required']);
    exit;
}

// Step 1: Send initial message and URI
$payload = [
    'msg' => $_GET['message'],
    'uri' => $callbackUrl,
];

$data = sendRequest($endpoint, $payload);

// Validate part1
if (empty($data['part1'])) {
    echo json_encode(['success' => false, 'message' => 'part1 not received']);
    exit;
}

$part1 = $data['part1'];

// Step 2: Load part2 from file
$part2 = file_exists("part2.txt") ? trim(file_get_contents("part2.txt")) : '';
if ($part2 === '') {
    echo json_encode(['success' => false, 'message' => 'part2 not found or empty']);
    exit;
}

// Step 3: Combine part1 + part2 into final code
$finalCode = $part1 . $part2;

// Step 4: Send final code
$finalPayload = ['code' => $finalCode];
$finalResponse = sendRequest($endpoint, $finalPayload);

// Final JSON response
echo json_encode([
    'success'       => true,
    'endpoint'      => $endpoint,
    'uri'           => $callbackUrl,
    'part1'         => $part1,
    'part2'         => $part2,
    'code'          => $finalCode,
    'finalResponse' => $finalResponse,
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);


/**
 * Send a POST request with JSON payload and return decoded response
 *
 * @param string $url The API endpoint
 * @param array $payload The data to send
 * @return array|string|null JSON decoded array, raw response string, or null on failure
 */
function sendRequest(string $url, array $payload)
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE),
        CURLOPT_TIMEOUT        => 10,
    ]);

    $result = curl_exec($ch);
    curl_close($ch);

    // Try to decode JSON, otherwise return raw response
    return $result ? (json_decode($result, true) ?: $result) : null;
}
