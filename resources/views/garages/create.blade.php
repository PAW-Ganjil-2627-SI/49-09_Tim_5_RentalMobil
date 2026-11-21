<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tambah Garage Baru') }}
            </h2>
            <a href="{{ route('garages.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                &larr; Kembali ke Data Garage
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('garages.store') }}" class="p-6 space-y-5">
                    @csrf

                    <!-- Nama Garage -->
                    <div>
                        <x-input-label for="name" :value="__('Nama Garage')" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Lokasi -->
                    <div>
                        <x-input-label for="location" :value="__('Lokasi')" />
                        <x-text-input id="location" name="location" type="text" class="mt-1 block w-full" :value="old('location')" required />
                        <x-input-error :messages="$errors->get('location')" class="mt-2" />
                    </div>

                    <!-- Kontak (No. HP) -->
                    <div>
                        <x-input-label for="contact_number" :value="__('Kontak (No. HP)')" />
                        <x-text-input id="contact_number" name="contact_number" type="text" class="mt-1 block w-full" :value="old('contact_number')" required />
                        <x-input-error :messages="$errors->get('contact_number')" class="mt-2" />
                    </div>

                    <!-- Jenis Layanan -->
                    <div>
                        <x-input-label for="service_type" :value="__('Jenis Layanan')" />
                        <select id="service_type" name="service_type" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                            <option value="" disabled {{ old('service_type') ? '' : 'selected' }}>-- Pilih Jenis Layanan --</option>
                            <option value="maintenance" {{ old('service_type') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            <option value="repair" {{ old('service_type') == 'repair' ? 'selected' : '' }}>Perbaikan</option>
                            <option value="tire_service" {{ old('service_type') == 'tire_service' ? 'selected' : '' }}>Servis Ban</option>
                            <option value="car_wash" {{ old('service_type') == 'car_wash' ? 'selected' : '' }}>Cuci Mobil</option>
                        </select>
                        <x-input-error :messages="$errors->get('service_type')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-2">
                        <a href="{{ route('garages.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Batal</a>
                        <x-primary-button>
                            {{ __('Simpan Data Garage') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>