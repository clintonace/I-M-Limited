<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimony extends Model
{
    use HasFactory;


    protected $fillable = [
        'title',
        'testimony',
        'logo',
        'name',
    ];

    /**
     * The non-empty lines of the testimony text, trimmed.
     * Used by the home page (to build sections) and by translations:content.
     */
    public function lines(): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\R/', trim($this->testimony ?? ''))),
            'strlen'
        ));
    }
}
