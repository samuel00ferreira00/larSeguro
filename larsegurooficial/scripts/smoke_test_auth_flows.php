<?php

declare(strict_types=1);

function request(string $method, string $url, array $postData = [], string $cookieFile = ''): array
{
    $ch = curl_init($url);

    $headers = [];
    if ($method === 'POST') {
        $headers[] = 'Content-Type: application/x-www-form-urlencoded';
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    }

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HEADER => false,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_COOKIEJAR => $cookieFile,
        CURLOPT_COOKIEFILE => $cookieFile,
        CURLOPT_TIMEOUT => 15,
    ]);

    $body = curl_exec($ch);
    if ($body === false) {
        throw new RuntimeException('Erro HTTP: ' . curl_error($ch));
    }

    $result = [
        'url' => (string) curl_getinfo($ch, CURLINFO_EFFECTIVE_URL),
        'status' => (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE),
        'body' => (string) $body,
    ];

    return $result;
}

function assert_contains(string $haystack, string $needle, string $message): void
{
    if (strpos($haystack, $needle) === false) {
        throw new RuntimeException($message);
    }
}

$baseUrl = 'http://127.0.0.1:8012';
$users = [
    'utente' => [
        'email' => 'iot.demo@larseguro.local',
        'senha' => 'Teste1234',
        'home' => '/views/painel_utente.php',
        'mustContain' => 'Painel do Utente',
    ],
    'admin' => [
        'email' => 'admin.demo@larseguro.local',
        'senha' => 'Teste1234',
        'home' => '/views/dashboard.php',
        'mustContain' => 'Dashboard',
    ],
];

foreach ($users as $role => $credentials) {
    $cookieFile = tempnam(sys_get_temp_dir(), 'larseguro_cookie_');
    if ($cookieFile === false) {
        throw new RuntimeException('Nao foi possivel criar ficheiro temporario de cookies.');
    }

    try {
        $loginResponse = request('POST', $baseUrl . '/controllers/AuthController.php', [
            'email' => $credentials['email'],
            'senha' => $credentials['senha'],
        ], $cookieFile);

        echo strtoupper($role) . ' LOGIN -> ' . $loginResponse['url'] . PHP_EOL;
        assert_contains($loginResponse['url'], $credentials['home'], 'Login nao redirecionou para a pagina esperada.');

        $homeResponse = request('GET', $baseUrl . $credentials['home'], [], $cookieFile);
        echo strtoupper($role) . ' HOME -> ' . $homeResponse['url'] . PHP_EOL;
        assert_contains($homeResponse['body'], $credentials['mustContain'], 'Pagina principal nao carregou o conteudo esperado.');

        $logoutResponse = request('GET', $baseUrl . '/controllers/LogoutController.php', [], $cookieFile);
        echo strtoupper($role) . ' LOGOUT -> ' . $logoutResponse['url'] . PHP_EOL;
        assert_contains($logoutResponse['url'], '/views/login.php', 'Logout nao redirecionou para login.');

        echo strtoupper($role) . ' OK' . PHP_EOL;
    } finally {
        @unlink($cookieFile);
    }
}
