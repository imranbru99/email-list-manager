@extends('layouts.app')

@section('title', 'Listbook')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Accra</p>
        <h1>Listbook</h1>
        <p>Listbook is a list name, the count, the source of the names, and a consent flag.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Lists</a>
        </div>
        <ul><li><strong>List</strong> — stored on each Email List Manager record.</li><li><strong>Count</strong> — stored on each Email List Manager record.</li><li><strong>Source</strong> — stored on each Email List Manager record.</li><li><strong>Consent recorded</strong> — stored on each Email List Manager record.</li></ul>
    </div>
</section>
@endsection
