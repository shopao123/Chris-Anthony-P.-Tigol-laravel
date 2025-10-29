@extends('layouts.app')

@section('content')
<h1 class="mb-4">What is Laravel?</h1>
<p>
    Laravel is a powerful PHP web application framework with an elegant syntax.
    It provides tools for routing, authentication, sessions, and caching to help developers
    build robust applications quickly and efficiently.
</p>

<h2 class="mt-5">How to Set Up Laravel</h2>
<ol>
    <li>Install Composer: <code>https://getcomposer.org/</code></li>
    <li>Run: <code>composer create-project laravel/laravel myApp</code></li>
    <li>Copy these project files into the created Laravel project (or replace the matching files)</li>
    <li>Run migrations (if any) and start the server: <code>php artisan serve</code></li>
    <li>Open <code>http://127.0.0.1:8000</code> in your browser.</li>
</ol>
@endsection