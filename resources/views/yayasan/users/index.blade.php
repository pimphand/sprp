<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Kelola User Yayasan
        </h2>
    </x-slot>

    <div class="space-y-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            @if (session('success'))
                <div class="mb-4 rounded border border-green-300 bg-green-50 px-4 py-2 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded border border-red-300 bg-red-50 px-4 py-2 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <form method="GET" class="flex items-center gap-2">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari nama atau email..."
                           class="rounded-md border-gray-300 shadow-sm text-sm w-56">
                    <button type="submit"
                            class="rounded-md bg-gray-100 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-200">
                        Cari
                    </button>
                    @if(request('q'))
                        <a href="{{ route('yayasan.users.index') }}"
                           class="text-xs text-blue-600 hover:underline">Reset</a>
                    @endif
                </form>

                <a href="{{ route('yayasan.users.create') }}"
                   class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    + Tambah User
                </a>
            </div>

            <div class="overflow-x-auto border rounded-lg">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="py-2 px-4 text-left w-[30%]">Nama</th>
                            <th class="py-2 px-4 text-left w-[25%]">Email</th>
                            <th class="py-2 px-4 text-left w-[20%]">Role</th>
                            <th class="py-2 px-4 text-center w-[10%]">Status</th>
                            <th class="py-2 px-4 text-center w-[15%]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($users as $user)
                            <tr>
                                <td class="py-2 px-4">
                                    <div class="font-semibold text-gray-900">
                                        {{ $user->name }}
                                        @if(auth()->id() === $user->id)
                                            <span class="ml-1 text-[10px] rounded bg-indigo-100 px-1.5 text-indigo-700">
                                                Anda
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-2 px-4 text-sm">
                                    {{ $user->email }}
                                </td>
                                <td class="py-2 px-4 text-sm">
                                    @php
                                        $roleNames = $user->roles->pluck('name')->all();
                                    @endphp
                                    @if(empty($roleNames))
                                        <span class="text-xs text-gray-500">-</span>
                                    @else
                                        @foreach($roleNames as $r)
                                            <span class="mr-1 inline-flex items-center rounded-full bg-gray-100 px-2 text-[11px] font-medium text-gray-700">
                                                {{ $r }}
                                            </span>
                                        @endforeach
                                    @endif
                                </td>
                                <td class="py-2 px-4 text-center">
                                    <span class="inline-flex items-center rounded-full bg-green-100 px-2 text-xs font-semibold text-green-800">
                                        Aktif
                                    </span>
                                </td>
                                <td class="py-2 px-4 text-center">
                                    <div class="inline-flex gap-2">
                                        <a href="{{ route('yayasan.users.edit', $user) }}"
                                           class="text-xs text-indigo-600 hover:underline">
                                            Edit
                                        </a>
                                        @if(auth()->id() !== $user->id)
                                            <form action="{{ route('yayasan.users.destroy', $user) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus user ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="text-xs text-red-600 hover:underline">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 px-4 text-center text-gray-500 text-sm">
                                    Belum ada user yayasan lain.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
