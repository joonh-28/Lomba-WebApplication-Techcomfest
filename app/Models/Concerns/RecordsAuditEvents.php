<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

/**
 * Model lifecycle auditing.
 *
 * Observers are preferred over manual controller calls because every create,
 * update, toggle, and delete path is covered automatically, including future
 * controllers. The trade-off is missing request context (for example an owner
 * account created alongside a foodcourt), so controllers log those explicitly.
 */
trait RecordsAuditEvents
{
    protected static function bootRecordsAuditEvents(): void
    {
        static::created(function (Model $model): void {
            AuditLog::record($model->auditAction('created'), $model, $model->auditAttributes());
        });

        static::updated(function (Model $model): void {
            $changes = Arr::except($model->getChanges(), ['updated_at']);

            if ($changes === []) {
                return;
            }

            $event = array_keys($changes) === ['is_active'] ? 'status_toggled' : 'updated';

            AuditLog::record($model->auditAction($event), $model, [
                'name' => $model->name,
                'changes' => $changes,
            ]);
        });

        static::deleted(function (Model $model): void {
            AuditLog::record($model->auditAction('deleted'), $model, $model->auditAttributes());
        });
    }

    protected function auditAction(string $event): string
    {
        return strtolower(class_basename($this)).'.'.$event;
    }

    /**
     * @return array<string, mixed>
     */
    protected function auditAttributes(): array
    {
        return Arr::except($this->getAttributes(), ['created_at', 'updated_at']);
    }
}
