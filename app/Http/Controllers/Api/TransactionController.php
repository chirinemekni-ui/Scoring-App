<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function getAllTransactions(Request $request)
    {
        $transactions = Transaction::with('compte.client')
            ->paginate(20);

        return response()->json($transactions);
    }

    public function getTransactionDetails($id)
    {
        $transaction = Transaction::with('compte.client')
            ->where('id', $id)
            ->orWhere('ID_TRANSACTION', $id)
            ->orWhere('id_transaction', $id)
            ->first();

        if (! $transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        return response()->json($transaction);
    }
}
