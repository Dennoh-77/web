<?php

// Save payment response
$data = file_get_contents("php://input");

// Save to file (for now)
file_put_contents("mpesa_log.txt", $data . PHP_EOL, FILE_APPEND);

// OPTIONAL: decode response
$response = json_decode($data);

http_response_code(200);