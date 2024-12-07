<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BalanceController extends Controller
{
    public function showAddCreditForm()
    {
        return view('pages.balance.add_credit');
    }

    public function addCredit(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'credit_card_number' => 'required|digits:16',
            'expiry_date' => 'required',
            'cvv' => 'required|digits:3',
        ]);

        $user = Auth::user();
        $user->balance += $request->amount;
        $user->save();

        return redirect()->route('profile.show', $user->id)->with('success', 'Credit added successfully.');
    }
}
