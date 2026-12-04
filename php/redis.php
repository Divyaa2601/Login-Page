
<?php

require_once __DIR__ . '/config.php';

function getRedisConnection()
{
    try {
        $redisUrl = getenv('REDIS_URL');

        if ($redisUrl) {
            $parts = parse_url($redisUrl);

            if (!$parts || empty($parts['host'])) {
                throw new Exception('Invalid Redis URL');
            }

            $redis = new Redis();

            $redis->connect(
                $parts['host'],
                $parts['port'] ?? 6379,
                5
            );

            if (!empty($parts['pass'])) {
                $redis->auth(
                    isset($parts['user'])
                        ? [$parts['user'], $parts['pass']]
                        : $parts['pass']
                );
            }

            return $redis;
        }

        // Local development fallback
        $redis = new Redis();
        $redis->connect(REDIS_HOST, REDIS_PORT, 2);

        return $redis;

    } catch (Throwable $e) {
        error_log('Redis connection error: ' . $e->getMessage());
        throw new Exception('Redis connection failed');
    }
}
