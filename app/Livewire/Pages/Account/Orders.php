<?php

namespace App\Livewire\Pages\Account;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.account')]
class Orders extends Component
{
    public string $status = 'all';
    
    public function render()
    {
        return view('livewire.pages.account.orders');
    }
}
