@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <h3 class="my-3">Data sampah Jadwal Tayangan</h3>
          @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Nama Bioskop</th>
                <th>Judul Film</th>
                <th>Aksi</th>
            </tr>
            @foreach ($userTrash as $key =>$user)
            <tr>
                <td>{{ $key+1 }}</td>
                {{-- memunculkan detail relasi: $item['namerelasi'] ['data'] --}}
                <td>{{$user ['name'] }}</td>
                <td>{{$user ['email'] }}</td>
                <td>{{ $user['password'] }}</td>
                <td>{{ $user['role'] }}</td>
                </td>
                <td class="d-flex">
                    <form action="{{ route('admin.users.restore', $user->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                     <button class="btn btn-success ms-2">kembalikan</button>
                    </form>
                         <form action="{{ route('admin.users.delete_permanent', $user->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                     <button class="btn btn-danger ms-2">Hapus</button>
                     </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
@endsection
