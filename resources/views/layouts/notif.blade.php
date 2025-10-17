    @if(session('success'))
        <div class="mb-4 p-3 text-sm text-green-700 bg-green-100 border border-green-300 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-3 text-sm text-red-700 bg-red-100 border border-red-300 rounded-md">
            {{ session('error') }}
        </div>
    @endif