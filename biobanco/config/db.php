<?php
/**
 * Biobanco — Database Configuration
 * As credenciais são lidas do ficheiro .env na raiz do projecto.
 */

// ── Carregar .env ────────────────────────────────────────────────────────────
$envFile = __DIR__ . '/../.env'; 

if (!file_exists($envFile)) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Ficheiro .env não encontrado.']);
    exit;
}

foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    $line = trim($line);
    // Ignorar comentários e linhas vazias
    if ($line === '' || str_starts_with($line, '#')) continue;
    
    // Garantir que a linha tem um sinal de igual
    if (!str_contains($line, '=')) continue;

    [$key, $value] = explode('=', $line, 2);
    $_ENV[trim($key)] = trim($value);
}

define('DB_HOST',          $_ENV['DB_HOST']          ?? 'localhost');
define('DB_PORT',          $_ENV['DB_PORT']          ?? '');
define('DB_DATABASE',      $_ENV['DB_DATABASE']      ?? '');
// Aceita tanto as chaves do Laravel (DB_USERNAME/DB_PASSWORD) como as antigas (DB_USER/DB_PASS)
define('DB_USER',          $_ENV['DB_USERNAME']      ?? $_ENV['DB_USER'] ?? '');
define('DB_PASS',          $_ENV['DB_PASSWORD']      ?? $_ENV['DB_PASS'] ?? '');
define('DB_CHARSET',       $_ENV['DB_CHARSET']       ?? 'utf8mb4');
define('STORAGE_BASE_URL', rtrim($_ENV['STORAGE_BASE_URL'] ?? '/storage', '/'));
define('API_BASE_URL',     rtrim($_ENV['API_BASE_URL'] ?? 'http://127.0.0.1:8000/api', '/'));
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Returns a singleton PDO connection.
 */
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $connection = $_ENV['DB_CONNECTION'] ?? 'mysql';

        if ($connection === 'sqlite') {
            $dbPath = $_ENV['DB_DATABASE'] ?? '';
            // If it's a relative path, we might need to resolve it. 
            // In Laravel .env it's usually absolute or relative to the Laravel root.
            $dsn = 'sqlite:' . $dbPath;
            try {
                $pdo = new PDO($dsn, null, null, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Falha na ligação à base de dados SQLite: ' . $e->getMessage()]);
                exit;
            }
        } else {
            $dsn = 'mysql:host=' . DB_HOST;
            if (DB_PORT !== '') {
                $dsn .= ';port=' . DB_PORT;
            }
            $dsn .= ';dbname=' . DB_DATABASE . ';charset=' . DB_CHARSET;
            try {
                $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Falha na ligação à base de dados MySQL.']);
                exit;
            }
        }
    }
    return $pdo;
}

/**
 * Devolve o URL completo de um ficheiro em storage, ou um fallback.
 */
function storageUrl(?string $path, string $fallback = ''): string {
    if (empty($path)) return $fallback;
    if (preg_match('~^https?://~i', $path)) return $path;
    if (str_starts_with($path, '/')) return $path;
    return STORAGE_BASE_URL . '/' . ltrim($path, '/');
}

/**
 * Devolve um URL de storage com cache-busting opcional.
 */
function storageUrlVersioned(?string $path, string|DateTimeInterface|null $version = null, string $fallback = ''): string {
    $url = storageUrl($path, $fallback);

    if ($url === '' || $version === null || $version === '') {
        return $url;
    }

    if ($version instanceof DateTimeInterface) {
        $version = (string) $version->getTimestamp();
    }

    $version = trim((string) $version);

    if ($version === '') {
        return $url;
    }

    if (preg_match('/(?:\\?|&)v=/i', $url)) {
        return $url;
    }

    return $url . (str_contains($url, '?') ? '&' : '?') . 'v=' . rawurlencode($version);
}

function normalizeApiMediaUrls(mixed $value): mixed {
    if (is_array($value)) {
        foreach ($value as $key => $item) {
            $value[$key] = normalizeApiMediaUrls($item);
        }

        return $value;
    }

    if (!is_string($value)) {
        return $value;
    }

    if (preg_match('~^https?://[^/]+/storage/(.+)$~i', $value, $matches)) {
        return STORAGE_BASE_URL . '/' . ltrim($matches[1], '/');
    }

    return $value;
}

/**
 * Placeholder neutro para miniaturas.
 */
function imagePlaceholderUrl(): string {
    return 'image-placeholder.svg';
}

/**
 * Faz pedidos HTTP simples à API Laravel pública do Biobanco.
 *
 * @return array{ok:bool,status:int,data:mixed,raw:string,error:?string}
 */
