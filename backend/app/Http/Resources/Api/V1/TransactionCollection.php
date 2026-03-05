<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TransactionCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {   
        $userId = auth()->user()->id;
        $totalIncome = \App\Models\Transaction::where('user_id', $userId)->where('type', 'income')->sum('amount');
        $totalExpense = \App\Models\Transaction::where('user_id', $userId)->where('type', 'expense')->sum('amount');
        $totalBalance = $totalIncome + $totalExpense;

        return [
            'data' => $this->collection,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'totalBalance' => $totalBalance,
            'meta' => [
               'current_page' => $this->resource->currentPage(),
               'last_page' => $this->resource->lastPage(),
               'total' => $this->resource->total(),
            ]
        ];
    }
}
