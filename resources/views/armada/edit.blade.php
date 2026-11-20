<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Armada') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form action="{{ route('armada.update', $armada->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Unit -->
                        <div class="mb-4">
                            <x-input-label for="unit" :value="__('Unit')" />
                            <x-text-input id="unit" class="block mt-1 w-full" type="text" name="unit" :value="old('unit', $armada->unit)" required />
                            <x-input-error :messages="$errors->get('unit')" class="mt-2" />
                        </div>

                        <!-- Merk -->
                        <div class="mb-4">
                            <x-input-label for="merk" :value="__('Merk')" />
                            <x-text-input id="merk" class="block mt-1 w-full" type="text" name="merk" :value="old('merk', $armada->merk)" required />
                            <x-input-error :messages="$errors->get('merk')" class="mt-2" />
                        </div>

                        <!-- Nomor Polisi -->
                        <div class="mb-4">
                            <x-input-label for="nopol" :value="__('Nomor Polisi')" />
                            <x-text-input id="nopol" class="block mt-1 w-full" type="text" name="nopol" :value="old('nopol', $armada->nopol)" required />
                            <x-input-error :messages="$errors->get('nopol')" class="mt-2" />
                        </div>

                        <!-- Tahun -->
                        <div class="mb-4">
                            <x-input-label for="tahun" :value="__('Tahun Pembuatan')" />
                            <x-text-input id="tahun" class="block mt-1 w-full" type="number" name="tahun" :value="old('tahun', $armada->tahun)" required />
                            <x-input-error :messages="$errors->get('tahun')" class="mt-2" />
                        </div>

                        <!-- Transmisi -->
                        <div class="mb-4">
                            <x-input-label for="transmisi" :value="__('Transmisi')" />
                            <select id="transmisi" name="transmisi" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="Manual" {{ old('transmisi', $armada->transmisi) == 'Manual' ? 'selected' : '' }}>Manual</option>
                                <option value="Automatic" {{ old('transmisi', $armada->transmisi) == 'Automatic' ? 'selected' : '' }}>Automatic</option>
                            </select>
                            <x-input-error :messages="$errors->get('transmisi')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6 gap-4">
                            <a href="{{ route('armada.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                                Batal
                            </a>
                            <x-primary-button>
                                {{ __('Perbarui') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>