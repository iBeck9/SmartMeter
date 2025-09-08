<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use App\Models\Address;
use App\Models\Device;
use App\Models\DeviceType;
use App\Models\Floor;
use App\Models\Object1C;
use App\Models\Reading;
use App\Models\User;

class ReadingController extends Controller
{
    public function index(Device $device)
    {
        $readings = $device->readings()
                            ->with('user')
                            ->orderByDesc('reading_date')
                            ->get();

        $headers = [
            'ID',
            'Значение',
            'Дата',
            'Комментарий',
            ' ',
        ];

        $rows = $readings->map(fn($r) => [
            $r->id,
            $r->reading_value,
            $r->reading_date->format('d.m.Y'),
            $r->reading_comments,
            $r->reading_image_path
                ? "<a href=\"".asset('storage/'.$r->reading_image_path)."\" target=\"_blank\"><i class=\"ti ti-photo\"></i> Фото</a>"
                : '',
        ])->toArray();

        $chartData = $readings->sortBy('reading_date')
                                ->map(fn($r) => [
                                    'date'  => $r->reading_date->format('Y-m-d'),
                                    'value' => $r->reading_value,
                                ])
                                ->values();

        return view('devices.readings', compact(
            'device','headers','rows','chartData'
        ));
    }

    public function createGeneral()
    {
        $devices = Device::whereHas('type', fn($q) =>
                        $q->where('has_readings', 1))
                    ->orderBy('device_number')
                    ->pluck('device_number', 'id');

        return view('devices.readings.create', compact('devices'));
    }

    public function storeGeneral(Request $request)
    {
        $data = $request->validate([
            'device_id'        => 'required|exists:sodb_devices,id',
            'reading_value'    => 'required|numeric',
            'reading_date'     => 'required|date',
            'reading_image'    => 'nullable|image|max:2048',
            'reading_comments' => 'nullable|string|max:500',
        ]);

        if (Reading::where('device_id', $data['device_id'])
                   ->whereDate('reading_date', $data['reading_date'])
                   ->exists())
        {
            return back()
                ->withInput()
                ->with('warning','На эту дату показание уже есть');
        }

        if ($request->hasFile('reading_image')) {
            $data['reading_image_path'] =
                $request->file('reading_image')
                        ->store('readings','public');
        }

        $data['user_id'] = auth()->id();

        Reading::create($data);

        return redirect()
            ->route('readings.create')
            ->with('success','Показание добавлено');
    }

    public function indexGeneral(Request $request)
    {
        $types     = DeviceType::where('has_readings', 1)->get();
        $addresses = Address::all();
        $users     = User::all();
        $devices   = Device::whereIn('device_type_id', $types->pluck('id'))->get();

        $headers = [
            'Устройство', 'Тип', 'Адрес', 'Дата',
            'Значение', 'Пользователь', 'Фото'
        ];

        $query = Reading::with(['device.type', 'device.address', 'user']);

        if ($request->filled('device_type_id')) {
            $query->whereHas('device.type', fn($q) =>
                $q->whereIn('id', $request->device_type_id)
            );
        }
        if ($request->filled('address_id')) {
            $query->whereHas('device.address', fn($q) =>
                $q->whereIn('id', $request->address_id)
            );
        }
        if ($request->filled('device_id')) {
            $query->whereIn('device_id', $request->device_id);
        }
        if ($request->filled('user_id')) {
            $query->whereIn('user_id', $request->user_id);
        }

        $readings = $query->orderByDesc('reading_date')->get();

        $rows = $readings->map(fn($r) => [
            $r->device?->device_number ?? '-',
            $r->device?->type?->type_name ?? '-',
            $r->device?->address?->address ?? '-',
            $r->reading_date->format('d.m.Y'),
            $r->reading_value,
            $r->user?->name ?? '-',
            $r->reading_image_path
                ? '<a href="'.asset('storage/'.$r->reading_image_path).'" target="_blank">
                        <button class="btn btn-sm btn-dark edit-btn" data-tippy-content="Показать фото">
                        <i class="ti ti-photo"></i>
                        </button>
                    </a>' : '-',
        ]);

        return view('readings.index', compact(
            'headers', 'rows', 'types', 'addresses', 'devices', 'users'
        ));
    }

    public function getFilterOptions(Request $request)
    {
        $query = Reading::with(['device.type', 'device.address', 'user']);

        if ($request->filled('types')) {
            $query->whereHas('device.type', fn($q) =>
                $q->whereIn('id', $request->types)
            );
        }
        if ($request->filled('addresses')) {
            $query->whereHas('device.address', fn($q) =>
                $q->whereIn('id', $request->addresses)
            );
        }
        if ($request->filled('devices')) {
            $query->whereIn('device_id', $request->devices);
        }
        if ($request->filled('users')) {
            $query->whereIn('user_id', $request->users);
        }

        $readings = $query->get();

        return response()->json([
            'types'     => $readings->pluck('device.type')->filter()->unique('id')->values()
                            ->map(fn($t) => ['id' => $t->id, 'label' => $t->type_name]),
            'addresses' => $readings->pluck('device.address')->filter()->unique('id')->values()
                            ->map(fn($a) => ['id' => $a->id, 'label' => $a->address]),
            'devices'   => $readings->pluck('device')->filter()->unique('id')->values()
                            ->map(fn($d) => ['id' => $d->id, 'label' => $d->device_number]),
            'users'     => $readings->pluck('user')->filter()->unique('id')->values()
                            ->map(fn($u) => ['id' => $u->id, 'label' => $u->name]),
        ]);
    }


    public function edit(Reading $reading)
    {
        return view('readings.edit', compact('reading'));
    }

    public function update(Request $request, Reading $reading)
    {
        $validated = $request->validate([
            'reading_value'    => 'required|numeric',
            'reading_date'     => 'required|date',
            'reading_comments' => 'nullable|string',
        ]);

        $reading->update($validated);

        return redirect()->route('readings.index')->with('success', 'Показание обновлено');
    }

}
