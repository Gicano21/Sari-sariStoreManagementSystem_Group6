<?php

namespace App\Libraries;

use CodeIgniter\Cache\CacheInterface;
use Closure;
use RuntimeException;

class LoginAttemptLimiter
{
    private const INITIAL_FAILURE_LIMIT = 5;
    private const REPEAT_FAILURE_LIMIT = 3;
    private const LOCKOUT_SECONDS = 30;
    private const STATE_TTL = 86400;

    private Closure $clock;

    public function __construct(private CacheInterface $cache, ?Closure $clock = null)
    {
        $this->clock = $clock ?? static fn (): int => time();
    }

    public function remainingLockTime(string $username): int
    {
        $key = $this->key($username, 'locked_until');
        $lockedUntil = $this->cache->get($key);

        if ($lockedUntil === null) {
            return 0;
        }

        $remaining = (int) $lockedUntil - ($this->clock)();

        if ($remaining > 0) {
            return $remaining;
        }

        $this->cache->delete($key);
        $this->cache->delete($this->key($username, 'attempts'));

        return 0;
    }

    public function recordFailure(string $username): int
    {
        $remaining = $this->remainingLockTime($username);
        if ($remaining > 0) {
            return $remaining;
        }

        $attemptsKey = $this->key($username, 'attempts');
        $attempts = (int) $this->cache->get($attemptsKey) + 1;
        $this->save($attemptsKey, $attempts, self::STATE_TTL);

        $repeatKey = $this->key($username, 'repeat');
        $limit = $this->cache->get($repeatKey) === 1
            ? self::REPEAT_FAILURE_LIMIT
            : self::INITIAL_FAILURE_LIMIT;

        if ($attempts < $limit) {
            return 0;
        }

        $this->save(
            $this->key($username, 'locked_until'),
            ($this->clock)() + self::LOCKOUT_SECONDS,
            self::LOCKOUT_SECONDS,
        );
        $this->cache->delete($attemptsKey);
        $this->save($repeatKey, 1, self::STATE_TTL);

        return self::LOCKOUT_SECONDS;
    }

    public function clear(string $username): void
    {
        $this->cache->delete($this->key($username, 'attempts'));
        $this->cache->delete($this->key($username, 'locked_until'));
        $this->cache->delete($this->key($username, 'repeat'));
    }

    private function key(string $username, string $state): string
    {
        return 'login_lockout_' . hash('sha256', strtolower(trim($username))) . '_' . $state;
    }

    private function save(string $key, int $value, int $ttl): void
    {
        if (! $this->cache->save($key, $value, $ttl)) {
            throw new RuntimeException('Unable to persist login lockout state.');
        }
    }
}
