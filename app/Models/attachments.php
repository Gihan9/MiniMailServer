<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Mails;

class attachments extends Model
{
        protected $fillable = [
        'mail_id',
        'file_name',
        'file_path',
        'file_type',
        'file_size'
    ];

    public function mail()
    {
        return $this->belongsTo(Mails::class);
    }

    
}
