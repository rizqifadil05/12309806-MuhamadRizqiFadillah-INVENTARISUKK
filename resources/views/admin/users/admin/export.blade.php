<table>
    <thead>
        <tr>
            <th colspan="3" style="text-align: center;">Kelola admin</th>
        </tr>
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Password</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $u)
        <tr>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>{{ $u->password_changed ? 'Password telah diubah' : $u->initial_password }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
