<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shield;
use App\Models\Panel;
use Illuminate\Support\Facades\Auth;

class ShieldController extends Controller
{
    public function index()
    {
        $shields = Shield::with('panel')->orderBy('id')->get();
        $panels  = Panel::with('address')->orderBy('id')->get();
        $editing = null;

        $headers = ['ID', 'Щитовая', 'Номер щита', 'Действия'];
        $rows = $shields->map(fn($s) => [
            $s->id,
            $s->panel?->panel_number ?? '—',
            $s->shield_number,
            view('components.shield-actions', ['shield' => $s, 'photoCount' => $s->images()->count()])->render(),
        ]);

        return view('shields', compact('shields', 'panels', 'editing', 'headers', 'rows'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'panel_id'        => 'required|integer|exists:sodb_panels,id',
            'shield_number'   => 'required|string|max:50',
            'shield_comments' => 'nullable|string|max:255',
        ]);

        Shield::create([
            ...$validated,
            'user_id'    => Auth::id(),
            'created_at' => now(),
        ]);

        return redirect()->route('shields.index')->with('success', 'Щит добавлен');
    }

    public function edit(Shield $shield)
    {
        $shields = Shield::with('panel')->orderBy('id')->get();
        $panels  = Panel::with('address')->orderBy('id')->get();
        $editing = $shield;

        $headers = ['ID', 'Щитовая', 'Номер щита', 'Действия'];
        $rows = $shields->map(fn($s) => [
            $s->id,
            $s->panel?->panel_number ?? '—',
            $s->shield_number,
            view('components.shield-actions', ['shield' => $s])->render(),
        ]);

        return view('shields', compact('shields', 'panels', 'editing', 'headers', 'rows'));
    }

    public function update(Request $request, Shield $shield)
    {
        $validated = $request->validate([
            'panel_id'        => 'required|integer|exists:sodb_panels,id',
            'shield_number'   => 'required|string|max:50',
            'shield_comments' => 'nullable|string|max:255',
        ]);

        $shield->update($validated);

        return redirect()->route('shields.index')->with('success', 'Щит обновлён');
    }

    public function destroy(Shield $shield)
    {
        $shield->delete();

        return redirect()->route('shields.index')->with('success', 'Щит удалён');
    }
}
