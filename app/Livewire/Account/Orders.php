<?php

namespace App\Livewire\Account;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.account')]
class Orders extends Component
{
    public string $status = 'all';
    
    public function render()
    {
        return view('livewire.account.orders');
    }
}
