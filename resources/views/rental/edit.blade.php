<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Paket Rental') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('paket-rentals.update', $paketRental->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="nama_paket" :value="__('Nama Paket')" />
                            <x-text-input id="nama_paket" name="nama_paket" type="text" class="mt-1 block w-full" :value="old('nama_paket', $paketRental->nama_paket)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('nama_paket')" />
                        </div>

                        <div>
                            <x-input-label for="jenis_paket" :value="__('Jenis Paket')" />
                            <select id="jenis_paket" name="jenis_paket" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-gray-900 bg-white" required>
                                <option value="Lepas Kunci" {{ old('jenis_paket', $paketRental->jenis_paket) == 'Lepas Kunci' ? 'selected' : '' }}>Lepas Kunci</option>
                                <option value="Dengan Sopir" {{ old('jenis_paket', $paketRental->jenis_paket) == 'Dengan Sopir' ? 'selected' : '' }}>Dengan Sopir</option>
                                <option value="All-In (Sopir + BBM)" {{ old('jenis_paket', $paketRental->jenis_paket) == 'All-In (Sopir + BBM)' ? 'selected' : '' }}>All-In (Sopir + BBM)</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('jenis_paket')" />
                        </div>

                        <div>
                            <x-input-label for="durasi_paket" :value="__('Durasi Paket')" />
                            <x-text-input id="durasi_paket" name="durasi_paket" type="text" class="mt-1 block w-full" :value="old('durasi_paket', $paketRental->durasi_paket)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('durasi_paket')" />
                        </div>

                        <div>
                            <x-input-label for="harga" :value="__('Harga (Rp)')" />
                            <x-text-input id="harga" name="harga" type="number" class="mt-1 block w-full" :value="old('harga', $paketRental->harga)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('harga')" />
                        </div>

                        <div>
                            <x-input-label for="ketentuan" :value="__('Ketentuan (Opsional)')" />
                            <textarea id="ketentuan" name="ketentuan" rows="4" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-gray-900 bg-white">{{ old('ketentuan', $paketRental->ketentuan) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('ketentuan')" />
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('paket-rentals.index') }}">
                                <x-secondary-button type="button">
                                    {{ __('Batal') }}
                                </x-secondary-button>
                            </a>
                            <x-primary-button>
                                {{ __('Perbarui Paket') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>