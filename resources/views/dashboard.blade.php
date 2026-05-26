<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pencatatan Penjualan & Audit Log') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-100 shadow border border-green-200"
                    role="alert">
                    <span class="font-medium">Sukses!</span> {{ session('success') }}
                </div>
            @endif

            <div class="p-6 bg-white shadow sm:rounded-lg">
                <h3 class="text-lg font-bold text-gray-700 mb-4">Form Transaksi Baru</h3>
                <form action="{{ route('sales.store') }}" method="POST" class="grid grid-cols-1 md:flex gap-4">
                    @csrf
                    <input type="text" name="product_name" placeholder="Nama Produk"
                        class="border p-2 rounded flex-1 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                    <input type="number" name="quantity" placeholder="Qty"
                        class="border p-2 rounded w-full md:w-24 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        required>
                    <input type="number" name="price" placeholder="Harga Satuan (Rp)"
                        class="border p-2 rounded w-full md:w-48 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        required>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded transition shadow">
                        Simpan Transaksi
                    </button>
                </form>
            </div>

            <div class="p-6 bg-white shadow sm:rounded-lg overflow-x-auto">
                <h3 class="text-lg font-bold text-gray-700 mb-4">Data Penjualan Saat Ini</h3>
                <table class="w-full text-left border-collapse min-w-[600px]">
                    <thead>
                        <tr class="border-b bg-gray-50 text-gray-600 text-sm font-semibold">
                            <th class="p-3">Nama Produk</th>
                            <th class="p-3 w-24">Qty</th>
                            <th class="p-3 w-48">Harga Satuan (Rp)</th>
                            <th class="p-3 text-center w-40">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                            <tr class="border-b hover:bg-gray-50 text-sm text-gray-700">
                                <td class="p-2">
                                    <input type="text" name="product_name" form="form-update-{{ $sale->id }}"
                                        value="{{ $sale->product_name }}"
                                        class="border p-1.5 rounded w-full focus:border-blue-500 focus:outline-none">
                                </td>
                                <td class="p-2">
                                    <input type="number" name="quantity" form="form-update-{{ $sale->id }}"
                                        value="{{ $sale->quantity }}"
                                        class="border p-1.5 rounded w-full focus:border-blue-500 focus:outline-none">
                                </td>
                                <td class="p-2">
                                    <input type="number" name="price" form="form-update-{{ $sale->id }}"
                                        value="{{ $sale->price }}"
                                        class="border p-1.5 rounded w-full focus:border-blue-500 focus:outline-none">
                                </td>

                                <td class="p-2 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <form action="{{ route('sales.update', $sale->id) }}" method="POST"
                                            id="form-update-{{ $sale->id }}" class="hidden">
                                            @csrf
                                            @method('PUT')
                                        </form>

                                        <button type="submit" form="form-update-{{ $sale->id }}"
                                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded text-xs font-semibold shadow transition">
                                            Update
                                        </button>

                                        <form action="{{ route('sales.destroy', $sale->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi {{ $sale->product_name }} ini? Tindakan ini juga akan dicatat di log.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded text-xs font-semibold shadow transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-4 text-center text-gray-400 italic">Belum ada data transaksi
                                    penjualan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-6 bg-green-50 shadow sm:rounded-lg border border-green-200">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-2">
                    <h3 class="text-lg font-bold text-green-800 flex items-center gap-2">
                        <span>📜</span> Jurnal Log Aktivitas (Audit Trail)
                    </h3>

                    <form action="{{ route('logs.clear') }}" method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus SEMUA riwayat log? Tindakan ini tidak dapat dibatalkan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-1.5 rounded text-xs shadow transition flex items-center gap-1">
                            <span>🗑️</span> Kosongkan Log
                        </button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[700px]">
                        <thead>
                            <tr class="border-b border-green-200 bg-green-100 text-green-900 text-sm font-semibold">
                                <th class="p-3 w-48">Kapan</th>
                                <th class="p-3 w-40">Siapa</th>
                                <th class="p-3 w-32 text-center">Aksi</th>
                                <th class="p-3">Detail Perubahan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                                <tr
                                    class="border-b border-green-100 text-sm text-gray-700 hover:bg-green-100/50 transition">
                                    <td class="p-3 text-gray-500 font-mono">{{ $log->created_at->format('d M Y, H:i:s') }}
                                    </td>
                                    <td class="p-3 font-semibold text-gray-800">{{ $log->user_name }}</td>
                                    <td class="p-3 text-center">
                                        @if($log->action == 'TAMBAH DATA')
                                            <span
                                                class="bg-blue-100 text-blue-800 border border-blue-200 px-2.5 py-1 rounded-full text-xs font-bold">
                                                {{ $log->action }}
                                            </span>
                                        @elseif($log->action == 'UBAH DATA')
                                            <span
                                                class="bg-orange-100 text-orange-800 border border-orange-200 px-2.5 py-1 rounded-full text-xs font-bold">
                                                {{ $log->action }}
                                            </span>
                                        @else
                                            <span
                                                class="bg-red-100 text-red-800 border border-red-200 px-2.5 py-1 rounded-full text-xs font-bold">
                                                {{ $log->action }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-3 italic text-gray-600">{{ $log->details }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4"
                                        class="p-4 text-center text-green-600/60 italic bg-white/50 rounded-b-lg">Belum ada
                                        riwayat aktivitas sistem.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $logs->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>