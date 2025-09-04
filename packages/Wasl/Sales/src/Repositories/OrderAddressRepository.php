<?php

namespace Wasl\Sales\Repositories;

use Wasl\Core\Eloquent\Repository;

/**
 * Order Address Repository
 *
 * @author    Jitendra Singh <jitendra@Wasl.com>
 * @copyright 2018 Wasl Software Pvt Ltd (http://www.Wasl.com)
 */
class OrderAddressRepository extends Repository
{
    /**
     * Specify Model class name
     */
    public function model(): string
    {
        return 'Wasl\Sales\Contracts\OrderAddress';
    }
}
