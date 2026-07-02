<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOfferRequest;
use App\Models\Offer;
use App\Models\ProcurementRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OfferController extends Controller
{
    public function store(
        StoreOfferRequest $request,
        ProcurementRequest $procurementRequest
    ): RedirectResponse {
        $procurementRequest->offers()->create([
            'supplier_id' => $request->user()->id,
            'price' => $request->validated('price'),
            'comment' => $request->validated('comment'),
        ]);

        return redirect()
            ->route('requests.show', $procurementRequest)
            ->with('status', 'Offer submitted.');
    }

    public function accept(Request $request, Offer $offer): RedirectResponse
    {
        $procurementRequest = $offer->procurementRequest;

        abort_unless(
            $request->user()->isClient() && $procurementRequest->ownedBy($request->user()),
            403
        );
        abort_unless($procurementRequest->isOpen(), 422);

        DB::transaction(function () use ($offer, $procurementRequest) {
            $offer->update(['status' => Offer::STATUS_ACCEPTED]);
            $procurementRequest->offers()
                ->where('id', '!=', $offer->id)
                ->update(['status' => Offer::STATUS_REJECTED]);
            $procurementRequest->update(['status' => ProcurementRequest::STATUS_CLOSED]);
        });

        return redirect()
            ->route('requests.show', $procurementRequest)
            ->with('status', 'Offer accepted, request closed.');
    }

    public function reject(Request $request, Offer $offer): RedirectResponse
    {
        $procurementRequest = $offer->procurementRequest;

        abort_unless(
            $request->user()->isClient() && $procurementRequest->ownedBy($request->user()),
            403
        );

        $offer->update(['status' => Offer::STATUS_REJECTED]);

        return redirect()
            ->route('requests.show', $procurementRequest)
            ->with('status', 'Offer rejected.');
    }
}
