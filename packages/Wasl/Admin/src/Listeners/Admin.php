<?php

namespace Wasl\Admin\Listeners;

class Admin
{
    /**
     * Send mail on updating password.
     *
     * @param  \Wasl\User\Models\Admin  $admin
     * @return void
     */
    public function afterPasswordUpdated($admin) {}
}
