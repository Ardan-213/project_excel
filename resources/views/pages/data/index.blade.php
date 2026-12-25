@extends('layouts.app')

@section('content')


    <a href="{{ route('data.import') }}" class="btn btn-primary mb-3">
        <i class="fas fa-sm fa-upload"></i> Import Data
    </a>
   <div class="card shadow">
    <div class="card-body">

            <table class="table table-bordered" style="width: 100% !important">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lokasi</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>Status</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
   </div>
@endsection
