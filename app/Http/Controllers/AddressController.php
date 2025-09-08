<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Address;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = Address::orderBy('id')->get();
        $editing   = null;

        $headers = ['ID', 'Адрес', 'Действия'];
        $rows = $addresses->map(fn($addr) => [
            $addr->id,
            $addr->address,
            view('components.address-actions', ['addr' => $addr])->render(),
        ]);

        return view('addresses', compact('addresses', 'editing', 'headers', 'rows'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'address' => 'required|string|max:255',
        ]);

        Address::create($validated);

        return redirect()->route('address.index')->with('success', 'Адрес добавлен');
    }

    public function edit(Address $address)
    {
        $addresses = Address::orderBy('id')->get();
        $editing   = $address;

        $headers = ['ID', 'Адрес', 'Действия'];
        $rows = $addresses->map(fn($addr) => [
            $addr->id,
            $addr->address,
            view('components.address-actions', ['addr' => $addr])->render(),
        ]);

        return view('addresses', compact('addresses', 'editing', 'headers', 'rows'));
    }

    public function update(Request $request, Address $address)
    {
        $validated = $request->validate([
            'address' => 'required|string|max:255',
        ]);

        $address->update($validated);

        return redirect()->route('address.index')->with('success', 'Адрес обновлён');
    }

    public function destroy(Address $address)
    {
        $address->delete();

        return redirect()->route('address.index')->with('success', 'Адрес удалён');
    }
}
