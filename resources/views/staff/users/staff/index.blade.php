@extends('layouts.staff')

@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold mb-4">Kelola Staff</h2>

    @if ($message = Session::get('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">
        <p>{{ $message }}</p>
    </div>
    @endif

    @if ($message = Session::get('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
        <p>{{ $message }}</p>
    </div>
    @endif

    <div class="flex gap-2">
        <a href="/staff/users/staff/create" class="bg-blue-600 text-white px-4 py-2 rounded">
            + Tambah Staff
        </a>
        <a href="/staff/users/staff/export" class="bg-green-600 text-white px-4 py-2 rounded">
            Export
        </a>
    </div>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">
    @if($users->count() > 0)
    <table class="w-full">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3 text-left">No</th>
                <th class="p-3 text-left">Nama</th>
                <th class="p-3 text-left">Email</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $key => $user)
            <tr class="border-t hover:bg-gray-50">
                <td class="p-3">{{ $key + 1 }}</td>
                <td class="p-3">{{ $user->name }}</td>
                <td class="p-3">{{ $user->email }}</td>
                <td class="p-3 text-center">
                    <div class="flex justify-center gap-2">
                        <a href="/staff/users/staff/{{ $user->id }}/edit" 
                           class="bg-yellow-400 text-white px-3 py-1 rounded text-sm hover:bg-yellow-500">
                            Edit
                        </a>
                        <form action="/staff/users/staff/{{ $user->id }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600"
                                    onclick="return confirm('Yakin ingin menghapus?')">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="p-6 text-center text-gray-500">
        <p>Belum ada staff</p>
    </div>
    @endif
</div>

@endsection
