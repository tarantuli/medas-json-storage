<?php

declare(strict_types=1);

namespace Medas\JsonStorage\Actions\UpdateCollection;

use Medas\Core\{Attributes\Service, Interfaces\ManagedCollection, Types\Collection};
use Medas\JsonStorage\StorageFile;
use Medas\StorageManager\Interfaces\{Builders\CollectionUpdateBuilder, Store};
use Medas\StorageManager\UnitOfWork\ActionSet;

#[Service]
readonly class UpdateCollectionBuilder implements CollectionUpdateBuilder
{
    public function build(
        Store             $store,
        object            $entity,
        string            $name,
        Collection        $type,
        ManagedCollection $values
    ): ActionSet
    {
        // Taken now: the entity persister resets the collection's change tracking right after
        // queueing this update, so by the time it executes the changes would be gone
        $additions = iterator_to_array($values->getAdditions(), false);
        $deletions = iterator_to_array($values->getDeletions(), false);

        /** @var StorageFile $store */
        return ActionSet::fromAction(new UpdateCollection($store, $entity, $name, $type, $additions, $deletions));
    }
}
