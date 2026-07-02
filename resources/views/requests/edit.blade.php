@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>Edit: {{ $procurementRequest->title }}</h1>
        <form method="POST" action="{{ route('requests.update', $procurementRequest) }}">
            @csrf
            @method('PUT')
            @include('requests.partials.form')

            <label for="status">Status</label>
            <select id="status" name="status">
                @foreach (['open', 'closed', 'cancelled'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $procurementRequest->status) === $status)>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
            @error('status')<div class="error">{{ $message }}</div>@enderror

            <p><button type="submit" class="btn">Save</button></p>
        </form>
    </div>
@endsection
