<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PanelImage;
use App\Models\Panel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PanelImageController extends Controller
{
    public function byPanel(Panel $panel)
    {
        $images  = PanelImage::where('panel_id', $panel->id)->orderByDesc('id')->get();
        $panels  = Panel::orderBy('panel_number')->get();
        $panel   = Panel::find($panel->id);
        $editing = null;
        $preselectedPanel = $panel->id;

        $headers = ['ID', 'Фото', 'Комментарий', 'Действия'];
        $rows = $images->map(fn($img) => [
            $img->id,
            '<img src="'.asset('storage/' . $img->panel_image_path).'" class="img-thumbnail" style="height:60px;cursor:pointer" data-bs-toggle="modal" data-bs-target="#modal_'.$img->id.'">',
            $img->panel_image_comments,
            view('components.panel-image-actions', compact('img'))->render(),
        ]);

        return view('panel_images', compact('images', 'panels', 'editing', 'headers', 'rows', 'preselectedPanel', 'panel'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'panel_id'              => 'required|integer|exists:sodb_panels,id',
            'panel_image'           => 'required|image|max:2048',
            'panel_image_comments'  => 'nullable|string|max:255',
        ]);

        $path = $request->file('panel_image')->store('panels', 'public');

        $panelImage = PanelImage::create([
            ...$validated,
            'panel_image_path' => $path,
            'user_id'          => Auth::id(),
            'created_at'       => now(),
        ]);

        $panel = Panel::find($validated['panel_id']);

        return redirect()->route('panel-images.by-panel', $panel->id)
                         ->with('success', 'Фото щитовой добавлено');
    }

    public function edit(PanelImage $panel_image)
    {
        $images  = PanelImage::with('panel')->orderByDesc('id')->get();
        $panels  = Panel::orderBy('panel_number')->get();
        $editing = $panel_image;

        $headers = ['ID', 'Фото', 'Щитовая', 'Комментарий', 'Действия'];
        $rows = $images->map(fn($img) => [
            $img->id,
            '<img src="'.asset('storage/' . $img->panel_image_path).'" class="img-thumbnail" style="height:60px;cursor:pointer" data-bs-toggle="modal" data-bs-target="#modal_'.$img->id.'">',
            $img->panel?->panel_number ?? '—',
            $img->panel_image_comments,
            view('components.panel-image-actions', compact('img'))->render(),
        ]);

        return view('panel_images', compact('images', 'panels', 'editing', 'headers', 'rows'));
    }

    public function update(Request $request, PanelImage $panel_image)
    {
        $validated = $request->validate([
            'panel_id'              => 'required|integer|exists:sodb_panels,id',
            'panel_image'           => 'nullable|image|max:2048',
            'panel_image_comments'  => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('panel_image')) {
            Storage::disk('public')->delete($panel_image->panel_image_path);
            $path = $request->file('panel_image')->store('panels', 'public');
            $panel_image->panel_image_path = $path;
        }

        $panel_image->panel_id = $validated['panel_id'];
        $panel_image->panel_image_comments = $validated['panel_image_comments'];
        $panel_image->save();

        return redirect()->route('panel-images.by-panel', $panel_image->panel_id)
                         ->with('success', 'Фото щитовой обновлено');
    }

    public function destroy(PanelImage $panel_image)
    {
        Storage::disk('public')->delete($panel_image->panel_image_path);
        $panel_image->delete();

        return redirect()->route('panel-images.by-panel', $panel_image->panel_id)
                         ->with('success', 'Фото щитовой удалено');
    }
}
