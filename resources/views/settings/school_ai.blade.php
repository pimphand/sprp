{{-- resources/views/settings/school_ai.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pengaturan AI & Kurikulum Sekolah
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            {{-- ALERT ERROR --}}
            @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    <strong class="font-bold">Ada kesalahan input!</strong>
                    <ul class="mt-2 list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ALERT SUKSES --}}
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.school-settings.update') }}" method="POST">
                @csrf
                @method('PUT')

                {{-- PANEL 1: KONFIGURASI KURIKULUM --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Standar Modul Ajar Sekolah</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Mode Modul --}}
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Mode Modul Ajar Default</label>
                            <select name="default_module_mode" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="admin_only" {{ $school->default_module_mode == 'admin_only' ? 'selected' : '' }}>
                                    Dokumen Administrasi Saja (Tahap 1)
                                </option>
                                <option value="hybrid" {{ $school->default_module_mode == 'hybrid' ? 'selected' : '' }}>
                                    Hybrid (Dokumen + Materi Digital Siswa)
                                </option>
                            </select>
                            <p class="text-xs text-gray-500 mt-1">
                                Pilih "Hybrid" hanya jika sekolah siap dengan pembelajaran digital (LMS).
                            </p>
                        </div>
                    </div>
                </div>

                {{-- PANEL 2: KONFIGURASI AI --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6" x-data="{ provider: '{{ $school->ai_provider }}' }">
                    <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Koneksi Artificial Intelligence (AI)</h3>
                    
                    <div class="space-y-6">
                        {{-- Provider --}}
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Penyedia AI</label>
                            <div class="mt-2 flex items-center gap-4">
                                <label class="inline-flex items-center">
                                    <input type="radio" name="ai_provider" value="gemini" x-model="provider" class="text-indigo-600">
                                    <span class="ml-2">Google Gemini (Disarankan - Ada Free Tier)</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="ai_provider" value="openai" x-model="provider" class="text-indigo-600">
                                    <span class="ml-2">OpenAI (GPT-4o/Mini - Berbayar)</span>
                                </label>
                            </div>
                        </div>

                        {{-- API Key --}}
                        <div>
                            <label class="block font-medium text-sm text-gray-700">
                                API Key Sekolah
                                
                                {{-- INDIKATOR STATUS KEY (Baru) --}}
                                @if(!empty($school->ai_api_key))
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                        <svg class="mr-1.5 h-3 w-3 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Kunci Tersimpan Aman
                                    </span>
                                @else
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800 border border-gray-200">
                                        Belum diatur
                                    </span>
                                @endif
                            </label>

                            <input type="password" name="api_key" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500" 
                                placeholder="{{ !empty($school->ai_api_key) ? 'Kunci sudah ada. Biarkan kosong jika tidak ingin mengubah.' : 'Tempel API Key di sini...' }}">
                            
                            {{-- Petunjuk Dinamis --}}
                            <p class="text-xs text-gray-500 mt-1" x-show="provider === 'gemini'">
                                Dapatkan kunci gratis di <a href="https://aistudio.google.com/app/apikey" target="_blank" class="text-indigo-600 underline">Google AI Studio</a>.
                            </p>
                            <p class="text-xs text-gray-500 mt-1" x-show="provider === 'openai'">
                                Dapatkan kunci di <a href="https://platform.openai.com/api-keys" target="_blank" class="text-indigo-600 underline">OpenAI Platform</a>. Pastikan ada saldo kredit.
                            </p>
                        </div>

                        {{-- Subsidi Switch --}}
                        <div class="flex items-center justify-between bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <div>
                                <label class="font-medium text-sm text-gray-900">Aktifkan Subsidi Sekolah</label>
                                <p class="text-xs text-gray-500 mt-1">
                                    Jika aktif, semua guru di sekolah ini akan menggunakan API Key di atas. Guru tidak perlu input kunci sendiri.
                                </p>
                            </div>
                            <div class="flex items-center">
                                <input type="hidden" name="enable_ai_subsidy" value="0">
                                
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="enable_ai_subsidy" value="1" class="sr-only peer" {{ $school->enable_ai_subsidy ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                                </label>
                            </div>
                        </div>

                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition shadow-sm">
                            Simpan Pengaturan
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
