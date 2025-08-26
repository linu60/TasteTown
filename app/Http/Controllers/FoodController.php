<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    /**
     * Display a listing of all foods (for web view).
     */
    public function index()
    {
        $foods = Food::all();
         // fetch all foods from 'foods' table
        return view('foods.index', compact('foods')); // return Blade view
    }

    /**
     * Show a single food item (optional).
     */
    public function show(Food $food)
    {
        return view('foods.show', compact('food'));
    }

    /**
     * Store a newly created food item (admin/API use).
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|string',
        ]);

        $food = Food::create($request->all());

        return redirect()->back()->with('success', 'Food item created successfully!');
    }

    /**
     * Update a food item (admin/API use).
     */
    public function update(Request $request, Food $food)
    {
        $food->update($request->all());

        return redirect()->back()->with('success', 'Food item updated successfully!');
    }

    /**
     * Remove a food item (admin/API use).
     */
    public function destroy(Food $food)
    {
        $food->delete();

        return redirect()->back()->with('success', 'Food item deleted successfully!');
    }
}
