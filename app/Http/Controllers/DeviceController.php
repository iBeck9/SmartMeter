<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Arr;
use App\Models\Device;
use App\Models\Address;
use App\Models\DeviceType;
use App\Models\Object1C;
use App\Models\Shield;
use App\Models\Floor;
use App\Models\Panel;

class DeviceController extends Controller
{
    public function index(Request $request)
    {
        $devices = Device::with(['address', 'type', 'object', 'shield.panel', 'floor'])->orderByDesc('id');

        if ($request->filled('address_id')) {
            $devices->whereIn('address_id', $request->address_id);
        }
        if ($request->filled('object_id')) {
            $devices->whereIn('object_id', $request->object_id);
        }
        if ($request->filled('device_type_id')) {
            $devices->whereIn('device_type_id', $request->device_type_id);
        }
        if ($request->filled('shield_id')) {
            $devices->whereIn('shield_id', $request->shield_id);
        }
        if ($request->filled('panel_id')) {
            $devices->whereHas('shield', function($q) use ($request) {
                $q->whereIn('panel_id', $request->panel_id);
            });
        }
        if ($request->filled('floor_id')) {
            $devices->whereIn('floor_id', $request->floor_id);
        }

        $collection = $devices->get();

        //$headers = ['Тип', 'Номер устройства', 'Адрес', 'Объект 1С', 'Номер щита', 'Щитовая', 'Этаж', 'Актуализация', 'Код объекта', 'Мощность', 'В 1С', 'Действия'];
        $headers = ['Адрес', 'Тип устр.', 'Этаж', 'Дата акт.', 'ID устр.', 'Объект 1С', 'Щитовая', 'Щит', '1С?', 'Действия'];
        $rows = $collection->map(fn($d) => [
            $d->address?->address,
            $d->type?->type_name,
            $d->floor?->floor_name,
            $d->actualization_date ? date('d.m.Y', strtotime($d->actualization_date)) : '-',
            $d->device_number,
            $d->object?->object_name,
            $d->shield?->panel?->panel_number,
            $d->shield?->shield_number,
            $d->in_1c ? '✓' : '-',
            view('components.device-actions', ['device' => $d, 'has_readings' => $d->type?->has_readings])->render(),
        ]);

        $addresses = Address::orderBy('address')->get();
        $objects   = Object1C::orderBy('object_name')->get();
        $types     = DeviceType::orderBy('type_name')->get();
        $shields   = Shield::with('panel')->orderBy('shield_number')->get();
        $panels    = Panel::orderBy('panel_number')->get();
        $floors    = Floor::orderBy('floor_name')->get();

        return view('devices.index', compact('headers', 'rows', 'addresses', 'objects', 'types', 'shields', 'panels', 'floors'));
    }

