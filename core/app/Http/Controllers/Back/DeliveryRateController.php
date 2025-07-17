<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\DeliveryRate;
use Illuminate\Http\Request;

class DeliveryRateController extends Controller
{
    public function index()
    {
        return view('back.delivery.index', [
            'datas' => DeliveryRate::with('country')->orderBy('id', 'desc')->get()
        ]);
    }

    public function create()
    {
        return view('back.delivery.create', [
            'countries' => Country::orderBy('name')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'country_id' => 'required|exists:countries,id|unique:delivery_rates,country_id',
            'first_item_charge' => 'required|numeric|min:0',
            'additional_item_charge' => 'required|numeric|min:0',
        ]);

        DeliveryRate::create($request->only('country_id', 'first_item_charge', 'additional_item_charge'));

        return redirect()->route('back.delivery.index')->withSuccess('Rate added successfully.');
    }

    public function edit($id)
    {
        $rate = DeliveryRate::findOrFail($id);
        return view('back.delivery.edit', [
            'rate' => $rate,
            'countries' => Country::orderBy('name')->get()
        ]);
    }

    public function update(Request $request, $id)
    {
        $rate = DeliveryRate::findOrFail($id);

        $request->validate([
            'country_id' => 'required|exists:countries,id|unique:delivery_rates,country_id,' . $rate->id,
            'first_item_charge' => 'required|numeric|min:0',
            'additional_item_charge' => 'required|numeric|min:0',
        ]);

        $rate->update($request->only('country_id', 'first_item_charge', 'additional_item_charge'));

        return redirect()->route('back.delivery.index')->withSuccess('Rate updated successfully.');
    }

    public function destroy($id)
    {
        $rate = DeliveryRate::findOrFail($id);
        $rate->delete();

        return redirect()->route('back.delivery.index')->withSuccess('Rate deleted successfully.');
    }

    public function status($id, $status)
    {
        $rate = DeliveryRate::findOrFail($id);
        $rate->status = $status;
        $rate->save();

        return redirect()->route('back.delivery.index')->withSuccess('Rate status updated.');
    }
}
