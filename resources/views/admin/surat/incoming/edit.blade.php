<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl">Edit Arsip Surat Masuk</h2></x-slot>

    <div class="p-6">
        <form action="{{ route('admin.surat.incoming.update', $incoming) }}" method="post" enctype="multipart/form-data" class="bg-white p-6 rounded shadow space-y-4 max-w-4xl mx-auto">
            @csrf
            @method('PUT')
            <div class="grid md:grid-cols-2 gap-6">
                {{-- Kolom Kiri --}}
                <div class="space-y-4">
                    <div>
                        <label class="block mb-1 font-medium">Dari (Pengirim)</label>
                        <input name="from_name" class="border rounded px-3 py-2 w-full text-sm" value="{{ old('from_name', $incoming->from_name) }}" required>
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">Nomor Surat (dari pengirim)</label>
                        <input name="external_number" class="border rounded px-3 py-2 w-full text-sm" value="{{ old('external_number', $incoming->external_number) }}">
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">Perihal</label>
                        <input name="subject" class="border rounded px-3 py-2 w-full text-sm" value="{{ old('subject', $incoming->subject) }}" required>
                    </div>
                </div>
                {{-- Kolom Kanan --}}
                <div class="space-y-4">
                    <div>
                        <label class="block mb-1 font-medium">Tanggal Diterima</label>
                        <input name="received_date" type="date" class="border rounded px-3 py-2 w-full text-sm" value="{{ old('received_date', $incoming->received_date?->format('Y-m-d')) }}">
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">Divisi Tujuan</label>
                        <select name="letter_division_id" class="border rounded px-3 py-2 w-full text-sm">
                            <option value="">Umum</option>
                            @foreach($divs as $d)
                                <option value="{{ $d->id }}" @selected(old('letter_division_id', $incoming->letter_division_id) == $d->id)>{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">Upload Scan Baru (Opsional)</label>
                        <input type="file" name="scan">
                        @if($incoming->scan_path)
                            <p class="text-xs text-gray-500 mt-1">File saat ini: <a href="{{ asset('storage/'.$incoming->scan_path) }}" target="_blank" class="text-blue-600">{{ basename($incoming->scan_path) }}</a></p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="pt-4 border-t mt-6 flex gap-2">
                <button type="submit" class="btn btn-primary px-4 py-2">Simpan Perubahan</button>
                <a href="{{ route('admin.surat.incoming') }}" class="btn px-4 py-2">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>