<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Paket Rental') }}
            </h2>
            <a href="{{ route('paket-rentals.edit', $paketRental->id) }}">
                <x-primary-button>
                    {{ __('Edit Paket') }}
                </x-primary-button>
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-6">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Nama Paket</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $paketRental->nama_paket }}</p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">Jenis Paket</p>
                        <span class="mt-1 inline-block px-3 py-1 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-200">
                            {{ $paketRental->jenis_paket }}
                        </span>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">Durasi</p>
                        <p class="mt-1 text-base text-gray-900">{{ $paketRental->durasi_paket }}</p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">Harga Sewa</p>
                        <p class="mt-1 text-lg font-bold text-indigo-600">
                            Rp {{ number_format($paketRental->harga, 0, ',', '.') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-gray-500">Ketentuan & Syarat</p>
                        <div class="mt-2 p-4 bg-gray-50 rounded-md border border-gray-200 text-sm text-gray-700 leading-relaxed">
                            {!! nl2br(e($paketRental->ketentuan ?? 'Tidak ada ketentuan khusus.')) !!}
                        </div>
                    </div>

                    <div class="flex items-center justify-end pt-4 border-t border-gray-200">
                        <a href="{{ route('paket-rentals.index') }}">
                            <x-secondary-button type="button">
                                {{ __('Kembali ke Daftar') }}
                            </x-secondary-button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>