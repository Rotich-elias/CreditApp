<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display the reports page.
     */
    public function index()
    {
        // Report 1: Users registered per month for the last year.
        // This query is compatible with SQLite, MySQL, and PostgreSQL.
        $usersPerMonth = User::select(
                DB::raw('strftime("%Y-%m", created_at) as month'),
                DB::raw('count(*) as count')
            )
            ->where('created_at', '>=', now()->subYear())
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        $registrationsChartLabels = $usersPerMonth->pluck('month');
        $registrationsChartData = $usersPerMonth->pluck('count');

        // Report 2: Top 5 most stocked parts.
        $topParts = Part::orderBy('stock', 'desc')->take(5)->get();
        $partsChartLabels = $topParts->pluck('name');
        $partsChartData = $topParts->pluck('stock');

        // Report 3: Top 5 customers by credit balance (placeholder data).
        // This will be replaced when the credit system is implemented.
        $topCustomersByCredit = collect([
            (object)['name' => 'John Doe', 'balance' => 1250.00],
            (object)['name' => 'Jane Smith', 'balance' => 950.50],
            (object)['name' => 'Peter Jones', 'balance' => 720.00],
            (object)['name' => 'Mary Williams', 'balance' => 500.75],
            (object)['name' => 'David Brown', 'balance' => 350.00],
        ]);
        $creditChartLabels = $topCustomersByCredit->pluck('name');
        $creditChartData = $topCustomersByCredit->pluck('balance');

        return view('reports.index', compact(
            'registrationsChartLabels', 'registrationsChartData',
            'partsChartLabels', 'partsChartData',
            'creditChartLabels', 'creditChartData'
        ));
    }
}