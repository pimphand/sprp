{{-- resources/views/payments/lock.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Menu Pembayaran Terkunci
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @includeWhen(session()->has('success') || session()->has('error') || $errors->any(), 'layouts.partials.flash')

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="text-sm text-gray-600">
                    @if($idleMinutes > 0)
                        Menu pembayaran terkunci karena tidak ada aktivitas selama {{ $idleMinutes }} menit.
                    @else
                        Menu pembayaran terkunci.
                    @endif
                </div>

                <form method="POST" action="{{ route('payments.unlock') }}" class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Masukkan PIN Pembayaran</label>
                        <input type="password" name="pin" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <button class="w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700">
                        Buka Akses
                    </button>
                </form>

                <div class="mt-4 text-xs text-gray-500">
                    @if(!$pinSet)
                        PIN belum diset. Silakan ajukan permohonan reset ke admin.
                    @elseif($resetRequested)
                        Permohonan reset PIN sudah dikirim. Tunggu admin memproses.
                    @else
                        Lupa PIN? Ajukan permohonan reset ke admin.
                    @endif
                </div>

                <form method="POST" action="{{ route('payments.pin.reset.request') }}" class="mt-3 space-y-2">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Alasan (opsional)</label>
                        <input type="text" name="reason" maxlength="255" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Contoh: lupa PIN">
                    </div>
                    <button class="w-full bg-gray-100 text-gray-800 py-2 rounded-md hover:bg-gray-200" @if($resetRequested) disabled @endif>
                        Minta Reset PIN ke Admin
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
