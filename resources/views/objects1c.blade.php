@extends('layouts.app')
@section('title', 'Объекты аренды 1С')

@section('content')
  <h3 class="fw-semibold mb-4">Управление объектами аренды 1С</h3>

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="row g-4">
    <div class="col-md-8">
        <x-datatable id="objectsTable" :headers="$headers" :rows="$rows" :order="[0, 'asc']" />
    </div>

    <div class="col-md-4">
      <div class="card">
        <div class="card-header fw-bold">
          {{ $editing ? 'Редактировать объект' : 'Добавить объект' }}
        </div>
        <div class="card-body">
          <form action="{{ $editing ? route('objects1c.update', $editing) : route('objects1c.store') }}" method="POST">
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
              <label class="form-label">Название объекта</label>
              <input type="text" name="object_name" class="form-control"
                value="{{ old('object_name', $editing?->object_name) }}" required>
              @error('object_name')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-success">Сохранить</button>
              <a href="{{ route('objects1c.index') }}" class="btn btn-dark">Сбросить</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

@endsection
