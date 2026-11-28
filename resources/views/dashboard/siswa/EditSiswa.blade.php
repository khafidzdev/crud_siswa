@extends('templates.dashboard')
@section('title', 'Edit Siswa')
@section('content')
<div class="main-content container-fluid">
    <!-- Basic Horizontal form layout section start -->
    <section id="basic-horizontal-layouts">
    <div class="row match-height justify-content-center">
        <div class="col-md-8 col-12">
        <div class="card">
            <div class="card-header">
            <h4 class="card-title">Edit Siswa</h4>
            </div>
            <div class="card-content">
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" class="form form-horizontal">
                @csrf
                <input type="hidden" name="id" value="{{ $siswa->id }}">
                <div class="form-body">
                    <div class="row">
                    <div class="col-md-4">
                        <label>Nama</label>
                    </div>
                    <div class="col-md-8 form-group">
                        <input type="text" id="first-name" class="form-control @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama', $siswa->nama) }}" placeholder="Nama">
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label>NISN</label>
                    </div>
                    <div class="col-md-8 form-group">
                        <input type="text" id="nis" class="form-control @error('nisn') is-invalid @enderror" name="nisn" value="{{ old('nisn', $siswa->nisn) }}" placeholder="NISN">
                        @error('nisn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label>Kelas</label>
                    </div>
                    <div class="col-md-8 form-group">
                        <input type="text" id="class" class="form-control @error('kelas') is-invalid @enderror" name="kelas" value="{{ old('kelas', $siswa->kelas) }}" placeholder="Kelas">
                        @error('kelas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label>Jurusan</label>
                    </div>
                    <div class="col-md-8 form-group">
                        <input type="text" id="major" class="form-control @error('jurusan') is-invalid @enderror" name="jurusan" value="{{ old('jurusan', $siswa->jurusan) }}" placeholder="Jurusan">
                        @error('jurusan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 d-flex justify-content-end">
                        <a href="{{ route('siswa') }}" class="btn btn-secondary mr-1 mb-1">Kembali</a>
                        <button type="submit" class="btn btn-primary mr-1 mb-1">Simpan Perubahan</button>
                    </div>
                    </div>
                </div>
                </form>
            </div>
            </div>
        </div>
        </div>
    </div>
    </section>
    <!-- // Basic Horizontal form layout section end -->
</div>
@endsection