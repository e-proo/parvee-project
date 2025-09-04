<?php

return [
    /**
     * Application service providers.
     */
    App\Providers\AppServiceProvider::class,

    /**
     * Wasl's service providers.
     */
    Wasl\Admin\Providers\AdminServiceProvider::class,
    Wasl\Attribute\Providers\AttributeServiceProvider::class,
    Wasl\BookingProduct\Providers\BookingProductServiceProvider::class,
    Wasl\CMS\Providers\CMSServiceProvider::class,
    Wasl\CartRule\Providers\CartRuleServiceProvider::class,
    Wasl\CatalogRule\Providers\CatalogRuleServiceProvider::class,
    Wasl\Category\Providers\CategoryServiceProvider::class,
    Wasl\Checkout\Providers\CheckoutServiceProvider::class,
    Wasl\Core\Providers\CoreServiceProvider::class,
    Wasl\Core\Providers\EnvValidatorServiceProvider::class,
    Wasl\Customer\Providers\CustomerServiceProvider::class,
    Wasl\DataGrid\Providers\DataGridServiceProvider::class,
    Wasl\DataTransfer\Providers\DataTransferServiceProvider::class,
    Wasl\DebugBar\Providers\DebugBarServiceProvider::class,
    Wasl\FPC\Providers\FPCServiceProvider::class,
    Wasl\GDPR\Providers\GDPRServiceProvider::class,
    Wasl\Installer\Providers\InstallerServiceProvider::class,
    Wasl\Inventory\Providers\InventoryServiceProvider::class,
    Wasl\MagicAI\Providers\MagicAIServiceProvider::class,
    Wasl\Marketing\Providers\MarketingServiceProvider::class,
    Wasl\Notification\Providers\NotificationServiceProvider::class,
    Wasl\Payment\Providers\PaymentServiceProvider::class,
    Wasl\Paypal\Providers\PaypalServiceProvider::class,
    Wasl\Product\Providers\ProductServiceProvider::class,
    Wasl\Rule\Providers\RuleServiceProvider::class,
    Wasl\Sales\Providers\SalesServiceProvider::class,
    Wasl\Shipping\Providers\ShippingServiceProvider::class,
    Wasl\Shop\Providers\ShopServiceProvider::class,
    Wasl\Sitemap\Providers\SitemapServiceProvider::class,
    Wasl\SocialLogin\Providers\SocialLoginServiceProvider::class,
    Wasl\SocialShare\Providers\SocialShareServiceProvider::class,
    Wasl\Tax\Providers\TaxServiceProvider::class,
    Wasl\Theme\Providers\ThemeServiceProvider::class,
    Wasl\User\Providers\UserServiceProvider::class,
];
