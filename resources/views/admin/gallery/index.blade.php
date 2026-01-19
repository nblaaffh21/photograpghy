@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between mb-4">
            <h3>Manajemen Galeri</h3>
            <a href="{{ route('gallery.create') }}" class="btn btn-primary">Tambah Foto</a>
        </div>

        <div class="row">
            @foreach ($galleries as $item)
                <div class="col-md-3 mb-4">
                    <div class="card shadow-sm border-0">
                        <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top"
                            style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h6 class="fw-bold">{{ $item->title }}</h6>
                            <form action="{{ route('gallery.destroy', $item->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm w-100">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
