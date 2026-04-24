<?php

namespace App\Models;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $firstname
 * @property string $lastname
 * @property string $email
 * @property string $phone_number
 * @property string $password
 * @property string|null $business_address
 * @property string|null $business_name
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read string $full_name
 * @property bool $is_active
 * @method static Builder<static>|Vendor newModelQuery()
 * @method static Builder<static>|Vendor newQuery()
 * @method static Builder<static>|Vendor onlyTrashed()
 * @method static Builder<static>|Vendor query()
 * @method static Builder<static>|Vendor whereBusinessAddress($value)
 * @method static Builder<static>|Vendor whereBusinessName($value)
 * @method static Builder<static>|Vendor whereCreatedAt($value)
 * @method static Builder<static>|Vendor whereDeletedAt($value)
 * @method static Builder<static>|Vendor whereEmail($value)
 * @method static Builder<static>|Vendor whereFirstname($value)
 * @method static Builder<static>|Vendor whereId($value)
 * @method static Builder<static>|Vendor whereLastname($value)
 * @method static Builder<static>|Vendor wherePassword($value)
 * @method static Builder<static>|Vendor wherePhoneNumber($value)
 * @method static Builder<static>|Vendor whereUpdatedAt($value)
 * @method static Builder<static>|Vendor withTrashed(bool $withTrashed = true)
 * @method static Builder<static>|Vendor withoutTrashed()
 * @method static Builder<static>|Vendor whereIsActive($value)
 * @mixin Eloquent
 */
class Vendor extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'firstname','lastname','email','phone_number','password','business_address','business_name', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $hidden = [
        'password',
    ];

    public function getFullNameAttribute():string
    {
        return "{$this->firstname} .' '.{$this->lastname}";
    }
}
