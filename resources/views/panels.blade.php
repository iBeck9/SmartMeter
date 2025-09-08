@extends('layouts.app')
@section('title', 'Щитовые')

@section('content')
<div class="container-fluid">
  <h3 class="fw-semibold mb-4">Управление щитовыми</h3>

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="row g-4">
    <div class="col-md-8">
        <x-datatable id="panelsTable" :headers="$headers" :rows="$rows" :order="[0, 'asc']" class="table-bordered" />
    </div>

    <div class="col-md-4">
      <div class="card">
        <div class="card-header fw-bold">
          {{ $editing ? 'Редактировать щитовую' : 'Добавить щитовую' }}
        </div>
        <div class="card-body">
          <form action="{{ $editing ? route('panels.update', $editing) : route('panels.store') }}" method="POST">
            @csrf @if($editing) @method('PUT') @endif

            <div class="mb-3">
              <label class="form-label">Адрес</label>
              <select name="address_id" class="form-select" required>
                <option value="">-- Выберите адрес --</option>
                @foreach ($addresses as $addr)
                  <option value="{{ $addr->id }}" {{ old('address_id', $editing?->address_id) == $addr->id ? 'selected' : '' }}>
                    {{ $addr->address }}
                  </option>
                @endforeach
              </select>
              @error('address_id')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
              <label class="form-label">Этаж</label>
              <select name="floor_id" class="form-select" required>
                <option value="">-- Выберите этаж --</option>
                @foreach ($floors as $floor)
                  <option value="{{ $floor->id }}" {{ old('floor_id', $editing?->floor_id) == $floor->id ? 'selected' : '' }}>
                    {{ $floor->floor_name }}
                  </option>
                @endforeach
              </select>
              @error('floor_id')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
              <label class="form-label">Номер щитовой</label>
              <input type="text" name="panel_number" class="form-control"
                value="{{ old('panel_number', $editing?->panel_number) }}" required>
              @error('panel_number')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-success">Сохранить</button>
              <a href="{{ route('panels.index') }}" class="btn btn-dark">Сбросить</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
