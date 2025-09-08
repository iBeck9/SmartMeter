<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DeviceType;
use Illuminate\Support\Facades\Auth;

class DeviceTypeController extends Controller
{
    public function index()
    {
        $types   = DeviceType::orderBy('id')->get();
        $editing = null;

        $headers = ['ID', 'Тип устройства', 'Действия'];
        $rows = $types->map(fn($type) => [
            $type->id,
            $type->type_name,
            view('components.device-type-actions', ['type' => $type])->render(),
        ]);

        return view('device_types', compact('types', 'editing', 'headers', 'rows'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type_name' => 'required|string|max:255',
        ]);

        DeviceType::create([
            'type_name' => $validated['type_name'],
            'user_id'   => Auth::id(),
            'created_at'=> now(),
        ]);

        return redirect()->route('device-types.index')->with('success', 'Тип добавлен');
    }

    public function edit(DeviceType $device_type)
    {
        $types   = DeviceType::orderBy('id')->get();
        $editing = $device_type;

        $headers = ['ID', 'Тип устройства', 'Действия'];
        $rows = $types->map(fn($type) => [
            $type->id,
            $type->type_name,
            view('components.device-type-actions', ['type' => $type])->render(),
        ]);

        return view('device_types', compact('types', 'editing', 'headers', 'rows'));
    }

    public function update(Request $request, DeviceType $device_type)
    {
        $validated = $request->validate([
            'type_name' => 'required|string|max:255',
        ]);

        $device_type->update($validated);

        return redirect()->route('device-types.index')->with('success', 'Тип обновлён');
    }

    public function destroy(DeviceType $device_type)
    {
        $device_type->delete();

        return redirect()->route('device-types.index')->with('success', 'Тип удалён');
    }
}
