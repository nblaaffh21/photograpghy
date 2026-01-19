@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">Upload Foto Baru</div>
                <div class="card-body">
                    <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label>Judul Foto</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Kategori</label>
                            <select name="category" class="form-control" required>
                                <option value="Wedding">Wedding</option>
                                <option value="Portrait">Portrait</option>
                                <option value="Event">Event</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Pilih File Foto</label>
                            <input type="file" name="image" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Simpan Foto</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
