@extends('layouts.app')

@section('content')
    <h1>
        @if (auth()->user()->isClient())
            My procurement requests
        @else
            Open procurement requests
        @endif
    </h1>

    @if ($requests->isEmpty())
        <div class="card">No requests yet.</div>
    @else
        <div class="card">
            <table>
                <thead>
                <tr>
                    <th>Title</th>
                    <th>Budget</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Offers</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($requests as $req)
                    <tr>
                        <td>{{ $req->title }}</td>
                        <td>{{ $req->budget !== null ? number_format($req->budget, 2) : '—' }}</td>
                        <td>{{ $req->deadline->format('Y-m-d') }}</td>
                        <td><span class="badge {{ $req->status }}">{{ $req->status }}</span></td>
                        <td>{{ $req->offers_count }}</td>
                        <td><a class="btn secondary" href="{{ route('requests.show', $req) }}">View</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
