<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Offer;
use Illuminate\Support\Facades\Storage;

class OfferController extends Controller
{
    public function index()
{
    $offers = \App\Models\Offer::where(function($q){
        $q->whereNull('start_date')->orWhere('start_date','<=',today());
    })->where(function($q){
        $q->whereNull('end_date')->orWhere('end_date','>=',today());
    })->get();

    return response()->json($offers);
}

    public function show($id)
    {
        return Offer::findOrFail($id);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'discount_percentage' => 'nullable|numeric',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'conditions' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('offers', 'public');
            $data['image'] = $path;
        }

        $offer = Offer::create($data);
        return response()->json($offer, 201);
    }

    public function update(Request $request, $id)
    {
        $offer = Offer::findOrFail($id);

        $data = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'discount_percentage' => 'nullable|numeric',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'conditions' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($offer->image) {
                Storage::disk('public')->delete($offer->image);
            }
            $path = $request->file('image')->store('offers', 'public');
            $data['image'] = $path;
        }

        $offer->update($data);
        return response()->json($offer);
    }

    public function destroy($id)
    {
        $offer = Offer::findOrFail($id);
        if ($offer->image) {
            Storage::disk('public')->delete($offer->image);
        }
        $offer->delete();
        return response()->json(null, 204);
    }

}
