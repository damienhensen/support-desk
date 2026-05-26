<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    protected $fillable = [
        "name",
        "website",
        "industry",
        "size",
        "description",
        "contact_name",
        "contact_email",
        "contact_phone",
        "contact_job",
    ];
}
