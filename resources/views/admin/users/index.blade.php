@extends('layouts.admin')

@section('content')

<h2 class="text-2xl font-bold mb-4">User {{ ucfirst($role) }}</h2>

<a href="/admin/users/{{ $role }}/create"
   class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah</a>

<a href="/admin/users/{{ $role }}/export"
   class="bg-green-600 text-white px-4 py-2 rounded ml-2">Export</a>

<table class="w-full mt-4 bg-white shadow rounded">
    <tr class="bg-gray-200">
        <th class="p-2">Nama</th>
        <th class="p-2">Email</th>
        <th class="p-2">Aksi</th>
    </tr>

    @foreach($users as $u)
    <tr class="text-center border-t">
        <td>{{ $u->name }}</td>
        <td>{{ $u->email }}</td>
        <td>
            <div class="flex justify-center gap-2">

                <a href="/admin/user/{{ $u->id }}/edit"
                   class="bg-yellow-400 text-white px-3 py-1 rounded">
                   Edit
                </a>

                <form action="/admin/user/{{ $u->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="bg-red-500 text-white px-3 py-1 rounded">
                        Delete
                    </button>
                </form>

            </div>
        </td>
    </tr>
    @endforeach
</table>

@endsection