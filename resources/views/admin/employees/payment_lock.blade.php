{{-- resources/views/admin/employees/payment_lock.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Kunci Menu Pembayaran</h2>
    </x-slot>

    <div class="space-y-6">
        @includeWhen(session()->has('success') || session()->has('error') || $errors->any(), 'layouts.partials.flash')

        <div class="bg-white border rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Keamanan Menu Pembayaran</h3>
            <form method="POST" action="{{ route('admin.employee-accounts.payment-lock.update') }}">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-start justify-between gap-4 bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <div>
                            <label class="font-medium text-sm text-gray-900">Aktifkan Kunci Pembayaran</label>
                            <p class="text-xs text-gray-500 mt-1">
                                Jika aktif, menu pembayaran akan terkunci setelah tidak ada aktivitas.
                            </p>
                        </div>
                        <div class="flex items-center">
                            <input type="hidden" name="payment_lock_enabled" value="0">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="payment_lock_enabled" value="1" class="sr-only peer" {{ $school?->payment_lock_enabled ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700">Batas Idle (menit)</label>
                        <input type="number" min="1" max="240" name="payment_lock_idle_minutes"
                               value="{{ old('payment_lock_idle_minutes', $school?->payment_lock_idle_minutes ?? 15) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        <p class="text-xs text-gray-500 mt-1">
                            Contoh: 15 menit. Jika kosong, gunakan nilai terakhir.
                        </p>
                    </div>
                </div>

                <div class="mt-4 flex justify-end">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition shadow-sm">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white border rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Reset PIN Pembayaran</h3>
            <p class="text-sm text-gray-600 mb-4">
                PIN dibuat oleh bendahara/petugas keuangan. Admin hanya menyetujui permohonan reset.
            </p>

            @if(($financeUsers ?? collect())->isEmpty())
                <div class="text-sm text-gray-500">Belum ada akun bendahara atau staf keuangan.</div>
            @else
                <div class="overflow-x-auto border rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">Nama</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">Role</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">Status PIN</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">Permohonan Reset</th>
                                <th class="px-4 py-2 text-left font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($financeUsers as $u)
                                @php
                                    $roleLabel = $u->getRoleNames()->first() ?? '-';
                                    $pinStatus = $u->payment_pin_hash ? 'Sudah diset' : 'Belum diset';
                                    $resetAt = $u->payment_pin_reset_requested_at?->format('d/m/Y H:i');
                                    $approvedAt = $u->payment_pin_reset_approved_at?->format('d/m/Y H:i');
                                @endphp
                                <tr>
                                    <td class="px-4 py-2">{{ $u->name }}</td>
                                    <td class="px-4 py-2">{{ $roleLabel }}</td>
                                    <td class="px-4 py-2">{{ $pinStatus }}</td>
                                    <td class="px-4 py-2">
                                        @if($resetAt)
                                            <div>{{ $resetAt }}</div>
                                            @if($u->payment_pin_reset_reason)
                                                <div class="text-xs text-gray-500">{{ $u->payment_pin_reset_reason }}</div>
                                            @endif
                                            @if($approvedAt)
                                                <div class="text-xs text-emerald-600 mt-1">Disetujui: {{ $approvedAt }}</div>
                                            @endif
                                        @else
                                            <span class="text-gray-500">Tidak ada</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2">
                                        @if($u->payment_pin_reset_requested_at && !$u->payment_pin_reset_approved_at)
                                            <form method="POST" action="{{ route('admin.payment-pins.approve', $u) }}">
                                                @csrf
                                                <button class="px-3 py-1.5 rounded bg-emerald-600 text-white text-sm">Setujui Reset</button>
                                            </form>
                                        @elseif($u->payment_pin_reset_approved_at)
                                            <span class="text-gray-500">Menunggu PIN baru</span>
                                        @else
                                            <span class="text-gray-500">Tidak ada aksi</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
