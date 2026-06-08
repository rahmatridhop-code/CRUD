<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Data Supplier</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <a href="{{ route('supplier.create') }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                    + Tambah Supplier
                </a>

                <table class="min-w-full mt-4 border text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b">
                            <th class="p-3 text-left">No</th>
                            <th class="p-3 text-left">Nama Supplier</th>
                            <th class="p-3 text-left">Telepon</th>
                            <th class="p-3 text-left">Alamat</th>
                            <th class="p-3 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($suppliers as $i => $supplier)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">{{ $i + 1 }}</td>
                            <td class="p-3">{{ $supplier->nama_supplier }}</td>
                            <td class="p-3">{{ $supplier->telepon }}</td>
                            <td class="p-3">{{ $supplier->alamat }}</td>
                            <td class="p-3 flex gap-2">
                                <a href="{{ route('supplier.edit', $supplier->id) }}"
                                   class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-xs">
                                    Edit
                                </a>
                                <form action="{{ route('supplier.destroy', $supplier->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin hapus supplier ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">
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
    </div>
</x-app-layout>