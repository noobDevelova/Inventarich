<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $item->name }}</h2>
            <div class="flex space-x-2">
                <a href="{{ route('items.status.edit', $item) }}" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Ubah Status</a>
                <a href="{{ route('items.edit', $item) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Edit</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 space-y-6">
        @if (session('success'))
            <div class="bg-green-50 border-l-4 border-green-400 p-4">
                <div class="flex"><svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><p class="ml-3 text-sm text-green-700">{{ session('success') }}</p></div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    @if ($item->photo_path)
                        <img src="{{ Storage::url($item->photo_path) }}" alt="{{ $item->name }}" class="w-full h-64 object-cover rounded-lg mb-4">
                    @endif
                    <dl class="grid grid-cols-2 gap-4">
                        <div><dt class="text-sm font-medium text-gray-500">Kategori</dt><dd class="mt-1 text-sm text-gray-900">{{ $item->category->name }}</dd></div>
                        <div><dt class="text-sm font-medium text-gray-500">Jumlah</dt><dd class="mt-1 text-sm text-gray-900">{{ $item->quantity }}</dd></div>
                        <div><dt class="text-sm font-medium text-gray-500">Status</dt><dd class="mt-1"><span class="px-2 py-1 text-xs font-semibold rounded-full @if($item->status=='Available')bg-green-100 text-green-800 @elseif($item->status=='Borrowed')bg-yellow-100 text-yellow-800 @elseif($item->status=='Damaged')bg-red-100 text-red-800 @elseif($item->status=='Maintenance')bg-blue-100 text-blue-800 @else bg-gray-100 text-gray-800 @endif">{{ translateStatus($item->status) }}</span></dd></div>
                        <div><dt class="text-sm font-medium text-gray-500">Dibuat Oleh</dt><dd class="mt-1 text-sm text-gray-900">{{ $item->creator?->name ?? 'N/A' }}</dd></div>
                    </dl>
                    @if ($item->description)
                        <div class="mt-4"><dt class="text-sm font-medium text-gray-500">Deskripsi</dt><dd class="mt-1 text-sm text-gray-900">{{ $item->description }}</dd></div>
                    @endif
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-4">Riwayat Foto Kondisi</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @forelse ($item->conditionPhotos as $photo)
                            <div class="relative">
                                <img src="{{ Storage::url($photo->photo_path) }}" alt="Kondisi" class="w-full h-32 object-cover rounded-lg">
                                <div class="mt-2">
                                    <p class="text-xs text-gray-600">{{ translateStatus($photo->status) }}</p>
                                    <p class="text-xs text-gray-500">{{ $photo->created_at->format('d M Y') }}</p>
                                    @if($photo->notes)<p class="text-xs text-gray-700 mt-1">{{ $photo->notes }}</p>@endif
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 col-span-full">Belum ada foto kondisi.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div>
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-4">Aksi Cepat</h3>
                    <div class="space-y-2">
                        <a href="{{ route('items.status.edit', $item) }}" class="block w-full text-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Ubah Status</a>
                        <a href="{{ route('items.edit', $item) }}" class="block w-full text-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Edit Barang</a>
                        <a href="{{ route('items.index') }}" class="block w-full text-center px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">Kembali ke Daftar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
