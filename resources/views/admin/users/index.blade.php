@extends('layouts.app')

@section('title', 'Manajemen User')
@section('header', 'Manajemen User')

@section('content')
<div class="bg-white rounded-lg shadow p-6">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Daftar User
            </h2>
            <p class="text-sm text-slate-500">
                Kelola akun Administrator, Sekretariat, Petugas dan Auditor
            </p>
        </div>

        <a href="{{ route('admin.users.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-sm transition">
            + Buat Akun Baru
        </a>
    </div>

    @if(session('success'))
    <div class="mb-4 rounded-lg border border-green-300 bg-green-50 px-4 py-3 text-green-700">
        {{ session('success') }}
    </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full border border-slate-200 text-sm">

            <thead class="bg-slate-100">
                <tr>
                    <th class="border p-3 text-center">Avatar</th>
                    <th class="border p-3 text-left">Username</th>
                    <th class="border p-3 text-left">Nama</th>
                    <th class="border p-3 text-left">Email</th>
                    <th class="border p-3 text-left">Role</th>
                    <th class="border p-3 text-left">Relasi Organisasi</th>
                    <th class="border p-3 text-left">Job Title</th>
                    <th class="border p-3 text-left">Departemen</th>
                    <th class="border p-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)

                <tr class="hover:bg-slate-50 transition">

                    {{-- Avatar --}}
                    <td class="border p-3 text-center">
                        @if($user->avatar)

                        <img
                            src="{{ asset('storage/' . $user->avatar) }}"
                            class="w-10 h-10 rounded-full object-cover mx-auto">

                        @else

                        <div class="w-10 h-10 rounded-full bg-slate-300 flex items-center justify-center mx-auto font-bold text-slate-700">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>

                        @endif
                    </td>

                    {{-- Username --}}
                    <td class="border p-3 font-medium">
                        {{ $user->username }}
                    </td>

                    {{-- Nama --}}
                    <td class="border p-3">
                        {{ $user->name }}
                    </td>

                    {{-- Email --}}
                    <td class="border p-3">
                        {{ $user->email }}
                    </td>

                    {{-- Role --}}
                    <td class="border p-3">

                        @if($user->role == 'admin')

                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                            Administrator
                        </span>

                        @elseif($user->role == 'sekretaris')

                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                            Sekretariat
                        </span>

                        @elseif($user->role == 'auditor')

                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                            Auditor
                        </span>

                        @else

                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                            Petugas
                        </span>

                        @endif

                    </td>

                    {{-- Relasi Organisasi --}}
                    <td class="border p-3">

                        @if($user->role == 'sekretaris')

                        <div class="max-w-xs whitespace-normal break-words">
                            {{ $user->relasi_info ?? '-' }}
                        </div>

                        @elseif($user->role == 'user')

                        <span class="text-slate-600">
                            {{ $user->relasi_info ?? '-' }}
                        </span>

                        @elseif($user->role == 'auditor')

                        <span class="text-slate-600">
                            {{ $user->relasi_info ?? '-' }}
                        </span>

                        @else

                        <span class="text-slate-400">
                            -
                        </span>

                        @endif

                    </td>

                    {{-- Job Title --}}
                    <td class="border p-3">
                        {{ $user->job_title ?: '-' }}
                    </td>

                    {{-- Departemen --}}
                    <td class="border p-3">
                        {{ $user->departemen ?: '-' }}
                    </td>

                    {{-- Aksi --}}
                    <td class="border p-3 text-center">

                        @if($user->role != 'admin')

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                class="bg-amber-500 hover:bg-amber-600 text-white px-3 py-1.5 rounded-md text-sm">
                                Edit
                            </a>

                            <form action="{{ route('admin.users.destroy', $user->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus user ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-md text-sm">
                                    Hapus
                                </button>

                            </form>

                        </div>

                        @else

                        <span class="text-slate-400">-</span>

                        @endif

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="9" class="border p-8 text-center text-slate-500">
                        Belum ada data user.
                    </td>
                </tr>

                @endforelse
            </tbody>

        </table>
    </div>

</div>
@endsection