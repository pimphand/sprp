@php
  // expects: $selectedFiscalYear (int), $availableFiscalYears (array<int>)
  $action = route('portal.pip.setFiscalYear');
@endphp

<form method="POST" action="{{ $action }}" class="inline-flex items-center gap-2">
  @csrf
  <label class="text-sm text-gray-600">Tahun Anggaran</label>
  <select name="fiscal_year" class="border rounded px-2 py-1 text-sm" onchange="this.form.submit()">
    @foreach($availableFiscalYears as $fy)
      <option value="{{ $fy }}" @selected((int)$selectedFiscalYear === (int)$fy)>{{ $fy }}</option>
    @endforeach
  </select>
</form>