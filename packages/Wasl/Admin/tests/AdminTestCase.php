<?php

namespace Wasl\Admin\Tests;

use Tests\TestCase;
use Wasl\Admin\Tests\Concerns\AdminTestBench;
use Wasl\Core\Tests\Concerns\CoreAssertions;

class AdminTestCase extends TestCase
{
    use AdminTestBench, CoreAssertions;
}
