<?php

declare(strict_types=1);

namespace Medas\JsonStorage\Data;

use Medas\JsonStorage\StorageFile;

class FileData
{
    public readonly string|null $keyName;
    public readonly array $fieldNames;
    private array $data;
    private bool $hasUnflushedChanges = false;
    private array $defaults;

    public function __construct(
        public readonly StorageFile $file,
        iterable                    $content,
    )
    {
        $this->keyName = $content['keyName'];
        $this->fieldNames = $content['fieldNames'];
        $this->data = $content['data'];
        $this->defaults = $content['defaults'];
    }

    public function data(): iterable
    {
        foreach ($this->data as $key => $datum) {
            yield $key => $this->getDatum($key);
        }
    }

    public function content(): array
    {
        return [
            'keyName' => $this->keyName,
            'fieldNames' => $this->fieldNames,
            'defaults' => $this->defaults,
            'data' => $this->data,
        ];
    }

    public function dataCount(): int
    {
        return count($this->data);
    }

    public function getDatum(mixed $key): array|null
    {
        // A record without a key cannot be stored, so it cannot be found either
        if ($key === null) {
            return null;
        }

        $key = $this->arrayKey($key);

        if (!isset($this->data[$key])) {
            return null;
        }

        if ($this->keyName === null) {
            return $this->data[$key];
        }

        return array_merge($this->defaults, [$this->keyName => $key] + $this->data[$key]);
    }

    public function setDatum(mixed $key, array $data): void
    {
        $this->data[$this->arrayKey($key)] = $data;
        $this->hasUnflushedChanges = true;
    }

    public function unsetDatum(mixed $key): void
    {
        unset($this->data[$this->arrayKey($key)]);

        $this->hasUnflushedChanges = true;
    }

    // Ids can be objects, such as a uuid, which cannot index an array; the json file stores
    // its keys as strings anyway
    private function arrayKey(mixed $key): int|string
    {
        return $key instanceof \Stringable ? (string) $key : $key;
    }

    public function hasUnflushedChanges(): bool
    {
        return $this->hasUnflushedChanges;
    }

    public function hasBeenFlushed(): void
    {
        $this->hasUnflushedChanges = false;
    }
}
