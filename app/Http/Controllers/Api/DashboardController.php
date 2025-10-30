<?php

namespace App\Http\Controllers\Api;

use App\Models\Dashboard;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use SebastianBergmann\CodeCoverage\Report\Html\Dahsboard;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //ambil semua data transaksi
        $data = Dashboard::all();

        // /Hitung total income,expense,dan saldo
        $totalIncome = Dashboard::sum('income');
        $totalExpense = Dashboard::sum('expense');
        $totalSaldo = $totalIncome - $totalExpense;

        return response()->json([
            'status'=> true,
            'summary'=> [
                'total_saldo' => $totalSaldo,
                'total_income' => $totalIncome,
                'total_expense' => $totalExpense,
            ],
            'data_transaksi'=> $data
        ], 200);
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
