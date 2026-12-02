<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MailList extends Model
{
    protected $table = 'mail_lists';

    protected $fillable = ['name', 'count', 'source', 'consent'];

    protected $casts = ['consent' => 'boolean'];
}
