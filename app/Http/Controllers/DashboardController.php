<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with summary statistics.
     */
    public function index()
    {
        $totalCustomers = User::count();

        // Placeholder data for features that are not yet implemented.
        // These will be replaced as you build out the parts and credit management.
        $outstandingCredit = '1,250'; // Placeholder
        $partsInStock = 842; // Placeholder
        $transactionsToday = 32; // Placeholder

        return view('dashboard', [
            'totalCustomers' => $totalCustomers,
            'outstandingCredit' => $outstandingCredit,
            'partsInStock' => $partsInStock,
            'transactionsToday' => $transactionsToday,
        ]);
    }
}