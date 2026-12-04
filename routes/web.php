<?php

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $productCount     = Product::where('status', 'available')->count();
    $transactionCount = Transaction::where('status', 'completed')->count();
    $ingredientCount  = Ingredient::count();
    $featuredProducts = Product::with('category')
        ->where('status', 'available')
        ->whereNotNull('image')
        ->take(8)
        ->get();

    return view('welcome', compact(
        'productCount',
        'transactionCount',
        'ingredientCount',
        'featuredProducts'
    ));
});

Route::middleware('auth')->group(function () {
    Route::get('/admin/transactions/{transaction}/print', function (Transaction $transaction) {
        $transaction->load(['transactionDetails.product', 'user']);
        return view('print.receipt', compact('transaction'));
    })->name('transactions.print');
});
