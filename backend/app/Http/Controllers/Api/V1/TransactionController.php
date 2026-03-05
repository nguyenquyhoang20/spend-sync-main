<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\TransactionRequest;
use App\Http\Resources\Api\V1\TransactionCollection;

class TransactionController extends Controller
{
    public function index()
    {   
        $transactions = Transaction::query()
        ->with('category')
        ->where('user_id', auth()->user()->id)
        ->orderBy('created_at', 'desc')
        ->paginate(10);

        return new TransactionCollection($transactions);
    }

    public function exportCSV()
    {
        $transactions = Transaction::query()
            ->with('category')
            ->where('user_id', auth()->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = "transactions_export.csv";
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['ID', 'Date', 'Category', 'Note', 'Type', 'Amount USD'];

        $callback = function() use($transactions, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($transactions as $task) {
                $row['ID']    = $task->id;
                $row['Date']    = $task->created_at->format('Y-m-d H:i');
                $row['Category'] = $task->category ? $task->category->name : 'N/A';
                $row['Note']    = $task->label;
                $row['Type']  = $task->type;
                $row['Amount USD']  = $task->amount;

                fputcsv($file, array($row['ID'], $row['Date'], $row['Category'], $row['Note'], $row['Type'], $row['Amount USD']));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function store(TransactionRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data) {
            Transaction::create([
                'user_id' => auth()->user()->id,
                'category_id' => $data['category_id'] ?? null,
                'label' => $data['label'] ?? null,
                'amount' => $data['amount'],
                'type' => $data['amount'] < 0 ? 'expense' : 'income',
            ]);
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Transaction created',
        ], 201);
    }

    public function update(TransactionRequest $request, Transaction $transaction)
    {   
        $data = $request->validated();

        $transaction->update([
            'category_id' => $data['category_id'] ?? $transaction->category_id,
            'label' => $data['label'] ?? $transaction->label,
            'amount' => $data['amount'],
            'type' => $data['amount'] < 0 ? 'expense' : 'income',
        ]);

        return response()->json([
            'message' => 'Transaction update'
        ]);
    }

    public function destroy(Transaction $transaction)
    {   
        $transaction->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Transaction destroyed'
        ], 200);
    }
}
