<?php

declare(strict_types=1);

namespace Medas\JsonStorage\Fetchers;

use Medas\Core\Attributes\Service;
use Medas\EntityManager\MetaData\Property;
use Medas\JsonStorage\{Data\DataManager, Data\FileData, StorageFile};
use Medas\StorageManager\Interfaces\{
    Fetchers\CollectionRecordFetcher as CollectionRecordFetcherInterface,
    Store
};
use Medas\StorageManager\Shared\ValueSerializer;

#[Service]
readonly class CollectionRecordFetcher implements CollectionRecordFetcherInterface
{
    public function __construct(
        private DataManager     $dataManager,
        private ValueSerializer $serializer,
    )
    {
    }

    public function fetch(Store $store, object $entity, Property $property): iterable
    {
        /** @var StorageFile $store */
        $fileData = $this->dataManager->get($store);
        $key = $this->fetchKey($entity, $fileData);
        $data = $fileData->getDatum($key);

        foreach ($data[$property->name] as $id) {
            yield ['value' => $id];
        }
    }

    private function fetchKey(object $entity, FileData $fileData): mixed
    {
        $entityReflector = new \ReflectionClass($entity);

        // Records are keyed by the serialized id (a uuid as its bytes)
        return $this->serializer->serialize($entityReflector->getProperty($fileData->keyName)->getValue($entity));
    }
}
