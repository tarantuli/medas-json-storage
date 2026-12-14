<?php

declare(strict_types=1);

namespace Medas\JsonStorage\Actions\UpdateCollection;

use Medas\Core\Attributes\Service;
use Medas\EntityManager\Entities\IdValue;
use Medas\JsonStorage\Data\{DataManager, FileData};
use Medas\StorageManager\Shared\ValueSerializer;

#[Service]
readonly class UpdateCollectionExecutor
{
    public function __construct(
        private DataManager     $dataManager,
        private IdValue         $idValue,
        private ValueSerializer $serializer,
    )
    {
    }

    public function execute(UpdateCollection $action): void
    {
        $content = $this->dataManager->get($action->file);
        $key = $this->fetchKey($action, $content);
        $data = $content->getDatum($key);

        foreach ($action->additions as $addition) {
            $data[$action->name][] = $this->idValue->fromEntity($addition);
        }

        foreach ($action->deletions as $deletion) {
            unset($data[$action->name][array_search($this->idValue->fromEntity($deletion), $data[$action->name])]);
        }

        $data[$action->name] = array_values($data[$action->name]);

        $content->setDatum($key, $data);
    }

    private function fetchKey(UpdateCollection $action, FileData $content): mixed
    {
        $entityReflector = new \ReflectionClass($action->entity);

        // Records are keyed by the serialized id (a uuid as its bytes)
        return $this->serializer->serialize($entityReflector->getProperty($content->keyName)->getValue($action->entity));
    }
}
