@extends('layouts.app')

@section('title', 'Buat Akun Baru')
@section('header', 'Buat Akun Baru')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <form method="POST" action="{{ route('admin.users.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Username</label>
                <input type="text" name="username" class="w-full border rounded px-3 py-2" required>
                @error('username') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
                @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Email</label>
                <input type="email" name="email" class="w-full border rounded px-3 py-2" required>
                @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Password</label>
                <input type="password" name="password" class="w-full border rounded px-3 py-2" required>
                @error('password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Role</label>
                <select name="role" id="role" class="w-full border rounded px-3 py-2" required>
                    <option value="">Pilih Role</option>
                    <option value="sekretaris">Sekretariat</option>
                    <option value="user">Petugas</option>
                    <option value="auditor">Auditor</option>
                </select>
                @error('role') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4" id="sekretariatDiv" style="display:none;">
                <label class="block text-gray-700 mb-2">Pilih Sekretariat</label>
                <select name="sekretariat_id" class="w-full border rounded px-3 py-2">
                    <option value="">Pilih Sekretariat</option>
                    @foreach($sekretariatList as $sekretariat)
                    <option value="{{ $sekretariat->id }}">{{ $sekretariat->name }} ({{ $sekretariat->username }})</option>
                    @endforeach
                </select>
                @error('sekretariat_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Job Title</label>
                <input type="text" name="job_title" class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Departemen</label>
                <input type="text" name="departemen" class="w-full border rounded px-3 py-2">
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Avatar</label>
            <input type="file" name="avatar" accept="image/*" class="w-full border rounded px-3 py-2">
            <p class="text-xs text-gray-500">Format: JPG, PNG. Max 2MB</p>
            @error('avatar') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end">
            <a href="{{ route('admin.users') }}" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">Batal</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        </div>
    </form>
</div>

<script>
    let roleSelect = document.getElementById('role');
    let sekretariatDiv = document.getElementById('sekretariatDiv');

    function toggleSekretariat() {
        if (roleSelect.value === 'user' || roleSelect.value === 'auditor') {
            sekretariatDiv.style.display = 'block';
        } else {
            sekretariatDiv.style.display = 'none';
        }
    }

    roleSelect.addEventListener('change', toggleSekretariat);
</script>
@endsection