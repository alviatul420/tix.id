@extends ('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promos.export')}}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('staff.promos.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('staff.promos.create') }}" class="btn btn-success">Tambah Promo</a>
        </div>

        @if (Session::get('success'))
            <div class="alert alert-success ">{{ Session::get('success') }}</div>
        @endif

        <h5 class="mb-3">Data Promo</h5>
        <table class="table table-bordered" id="promosTable">
            <tr>
                <th>#</th>
                <th>Kode Promo</th>
                <th>Potongan</th>
                <th>Aksi</th>
            </tr>
            {{-- @foreach ($promos as $key => $item)
                <tr>
                    <th>{{ $key + 1 }}</th>
                    <td>{{ $item->promo_code }}</td>
                    <td>
                        @if ($item->type == 'percent')
                            {{ $item->discount }}%
                        @else
                            Rp. {{ number_format($item->discount, 0, ',', '.') }}
                        @endif
                    </td>

                    <td class="d-flex">
                        <a href="{{ route('staff.promos.edit', $item->id) }}" class="btn btn-primary me-2">Edit</a>
                        <form action="{{ route('staff.promos.delete', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger me-2">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach --}}
        </table>
    </div>
@endsection

@push('script')
<script>
    $(function () {
        $('#promosTable').DataTable({
            processing: true,
            //data untuk database diproses secara serverside (contorller)
            $serverSide: true,
            //routing menuju fungsi yang memproses data untuk datatable
            ajax: "{{ route('staff.promos.datatables') }}",
            //urutan column (td), pastikan urutan sesuai th
            //data: 'nama' -> nama di ambil dari rawColumns jika addColumns atau field dari model fillable
            columns: [
                {data: 'DT_RowIndex', name: 'DT_ROwIndex', orderable: false, searchable: false},
                {data: 'promo_code', name: 'promo_code', orderable: true, searchable: true},
                {data: 'discount', name: 'discount', orderable: false, searchable: false},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ]
        });
    });
    </script>
@endpush





