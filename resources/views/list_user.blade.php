@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-8">
    <h1 class="text-2xl font-bold mb-4 text-gray-800">Daftar Pengguna</h1>

    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100 text-left text-gray-700 uppercase text-sm">
                    <th class="py-3 px-4 border-b">ID</th>
                    <th class="py-3 px-4 border-b">Nama</th>
                    <th class="py-3 px-4 border-b">NPM</th>
                    <th class="py-3 px-4 border-b">Kelas</th>
                    <th class="py-3 px-4 border-b">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $i=>$user)
                <tr class="hover:bg-gray-50">
                    <td class="py-2 px-4 border-b text-gray-800">{{ $i+1 }}</td>
                    <td class="py-2 px-4 border-b text-gray-800">{{ $user->nama }}</td>
                    <td class="py-2 px-4 border-b text-gray-800">{{ $user->npm }}</td>
                    <td class="py-2 px-4 border-b text-gray-800">{{ $user->nama_kelas }}</td>
                    <td>
                            <a href="{{ route('user.edit', $user->id) }}" 
                               class="inline-block px-3 py-1 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700 transition duration-200">
                                Edit
                            </a>
                            <form action="{{ route('user.destroy', $user->id) }}" method="POST" 
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="px-3 py-1 text-sm font-medium text-white bg-red-600 rounded hover:bg-red-700 transition duration-200">
                                    Hapus
                                </button>
                            </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
