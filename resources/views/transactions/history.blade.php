<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body class="bg-slate-100 font-sans antialiased text-slate-800">

    <!-- Navigation Bar -->
    @include('navbar')

    <div class="max-w-6xl mx-auto mt-8 bg-white p-6 rounded-xl shadow-sm border border-slate-100">
        <h2 class="text-xl font-bold mb-6 text-gray-800 flex items-center gap-2">
            <span class="material-icons text-blue-600">history</span>
            <span>Riwayat Transaksi Penjualan</span>
        </h2>

        @if ($history->isEmpty())
            <div class="text-center p-16 text-gray-400">
                <span class="material-icons text-4xl mb-2">receipt_long</span>
                <p class="text-sm">Belum ada riwayat transaksi yang tercatat.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-800 text-xs font-semibold uppercase tracking-wider border-b border-slate-200">
                            <th class="p-4">Waktu Transaksi</th>
                            <th class="p-4">Nomor Nota</th>
                            <th class="p-4">Daftar Item & Quantity</th>
                            <th class="p-4">Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach ($history as $h)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="p-4 text-gray-600">
                                {{ $h->created_at->format('d-m-Y H:i') }} WIB
                            </td>
                            <td class="p-4 font-semibold text-blue-600">
                                {{ $h->nomor_nota }}
                            </td>
                            <td class="p-4">
                                <div class="space-y-1">
                                    @foreach ($h->details as $detail)
                                        <div class="inline-flex items-center gap-1.5 bg-amber-100 text-blue-800 px-2.5 py-1 rounded-md text-xs">
                                            <span>{{ $detail->product->nama_barang ?? 'Produk Dihapus' }}</span>
                                            <span class="font-bold">x{{ $detail->quantity }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td class="p-4 font-semibold text-emerald-700">
                                Rp {{ number_format($h->total_harga, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</body>
</html>