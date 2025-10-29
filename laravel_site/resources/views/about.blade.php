@extends('layouts.app')

@section('content')
<h1 class="mb-4">Curriculum Vitae</h1>

<h4>Personal Information</h4>
<ul>
    <li><strong>Name:</strong> {{ $cv['name'] }}</li>
    <li><strong>Email:</strong> <a href="mailto:{{ $cv['email'] }}">{{ $cv['email'] }}</a></li>
    <li><strong>Education:</strong> {{ $cv['education'] }}</li>
</ul>

<h4 class="mt-4">Skills</h4>
<ul>
    @foreach ($cv['skills'] as $skill)
        <li>{{ $skill }}</li>
    @endforeach
</ul>

<h4 class="mt-4">Experience</h4>
<p>
    [Add your experience here — you can edit this file to include internships, projects, or jobs.]
</p>
@endsection