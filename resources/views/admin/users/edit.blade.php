@extends('layouts.app')

@section('title', 'Edit User')
@section('header', 'Edit User')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-6">Edit User: {{ $user->name }}</h2>

    <form method="POST" action="{{ route('admin.users.update', $user->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Username</label>
                <input type="text" name="username" value="{{ old('username', $user->username) }}" class="w-full border rounded px-3 py-2" required>
                @error('username') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full border rounded px-3 py-2" required>
                @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border rounded px-3 py-2" required>
                @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Password</label>
                <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full border rounded px-3 py-2">
                @error('password') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Role</label>
                <select name="role" id="role" class="w-full border rounded px-3 py-2" required>
                    <option value="sekretaris" {{ $user->role == 'sekretaris' ? 'selected' : '' }}>Sekretariat</option>
                    <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>Petugas</option>
                    <option value="auditor" {{ $user->role == 'auditor' ? 'selected' : '' }}>Auditor</option>
                </select>
            </div>

            <div class="mb-4" id="sekretariatDiv">
                <label class="block text-gray-700 mb-2">Pilih Sekretariat</label>
                <select name="sekretariat_id" class="w-full border rounded px-3 py-2">
                    <option value="">Pilih Sekretariat</option>
                    @foreach($sekretariatList as $sekretariat)
                    <option value="{{ $sekretariat->id }}" {{ $currentSekretariatId == $sekretariat->id ? 'selected' : '' }}>
                        {{ $sekretariat->name }} ({{ $sekretariat->username }})
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Job Title</label>
                <input type="text" name="job_title" value="{{ old('job_title', $user->job_title) }}" class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Departemen</label>
                <input type="text" name="departemen" value="{{ old('departemen', $user->departemen) }}" class="w-full border rounded px-3 py-2">
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Avatar</label>
            @if($user->avatar)
            <div class="mb-2">
                <img src="{{ Storage::url($user->avatar) }}" class="w-16 h-16 rounded-full object-cover">
                <p class="text-xs text-gray-500">Avatar saat ini</p>
            </div>
            @endif
            <input type="file" name="avatar" accept="image/*" class="w-full border rounded px-3 py-2">
            <p class="text-xs text-gray-500">Format: JPG, PNG. Max 2MB</p>
        </div>

        <div class="flex justify-end">
            <a href="{{ route('admin.users') }}" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">Batal</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
        </div>
    </form>
</div>

<script>
    let roleSelect = document.getElementById('role');
    let sekretariatDiv = document.getElementById('sekretariatDiv');

    function toggleSekretariat() {
        if (roleSelect.value === 'sekretaris') {
            sekretariatDiv.style.display = 'none';
        } else {
            sekretariatDiv.style.display = 'block';
        }
    }

    toggleSekretariat();
    roleSelect.addEventListener('change', toggleSekretariat);
</script>
@endsection