<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('user')->latest()->paginate(15);

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $customers = User::orderBy('name')->get();
        $parts = Part::where('stock', '>', 0)->orderBy('name')->get();

        return view('sales.create', compact('customers', 'parts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'parts' => ['required', 'array', 'min:1'],
            'parts.*.part_id' => ['required', 'exists:parts,id'],
            'parts.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($request) {
            $totalAmount = 0;
            $partsToAttach = [];

            foreach ($request->parts as $salePart) {
                $part = Part::find($salePart['part_id']);

                if ($part->stock < $salePart['quantity']) {
                    throw ValidationException::withMessages([
                        'parts' => "Not enough stock for part: {$part->name}. Available: {$part->stock}.",
                    ]);
                }

                $totalAmount += $part->price * $salePart['quantity'];
                $partsToAttach[$part->id] = ['quantity' => $salePart['quantity'], 'price' => $part->price];
            }

            $sale = Sale::create(['user_id' => $request->user_id, 'total_amount' => $totalAmount]);
            $sale->parts()->attach($partsToAttach);

            foreach ($partsToAttach as $partId => $details) {
                Part::find($partId)->decrement('stock', $details['quantity']);
            }
        });

        return redirect()->route('sales.index')->with('success', 'Cash sale recorded successfully.');
    }
}