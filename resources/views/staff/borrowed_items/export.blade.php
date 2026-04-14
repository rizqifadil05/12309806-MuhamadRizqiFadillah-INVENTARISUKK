<table>
    <thead>
        <tr>
            <th colspan="9" style="text-align: center;">Data peminjaman barang</th>
        </tr>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Jumlah</th>
            <th>Nama Peminjam</th>
            <th>Tanggal</th>
            <th>Jam Peminjaman</th>
            <th>Keterangan</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($borrowed as $index => $b)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $b->item->item_name }}</td>
            <td>{{ $b->item->category->name }}</td>
            <td>{{ $b->total_item }}</td>
            <td>{{ $b->name_of_borrower }}</td>
            <td>{{ $b->date }}</td>
            <td>{{ $b->borrow_time ?? '-' }}</td>
            <td>{{ $b->notes ?? '-' }}</td>
            <td>{{ $b->returned ? 'Sudah Dikembalikan' : 'Belum Dikembalikan' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
