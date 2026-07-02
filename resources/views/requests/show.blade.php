@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>{{ $procurementRequest->title }} <span class="badge {{ $procurementRequest->status }}">{{ $procurementRequest->status }}</span></h1>
        <p class="muted">
            {{ $procurementRequest->client->company_name }} ·
            deadline {{ $procurementRequest->deadline->format('Y-m-d') }} ·
            budget {{ $procurementRequest->budget !== null ? number_format($procurementRequest->budget, 2) : 'not specified' }}
        </p>
        <p>{{ $procurementRequest->description }}</p>

        @if (auth()->user()->isClient() && $procurementRequest->ownedBy(auth()->user()))
            <a class="btn secondary" href="{{ route('requests.edit', $procurementRequest) }}">Edit</a>
            <form class="inline" method="POST" action="{{ route('requests.destroy', $procurementRequest) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn danger">Delete</button>
            </form>
        @endif
    </div>

    <div class="card">
        <h2>Offers ({{ $procurementRequest->offers->count() }})</h2>

        @forelse ($procurementRequest->offers as $offer)
            <table>
                <tr>
                    <td>{{ $offer->supplier->name }}</td>
                    <td>{{ number_format($offer->price, 2) }}</td>
                    <td><span class="badge {{ $offer->status }}">{{ $offer->status }}</span></td>
                    <td>{{ $offer->comment }}</td>
                    <td>
                        @if (auth()->user()->isClient() && $procurementRequest->ownedBy(auth()->user()) && $offer->status === 'pending' && $procurementRequest->isOpen())
                            <form class="inline" method="POST" action="{{ route('offers.accept', $offer) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn success">Accept</button>
                            </form>
                            <form class="inline" method="POST" action="{{ route('offers.reject', $offer) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn danger">Reject</button>
                            </form>
                        @endif
                    </td>
                </tr>
            </table>
        @empty
            <p class="muted">No offers yet.</p>
        @endforelse
    </div>

    @if (auth()->user()->isSupplier() && $procurementRequest->isOpen() && ! $alreadyOffered)
        <div class="card">
            <h2>Submit an offer</h2>
            <form method="POST" action="{{ route('offers.store', $procurementRequest) }}">
                @csrf
                <label for="price">Price</label>
                <input id="price" name="price" type="number" step="0.01" min="0.01" value="{{ old('price') }}" required>
                @error('price')<div class="error">{{ $message }}</div>@enderror

                <label for="comment">Comment</label>
                <textarea id="comment" name="comment" rows="3">{{ old('comment') }}</textarea>
                @error('comment')<div class="error">{{ $message }}</div>@enderror

                <p><button type="submit" class="btn">Send offer</button></p>
            </form>
        </div>
    @elseif (auth()->user()->isSupplier() && $alreadyOffered)
        <div class="card muted">You have already submitted an offer for this request.</div>
    @endif
@endsection
