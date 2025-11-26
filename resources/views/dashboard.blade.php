<x-app-layout>
    <x-slot name="header">
        <h1 class="text-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h1>
    </x-slot>

    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

        {{-- Form Upload Berkas --}}
        <div class="bg-white p-6 rounded-lg shadow-md mt-6">
            <h3 class="text-lg font-semibold mb-4">Upload Berkas</h3>

            <form method="POST" action="{{ route('upload.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label for="file" class="block font-medium text-sm text-gray-700">Pilih Berkas:</label>
                    <input type="file" name="file" id="file" class="border-gray-300 mt-1 block w-full" required>
                </div>

                <div>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Upload
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>
{{-- Daftar file --}}
<div class="mt-8 bg-white p-6 rounded-lg shadow-md">
    <h3 class="text-lg font-semibold mb-4">Daftar File Anda</h3>

    <table class="min-w-full divide-y divide-gray-200">
        <thead>
            <tr>
                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Nama File</th>
                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Lokasi</th>
                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-200">
            @foreach ($uploads as $upload)
                <tr>
                    <td class="px-4 py-2">{{ $upload->filename }}</td>
                    <td class="px-4 py-2 text-sm text-gray-600">{{ $upload->filepath }}</td>

                    <td class="px-4 py-2">
                        {{-- Tombol hapus --}}
                        <form method="POST" action="{{ route('upload.destroy', $upload->id) }}">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{-- Daftar file dengan pemeriksaan user --}}
<div class="mt-10 bg-white p-6 rounded-lg shadow-md">
    <h3 class="text-lg font-semibold mb-4">Semua File (Admin)</h3>

    <table class="min-w-full divide-y divide-gray-200">
        <thead>
            <tr>
                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Nama File</th>
                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Owner</th>
                <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-200">
            @foreach ($uploads as $upload)
                <tr>
                    <td class="px-4 py-2">{{ $upload->filename }}</td>

                    <td class="px-4 py-2">
                        {{ $upload->user->name ?? 'Tidak Ada' }}
                    </td>

                    <td class="px-4 py-2">
                        @if (auth()->id() == $upload->user_id || auth()->user()->isAdmin())
                            <form method="POST" action="{{ route('upload.destroy', $upload->id) }}">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                    Hapus
                                </button>
                            </form>
                        @else
                            <span class="text-gray-400 text-sm">Tidak ada izin</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
