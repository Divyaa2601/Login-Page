
<?php

require_once __DIR__ . '/config.php';

function getRedisConnection()
{
    try {
        $redis = new Redis();

        // Use Railway Redis URL when deployed
        if (REDIS_URL !== '') {
            $url = parse_url(REDIS_URL);

            if (!$url || empty($url['host'])) {
                throw new Exception('Invalid Redis URL');
            }

            $host = $url['host'];
            $port = $url['port'] ?? 6379;

            $redis->connect($host, $port, 5);

            if (!empty($url['pass'])) {
                $redis->auth($url['pass']);
            }

            if (!empty($url['path']) && $url['path'] !== '/') {
                $redis->select((int) ltrim($url['path'], '/'));
            }
        } else {
            // Local development
            $redis->connect(REDIS_HOST, REDIS_PORT, 5);
        }

        return $redis;

    } catch (Throwable $e) {

    error_log("Login Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Login failed. Please try again.'
    ]);
}
}
