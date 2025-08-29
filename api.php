<?php
// api 
header('Content-Type: application/json');

// Read raw input (POST body)
$input = file_get_contents('php://input');
$data  = json_decode($input, true);

// Validate part2
if (empty($data['part2'])) {
    echo json_encode([
        'success' => false,
        'message' => 'part2 not found in request body'
    ]);
    exit;
}

$part2 = trim($data['part2']);

// Save part2 into file
if (file_put_contents("part2.txt", $part2) === false) {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to write part2.txt'
    ]);
    exit;
}

// Success response
echo json_encode([
    'success' => true,
    'part2'   => $part2
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
