<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProcurementRequestRequest;
use App\Http\Requests\UpdateProcurementRequestRequest;
use App\Models\ProcurementRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProcurementRequestController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $requests = $user->isClient()
            ? $user->client->procurementRequests()->withCount('offers')->latest()->get()
            : ProcurementRequest::open()->with('client')->withCount('offers')->latest()->get();

        return view('requests.index', ['requests' => $requests]);
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isClient(), 403);

        return view('requests.create');
    }

    public function store(StoreProcurementRequestRequest $request): RedirectResponse
    {
        $procurementRequest = $request->user()->client->procurementRequests()->create(
            $request->validated()
        );

        return redirect()
            ->route('requests.show', $procurementRequest)
            ->with('status', 'Procurement request created.');
    }

    public function show(Request $request, ProcurementRequest $procurementRequest): View
    {
        $procurementRequest->load(['client.user', 'offers.supplier']);

        $alreadyOffered = $request->user()->isSupplier()
            && $procurementRequest->offers->contains('supplier_id', $request->user()->id);

        return view('requests.show', [
            'procurementRequest' => $procurementRequest,
            'alreadyOffered' => $alreadyOffered,
        ]);
    }

    public function edit(Request $request, ProcurementRequest $procurementRequest): View
    {
        abort_unless(
            $request->user()->isClient() && $procurementRequest->ownedBy($request->user()),
            403
        );

        return view('requests.edit', ['procurementRequest' => $procurementRequest]);
    }

    public function update(
        UpdateProcurementRequestRequest $request,
        ProcurementRequest $procurementRequest
    ): RedirectResponse {
        $procurementRequest->update($request->validated());

        return redirect()
            ->route('requests.show', $procurementRequest)
            ->with('status', 'Procurement request updated.');
    }

    public function destroy(Request $request, ProcurementRequest $procurementRequest): RedirectResponse
    {
        abort_unless(
            $request->user()->isClient() && $procurementRequest->ownedBy($request->user()),
            403
        );

        $procurementRequest->delete();

        return redirect()
            ->route('requests.index')
            ->with('status', 'Procurement request deleted.');
    }
}
