@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>New procurement request</h1>
        <form method="POST" action="{{ route('requests.store') }}">
            @csrf
            @include('requests.partials.form', ['procurementRequest' => null])
            <p><button type="submit" class="btn">Publish</button></p>
        </form>
    </div>
@endsection
