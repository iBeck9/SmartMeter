<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Panel;
use App\Models\Address;
use App\Models\Floor;
use Illuminate\Support\Facades\Auth;

class PanelController extends Controller
{
    public function index()
    {
        $panels    = Panel::with(['address', 'floor'])->orderBy('id')->get();
        $addresses = Address::orderBy('address')->get();
        $floors    = Floor::orderBy('floor_name')->get();
        $editing   = null;

        $headers = ['ID', 'Адрес', 'Этаж', 'Номер щитовой', 'Действия'];
        $rows = $panels->map(fn($panel) => [
            $panel->id,
            $panel->address?->address ?? '—',
            $panel->floor?->floor_name ?? '—',
            $panel->panel_number,
            view('components.panel-actions', ['panel' => $panel, 'photoCount' => $panel->images()->count()])->render(),
        ]);

        return view('panels', compact('panels', 'addresses', 'floors', 'editing', 'headers', 'rows'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'address_id'   => 'required|integer|exists:sodb_address,id',
            'floor_id'     => 'required|integer|exists:sodb_floors,id',
            'panel_number' => 'required|string|max:50',
        ]);

        Panel::create([
            ...$validated,
            'user_id'    => Auth::id(),
            'created_at' => now(),
        ]);

        return redirect()->route('panels.index')->with('success', 'Щитовая добавлена');
    }

    public function edit(Panel $panel)
    {
        $panels    = Panel::with(['address', 'floor'])->orderBy('id')->get();
        $addresses = Address::orderBy('address')->get();
        $floors    = Floor::orderBy('floor_name')->get();
        $editing   = $panel;

        $headers = ['ID', 'Адрес', 'Этаж', 'Номер щитовой', 'Действия'];
        $rows = $panels->map(fn($panel) => [
            $panel->id,
            $panel->address?->address ?? '—',
            $panel->floor?->floor_name ?? '—',
            $panel->panel_number,
            view('components.panel-actions', ['panel' => $panel])->render(),
        ]);

        return view('panels', compact('panels', 'addresses', 'floors', 'editing', 'headers', 'rows'));
    }

    public function update(Request $request, Panel $panel)
    {
        $validated = $request->validate([
            'address_id'   => 'required|integer|exists:sodb_address,id',
            'floor_id'     => 'required|integer|exists:sodb_floors,id',
            'panel_number' => 'required|string|max:50',
        ]);

        $panel->update($validated);

        return redirect()->route('panels.index')->with('success', 'Щитовая обновлена');
    }

    public function destroy(Panel $panel)
    {
        $panel->delete();

        return redirect()->route('panels.index')->with('success', 'Щитовая удалена');
    }
}
