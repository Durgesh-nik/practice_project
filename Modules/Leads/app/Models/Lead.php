<?php

namespace Modules\Leads\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasUuid;

// use Modules\Leads\Database\Factories\LeadFactory;

class Lead extends Model
{
    use SoftDeletes, HasUuid;

    protected $keyType = 'string';
    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'contact_person',
        'contact_person_role',
        'email',
        'phone',
        'secondary_phone',
        'address'
    ];


    protected $casts = [
        'secondary_phone' => 'array',
    ];


}
