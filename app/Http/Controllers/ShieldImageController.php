<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShieldImage;
use App\Models\Shield;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ShieldImageController extends Controller
{

    public function byShield(Shield $shield)
    {
        $images  = ShieldImage::where('shield_id', $shield->id)->orderByDesc('id')->get();
        $shields = Shield::orderBy('shield_number')->get();
        $shield = Shield::find($shield->id);
        $editing = null;
        $preselectedShield = $shield->id;

        $headers = ['ID', 'Фото', 'Комментарий', 'Действия'];
        $rows = $images->map(fn($img) => [
            $img->id,
            '<img src="'.asset('storage/' . $img->shield_image_path).'" class="img-thumbnail" style="height:60px;cursor:pointer" data-bs-toggle="modal" data-bs-target="#modal_'.$img->id.'">',
            $img->shield_image_comments,
            view('components.shield-image-actions', compact('img'))->render(),
        ]);

        return view('shield_images', compact('images', 'shields', 'editing', 'headers', 'rows', 'preselectedShield', 'shield'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'shield_id'              => 'required|integer|exists:sodb_shields,id',
            'shield_image'           => 'required|image|max:2048',
            'shield_image_comments'  => 'nullable|string|max:255',
        ]);

        $path = $request->file('shield_image')->store('shields', 'public');

        $shieldImage = ShieldImage::create([
            ...$validated,
            'shield_image_path' => $path,
            'user_id'           => Auth::id(),
            'created_at'        => now(),
        ]);

        $shield = Shield::find($validated['shield_id']); // ➕ теперь $shield доступен

        return redirect()->route('shield-images.by-shield', $shield->id)
                        ->with('success', 'Фото добавлено');
    }

    public function edit(ShieldImage $shield_image)
    {
        $images  = ShieldImage::with('shield')->orderByDesc('id')->get();
        $shields = Shield::orderBy('shield_number')->get();
        $editing = $shield_image;

        $headers = ['ID', 'Фото', 'Щит', 'Комментарий', 'Действия'];
        $rows = $images->map(fn($img) => [
            $img->id,
            '<img src="'.asset('storage/' . $img->shield_image_path).'" class="img-thumbnail" style="height:60px;cursor:pointer" data-bs-toggle="modal" data-bs-target="#modal_'.$img->id.'">',
            $img->shield?->shield_number ?? '—',
            $img->shield_image_comments,
            view('components.shield-image-actions', compact('img'))->render(),
        ]);

        return view('shield_images', compact('images', 'shields', 'editing', 'headers', 'rows'));
    }

    public function update(Request $request, ShieldImage $shield_image)
    {
        $validated = $request->validate([
            'shield_id'              => 'required|integer|exists:sodb_shields,id',
            'shield_image'           => 'nullable|image|max:2048',
            'shield_image_comments'  => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('shield_image')) {
            Storage::disk('public')->delete($shield_image->shield_image_path);
            $path = $request->file('shield_image')->store('shields', 'public');
            $shield_image->shield_image_path = $path;
        }

        $shield_image->shield_id = $validated['shield_id'];
        $shield_image->shield_image_comments = $validated['shield_image_comments'];
        $shield_image->save();

        return redirect()->route('shield-images.by-shield', $shield_image->shield_id)->with('success', 'Фото обновлено');
    }

    public function destroy(ShieldImage $shield_image)
    {
        Storage::disk('public')->delete($shield_image->shield_image_path);
        $shield_image->delete();

        return redirect()->route('shield-images.by-shield', $shield_image->shield_id)->with('success', 'Фото удалено');
    }
}