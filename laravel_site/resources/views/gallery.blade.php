@extends('layouts.app')

@section('content')
<h1 class="mb-4">Photo Gallery</h1>
<div class="row">
    @for ($i = 1; $i <= 15; $i++)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <img src="{{ asset('images/photo' . $i . '.jpg') }}" class="card-img-top" alt="Photo {{ $i }}">
            </div>
        </div>
    @endfor
</div>
@endsection