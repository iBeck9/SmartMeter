@extends('layouts.app')
@section('title', 'Типы устройств')

@section('content')
<div class="container-fluid">
  <h3 class="fw-semibold mb-4">Типы устройств</h3>

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="row g-4">
    <div class="col-md-8">
          <x-datatable id="typesTable" :headers="$headers" :rows="$rows" :order="[0, 'asc']" class="table-bordered" />
    </div>

    <div class="col-md-4">
      <div class="card">
        <div class="card-header fw-bold">
          {{ $editing ? 'Редактировать тип' : 'Добавить тип' }}
        </div>
        <div class="card-body">
          <form action="{{ $editing ? route('device-types.update', $editing) : route('device-types.store') }}" method="POST">
            @csrf @if($editing) @method('PUT') @endif

            <div class="mb-3">
              <label class="form-label">Название типа</label>
              <input type="text" name="type_name" class="form-control"
                value="{{ old('type_name', $editing?->type_name) }}" required>
              @error('type_name')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-success">Сохранить</button>
              <a href="{{ route('device-types.index') }}" class="btn btn-dark">Сбросить</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
