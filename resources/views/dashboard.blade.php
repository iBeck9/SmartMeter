@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
  <div class="col-md-4">
    <div class="card bg-primary-subtle border-0">
      <div class="card-body text-center">
        <i class="ti ti-devices text-primary mb-2" style="font-size: 3rem;"></i>
        <h6>Устройств</h6>
        <h4>{{ $deviceCount }}</h4>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card bg-warning-subtle border-0">
      <div class="card-body text-center">
        <i class="ti ti-chart-bar text-warning mb-2" style="font-size: 3rem;"></i>
        <h6>Показаний счётчиков</h6>
        <h4>{{ $readingCount }}</h4>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card bg-success-subtle border-0">
      <div class="card-body text-center">
        <i class="ti ti-map-pins text-success mb-2" style="font-size: 3rem;"></i>
        <h6>Адресов</h6>
        <h4>{{ $addressCount }}</h4>
      </div>
    </div>
  </div>
</div>

<div class="row mt-4">
  <div class="col-md-4">
    <div class="card bg-info-subtle border-0">
      <div class="card-body text-center">
        <i class="ti ti-razor-electric text-info mb-2" style="font-size: 3rem;"></i>
        <h6>Щитовых</h6>
        <h4>{{ $panelCount }}</h4>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card bg-danger-subtle border-0">
      <div class="card-body text-center">
        <i class="ti ti-layout-grid text-danger mb-2" style="font-size: 3rem;"></i>
        <h6>Щитов</h6>
        <h4>{{ $shieldCount }}</h4>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card bg-secondary-subtle border-0">
      <div class="card-body text-center">
        <i class="ti ti-building text-secondary mb-2" style="font-size: 3rem;"></i>
        <h6>Объектов аренд (1С)</h6>
        <h4>{{ $objectCount }}</h4>
      </div>
    </div>
  </div>
</div>
@endsection
