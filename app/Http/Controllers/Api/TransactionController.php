<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $transactions = $request->user()->transactions()
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();

        return response()->json(['data' => $transactions]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatedTransaction($request);
        $clientId = $validated['client_id'] ?? null;
        unset($validated['client_id']);

        $transaction = $clientId === null
            ? $request->user()->transactions()->create($validated)
            : $request->user()->transactions()->updateOrCreate(
                ['client_id' => $clientId],
                $validated,
            );

        return response()->json(['data' => $transaction], $transaction->wasRecentlyCreated ? 201 : 200);
    }

    public function update(Request $request, Transaction $transaction): JsonResponse
    {
        abort_unless($transaction->user_id === $request->user()->id, 404);

        $validated = $this->validatedTransaction($request);
        unset($validated['client_id']);
        $transaction->update($validated);

        return response()->json(['data' => $transaction->refresh()]);
    }

    public function destroy(Request $request, Transaction $transaction): JsonResponse
    {
        abort_unless($transaction->user_id === $request->user()->id, 404);
        $transaction->delete();

        return response()->json(['message' => 'Transaction deleted.']);
    }

    private function validatedTransaction(Request $request): array
    {
        return $request->validate([
            'client_id' => ['sometimes', 'nullable', 'string', 'max:80'],
            'type' => ['required', Rule::in(['pemasukan', 'pengeluaran'])],
            'amount' => ['required', 'numeric', 'gt:0'],
            'description' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
        ]);
    }
}