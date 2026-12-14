<?php

declare(strict_types=1);

namespace Medas\JsonStorage\Actions\InsertRecord;

use Medas\Core\Attributes\Service;
use Medas\JsonStorage\Data\DataManager;
use Medas\StorageManager\Entities\LastInsertIdPlaceholder;

#[Service]
readonly class InsertRecordExecutor
{
    public function __construct(
        private DataManager $dataManager,
    )
    {
    }

    public function execute(InsertRecord $action): void
    {
        $content = $this->dataManager->get($action->file);

        if ($content->keyName === null || !isset($action->data[$content->keyName])) {
            $key = $content->dataCount() + 1;
        }
        else {
            // A dependent (child-store) row shares the id its entity got from the id-store
            // row, which ran before it; the placeholder reads that id from the entity
            if ($action->data[$content->keyName] instanceof LastInsertIdPlaceholder) {
                $key = $action->data[$content->keyName]->value();
                $action->data[$content->keyName] = $key;
            }
            else {
                $key = $action->data[$content->keyName];
            }
        }

        $action->insertId = $key;

        $content->setDatum($key, $action->data);
    }
}
