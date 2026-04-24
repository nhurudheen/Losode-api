<?php

namespace App\Enum;

use App\Models\Configuration\Vehicle;
use Illuminate\Database\Eloquent\Model;

enum UtilityModelEnum: string
{
    case VEHICLE = Vehicle::class;

    public function model(): Model
    {
        return new ($this->value);
    }

    public function class(): string
    {
        return $this->value;
    }
}
