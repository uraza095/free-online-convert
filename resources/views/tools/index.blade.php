@extends("layouts.app")

@section("content")
<h1>Tool Categories</h1>

<div class="categories">
    <div class="category">
        <h2><a href="{{ route('tools.calculator') }}">Online Math, Financial &amp; Everyday Calculators</a></h2>
        <p>Mathematical, statistical, financial, and engineering calculation tools</p>
    </div>

    <div class="category">
        <h2><a href="{{ route('tools.generator') }}">Creative AI Text, Prompt &amp; Content Generator Tools</a></h2>
        <p>Code, text, creative prompts, and structured data generation tools</p>
    </div>
</div>
@endsection