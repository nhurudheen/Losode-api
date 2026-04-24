<?php

namespace App\Services\Shared;

use App\Enum\UtilityAction;
use App\Enum\UtilityModelEnum;
use App\Exceptions\InvalidArgumentException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class UtilityService
{
    /**
     * @param UtilityAction $action
     * @param UtilityModelEnum $model
     * @param array $data Optional data (for creation)
     * @param int|null $id
     * @param bool $returnQuery
     * @return Model|Collection|bool|Builder|null
     * @throws InvalidArgumentException
     */
    public static function handle(UtilityAction $action, UtilityModelEnum $model, array $data = [], ?int $id = null, bool $returnQuery = false): Model|Collection|bool|null|Builder
    {
        $modelClass = $model->class();
        return match ($action) {
            UtilityAction::GET => self::get($modelClass, $data, $returnQuery),
            UtilityAction::POST => $modelClass::create($data),
            UtilityAction::PUT => self::update($modelClass, $id, $data),
            UtilityAction::DELETE => self::delete($modelClass, $id),
            default => throw new InvalidArgumentException("Unsupported action: {$action->value}"),
        };
    }

    /**
     * @throws InvalidArgumentException
     */
    private static function update(string $modelClass, ?int $id, array $data): ?Model
    {
        if (!$id) {
            throw new InvalidArgumentException('ID is required for update');
        }
        $record = $modelClass::find($id);
        if (!$record) {
            return null;
        }
        $filteredData = array_filter($data, function ($value) {
            if (is_string($value)) {
                return trim($value) !== '';
            }
            return $value !== null;
        });
        $record->update($filteredData);
        return $record->fresh();
    }

    /**
     * @throws InvalidArgumentException
     */
    private static function delete(string $modelClass, ?int $id): bool
    {
        if (!$id) {
            throw new InvalidArgumentException('ID is required for delete');
        }
        $record = $modelClass::find($id);
        if (!$record) {
            return false;
        }

        if (in_array('Illuminate\\Database\\Eloquent\\SoftDeletes', class_uses($record))) {
            return (bool) $record->forceDelete();
        }
        return (bool) $record->delete();
    }

    private static function get(string $modelClass, array $data, bool $returnQuery): Collection|Builder
    {
        $query = $modelClass::query();
        $filters = $data['filters'] ?? $data;
        if (!empty($filters) && is_array($filters)) {
            foreach ($filters as $column => $value) {
                $query->where($column, $value);
            }
        }
        $query->orderByDesc('id');
        return $returnQuery ? $query : $query->get();
    }


}
