<?php

namespace App\Http\Controllers;
use App\Models\Transaction;   //modeli tanidaq
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
	{
		$data=\App\Models\Transaction::all();
		$totalIncome=$data->where('type','income')->sum('amount');
		$totalExpense=$data->where('type','expense')->sum('amount');
		return view('dashboard',compact('data','totalIncome','totalExpense'));
	}

	public function store(Request $request)
{
		$request->validate([
			'description'=>'required',
			'amount'=>'required|numeric',
			'type'=>'required'
		]);
	
		\App\Models\Transaction::create([
			'description' => $request->description,
			'amount' => $request->amount,
			'type' => $request->type,
			'user_id' => auth()->id(),
		]);
	
		return redirect()->back()->with('success','Melumat elave edildi!');
	}
}