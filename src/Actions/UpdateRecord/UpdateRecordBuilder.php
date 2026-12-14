<?php

declare(strict_types=1);

namespace Medas\JsonStorage\Actions\UpdateRecord;

use Medas\Core\Attributes\Service;
use Medas\EntityManager\Selector\Slice;
use Medas\JsonStorage\StorageFile;
use Medas\StorageManager\Interfaces\{Builders\UpdateBuilder, Store};
use Medas\StorageManager\Shared\ValueSerializer;
use Medas\StorageManager\UnitOfWork\ActionSet;

#[Service]
readonly class UpdateRecordBuilder implements UpdateBuilder
{
    public function __construct(
        private ValueSerializer $serializer,
    )
    {
    }

    public function build(
        Store      $store,
        array      $updates,
        array      $conditions,
        array      $sorts = [],
        Slice|null $slice = null
    ): ActionSet
    {
        // TODO: implement $sorts and $slice
        // Stored values are serialized (a uuid as its bytes), so the conditions must be too
        $serializedConditions = array_map($this->serializer->serialize(...), $conditions);

        /** @var StorageFile $store */
        return ActionSet::fromAction(new UpdateRecord($store, $updates, $serializedConditions));
    }
}
