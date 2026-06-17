<?php

namespace App\Livewire\Pages\Account;

use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.account')]
class Profile extends Component
{
    public string $name = '';
    public string $email = '';
    public ?string $phone = null;

    public string $currentPassword = '';
    public string $newPassword = '';
    public string $newPasswordConfirmation = '';

    public function mount()
    {
        $user = auth()->user();

        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone;
    }

    // dd('Save dipanggil');
    public function save()
    {
        $this->validate([
            'name' => 'required|min:3|max:255',
            'email' => 'required|email',
            'phone' => [
                'nullable',
                'regex:/^(0|62)[0-9]{8,13}$/'
            ]
        ], [
            'phone.regex' => 'Phone number format is invalid.'
        ]);

        $user = auth()->user();

        $user->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
        ]);

        session()->flash(
            'success',
            'Profile updated successfully.'
        );
    }

    public function updatePassword()
    {
        $this->validate(
            [
                'currentPassword' => 'required',
                'newPassword' => 'required|min:8',
                'newPasswordConfirmation' => 'required|same:newPassword',
            ],
            [
                'newPasswordConfirmation.same' => 'Password confirmation does not match.',
                'newPassword.min' => 'Password must contain at least 8 characters.',
            ]
        );

        if (!Hash::check(
            $this->currentPassword,
            auth()->user()->password
        )) {

            $this->addError(
                'currentPassword',
                'Current password is incorrect.'
            );

            return;
        }

        auth()->user()->update([
            'password' => Hash::make($this->newPassword)
        ]);

        $this->reset(['currentPassword', 'newPassword', 'newPasswordConfirmation']);

        session()->flash(
            'success',
            'Password updated successfully.'
        );
    }

    public function render()
    {
        return view('livewire.pages.account.profile');
    }
}
