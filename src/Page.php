<?php

declare(strict_types=1);

namespace Centoculus;

use Closure;
use Generator;
use IteratorAggregate;

/**
 * One page of a list, with the way to the next one. Iterating it walks
 * every item of this and all following pages.
 *
 * @template T
 *
 * @implements IteratorAggregate<int, T>
 */
final class Page implements IteratorAggregate
{
    /**
     * @param  list<T>  $data
     * @param  array<string, mixed>  $meta
     * @param  Closure(int): Page<T>  $fetch
     */
    public function __construct(
        public readonly array $data,
        public readonly array $meta,
        private readonly Closure $fetch,
    ) {}

    public function currentPage(): int
    {
        return (int) ($this->meta['current_page'] ?? 1);
    }

    public function lastPage(): int
    {
        return (int) ($this->meta['last_page'] ?? 1);
    }

    public function total(): int
    {
        return (int) ($this->meta['total'] ?? count($this->data));
    }

    public function hasMore(): bool
    {
        return $this->currentPage() < $this->lastPage();
    }

    /**
     * The next page, or null on the last one.
     *
     * @return Page<T>|null
     */
    public function next(): ?self
    {
        return $this->hasMore() ? ($this->fetch)($this->currentPage() + 1) : null;
    }

    /**
     * @return Generator<int, T>
     */
    public function getIterator(): Generator
    {
        $page = $this;

        while ($page !== null) {
            yield from $page->data;
            $page = $page->next();
        }
    }
}
