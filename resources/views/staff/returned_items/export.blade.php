<table>
    <thead>
        <tr>
            <th colspan="9" style="text-align: center;">Data pengembalian barang</th>
        </tr>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Nama Peminjam</th>
            <th>Tanggal Peminjaman</th>
            <th>Jam Peminjaman</th>
            <th>Tanggal Pengembalian</th>
            <th>Jam Pengembalian</th>
            <th>Catatan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($returned as $index => $r)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $r->borrowed->item->item_name }}</td>
            <td>{{ $r->borrowed->item->category->name }}</td>
            <td>{{ $r->borrowed->name_of_borrower }}</td>
            <td>{{ $r->borrowed->date }}</td>
            <td>{{ $r->borrowed->borrow_time ?? '-' }}</td>
            <td>{{ $r->return_date }}</td>
            <td>{{ $r->return_time ?? '-' }}</td>
            <td>{{ $r->notes ?? '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
