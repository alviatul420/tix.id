@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.cinemas.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('admin.cinemas.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('admin.cinemas.create') }}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mt-3">Data Bioskop</h5>
        <table class="table table-bordered" id="cinemasTable">
            <tr>
                <th>#</th>
                <th>Nama Bioskop</th>
                <th>Lokasi Bioskop</th>
                <th>Aksi</th>
            </tr>
            {{-- $cinemas : dari compact, karena pakai all jadi array dimensi --}}
            @foreach ($cinemas as $key => $item)
                <tr>
                    {{-- $index dari 0, biar muncul dr 1 -> +1 --}}
                    <th>{{ $key + 1 }} </th>
                    <th>{{ $item['name'] }} </th>
                    <th>{{ $item['location'] }} </th>
                    <th class="d-flex">
                        {{-- ['id' => $item['id']]  :mengirimkan $item ['id] ke routen {id} --}}
                        <a href="{{ route('admin.cinemas.edit', ['id' => $item['id']]) }}"
                            class="btn btn-secondary">Edit</a>
                        <form action="{{ route('admin.cinemas.delete', ['id' => $item['id']]) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </th>
                </tr>
            @endforeach
        </table>
    </div>
@endsection

@push('script')
<script>
    $(function () {
        $('#cinemasTable').DataTable({
            processing: true,
            //data untuk database diproses secara serverside (contorller)
            serverSide: true,
            //routing menuju fungsi yang memproses data untuk datatable
            ajax: "{{ route('admin.cinemas.datatables') }}",
            //urutan column (td), pastikan urutan sesuai th
            //data: 'nama' -> nama di ambil dari rawColumns jika addColumns atau field dari model fillable
            columns: [
                {data: 'DT_RowIndex', name: 'DT_ROwIndex', orderable: false, searchable: false},
                {data: 'name', name: 'name', orderable: true, searchable: true},
                {data: 'location', name: 'location', orderable: false, searchable: false},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ]
        });
    });
    </script>
@endpush

