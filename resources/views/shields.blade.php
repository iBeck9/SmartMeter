@extends('layouts.app')
@section('title', 'Щиты')

@section('content')
<div class="container-fluid">
  <h3 class="fw-semibold mb-4">Управление щитами</h3>

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="row g-4">
    <div class="col-md-8">
        <x-datatable id="shieldsTable" :headers="$headers" :rows="$rows" :order="[0, 'asc']" class="table-bordered" />
    </div>

    <div class="col-md-4">
      <div class="card">
        <div class="card-header fw-bold">
          {{ $editing ? 'Редактировать щит' : 'Добавить щит' }}
        </div>
        <div class="card-body">
          <form action="{{ $editing ? route('shields.update', $editing) : route('shields.store') }}" method="POST">
            @csrf @if($editing) @method('PUT') @endif

            <div class="mb-3">
              <label class="form-label">Щитовая</label>
              <select name="panel_id" class="form-select" required>
                <option value="">-- Выберите щитовую --</option>
                @foreach ($panels as $p)
                  <option value="{{ $p->id }}" {{ old('panel_id', $editing?->panel_id) == $p->id ? 'selected' : '' }}>
                    {{ $p->panel_number }} — {{ $p->address?->address }}
                  </option>
                @endforeach
              </select>
              @error('panel_id')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
              <label class="form-label">Номер щита</label>
              <input type="text" name="shield_number" class="form-control"
                value="{{ old('shield_number', $editing?->shield_number) }}" required>
              @error('shield_number')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
              <label class="form-label">Комментарии</label>
              <textarea name="shield_comments" class="form-control" rows="3">{{ old('shield_comments', $editing?->shield_comments) }}</textarea>
              @error('shield_comments')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-success">Сохранить</button>
              <a href="{{ route('shields.index') }}" class="btn btn-dark">Сбросить</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
