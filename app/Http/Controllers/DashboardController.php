<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\View;

use App\Models\Device;
use App\Models\Reading;
use App\Models\Address;
use App\Models\Panel;
use App\Models\Shield;
use App\Models\Object1C;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = $this->stats();

        return view('dashboard', $stats);
    }

    protected function stats(): array
    {
        return collect([
            'deviceCount'  => Device::class,
            'readingCount' => Reading::class,
            'addressCount' => Address::class,
            'panelCount'   => Panel::class,
            'shieldCount'  => Shield::class,
            'objectCount'  => Object1C::class,
        ])->map(fn($model) => $model::count())->toArray();
    }
}