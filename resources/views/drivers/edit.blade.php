<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Data Driver') }}
            </h2>
            <a href="{{ route('drivers.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                &larr; Kembali ke Data Driver
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('drivers.update', $driver->id) }}" class="p-6 space-y-5">
                    @csrf
                    @method('PUT')

                    <!-- Nama Driver -->
                    <div>
                        <x-input-label for="nama" :value="__('Nama Driver')" />
                        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama', $driver->nama)" required autofocus />
                        <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                    </div>

                    <!-- Nomor SIM -->
                    <div>
                        <x-input-label for="nomor_sim" :value="__('Nomor SIM')" />
                        <x-text-input id="nomor_sim" name="nomor_sim" type="text" class="mt-1 block w-full" :value="old('nomor_sim', $driver->nomor_sim)" required />
                        <x-input-error :messages="$errors->get('nomor_sim')" class="mt-2" />
                    </div>

                    <!-- Kontak (No. HP) -->
                    <div>
                        <x-input-label for="kontak" :value="__('Kontak (No. HP)')" />
                        <x-text-input id="kontak" name="kontak" type="text" class="mt-1 block w-full" :value="old('kontak', $driver->kontak)" required />
                        <x-input-error :messages="$errors->get('kontak')" class="mt-2" />
                    </div>

                    <!-- Tarif per Hari (Rp) -->
                    <div>
                        <x-input-label for="tarif_hari" :value="__('Tarif per Hari (Rp)')" />
                        <x-text-input id="tarif_hari" name="tarif_hari" type="number" class="mt-1 block w-full" :value="old('tarif_hari', $driver->tarif_hari)" required />
                        <x-input-error :messages="$errors->get('tarif_hari')" class="mt-2" />
                    </div>

                    <!-- Status Keaktifan -->
                    <div>
                        <x-input-label for="status_aktif" :value="__('Status Keaktifan')" />
                        <select id="status_aktif" name="status_aktif" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                            <option value="Aktif" {{ old('status_aktif', $driver->status_aktif) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Tidak Aktif" {{ old('status_aktif', $driver->status_aktif) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                        <x-input-error :messages="$errors->get('status_aktif')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-2">
                        <a href="{{ route('drivers.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Batal</a>
                        <x-primary-button>
                            {{ __('Perbarui Data Driver') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>