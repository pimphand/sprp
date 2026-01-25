<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit User Yayasan: {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('yayasan.users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    {{-- Hanya kirim $user, roleOptions di-handle di partial --}}
                    @include('yayasan.users.partials.form-fields', ['user' => $user])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
