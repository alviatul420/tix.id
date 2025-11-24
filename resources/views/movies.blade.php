@extends('templates.app')
@section('content')
    <div class="container my-5">
        <h5 class="mb-5">Seluruh Film sedang tayang</h5>
        {{-- kalau form untuk searching gunakan get  dan action kosong mengacu agar tetep halaman ini dan memperoses ke route ini--}}
        <form class="row mb-3" method="GET" action="">
            @csrf

            <div class="col-10">
                <input type="text" name="search_movie" placeholder="Cari judul film..." class="form-control">
            </div>
            <div class="col-2">
                <button type="submit" class="btn btn-primary">cari</button>
            </div>
        </form>
        <div class="container d-flex gap-2 mt-4 justify-content-center">
            @foreach ($movies as $key => $item)
                <div class="card" style="width: 18rem;">
                    <img src="{{ asset('storage/' . $item['poster']) }}" class="card-img-top" alt="Sunset Over the Sea"
                        style="height: 350px; object-fit: cover" />
                    <div class="card-body bg-primary text-warning" style= "padding:0 !important; text-align:center">
                        <p class="card-text" style= "padding:0 !important; text-align:center font-weight:bold">
                            <a href="{{ route('schedules.detail', $item['id']) }}"class="text-warning">BELI TIKET
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
