@extends('layouts.app')

@section('content')
    <a href="" class="btn btn-primary mb-3">
        <i class="fas fa-sm fa-upload"></i> Import Data
    </a>
    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('data.proses_import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="file">Pilih file Excel:</label>
                    <input type="file" name="file" id="file" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Import</button>
            </form>
        </div>
    </div>
    </div>
@endsection
