<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class BalanceController extends Controller
{
    public function showAddCreditForm()
    {
        return view('pages.balance.add_credit');
    }
    public function addCredit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:1',
            'credit_card_number' => 'required|digits:16',
            'expiry_date' => 'required|date_format:Y-m',
            'cvv' => 'required|digits:3',
        ]);

        $validator->after(function ($validator) use ($request) {
            $expiryDate = $request->input('expiry_date');
            $currentDate = Carbon::now();

            try {
                $expiryDate = Carbon::createFromFormat('Y-m', $expiryDate)->endOfMonth();

                if ($expiryDate->lt($currentDate)) {
                    $validator->errors()->add('expiry_date', 'The expiry date must be equal to or later than the current date.');
                }
            } catch (\Exception $e) {
                $validator->errors()->add('expiry_date', 'Invalid expiry date format.');
            }

            $user = Auth::user();
            $maxBalance = 99999999.00;
            if ($user->balance + $request->amount > $maxBalance) {
                $validator->errors()->add('amount', 'The total balance cannot exceed ' . number_format($maxBalance, 2) . '.');
            }
        });

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $user = Auth::user();
        $user->balance += $request->amount;
        $user->save();

        return redirect()->back()->with('success', 'Credit added successfully.');
    }
}
