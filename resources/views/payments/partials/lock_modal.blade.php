{{-- resources/views/payments/partials/lock_modal.blade.php --}}
@php
    $authUser = auth()->user();
    $lockSchool = $authUser?->school;
    $lockEnabled = $lockSchool?->payment_lock_enabled && (int)($lockSchool?->payment_lock_idle_minutes ?? 0) > 0;
    $isFinance = $authUser && $authUser->hasAnyRole(['bendahara_sekolah', 'staf_keuangan']);
    $locked = session('payment_lock.locked', false);
    $pinSet = !empty($authUser?->payment_pin_hash);
    $resetRequested = !empty($authUser?->payment_pin_reset_requested_at);
    $resetApproved = !empty($authUser?->payment_pin_reset_approved_at);
    $idleMinutes = (int)($lockSchool?->payment_lock_idle_minutes ?? 0);
    $showLock = $isFinance && $lockEnabled && ($locked || !$pinSet || $resetApproved);
@endphp

@if($showLock)
    <div class="fixed inset-0 z-[200] flex items-center justify-center">
        <div class="absolute inset-0 bg-white/60 backdrop-blur-sm"></div>
        <div class="relative w-full max-w-md bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900">Akses Pembayaran Terkunci</h3>
            <p class="text-sm text-gray-600 mt-1">
                @if(!$pinSet)
                    PIN pembayaran belum dibuat. Silakan buat PIN untuk melanjutkan.
                @elseif($resetApproved)
                    Permohonan reset sudah disetujui. Silakan buat PIN baru.
                @else
                    Menu pembayaran terkunci karena tidak ada aktivitas selama {{ $idleMinutes }} menit.
                @endif
            </p>

            @if(!$pinSet || $resetApproved)
                <form method="POST" action="{{ route('payments.pin.set') }}" class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700">PIN Baru</label>
                        <input type="password" name="pin" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Ulangi PIN</label>
                        <input type="password" name="pin_confirmation" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <button class="w-full bg-emerald-600 text-white py-2 rounded-md hover:bg-emerald-700">
                        Simpan PIN
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('payments.unlock') }}" class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Masukkan PIN</label>
                        <input type="password" name="pin" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <button class="w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700">
                        Buka Akses
                    </button>
                </form>
            @endif

            <div class="mt-4 border-t pt-4 text-xs text-gray-500">
                @if($pinSet && !$resetRequested && !$resetApproved)
                    <form method="POST" action="{{ route('payments.pin.reset.request') }}" class="space-y-2">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Alasan reset (opsional)</label>
                            <input type="text" name="reason" maxlength="255" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Contoh: lupa PIN">
                        </div>
                        <button class="w-full bg-gray-100 text-gray-800 py-2 rounded-md hover:bg-gray-200">
                            Minta Reset PIN ke Admin
                        </button>
                    </form>
                @elseif($resetRequested && !$resetApproved)
                    Permohonan reset PIN sudah dikirim. Menunggu persetujuan admin.
                @elseif($resetApproved)
                    Reset disetujui. Silakan buat PIN baru.
                @endif
            </div>
        </div>
    </div>
@endif