function apiRequest(string $method, string $path, ?array $payload = null): array {
    $url = API_BASE_URL . '/' . ltrim($path, '/');

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        $headers = ['Accept: application/json'];

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => strtoupper($method),
            CURLOPT_TIMEOUT => 10,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_HTTPHEADER => $headers,
        ]);

        if ($payload !== null) {
            $body = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $headers[] = 'Content-Type: application/json';
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        }

        $raw = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $error = curl_error($ch) ?: null;

        if ($raw === false || $raw === null) {
            return ['ok' => false, 'status' => $status, 'data' => null, 'raw' => '', 'error' => $error ?: 'Falha no pedido à API.'];
        }

        $data = json_decode($raw, true);

        return [
            'ok' => $status >= 200 && $status < 300,
            'status' => $status,
            'data' => normalizeApiMediaUrls($data),
            'raw' => $raw,
            'error' => $error,
        ];
    }

    $context = stream_context_create([
        'http' => [
            'method' => strtoupper($method),
            'header' => implode("\r\n", array_filter([
                'Accept: application/json',
                $payload !== null ? 'Content-Type: application/json' : null,
            ])),
            'content' => $payload !== null ? json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
            'timeout' => 10,
        ],
    ]);

    $raw = @file_get_contents($url, false, $context);
    $status = 0;
    $headers = function_exists('http_get_last_response_headers')
        ? http_get_last_response_headers()
        : ($http_response_header ?? []);

    if (isset($headers[0]) && preg_match('/\s(\d{3})\s/', $headers[0], $m)) {
        $status = (int) $m[1];
    }

    $data = $raw !== false ? json_decode($raw, true) : null;

    return [
        'ok' => $raw !== false && $status >= 200 && $status < 300,
        'status' => $status,
        'data' => normalizeApiMediaUrls($data),
        'raw' => $raw !== false ? $raw : '',
        'error' => $raw === false ? 'Falha no pedido à API.' : null,
    ];
}

function apiGetJson(string $path, array $query = []): array {
    if (!empty($query)) {
        $path .= (str_contains($path, '?') ? '&' : '?') . http_build_query($query);
    }

    return apiRequest('GET', $path);
}

function apiPostJson(string $path, array $payload): array {
    return apiRequest('POST', $path, $payload);
}

/**
 * Formats a date string in Portuguese.
 */
function formatDatePT(string $dateStr): string {
    $months = [
        1=>'Janeiro',2=>'Fevereiro',3=>'Março',4=>'Abril',
        5=>'Maio',6=>'Junho',7=>'Julho',8=>'Agosto',
        9=>'Setembro',10=>'Outubro',11=>'Novembro',12=>'Dezembro'
    ];
    try {
        $dt = new DateTime($dateStr);
        return $dt->format('j') . ' de ' . $months[(int)$dt->format('n')] . ', ' . $dt->format('Y');
    } catch (Exception $e) {
        return $dateStr;
    }
}

/**
 * Truncates text to a given length.
 */
function truncate(string $text, int $len = 140): string {
    $text = strip_tags($text);
    return mb_strlen($text) > $len ? mb_substr($text, 0, $len) . '…' : $text;
}

/**
 * Escapes HTML entities.
 */
