@extends('templates.app')

@section('content')
    <div class= "w-75 d-block mx-auto my-5 p-4">
        <h5 class="text-center mb-3">Ubah Data Staf</h5>
        <form method="POST" action="{{ route('admin.users.update', ['id' => $user ['id']]) }}">
            @csrf
            {{-- menimpa method="PUT" --}}
            @method('PUT')
            <div class="mb-3">
                <label form="name" class="form-label">Nama Lengkap</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value ="{{ $user['name'] }}">
                    @error('name')
                       <small class="text-danger">{{ $message }}</small>
                    @enderror
            </div>
            <div class="mb-3">
                <label form="email" class="form-label">Email</label>
                {{-- $cinema mengambil data cinema yang akan diedit, dr controller edit bagian compact. dimunculkan di input dengan value=" dan textarea di tenga tengah penutup </textarea>" --}}
                <input name="email" id="email"  rows= "5" class="form-control @error('email') is-invalid @enderror" value ="{{ $user['email'] }}">
                @error('email')
                  <small class= "text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                {{-- $cinema mengambil data cinema yang akan diedit, dr controller edit bagian compact. dimunculkan di input dengan value=" dan textarea di tenga tengah penutup </textarea>" --}}
                <input type="password" id="password"  rows= "5" class="form-control @error('password') is-invalid @enderror" value ="{{ $user['password'] }}">
                @error('password')
                  <small class= "text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">kirim</button>
        </form>
    </div>
    @endsection
