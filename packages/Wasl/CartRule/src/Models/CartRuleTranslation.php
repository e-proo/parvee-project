<?php

namespace Wasl\CartRule\Models;

use Illuminate\Database\Eloquent\Model;
use Wasl\CartRule\Contracts\CartRuleTranslation as CartRuleTranslationContract;

class CartRuleTranslation extends Model implements CartRuleTranslationContract
{
    public $timestamps = false;

    protected $fillable = ['label'];
}
