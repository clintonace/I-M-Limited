<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A stored DeepL translation of a piece of database text (see App\Services\ContentTranslator).
 */
class ContentTranslation extends Model
{
    protected $fillable = [
        'hash',
        'locale',
        'source',
        'translation',
    ];
}
