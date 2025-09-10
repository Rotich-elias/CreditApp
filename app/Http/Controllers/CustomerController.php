<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the customers.
     */
    public function index()
    {
        // We'll treat all 'users' as 'customers' for now.
        // Paginate the results to handle large numbers of customers efficiently.
        $customers = User::latest()->paginate(15);

        return view('customers.index', compact('customers'));
    }
}