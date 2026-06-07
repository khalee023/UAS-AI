<div class="container">
    <h2>Manajemen Stok Pusat Distribusi (Wilayah Kabupaten: {{ Auth::user()->kabupaten->nama_kabupaten }})</h2>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <table class="table">
        <thead>
            <tr>
                <th>Gudang</th>
                <th>Barang</th>
                <th>Kategori</th>
                <th>Stok Saat Ini</th>
                <th>Aksi (Penyesuaian)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stok as $item)
            <tr>
                <td>{{ $item->pusatDistribusi->nama_pusat }}</td>
                <td>{{ $item->barang->nama_barang }}</td>
                <td>{{ $item->barang->kategori }}</td>
                <td><strong>{{ $item->total_kuantitas_tersedia }}</strong> unit</td>
                <td>
                    <form action="{{ route('pusat.stok.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id_stok" value="{{ $item->id_stok }}">
                        <input type="number" name="penyesuaian_kuantitas" placeholder="+/- Jumlah" required>
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>