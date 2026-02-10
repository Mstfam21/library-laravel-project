<?php

namespace App\Http\Controllers\Borrow;

use App\Http\Controllers\Controller;
use App\Http\Requests\Borrow\StoreBorrowRequest;
use App\Http\Requests\Borrow\UpdateBorrowRequest;
use App\Http\Resources\Api\Borrow\BorrowResource;
use Illuminate\Http\Request;
use App\Models\Borrow\Borrow;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BorrowController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $borrows = Borrow::paginate(5);
        $relations = explode(',', $request->input('include', ''));
        $borrows->load(array_intersect($relations, ['member', 'employee','hall', 'lectures']));
        return BorrowResource::collection($borrows);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBorrowRequest $request)
    {
        $values = $request->validated();
        return DB::transaction(function () use ($values) {

            $lectures = $values['lectures'];
            unset($values['lectures']);
            $values['due_date'] = Carbon::parse($values['due_date']);

            $borrow = Borrow::create($values);
            $borrow->lectures()->sync($lectures);

            $borrow->load('lectures');

           return new BorrowResource($borrow);
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Borrow $borrow, Request $request)
    {
        $relations = explode(',', $request->input('include', ''));
        $borrow->load(array_intersect($relations, ['member', 'employee','hall', 'lectures']));
        return new BorrowResource($borrow);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBorrowRequest $request, Borrow $borrow)
    {
        $values = $request->validated();
        return DB::transaction(function () use ($values, $borrow) {
                
            if (in_array('lectures', $values)){
                $lectures = $values['lectures'];
                unset($values['lectures']);
                $borrow->update($values);
                
                $borrow->lectures()->sync($lectures);
                $borrow->load('lectures');
            }
            else{
                $borrow->update($values);
            }
            
            return new BorrowResource($borrow);
        });
    }


public function returnBorrow(Request $request, Borrow $borrow)
{
    if ($borrow->borrow_status_id == 2) {
        return response()->json(['message' => 'This borrow has already been returned.'], 400);
    }

    $currentTime = Carbon::now();
    $dueDate = Carbon::parse($borrow->due_date);
    
    
    $lateDays = 0;
    $finePerDay = 10000;
    
    if ($currentTime->gt($dueDate)) {
        $lateDays = (int) $currentTime->diffInDays($dueDate, true);
        $borrow->fine = $lateDays * $finePerDay;
    }
    
    $borrow->borrow_status_id = 2;
    $borrow->return_date = $currentTime; 
    $borrow->save();
    
    return new BorrowResource($borrow);
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Borrow $borrow)
    {
        $borrow->delete();
        return response(status: 204); 
    }
}
