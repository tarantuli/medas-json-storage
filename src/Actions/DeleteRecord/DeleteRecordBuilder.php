<?php

declare(strict_types=1);

namespace Medas\JsonStorage\Actions\DeleteRecord;

use Medas\Core\Attributes\Service;
use Medas\EntityManager\Selector\Slice;
use Medas\JsonStorage\StorageFile;
use Medas\StorageManager\Interfaces\{Builders\DeleteBuilder, Store};
use Medas\StorageManager\Shared\ValueSerializer;
use Medas\StorageManager\UnitOfWork\{ActionSet, Priority};

#[Service]
readonly class DeleteRecordBuilder implements DeleteBuilder
{
    public function __construct(
        private ValueSerializer $serializer,
    )
    {
    }

    public function build(
        Store      $store,
        array      $conditions,
        Priority   $priority = Priority::DeleteRecord,
        array      $sorts = [],
        Slice|null $slice = null
    ): ActionSet
    {
        // TODO: implement $sorts and $slice
        // Stored values are serialized (a uuid as its bytes), so the conditions must be too
        $serializedConditions = array_map($this->serializer->serialize(...), $conditions);

        /** @var StorageFile $store */
        return ActionSet::fromAction(new DeleteRecord($store, $serializedConditions, $priority));
    }
}
