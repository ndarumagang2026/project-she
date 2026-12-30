<?php

namespace App\Observers;

use App\Services\AuditLogService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class AuditableObserver
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function created(Model $model): void
    {
        $this->auditLogService->record(
            action: $this->actionName($model, 'created'),
            auditable: $model,
            oldValues: null,
            newValues: $model->getAttributes(),
        );
    }

    public function updated(Model $model): void
    {
        $changes = Arr::except($model->getChanges(), ['updated_at']);

        if ($changes === []) {
            return;
        }

        $original = Arr::only($model->getOriginal(), array_keys($changes));

        $this->auditLogService->record(
            action: $this->actionName($model, 'updated'),
            auditable: $model,
            oldValues: $original,
            newValues: $changes,
        );
    }

    public function deleted(Model $model): void
    {
        $this->auditLogService->record(
            action: $this->actionName($model, 'deleted'),
            auditable: $model,
            oldValues: $model->getOriginal(),
            newValues: null,
        );
    }

    private function actionName(Model $model, string $event): string
    {
        return Str::snake(class_basename($model)).'.'.$event;
    }
}
