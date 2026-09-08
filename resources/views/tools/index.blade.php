@extends("layouts.app")

@section("content")
<h1>Tool Categories</h1>

<div class="categories">
    <div class="category">
        <h2><a href="{{ route('tools.calculator') }}">Calculator</a></h2>
        <p>Mathematical and conversion tools</p>
    </div>

    <div class="category">
        <h2><a href="{{ route('tools.generator') }}">Generator</a></h2>
        <p>Code, text, and data generation tools</p>
    </div>
</div>
@endsection