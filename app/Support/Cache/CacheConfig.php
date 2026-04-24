<?php

namespace App\Support\Cache;
use Illuminate\Support\Facades\Cache as LaravelCache;
use App\Enum\CacheDomainEnum;
use Closure;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class CacheConfig
{
    public static function list(CacheDomainEnum $domain, Closure $callback, ?string $suffix = null, ?string $extraTag = null)
    {
        $suffix = $suffix ?? 'list';
        return self::remember($domain, $suffix, $callback, $extraTag);
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public static function page(CacheDomainEnum $domain, Closure $callback)
    {
        $page = request()->get('page', 1);
        $all = request()->boolean('all');

        $suffix = $all ? 'all' : "page:{$page}";
        $key = self::key($domain, $suffix);

        return LaravelCache::tags(self::tag($domain))
            ->remember($key, 7200, function () use ($callback, $all) {
                $query = $callback();
                return $all ? $query->get() : $query->paginate(10);
            });
    }

    public static function flush(CacheDomainEnum $domain): void
    {
        LaravelCache::tags(self::tag($domain))->flush();
    }

    private static function remember(CacheDomainEnum $domain, string $suffix, Closure $callback, ?string $extraTag = null)
    {
        $key = self::key($domain, $suffix);
        return LaravelCache::tags(self::tag($domain, $extraTag))
            ->remember($key, 3600, $callback); // fixed 2 hours TTL
    }

    private static function key(CacheDomainEnum $domain, string $suffix): string
    {
        return "{$domain->value}:{$suffix}";
    }

    private static function tag(CacheDomainEnum $domain, ?string $extraTag = null): array
    {
        return $extraTag ? [$domain->value, $extraTag]: [$domain->value];
    }

    public static function vendorTag(int $vendorId): string
    {
        return "vendor:{$vendorId}";
    }

    public static function flushVendor(CacheDomainEnum $domain, int $vendorId): void
    {
        LaravelCache::tags([$domain->value, self::vendorTag($vendorId)])->flush();
    }
}
