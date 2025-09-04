<?php

namespace Wasl\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Wasl\Core\Contracts\CountryStateTranslation as CountryStateTranslationContract;

class CountryStateTranslation extends Model implements CountryStateTranslationContract
{
    public $timestamps = false;

    protected $fillable = ['default_name'];
}
