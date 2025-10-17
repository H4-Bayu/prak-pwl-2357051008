<nav class="bg-blue-600 p-4 shadow-md">
    <div class="max-w-6xl mx-auto flex justify-between items-center">
        <div class="text-white font-bold text-lg">
            Bayu
        </div>
        <div class="space-x-4">
            <a href="{{ url('/user') }}" 
               class="text-white hover:bg-blue-700 px-3 py-2 rounded-md transition">
                Daftar User
            </a>
            <a href="{{ route('user.create') }}" 
               class="text-white hover:bg-blue-700 px-3 py-2 rounded-md transition">
                Buat User
            </a>
            <a href="{{ url('/matakuliah') }}" 
               class="text-white hover:bg-blue-700 px-3 py-2 rounded-md transition">
                Daftar Mata Kuliah
            </a>
            <a href="{{ route('matakuliah.create') }}" 
               class="text-white hover:bg-blue-700 px-3 py-2 rounded-md transition">
                Buat Mata Kuliah
            </a>
        </div>
    </div>
</nav>
