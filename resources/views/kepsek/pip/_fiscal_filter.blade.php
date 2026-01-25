{{-- PIP Kepsek: Filter Tahun Anggaran (POST -> simpan di session, lalu kembali ke URL sekarang) --}}
<form method="POST" action="{{ route('kepsek.pip.setFiscalYear') }}" class="min-w-[160px]">
  @csrf
  <input type="hidden" name="redirect" value="{{ request()->fullUrl() }}">
  <label class="block text-xs font-semibold text-gray-600 mb-1">Tahun Anggaran</label>
  <select name="fiscal_year" class="form-select rounded-md border-gray-300 text-sm"
          onchange="this.form.submit()">
    @forelse($availableFiscalYears as $fy)
      <option value="{{ $fy }}" @selected($selectedFiscalYear == $fy)>{{ $fy }}</option>
    @empty
      <option value="{{ $selectedFiscalYear }}" selected>{{ $selectedFiscalYear }}</option>
    @endforelse
  </select>
</form>
