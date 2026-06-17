<?php

namespace App\Livewire\Pages\Account;

use App\Models\Address as AddressModel;
use App\Models\City;
use App\Models\Province;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.account')]
class Address extends Component
{
    public bool $showForm = false;
    public bool $showAddressList = true;

    public bool $showDeleteModal = false;
    public ?int $deleteId = null;

    public bool $isEditing = false;
    public ?int $editingId = null;

    public $addresses = [];
    public $provinces = [];
    public $cities = [];

    public ?int $provinceId = null;
    public ?int $cityId = null;

    public string $recipient_name = '';
    public string $phone = '';
    public string $city = '';
    public string $province = '';
    public string $address = '';
    public string $postal_code = '';

    public function showAddAddressForm()
    {
        // $this->getProvincesProperty();
        $this->showForm = true;
        $this->showAddressList = false;
    }

    public function closeAddAddressForm()
    {
        $this->showForm = false;
        $this->showAddressList = true;

        $this->resetForm();
    }

    public function setDefault($id)
    {
        AddressModel::where(
            'user_id',
            auth()->id()
        )->update([
            'is_default' => false
        ]);

        AddressModel::where(
            'id',
            $id
        )->where(
            'user_id',
            auth()->id()
        )->update([
            'is_default' => true
        ]);

        $this->loadAddresses();

        session()->flash(
            'success',
            'Default address updated.'
        );
    }

    public function resetForm()
    {
        $this->reset([
            'recipient_name',
            'phone',
            'provinceId',
            'cityId',
            'address',
            'postal_code',
            'editingId',
        ]);

        $this->isEditing = false;

        $this->showForm = false;
    }

    public function saveAddress()
    {
        $this->validate([
            'recipient_name' => 'required|min:3',
            'phone' => 'required|regex:/^[0-9]+$/',
            'provinceId' => 'required',
            'cityId' => 'required',
            'address' => 'required|min:10',
            'postal_code' => 'required|regex:/^[0-9]+$/',
        ]);

        $isFirstAddress = AddressModel::where(
            'user_id',
            auth()->id()
        )->doesntExist();

        AddressModel::create([
            'user_id' => auth()->id(),
            'recipient_name' => $this->recipient_name,
            'phone' => $this->phone,
            'province_id' => $this->provinceId,
            'city_id' => $this->cityId,
            'address' => $this->address,
            'postal_code' => $this->postal_code,
            'is_default' => $isFirstAddress,
        ]);

        $this->loadAddresses();

        $this->resetForm();

        $this->showAddressList = true;

        session()->flash(
            'success',
            'Address added successfully.'
        );
    }

    public function editAddress($id)
    {
        $this->showAddAddressForm();

        $address = AddressModel::where(
            'id',
            $id
        )->where(
            'user_id',
            auth()->id()
        )->first();

        if (!$address) {
            return;
        }

        $this->editingId = $address->id;

        $this->recipient_name = $address->recipient_name;
        $this->phone = $address->phone;
        $this->provinceId = $address->province_id;
        $this->cityId = $address->city_id;
        $this->address = $address->address;
        $this->postal_code = $address->postal_code;

        $this->isEditing = true;

        $this->showForm = true;
    }

    public function updateAddress()
    {
        $this->validate([
            'recipient_name' => 'required|min:3',
            'phone' => 'required|regex:/^[0-9]+$/',
            'provinceId' => 'required',
            'cityId' => 'required',
            'address' => 'required|min:10',
            'postal_code' => 'required|regex:/^[0-9]+$/',
        ]);

        $address = AddressModel::where(
            'id',
            $this->editingId
        )->where(
            'user_id',
            auth()->id()
        )->first();

        if (!$address) {
            return;
        }

        $address->update([
            'recipient_name' => $this->recipient_name,
            'phone' => $this->phone,
            'province_id' => $this->provinceId,
            'city_id' => $this->cityId,
            'address' => $this->address,
            'postal_code' => $this->postal_code,
        ]);

        $this->loadAddresses();

        $this->resetForm();

        $this->showAddressList = true;

        session()->flash(
            'success',
            'Address updated successfully.'
        );
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function deleteAddress($id)
    {
        $address = AddressModel::where(
            'id',
            $id
        )->where(
            'user_id',
            auth()->id()
        )->first();

        if (!$address) {
            return;
        }

        $isDefault = $address->is_default;

        $address->delete();

        // Jika address yang dihapus adalah default
        // maka pilih address pertama jadi default baru
        if ($isDefault) {

            $newDefault = AddressModel::where(
                'user_id',
                auth()->id()
            )->first();

            if ($newDefault) {
                $newDefault->update([
                    'is_default' => true
                ]);
            }
        }

        $this->loadAddresses();

        $this->showDeleteModal = false;
        $this->deleteId = null;

        session()->flash(
            'success',
            'Address deleted successfully.'
        );
    }

    public function loadAddresses()
    {
        $this->addresses = AddressModel::where(
            'user_id',
            auth()->id()
        )
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        // $this->addresses = Address::with([
        //     'province',
        //     'city',
        // ])
        //     ->where('user_id', auth()->id())
        //     ->orderByDesc('is_default')
        //     ->latest()
        //     ->get();
    }

    public function loadProvinces()
    {
        $this->provinces = Province::orderBy('name')->get();
    }

    public function loadCities($provinceId)
    {
        if (!$this->provinceId) {
            return collect();
        }

        return City::where('province_id', $this->provinceId)
            ->orderBy('name')
            ->get();
    }

    public function updatedProvinceId()
    {
        // dd($this->provinceId);
        $this->cityId = null;

        $this->cities = City::where(
            'province_id',
            $this->provinceId
        )
            ->orderBy('name')
            ->get();
    }

    public function mount()
    {
        $this->loadProvinces();
        $this->loadAddresses();
    }

    public function render()
    {
        return view('livewire.pages.account.address');
    }
}
