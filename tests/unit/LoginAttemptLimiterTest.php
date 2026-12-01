<?php

use App\Libraries\LoginAttemptLimiter;
use CodeIgniter\Cache\CacheInterface;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class LoginAttemptLimiterTest extends CIUnitTestCase
{
    public function testLocksAfterFiveFailuresThenThreeFailuresAfterCooldown(): void
    {
        $now = 1000;
        $values = [];
        $cache = $this->createMock(CacheInterface::class);
        $cache->method('get')->willReturnCallback(
            static function (string $key) use (&$values): mixed {
                return $values[$key] ?? null;
            },
        );
        $cache->method('save')->willReturnCallback(
            static function (string $key, mixed $value, int $ttl) use (&$values): bool {
                $values[$key] = $value;

                return true;
            },
        );
        $cache->method('delete')->willReturnCallback(
            static function (string $key) use (&$values): bool {
                unset($values[$key]);

                return true;
            },
        );

        $limiter = new LoginAttemptLimiter($cache, static function () use (&$now): int {
            return $now;
        });

        for ($attempt = 1; $attempt < 5; $attempt++) {
            $this->assertSame(0, $limiter->recordFailure('shop-owner'));
        }
        $this->assertSame(30, $limiter->recordFailure('shop-owner'));
        $this->assertSame(30, $limiter->remainingLockTime('shop-owner'));

        $now += 30;
        $this->assertSame(0, $limiter->remainingLockTime('shop-owner'));
        $this->assertSame(0, $limiter->recordFailure('shop-owner'));
        $this->assertSame(0, $limiter->recordFailure('shop-owner'));
        $this->assertSame(30, $limiter->recordFailure('shop-owner'));
        $this->assertSame(30, $limiter->remainingLockTime('shop-owner'));
    }

    public function testSuccessfulLoginClearsFailureHistory(): void
    {
        $values = [];
        $cache = $this->createMock(CacheInterface::class);
        $cache->method('get')->willReturnCallback(
            static function (string $key) use (&$values): mixed {
                return $values[$key] ?? null;
            },
        );
        $cache->method('save')->willReturnCallback(
            static function (string $key, mixed $value, int $ttl) use (&$values): bool {
                $values[$key] = $value;

                return true;
            },
        );
        $cache->method('delete')->willReturnCallback(
            static function (string $key) use (&$values): bool {
                unset($values[$key]);

                return true;
            },
        );

        $limiter = new LoginAttemptLimiter($cache);
        $limiter->recordFailure('shop-owner');
        $limiter->clear('shop-owner');

        $this->assertSame(0, $limiter->recordFailure('shop-owner'));
    }
}
