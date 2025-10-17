@extends('layouts.app')
@section('content')

<div class="max-w-md mx-auto mt-8 bg-white shadow-md rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Edit Mata Kuliah</h1>

    <form action="{{ route('matakuliah.update', $mk->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="nama_mk" class="block text-gray-700 font-medium">Nama Mata Kuliah</label>
            <input type="text" id="nama_mk" name="nama_mk" value="{{ $mk->nama_mk }}" required
                class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:ring focus:ring-blue-200 focus:outline-none">
        </div>

        <div>
            <label for="sks" class="block text-gray-700 font-medium">SKS</label>
            <input type="number" id="sks" name="sks" value="{{ $mk->sks }}" required
                class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:ring focus:ring-blue-200 focus:outline-none">
        </div>

        <div>
            <button type="submit"
                class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition">
                Submit
            </button>
        </div>
    </form>
</div>

@endsection
