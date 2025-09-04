<?php

namespace Wasl\Core\Providers;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Wasl\Core\Models\Channel::class,
        \Wasl\Core\Models\CoreConfig::class,
        \Wasl\Core\Models\Country::class,
        \Wasl\Core\Models\CountryState::class,
        \Wasl\Core\Models\CountryStateTranslation::class,
        \Wasl\Core\Models\CountryTranslation::class,
        \Wasl\Core\Models\Currency::class,
        \Wasl\Core\Models\CurrencyExchangeRate::class,
        \Wasl\Core\Models\Locale::class,
        \Wasl\Core\Models\SubscribersList::class,
        \Wasl\Core\Models\Visit::class,
    ];
}
