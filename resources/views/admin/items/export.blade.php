<table>
    <thead>
        <tr>
            <th colspan="6" style="text-align: center;">Data barang</th>
        </tr>
        <tr>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Rusak</th>
            <th>Stok Tersedia</th>
            <th>Dipinjam</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $i)
        <tr>
            <td>{{ $i->item_name }}</td>
            <td>{{ $i->category->name }}</td>
            <td>{{ $i->total_stock }}</td>
            <td>{{ $i->total_repaired }}</td>
            <td>{{ $i->available_stock }}</td>
            <td>{{ $i->borrowed_count }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
