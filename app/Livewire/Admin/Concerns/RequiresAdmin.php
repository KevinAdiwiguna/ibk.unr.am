<?php

namespace App\Livewire\Admin\Concerns;

trait RequiresAdmin
{
    public function bootRequiresAdmin(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
    }
}
