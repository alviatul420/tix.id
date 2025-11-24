@extends('templates.app')

@section('content')
<div class="container mt-5">
    @if (Session::get('success'))
       <div class="alert alert-success">{{ Session::get('success') }}</div>
       @endif
    <div class="d-flex justify-content-end">
        <a href="{{ route('admin.users.export')}}" class="btn btn-secondary me-2">Export (.xlsx)</a>
           <a href="{{ route('admin.users.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-success">Tambah Data Staff</a>
    </div>
    <h5 class="mt-3">Data Pengguna(staff & admin)</h5>
    <table class="table table-bordered" id="usersTable">
        <tr>
             <th>No</th>
            <th>Nama </th>
            <th>Email</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
        {{-- $cinemas : dari compact, karena pakai all jadi array dimensi --}}
        {{-- @foreach ($user as $key => $item)
        <tr>
            <th>{{ $key+1 }} </th>
            <th>{{ $item['name'] }} </th>
            <th>{{ $item['email'] }} </th>
            <td>
                @if($item->role == 'admin' )
                   <spann class="badge badge-primary">{{ $item['role']}}</spann>
                   @elseif ($item->role == 'staff' )
                   <spann class="badge badge-success">{{ $item['role']}}</spann>
                 @endif
            <th>{{ $item['role'] }} </th>
            <th class="d-flex">
                <a href="{{ route('admin.users.edit' , ['id' => $item ['id']]) }}" class="btn btn-info mx-2">Edit</a>
            <form action="{{ route('admin.users.delete', ['id' => $item['id']]) }}" method="post">
                            @csrf
                            @method('DELETE')
                        <button class="btn btn-danger">Hapus</button>
            </th>
        </tr>
        @endforeach --}}
    </table>
</div>
@endsection
@push('script')
<script>
    $(function () {
        $('#usersTable').DataTable({
            processing: true,
            //data untuk database diproses secara serverside (contorller)
            $serverSide: true,
            //routing menuju fungsi yang memproses data untuk datatable
            ajax: "{{ route('admin.users.datatables') }}",
            //urutan column (td), pastikan urutan sesuai th
            //data: 'nama' -> nama di ambil dari rawColumns jika addColumns atau field dari model fillable
            columns: [
                {data: 'DT_RowIndex', name: 'DT_ROwIndex', orderable: false, searchable: false},
                {data: 'name', name: 'name', orderable: true, searchable: true},
                {data: 'email', name: 'email', orderable: false, searchable: false},
                {data: 'role', name: 'role', orderable: false, searchable: false},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ]
        });
    });
    </script>
@endpush











