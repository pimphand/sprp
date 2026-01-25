@extends('layouts.app')

@section('header')
  <h1 class="text-lg font-semibold">Edit Skema Persyaratan</h1>
@endsection

@section('content')
  <div class="max-w-4xl mx-auto bg-white rounded shadow p-5">
    <form method="post" action="{{ route('admin.pip.requirement-schemas.update', $schema) }}">
      @csrf
      @method('PUT')
      <div class="mb-4">
        <label class="block text-sm font-medium mb-2">Target Tahap Nominasi</label>
        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3">
          @foreach($nominationStages as $stage)
            <label class="flex items-center gap-2 p-2 border rounded hover:bg-gray-50 cursor-pointer">
              <input type="checkbox" name="target_nomination_stages[]" value="{{ $stage }}" 
                     @checked(in_array($stage, $schema->target_nomination_stages))>
              <span class="text-sm">{{ $stage }}</span>
            </label>
          @endforeach
        </div>
      </div>
      <div class="mb-3">
        <label class="block text-sm font-medium mb-1">Daftar Persyaratan</label>
        <div id="schema-list" class="space-y-2">
          @foreach($schema->requirements_json as $requirement)
            <div class="flex gap-2 items-center">
              <input type="text" name="requirements_json[]" value="{{ $requirement }}" class="border rounded p-2 w-full text-sm" required>
              <button type="button" class="px-2 py-1 rounded bg-red-600 text-white text-xs" onclick="this.closest('div').remove();">Hapus</button>
            </div>
          @endforeach
        </div>
        <button type="button" id="btn-add-schema" class="mt-2 px-3 py-1.5 rounded bg-gray-700 text-white text-xs">+ Tambah Baris</button>
      </div>
      <div class="flex justify-end border-t pt-4 mt-4 gap-2">
        <a href="{{ route('admin.pip.requirement-schemas.index') }}" class="px-5 py-2 rounded bg-gray-200 text-gray-800">Batal</a>
        <button type="submit" class="px-5 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">Simpan Perubahan</button>
      </div>
    </form>
  </div>
  @push('scripts')
    <script>
    (function(){
      const list = document.getElementById('schema-list-create');
      const btn  = document.getElementById('btn-add-schema');
      if (!list || !btn) return;

      btn.addEventListener('click', function(){
        const row = document.createElement('div');
        row.className = 'flex gap-2 items-center';
        row.innerHTML = `
          <input type="text" name="requirements_json[]" class="border rounded p-2 w-full text-sm" placeholder="Nama persyaratan" required>
          <button type="button" class="px-2 py-1 rounded bg-red-600 text-white text-xs" onclick="this.closest('div').remove();">Hapus</button>
        `;
        list.appendChild(row);
      });
    })();
  </script>
  @endpush
@endsection