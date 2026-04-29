<?php

namespace App\Livewire;

use Livewire\Component;

class PublicNavigation extends Component
{
    public string $currentRoute = '';

    public function mount(): void
    {
        $this->currentRoute = request()->path();
    }

    public function render()
    {
        return view('livewire.public-navigation');
    }
}
