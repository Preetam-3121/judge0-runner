<?php
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);
$code = $data["code"] ?? "";
$lang = $data["lang"] ?? "c";

$langMap = [
    "c" => 50,
    "cpp" => 54,
    "java" => 62
];

$payload = [
    "language_id" => $langMap[$lang] ?? 50,
    "source_code" => $code
];

$ch = curl_init("https://ce.judge0.com/submissions?base64_encoded=false&wait=true");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
    CURLOPT_POSTFIELDS => json_encode($payload)
]);

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

echo json_encode([
    "output" =>
        $result["stdout"]
        ?? $result["stderr"]
        ?? $result["compile_output"]
        ?? "No output"
]);
