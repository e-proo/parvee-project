<?php

namespace Wasl\Shop\Tests;

use Tests\TestCase;
use Wasl\Core\Tests\Concerns\CoreAssertions;
use Wasl\Shop\Tests\Concerns\ShopTestBench;

class ShopTestCase extends TestCase
{
    use CoreAssertions, ShopTestBench;
}
