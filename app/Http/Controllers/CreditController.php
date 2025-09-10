<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class CreditController extends Controller
{
    /**
     * Display a listing of customer credit information.
     */
    public function index()
    {
        // We'll treat all 'users' as 'customers'.
        // Later, we can add logic to fetch only customers with credit balances.
        $customers = User::latest()->paginate(15);

        return view('credit.index', compact('customers'));
    }
}