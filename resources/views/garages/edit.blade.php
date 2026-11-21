<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Garage') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('garages.update', $garage->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="name" :value="__('Nama Garage')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $garage->name)" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div>
                            <x-input-label for="location" :value="__('Lokasi')" />
                            <x-text-input id="location" name="location" type="text" class="mt-1 block w-full" :value="old('location', $garage->location)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('location')" />
                        </div>

                        <div>
                            <x-input-label for="contact_number" :value="__('Nomor Kontak')" />
                            <x-text-input id="contact_number" name="contact_number" type="text" class="mt-1 block w-full" :value="old('contact_number', $garage->contact_number)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('contact_number')" />
                        </div>

                        <div>
                            <x-input-label for="service_type" :value="__('Jenis Layanan')" />
                            <select id="service_type" name="service_type" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-gray-900 bg-white" required>
                                <option value="maintenance" {{ old('service_type', $garage->service_type) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                <option value="repair" {{ old('service_type', $garage->service_type) == 'repair' ? 'selected' : '' }}>Perbaikan</option>
                                <option value="tire_service" {{ old('service_type', $garage->service_type) == 'tire_service' ? 'selected' : '' }}>Servis Ban</option>
                                <option value="car_wash" {{ old('service_type', $garage->service_type) == 'car_wash' ? 'selected' : '' }}>Cuci Mobil</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('service_type')" />
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('garages.index') }}">
                                <x-secondary-button type="button">
                                    {{ __('Batal') }}
                                </x-secondary-button>
                            </a>
                            <x-primary-button>
                                {{ __('Perbarui Garage') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>