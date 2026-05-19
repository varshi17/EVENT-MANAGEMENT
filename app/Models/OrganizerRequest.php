<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizerRequest extends Model
{
    protected $fillable = [

        'user_id',
        'full_name',
        'phone',
        'organization_name',
        'event_details',
        'id_proof',

        'status'

    ];
}
