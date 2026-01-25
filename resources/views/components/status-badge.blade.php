@props(['status'])

@php
  $status = strtolower((string)$status);
  $map = [
    'dibebaskan'   => 'bg-blue-100 text-blue-800',
    'lunas'        => 'bg-green-100 text-green-800',
    'dicicil'      => 'bg-yellow-100 text-yellow-800',
    'belum_dibayar'=> 'bg-red-100 text-red-800',
  ];
  $label = [
    'dibebaskan'   => 'Dibebaskan',
    'lunas'        => 'Lunas',
    'dicicil'      => 'Dicicil',
    'belum_dibayar'=> 'Belum Dibayar',
  ][$status] ?? ucfirst(str_replace('_',' ',$status));
  $cls = $map[$status] ?? 'bg-gray-100 text-gray-800';
@endphp

<span {{ $attributes->merge(['class' => "px-2 inline-flex text-[11px] leading-5 font-semibold rounded-full $cls"]) }}>
  {{ $label }}
</span>
