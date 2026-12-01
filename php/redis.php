<?php

function getRedisConnection()
{
    try {

        $redis = new Redis();

        $redis->connect(
            '127.0.0.1',
            6379,
            2
        );

        return $redis;

    } catch (Exception $e) {

        throw new Exception(
            'Redis connection failed: ' . $e->getMessage()
        );
    }
}