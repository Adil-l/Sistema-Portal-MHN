<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método não permitido.']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Dados inválidos.']);
    exit;
}

$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateFile = sys_get_temp_dir() . '/biobanco_contact_rate.json';
$window = 300;
$limit = 5;
$now = time();
$entries = [];

if (is_file($rateFile)) {
    $entries = json_decode((string) file_get_contents($rateFile), true);
    if (!is_array($entries)) {
        $entries = [];
    }
}

$entries[$ip] = array_values(array_filter($entries[$ip] ?? [], fn ($ts) => is_int($ts) && ($now - $ts) < $window));
if (count($entries[$ip]) >= $limit) {
    http_response_code(429);
    echo json_encode(['success' => false, 'error' => 'Muitas tentativas em pouco tempo. Aguarde alguns minutos e tente novamente.']);
    exit;
}
$entries[$ip][] = $now;
@file_put_contents($rateFile, json_encode($entries));

$payload = [
    'name' => trim((string) ($data['name'] ?? '')),
    'email' => trim((string) ($data['email'] ?? '')),
    'phone' => trim((string) ($data['phone'] ?? '')) ?: null,
    'type' => trim((string) ($data['type'] ?? '')),
    'subject' => trim((string) ($data['subject'] ?? '')),
    'preferred_date' => !empty($data['preferred_date']) ? $data['preferred_date'] : null,
    'message' => trim((string) ($data['message'] ?? '')),
    'website' => trim((string) ($data['website'] ?? '')),
];

$response = apiPostJson('/portal/contact', $payload);
http_response_code($response['status'] ?: 500);
echo json_encode(is_array($response['data']) ? $response['data'] : [
    'success' => false,
    'error' => 'Erro ao comunicar com a API do portal.',
]);
