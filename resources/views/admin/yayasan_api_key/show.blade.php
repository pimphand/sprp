<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Integrasi Yayasan - Kunci Sekolah
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto mt-6 space-y-6">
        @if (session('status'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="p-6 space-y-4">
                <h3 class="text-lg font-semibold text-gray-900">
                    Kunci Sekolah untuk Yayasan
                </h3>

                <p class="text-sm text-gray-600">
                    Kunci ini digunakan oleh sistem Yayasan untuk mengakses laporan
                    dari sekolah <span class="font-semibold">{{ $school->name }}</span>.
                    <br>
                    <span class="font-medium text-red-600">
                        Jangan membagikan kunci ini ke pihak lain.
                    </span>
                </p>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Kunci Sekolah (X-Spr-School-Key)
                    </label>
                    <div class="flex items-center gap-2">
                        <input type="text"
                               readonly
                               value="{{ $school->yayasan_school_key }}"
                               class="flex-1 rounded-md border-gray-300 bg-gray-50 font-mono text-sm">
                        <button type="button"
                                onclick="navigator.clipboard.writeText('{{ $school->yayasan_school_key }}')"
                                class="inline-flex items-center px-3 py-2 text-sm rounded-md border border-gray-300 bg-white hover:bg-gray-50">
                            Salin
                        </button>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">
                        Tempelkan nilai ini pada field <strong>Kunci Sekolah</strong> di menu
                        <em>Kelola Sekolah</em> milik Yayasan.
                    </p>
                </div>

                <form method="POST" action="{{ route('admin.yayasan_api_key.regenerate') }}"
                      onsubmit="return confirm('Generate ulang kunci akan memutus koneksi yayasan yang memakai kunci lama. Lanjutkan?')">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                        Generate Ulang Kunci
                    </button>
                    <p class="mt-1 text-xs text-gray-500">
                        Setelah generate ulang, salin kunci baru ini ke sistem Yayasan.
                    </p>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
