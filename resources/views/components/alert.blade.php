@if (session('success'))
    <div class="mb-6 p-4 rounded-lg border border-green-300 bg-green-50 text-green-800 text-sm font-medium">
        {{ session('success') }}
    </div>
@endif
