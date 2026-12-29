<?php

declare(strict_types=1);

namespace IgniterLabs\SquarePOS\Jobs\Concerns;

use IgniterLabs\SquarePOS\Models\Settings;
use Square\Types\CatalogObject;

trait PullsCatalogPages
{
    /**
     * Imports for a short while, then carries on in a new job, so a large catalog
     * is not stopped by the queue worker's time limit.
     */
    protected function pullCatalogPages(string $objectType, string $cursorKey, string $beginKey, bool $related, callable $import): void
    {
        $stopAt = now()->addSeconds(20);
        $pendingKey = 'beginTimesPending.'.$beginKey;
        $importedKey = 'importedFromPage.'.$beginKey;
        if (!$this->syncTask->getConfigData($pendingKey)) {
            $this->syncTask->setConfigData($pendingKey, now()->toISOString())->save();
        }

        $response = $this->square->searchCatalogObjects([
            'object_types' => [$objectType],
            'cursor' => $this->syncTask->getConfigData($cursorKey),
            'limit' => $this->syncTask->batchSize(),
            'beginTime' => Settings::searchBeginTime($beginKey),
        ], $related, true);

        $imported = (array)$this->syncTask->getConfigData($importedKey, []);
        $catalogObjects = collect($response->getObjects())
            ->filter(fn(CatalogObject $catalogObject): bool => strtoupper($catalogObject->getType()) === $objectType)
            ->except($imported);

        foreach ($catalogObjects as $squareId => $catalogObject) {
            $import(collect([$squareId => $catalogObject]), $response);
            $imported[] = $squareId;

            if (now()->gte($stopAt) && $squareId !== $catalogObjects->keys()->last()) {
                $this->syncTask->setConfigData($importedKey, $imported);
                $this->prependToChain(new self($this->syncTask));

                return;
            }
        }

        $this->syncTask->forgetConfigData($importedKey);

        if ($cursor = $response->getResponse()->getCursor()) {
            $this->syncTask->setConfigData($cursorKey, $cursor);
            $this->prependToChain(new self($this->syncTask));

            return;
        }

        $beginTime = $this->syncTask->getConfigData($pendingKey);
        if (is_string($beginTime) && $beginTime !== '') {
            Settings::rememberSearchBeginTime($beginKey, $beginTime);
        }

        $this->syncTask->forgetConfigData($cursorKey);
        $this->syncTask->forgetConfigData($pendingKey);
        $this->syncTask->save();
    }
}