    public function create()
    {
        return view('devices.create', [
            'addresses' => Address::pluck('address', 'id'),
            'objects'   => collect(),
            'types'     => collect(),
            'shields'   => collect(),
            'panels'    => collect(),
            'floors'    => collect(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'address_id'        => 'required|exists:sodb_address,id',
            'object_id'         => 'required|exists:sodb_objects,id',
            'object_code'       => 'nullable|string|max:255',
            'device_type_id'    => 'required|exists:sodb_device_types,id',
            'device_number'     => 'required|string|max:255',
            'device_power'      => 'nullable|string|max:255',
            'consumer'          => 'nullable|string',
            'emeter_number'     => 'nullable|string|max:255',
            'floor_id'          => 'required|exists:sodb_floors,id',
            'shield_id'         => 'required|exists:sodb_shields,id',
            'in_1c'             => 'boolean',
        ]);

        $actualizationDate = $request->input('actualization_date');
        if ($actualizationDate) {
            $data['actualization_date'] = Carbon::parse($actualizationDate)->format('Y-m-d');
        }

        $data['user_id']    = Auth::id();
        $data['created_at'] = now();
        $data['updated_at'] = null;

        Device::create($data);

        return redirect()
            ->route('devices.index')
            ->with('success', 'Устройство успешно добавлено');
    }

    public function edit(Device $device)
    {
        $addresses = Address::pluck('address','id');
        $types     = DeviceType::pluck('type_name','id');

        $objects = Object1C::where('address_id', $device->address_id)->pluck('object_name','id');

        $shields = Shield::whereHas('panel', fn($q)
                                => $q->where('address_id', $device->address_id)
                            )
                            ->pluck('shield_number','id');

        $selectedPanelId = null;
        if ($device->shield_id) {
            $selectedPanelId = Shield::find($device->shield_id)?->panel_id;
        }

        $panels = Panel::when(
                                $selectedPanelId,
                                fn($q) => $q->where('id', $selectedPanelId),
                                fn($q) => $q->where('address_id', $device->address_id)
                            )
                            ->pluck('panel_number','id');

        $selectedPanelId = null;
        if ($device->shield_id) {
            $selectedPanelId = Shield::find($device->shield_id)->panel_id;
        }

        $selectedFloorId = null;
        if ($selectedPanelId) {
            $selectedFloorId = Panel::find($selectedPanelId)->floor_id;
        }

        $floors = Floor::when(
                            $selectedFloorId,
                            fn($q) => $q->where('id', $selectedFloorId)
                        )
                        ->pluck('floor_name','id');

        return view('devices.edit', [
            'device'          => $device,
            'addresses'       => $addresses,
            'types'           => $types,
            'objects'         => $objects,
            'shields'         => $shields,
            'panels'          => $panels,
            'floors'          => $floors,
            'selectedPanelId' => $selectedPanelId,
            'selectedFloorId' => $selectedFloorId,
        ]);
    }

    /* backup
    public function edit(Device $device)
    {
        $addresses  = Address::pluck('address','id');
        $types      = DeviceType::pluck('type_name','id');

        $objects = Object1C::where('address_id', $device->address_id)
                        ->pluck('object_name','id');

        $shields = Shield::whereHas('panel', function($q) use($device) {
                            $q->where('address_id', $device->address_id);
                        })
                        ->pluck('shield_number','id');

        $panelIds = Shield::where('id', $device->shield_id)
                        ->pluck('panel_id')
                        ->all();
        $panels = Panel::whereIn('id', $panelIds)
                    ->pluck('panel_number','id');

        $floorIds = Panel::whereIn('id', $panelIds)
                        ->pluck('floor_id')
                        ->all();
        $floors = Floor::whereIn('id', $floorIds)
                    ->pluck('floor_name','id');

        return view('devices.edit', compact(
        'device','addresses','types','objects',
        'shields','panels','floors'
        ));
    }
    */


    public function update(Request $request, Device $device)
    {
        $data = $request->validate([
            'address_id'         => 'required|exists:sodb_address,id',
            'object_id'          => 'required|exists:sodb_objects,id',
            'device_type_id'     => 'required|exists:sodb_device_types,id',
            'device_number'      => 'required|string|max:255',
            'shield_id'          => 'required|exists:sodb_shields,id',
            'floor_id'           => 'required|exists:sodb_floors,id',
            'actualization_date' => 'nullable|date',
            'object_code'        => 'nullable|string|max:255',
            'device_number'      => 'required|string|max:255',
            'device_power'       => 'nullable|numeric',
            'consumer'           => 'nullable|string',
            'emeter_number'      => 'nullable|string|max:255',
            'in_1c'              => 'boolean',
        ]);

        $actualizationDate = $request->input('actualization_date');
        if ($actualizationDate) {
            $data['actualization_date'] = Carbon::parse($actualizationDate)->format('Y-m-d');
        }
        $data['user_id'] = auth()->id();

        $device->update($data);

        return redirect()
            ->route('devices.index')
            ->with('success', 'Устройство успешно обновлено');
    }

    public function delete(Device $device)
    {
        $device->delete();

        return back()
            ->with('success', 'Устройство успешно удалено');
    }

    public function getFilterOptions(Request $request)
    {
        $query = Device::query()->with(['object', 'type', 'shield.panel.floor', 'address']);

        if ($request->filled('addresses')) {
            $query->whereIn('address_id', $request->addresses);
        }
        if ($request->filled('objects')) {
            $query->whereIn('object_id', $request->objects);
        }
        if ($request->filled('types')) {
            $query->whereIn('device_type_id', $request->types);
        }
        if ($request->filled('shields')) {
            $query->whereIn('shield_id', $request->shields);
        }
        if ($request->filled('panels')) {
            $query->whereIn('panel_id', $request->panels);
        }
        if ($request->filled('floors')) {
            $query->whereIn('floor_id', $request->floors);
        }

        $devices = $query->get();

        $objects = $devices->pluck('object')->filter()->unique('id')->values()
            ->map(fn($o) => ['id' => $o->id, 'label' => $o->object_name]);

        $deviceTypes = $devices->pluck('type')->filter()->unique('id')->values()
            ->map(fn($t) => ['id' => $t->id, 'label' => $t->type_name]);

        $shields = $devices->pluck('shield')->filter()->unique('id')->values()
            ->map(fn($s) => ['id' => $s->id, 'label' => $s->shield_number]);

        $panels = $devices->pluck('shield.panel')->filter()->unique('id')->values()
            ->map(fn($p) => ['id' => $p->id, 'label' => $p->panel_number, 'floor_id' => $p->floor_id]);

        $floors = $devices->pluck('shield.panel.floor')->filter()->unique('id')->values()
            ->map(fn($f) => ['id' => $f->id, 'label' => $f->floor_name]);

        $addresses = $devices->pluck('address')->filter()->unique('id')->values()
            ->map(fn($a) => ['id' => $a->id, 'label' => $a->address]);

        return response()->json([
            'addresses'     => $addresses,
            'objects'       => $objects,
            'device_types'  => $deviceTypes,
            'shields'       => $shields,
            'panels'        => $panels,
            'floors'        => $floors,
        ]);
    }


    /*
    public function getFilterOptions(Request $request)
    {
        $qObj = Device::query();
        if ($request->filled('addresses')) {
            $qObj->whereIn('address_id', $request->addresses);
        }
        $objects = $qObj->get()
                            ->pluck('object')
                            ->filter()
                            ->unique('id')
                            ->values()
                            ->map(fn($o) => ['id'=>$o->id,'label'=>$o->object_name]);

        $qType = Device::query();
        if ($request->filled('addresses')) {
            $qType->whereIn('address_id', $request->addresses);
        }
        if ($request->filled('objects')) {
            $qType->whereIn('object_id', $request->objects);
        }
        $deviceTypes = $qType->get()
                                ->pluck('type')
                                ->filter()
                                ->unique('id')
                                ->values()
                                ->map(fn($t) => ['id'=>$t->id,'label'=>$t->type_name]);

        $qShield = Device::query();
        if ($request->filled('addresses')) {
            $qShield->whereIn('address_id', $request->addresses);
        }
        if ($request->filled('objects')) {
            $qShield->whereIn('object_id', $request->objects);
        }
        if ($request->filled('types')) {
            $qShield->whereIn('device_type_id', $request->types);
        }
        $shields = $qShield->get()
                            ->pluck('shield')
                            ->filter()
                            ->unique('id')
                            ->values()
                            ->map(fn($s) => ['id'=>$s->id,'label'=>$s->shield_number]);

        $panelIds = $request->filled('shields')
            ? Shield::whereIn('id', $request->shields)->pluck('panel_id')->unique()
            : $shields->pluck('id')->flatMap(fn($id)=> Shield::find($id)->panel_id ?? [] );

        $panels = Panel::whereIn('id', $panelIds)
            ->get()
            ->map(fn($p)=>['id'=>$p->id,'label'=>$p->panel_number,'floor_id'=>$p->floor_id]);

        $floorIds = $panels->pluck('floor_id')->unique()->values()->toArray();
        $floors = Floor::whereIn('id', $floorIds)
            ->get()
            ->map(fn($f)=>['id'=>$f->id,'label'=>$f->floor_name]);

        return response()->json([
            'objects'      => $objects,
            'device_types' => $deviceTypes,
            'shields'      => $shields,
            'panels'       => $panels,
            'floors'       => $floors,
        ]);
    }
    */

    public function getMasterOptions(Request $request)
    {
        $objects = Object1C::when(
                    $request->filled('addresses'),
                    fn($q) => $q->whereIn('address_id', $request->addresses)
                )
                ->get(['id','object_name as label']);

        $deviceTypes = DeviceType::get(['id','type_name as label']);

        $shields = Shield::when(
                    $request->filled('addresses'),
                    fn($q) => $q->whereHas('panel', fn($p)
                        => $p->whereIn('address_id', $request->addresses)
                    )
                )
                ->get(['id','shield_number as label','panel_id']);

        if ($request->filled('shields')) {
            $panelIds = Shield::whereIn('id', $request->shields)
                            ->pluck('panel_id')
                            ->all();

            $panels = Panel::whereIn('id', $panelIds)
                        ->get(['id','panel_number as label','floor_id']);
        } else {
            $panels = collect(); 
        }

        $floors = Floor::when(
                    $request->filled('panels'),
                    fn($q) => $q->whereIn(
                        'id',
                        Panel::whereIn('id', $request->panels)
                            ->pluck('floor_id')
                            ->all()
                    )
                )
                ->get(['id','floor_name as label']);

        return response()->json([
            'objects'      => $objects,
            'device_types' => $deviceTypes,
            'shields'      => $shields,
            'panels'       => $panels,
            'floors'       => $floors,
        ]);
    }

    /* backup
    public function getMasterOptions(Request $request)
    {
        $objects = Object1C::when(
            $request->filled('addresses'),
            fn($q) => $q->whereIn('address_id', $request->addresses)
        )
        ->get(['id','object_name as label']);

        $deviceTypes = DeviceType::get(['id','type_name as label']);

        $shields = Shield::when(
            $request->filled('addresses'),
            fn($q) => $q->whereHas('panel', fn($p)
                => $p->whereIn('address_id', $request->addresses)
            )
        )
        ->get(['id','shield_number as label','panel_id']);

        if ($request->filled('shields')) {
            $panelIds = Shield::whereIn('id', $request->shields)
                            ->pluck('panel_id')
                            ->all();

            $panels = Panel::whereIn('id', $panelIds)
                        ->get(['id','panel_number as label','floor_id']);
        }
        else {
            $panels = collect();
        }

        $floors = Floor::when(
            $request->filled('panels'),
            fn($q) => $q->whereIn(
                'id',
                Panel::whereIn('id', $request->panels)
                    ->pluck('floor_id')
                    ->all()
            )
        )
        ->get(['id','floor_name as label']);

        return response()->json([
            'objects'      => $objects,
            'device_types' => $deviceTypes,
            'shields'      => $shields,
            'panels'       => $panels,
            'floors'       => $floors,
        ]);
    }
    */

    public function search(Request $request)
    {
        $q = $request->get('q', '');
        $devices = Device::query()
                            ->when($q, fn($qb) => 
                                $qb->where('device_number','like', "%{$q}%")
                                ->orWhere('name','like', "%{$q}%")
                            )
                            ->limit(20)
                            ->get(['id', 
                                DB::raw("CONCAT(device_number,' — ',COALESCE(name,'')) as text")
                            ]);

        return response()->json(['results' => $devices]);
    }


}