function e(string $val): string {
    return htmlspecialchars($val, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Renderiza HTML já sanitizado pela API editorial, com uma camada mínima
 * adicional de proteção para o portal público.
 */
function normalizeEditorHtmlForPortal(string $html): string {
    $value = trim($html);

    if ($value === '' || !class_exists('DOMDocument')) {
        return $value;
    }

    $previous = libxml_use_internal_errors(true);
    $dom = new DOMDocument('1.0', 'UTF-8');
    $loaded = $dom->loadHTML(
        '<?xml encoding="utf-8" ?><div>' . $value . '</div>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );

    if (!$loaded) {
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        return $value;
    }

    $root = $dom->documentElement;

    if (!$root instanceof DOMElement) {
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        return $value;
    }

    $lists = [];
    foreach ($root->getElementsByTagName('ol') as $list) {
        $lists[] = $list;
    }

    foreach ($lists as $list) {
        if (!$list instanceof DOMElement || !$list->parentNode) {
            continue;
        }

        $replacementLists = [];
        $currentList = null;
        $currentTag = null;

        foreach ($list->childNodes as $child) {
            if (!$child instanceof DOMElement || strtolower($child->tagName) !== 'li') {
                continue;
            }

            $listMode = strtolower($child->getAttribute('data-list'));
            $targetTag = $listMode === 'bullet' ? 'ul' : 'ol';

            if (!$currentList instanceof DOMElement || $currentTag !== $targetTag) {
                $currentList = $dom->createElement($targetTag);
                $replacementLists[] = $currentList;
                $currentTag = $targetTag;
            }

            $item = $dom->createElement('li');
            while ($child->firstChild) {
                $item->appendChild($child->firstChild);
            }

            $currentList->appendChild($item);
        }

        if (!$replacementLists) {
            continue;
        }

        foreach ($replacementLists as $replacementList) {
            $list->parentNode->insertBefore($replacementList, $list);
        }

        $list->parentNode->removeChild($list);
    }

    $output = '';
    foreach ($root->childNodes as $child) {
        $output .= $dom->saveHTML($child);
    }

    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    return $output;
}

function renderRichText(?string $html): string {
    if (empty($html)) {
        return '';
    }

    $clean = normalizeEditorHtmlForPortal($html);
    $clean = preg_replace('#<(script|style)[^>]*>.*?</\\1>#is', '', $clean);
    $clean = preg_replace('/on[a-z]+\s*=\s*("|\').*?\\1/isu', '', $clean);
    $clean = preg_replace('/javascript:/iu', '', $clean);

    return strip_tags($clean, '<p><br><strong><b><em><i><u><ul><ol><li><blockquote><h2><h3><h4><a><code><pre>');
}

/**
 * Parte o conteúdo rico em blocos top-level para permitir inserções editoriais
 * entre parágrafos, títulos, listas e citações.
 *
 * @return string[]
 */
function extractRichTextBlocks(?string $html): array {
    $clean = renderRichText($html);

    if ($clean === '') {
        return [];
    }

    if (!class_exists('DOMDocument')) {
        return [$clean];
    }

    $previous = libxml_use_internal_errors(true);
    $dom = new DOMDocument('1.0', 'UTF-8');
    $loaded = $dom->loadHTML(
        '<?xml encoding="utf-8" ?><div>' . $clean . '</div>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );

    if (!$loaded) {
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        return [$clean];
    }

    $root = $dom->documentElement;

    if (!$root instanceof DOMElement) {
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        return [$clean];
    }

    $blocks = [];

    foreach ($root->childNodes as $child) {
        if ($child instanceof DOMText) {
            $text = trim($child->textContent);

            if ($text !== '') {
                $blocks[] = '<p>' . e($text) . '</p>';
            }

            continue;
        }

        if ($child instanceof DOMElement) {
            $blocks[] = $dom->saveHTML($child);
        }
    }

    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    return $blocks ?: [$clean];
}

function normalizeNewsInsertAfter(int|string|null $value): ?int {
    if ($value === null || $value === '') {
        return null;
    }

    $position = (int) $value;

    return $position >= 1 ? min(100, $position) : null;
}

function normalizeNewsTemplate(?string $template): string {
    return in_array($template, ['headline_stack', 'spotlight_split'], true)
        ? $template
        : 'headline_stack';
}

function normalizeNewsFontSize(int|string|null $value, int $default, int $min, int $max): int {
    $size = (int) ($value ?: $default);

    return max($min, min($max, $size));
}

/**
 * @return array{key:string,label:string,sequence:string,description:string}
 */
function newsTemplateMeta(?string $template): array {
    $normalized = normalizeNewsTemplate($template);

    if ($normalized === 'spotlight_split') {
        return [
            'key' => $normalized,
            'label' => 'Template 2',
            'sequence' => 'Capa + headline alternado',
            'description' => 'Abertura editorial em duas colunas com destaque lateral para a imagem e para as menções.',
        ];
    }

    return [
        'key' => 'headline_stack',
        'label' => 'Template 1',
        'sequence' => 'Headline > capa > corpo',
        'description' => 'Estrutura directa com headline, capa, lead em destaque e texto corrido.',
    ];
}

function newsTemplateLeadQuote(?string $html, string $fallback = ''): string {
    $html = (string) ($html ?? '');

    if ($html !== '' && preg_match('#<blockquote[^>]*>(.*?)</blockquote>#is', $html, $match)) {
        $quote = trim(preg_replace('/\s+/u', ' ', strip_tags($match[1] ?? '')));
        if ($quote !== '') {
            return mb_strlen($quote) > 180 ? mb_substr($quote, 0, 180) . '…' : $quote;
        }
    }

    $fallback = trim(preg_replace('/\s+/u', ' ', strip_tags($fallback)));

    if ($fallback === '') {
        return 'Citacoes e mencoes ganham destaque nesta composicao editorial.';
    }

    return mb_strlen($fallback) > 180 ? mb_substr($fallback, 0, 180) . '…' : $fallback;
}
