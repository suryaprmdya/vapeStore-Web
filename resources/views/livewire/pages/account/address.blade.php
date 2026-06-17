<div class="lg:col-span-2">
    @if ($showAddressList)
        <div class="bg-white border border-zinc-800 rounded-2xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold uppercase tracking-wide">
                        My Addresses
                    </h1>

                    {{-- debug provinces --}}
                    {{-- {{ count($this->cities) }} --}}

                    <p class="text-zinc-500 text-sm mt-1">
                        Manage your shipping addresses.
                    </p>
                </div>
                <button wire:click="showAddAddressForm"
                    class="bg-zinc-800 text-white px-6 py-3 rounded-xl font-semibold hover:opacity-80 transition">
                    + Add Address
                </button>
            </div>

            {{-- Card List Addresses --}}
            <div class="space-y-4 mt-6">
                @forelse($addresses as $address)
                    <div class="border border-zinc-800 rounded-2xl p-6">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="font-semibold text-lg">
                                    {{ $address->recipient_name }}
                                </h3>
                                <p class="text-sm text-zinc-500 mt-1">
                                    {{ $address->phone }}
                                </p>
                            </div>
                            @if ($address->is_default)
                                <span class="bg-zinc-900 text-white text-xs px-3 py-1 rounded-full">
                                    Default
                                </span>
                            @else
                                <button wire:click="setDefault({{ $address->id }})"
                                    class="text-sm text-zinc-500 hover:text-zinc-900 transition">
                                    Set Default
                                </button>
                            @endif
                        </div>
                        <div class="mt-4 text-sm text-zinc-600 space-y-1">
                            <p>
                                {{ $address->city?->name }},
                                {{ $address->province?->name }}
                            </p>
                            <p>
                                {{ $address->address }}
                            </p>
                            <p>
                                {{ $address->postal_code }}
                            </p>
                        </div>

                        <div class="flex justify-end items-end gap-4">
                            @if (!$address->is_default)
                                <div>
                                    <button wire:click="confirmDelete({{ $address->id }})"
                                        class="text-sm text-red-500 hover:text-red-700 transition">
                                        Delete
                                    </button>
                                </div>
                            @endif
                            <button type="button" wire:click="editAddress({{ $address->id }})"
                                class="text-sm transition">
                                Edit
                            </button>
                        </div>
                    </div>
                @empty

                    <div class="border border-dashed border-zinc-700 rounded-2xl p-8 text-center text-zinc-500">
                        No address found.
                    </div>
                @endforelse

            </div>
        </div>
    @endif

    {{-- Add Address Form --}}
    @if ($showForm)
        {{-- Form Add Address --}}
        <div class="bg-white border border-zinc-800 rounded-2xl p-8">
            <h2 class="text-2xl font-bold uppercase tracking-wide mb-2">
                {{ $isEditing ? 'Edit Address' : 'Add Address' }}
            </h2>
            <p class="text-zinc-400 text-sm mb-8">
                Save your shipping address.
            </p>
            <form wire:submit="{{ $isEditing ? 'updateAddress' : 'saveAddress' }}" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm mb-2 text-zinc-700">
                            Recipient Name
                        </label>
                        <input type="text" wire:model="recipient_name"
                            class="w-full border border-zinc-700 rounded-xl px-4 py-3">
                    </div>

                    <div>
                        <label class="block text-sm mb-2 text-zinc-700">
                            Phone Number
                        </label>

                        <input type="text" wire:model="phone"
                            class="w-full border border-zinc-700 rounded-xl px-4 py-3">
                    </div>

                    <div>
                        <label class="block text-sm mb-2 text-zinc-700">
                            Province
                        </label>

                        <select wire:model.live="provinceId"
                            class="w-full border border-zinc-700 rounded-xl px-4 py-3 mb-2">
                            <option value="">Select Province</option>
                            @foreach ($this->provinces as $province)
                                <option value="{{ $province->id }}">
                                    {{ $province->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm mb-2 text-zinc-700">
                            City
                        </label>

                        <select wire:model="cityId" class="w-full rounded-lg border p-3" @disabled(!$provinceId)>

                            <option value="">
                                Select City
                            </option>

                            @foreach ($this->cities as $city)
                                <option value="{{ $city->id }}">
                                    {{ $city->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div>
                    <label class="block text-sm mb-2 text-zinc-700">
                        Full Address
                    </label>

                    <textarea wire:model="address" rows="4" class="w-full border border-zinc-700 rounded-xl px-4 py-3"></textarea>
                </div>

                <div>
                    <label class="block text-sm mb-2 text-zinc-700">
                        Postal Code
                    </label>

                    <input type="text" wire:model="postal_code"
                        class="w-full border border-zinc-700 rounded-xl px-4 py-3">
                </div>

                <div class="flex items-center justify-between gap-4 mt-6">
                    <button type="button" wire:click="closeAddAddressForm"
                        class="bg-white text-zinc-800 w-1/2 px-8 py-3 rounded-xl font-semibold border border-zinc-800 hover:bg-zinc-800 hover:opacity-80 hover:text-white transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="bg-zinc-800 text-white w-1/2 px-8 py-3 rounded-xl font-semibold hover:opacity-80 transition">
                        {{ $isEditing ? 'Update Address' : 'Save Address' }}
                    </button>
                </div>

            </form>
        </div>
    @endif

    {{-- Delete Modal Confirm --}}
    @if ($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div class="bg-white rounded-2xl p-6 w-full max-w-md">
                <h2 class="text-xl font-bold text-zinc-900">
                    Delete Address
                </h2>
                <p class="text-zinc-500 mt-2">
                    Are you sure you want to delete this address?
                </p>
                <div class="flex justify-end gap-3 mt-6">
                    <button wire:click="$set('showDeleteModal', false)"
                        class="px-5 py-2 rounded-xl border border-zinc-300 hover:bg-zinc-100 transition">
                        Cancel
                    </button>
                    <button wire:click="deleteAddress({{ $deleteId }})"
                        class="bg-red-500 text-white px-5 py-2 rounded-xl hover:bg-red-600 transition">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
