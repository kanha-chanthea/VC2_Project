interface CacheEntry<T> {
  data: T;
  timestamp: number;
  ttl: number;
}

class ApiCache {
  private store = new Map<string, CacheEntry<any>>();
  private defaultTTL = 60000;

  get<T>(key: string): T | null {
    const entry = this.store.get(key);
    if (!entry) return null;
    if (Date.now() - entry.timestamp > entry.ttl) {
      this.store.delete(key);
      return null;
    }
    return entry.data as T;
  }

  set<T>(key: string, data: T, ttl?: number): void {
    this.store.set(key, {
      data,
      timestamp: Date.now(),
      ttl: ttl ?? this.defaultTTL,
    });
  }

  invalidate(key: string): void {
    this.store.delete(key);
  }

  invalidateByPrefix(prefix: string): void {
    for (const key of this.store.keys()) {
      if (key.startsWith(prefix)) {
        this.store.delete(key);
      }
    }
  }

  clear(): void {
    this.store.clear();
  }
}

export const apiCache = new ApiCache();

export function withCache<T>(
  cacheKey: string,
  fetcher: () => Promise<T>,
  ttl?: number,
): Promise<T> {
  const cached = apiCache.get<T>(cacheKey);
  if (cached !== null) return Promise.resolve(cached);

  return fetcher().then((data) => {
    apiCache.set(cacheKey, data, ttl);
    return data;
  });
}
