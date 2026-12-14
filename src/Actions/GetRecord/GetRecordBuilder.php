<?php

declare(strict_types=1);

namespace Medas\JsonStorage\Actions\GetRecord;

use Medas\Core\Attributes\Service;
use Medas\StorageManager\Interfaces\Builders\GetBuilder;
use Medas\StorageManager\Shared\ValueSerializer;
use Medas\StorageManager\UnitOfWork\ActionSet;

#[Service]
readonly class GetRecordBuilder implements GetBuilder
{
    public function __construct(
        private ValueSerializer $serializer,
    )
    {
    }

    public function build(array $stores, array $filters): ActionSet
    {
        // Stored values are serialized (a uuid as its bytes), so the filters must be too
        $serializedFilters = array_map($this->serializer->serialize(...), $filters);

        return ActionSet::fromAction(new GetRecord($stores, $serializedFilters));
    }
}
