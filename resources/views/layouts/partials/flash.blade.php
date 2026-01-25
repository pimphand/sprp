{{-- resources/views/layouts/partials/flash.blade.php --}}
<div class="space-y-2">
  @if (session('success'))
    <div x-data="{show:true}" x-show="show" class="rounded border border-green-200 bg-green-50 text-green-800 px-3 py-2">
      <div class="flex items-start gap-2">
        <span class="mt-0.5">✅</span>
        <div class="flex-1">
          {!! session('success') !!}
        </div>
        <button type="button" class="text-green-800/70" @click="show=false">✕</button>
      </div>
    </div>
  @endif

  @if (session('error'))
    <div x-data="{show:true}" x-show="show" class="rounded border border-red-200 bg-red-50 text-red-800 px-3 py-2">
      <div class="flex items-start gap-2">
        <span class="mt-0.5">⚠️</span>
        <div class="flex-1">
          {!! session('error') !!}
        </div>
        <button type="button" class="text-red-800/70" @click="show=false">✕</button>
      </div>
    </div>
  @endif

  {{-- Laravel default validation errors --}}
  @if ($errors->any())
    <div x-data="{show:true}" x-show="show" class="rounded border border-red-200 bg-red-50 text-red-800 px-3 py-2">
      <div class="flex items-start gap-2">
        <span class="mt-0.5">🚫</span>
        <div class="flex-1">
          <div class="font-semibold mb-1">Terjadi kesalahan:</div>
          <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
        <button type="button" class="text-red-800/70" @click="show=false">✕</button>
      </div>
    </div>
  @endif
</div>
