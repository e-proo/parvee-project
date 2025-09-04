<?php

namespace Wasl\Product\Providers;

use Wasl\Core\Providers\CoreModuleServiceProvider;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models.
     *
     * @var array
     */
    protected $models = [
        \Wasl\Product\Models\Product::class,
        \Wasl\Product\Models\ProductAttributeValue::class,
        \Wasl\Product\Models\ProductBundleOption::class,
        \Wasl\Product\Models\ProductBundleOptionProduct::class,
        \Wasl\Product\Models\ProductBundleOptionTranslation::class,
        \Wasl\Product\Models\ProductCustomerGroupPrice::class,
        \Wasl\Product\Models\ProductCustomizableOption::class,
        \Wasl\Product\Models\ProductCustomizableOptionPrice::class,
        \Wasl\Product\Models\ProductCustomizableOptionTranslation::class,
        \Wasl\Product\Models\ProductDownloadableLink::class,
        \Wasl\Product\Models\ProductDownloadableSample::class,
        \Wasl\Product\Models\ProductFlat::class,
        \Wasl\Product\Models\ProductGroupedProduct::class,
        \Wasl\Product\Models\ProductImage::class,
        \Wasl\Product\Models\ProductInventory::class,
        \Wasl\Product\Models\ProductInventoryIndex::class,
        \Wasl\Product\Models\ProductOrderedInventory::class,
        \Wasl\Product\Models\ProductPriceIndex::class,
        \Wasl\Product\Models\ProductReview::class,
        \Wasl\Product\Models\ProductReviewAttachment::class,
        \Wasl\Product\Models\ProductSalableInventory::class,
        \Wasl\Product\Models\ProductVideo::class,
    ];
}
