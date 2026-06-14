@extends('layouts.app')

@section('title', 'Petugas Dashboard')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h2 class="text-2xl font-bold mb-4">Selamat Datang, {{ Auth::user()->name }}</h2>
                <p class="text-gray-600 mb-4">Role: <span class="font-semibold">Petugas</span></p>
                <div class="bg-teal-100 p-4 rounded-lg mt-6">
                    <h3 class="font-bold text-lg">Upload Dokumen</h3>
                    <p class="text-sm">Upload dokumen yang diminta oleh sekretariat</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection