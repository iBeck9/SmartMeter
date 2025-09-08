<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Object1C;
use App\Models\Address;
use App\Models\Floor;
use Illuminate\Support\Facades\Auth;

class Object1CController extends Controller
{
    public function index()
    {
        $objects   = Object1C::with(['address', 'floor'])->orderBy('id')->get();
        $addresses = Address::orderBy('address')->get();
        $floors    = Floor::orderBy('floor_name')->get();
        $editing   = null;

        $headers = ['ID', 'Адрес', 'Этаж', 'Название', 'Действия'];
        $rows = $objects->map(fn($obj) => [
            $obj->id,
            $obj->address?->address ?? '—',
            $obj->floor?->floor_name ?? '—',
            $obj->object_name,
            view('components.object-actions', compact('obj'))->render(),
        ]);

        return view('objects1c', compact('objects', 'addresses', 'floors', 'editing', 'headers', 'rows'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'address_id'   => 'required|integer|exists:sodb_address,id',
            'floor_id'     => 'required|integer|exists:sodb_floors,id',
            'object_name'  => 'required|string|max:255',
        ]);

        Object1C::create([...$validated, 'user_id' => Auth::id(), 'created_at' => now()]);

        return redirect()->route('objects1c.index')->with('success', 'Объект добавлен');
    }

    public function edit(Object1C $object1c)
    {
        $objects   = Object1C::with(['address', 'floor'])->orderBy('id')->get();
        $addresses = Address::orderBy('address')->get();
        $floors    = Floor::orderBy('floor_name')->get();
        $editing   = $object1c;

        $headers = ['ID', 'Адрес', 'Этаж', 'Название', 'Действия'];
        $rows = $objects->map(fn($obj) => [
            $obj->id,
            $obj->address?->address ?? '—',
            $obj->floor?->floor_name ?? '—',
            $obj->object_name,
            view('components.object-actions', compact('obj'))->render(),
        ]);

        return view('objects1c', compact('objects', 'addresses', 'floors', 'editing', 'headers', 'rows'));
    }

    public function update(Request $request, Object1C $object1c)
    {
        $validated = $request->validate([
            'address_id'   => 'required|integer|exists:sodb_address,id',
            'floor_id'     => 'required|integer|exists:sodb_floors,id',
            'object_name'  => 'required|string|max:255',
        ]);

        $object1c->update($validated);

        return redirect()->route('objects1c.index')->with('success', 'Объект обновлён');
    }

    public function destroy(Object1C $object1c)
    {
        $object1c->delete();

        return redirect()->route('objects1c.index')->with('success', 'Объект удалён');
    }
}
