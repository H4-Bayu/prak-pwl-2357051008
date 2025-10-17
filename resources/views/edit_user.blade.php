@extends('layouts.app')
@section('content')

<div class="max-w-md mx-auto mt-8 bg-white shadow-md rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Buat Pengguna Baru</h1>

    <form action="{{ route('user.update',$user->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label for="nama" class="block text-gray-700 font-medium">Nama</label>
            <input type="text" id="nama" name="nama" value="{{$user->nama}}"
                class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:ring focus:ring-blue-200 focus:outline-none">
        </div>

        <div>
            <label for="npm" class="block text-gray-700 font-medium">NPM</label>
            <input type="text" id="npm" name="npm" value="{{$user->npm}}"
                class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:ring focus:ring-blue-200 focus:outline-none">
        </div>

        <div>
            <label for="kelas_id" class="block text-gray-700 font-medium">Kelas</label>
            <select name="kelas_id" id="kelas_id" value="{{$user->kelas_id}}"
                class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:ring focus:ring-blue-200 focus:outline-none">
                @foreach ($kelas as $kelasItem)
                <option value="{{ $kelasItem->id }}">{{ $kelasItem->nama_kelas }}</option>
                @endforeach
            </select>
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
