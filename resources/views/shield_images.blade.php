@extends('layouts.app')
@section('title', 'Фотографии щитов')

@section('content')
<div class="container-fluid">
  <h3 class="fw-semibold mb-4">Фотографии щита: {{ $shield->shield_number ?? 'N/A' }} &nbsp; &nbsp; &nbsp;
  <a href="{{ route('shields.index') }}" class="justify-content-center btn-sm btn mb-1 btn-rounded btn-outline-dark align-items-center"><i class="ti ti-arrow-narrow-left"></i> Назад к щитам</a>
  </h3>

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="row g-4">
    <div class="col-md-8">
      <x-datatable id="shieldsImagesTable" :headers="$headers" :rows="$rows" :order="[0, 'desc']" class="table-bordered" />

      @foreach ($images as $img)
        <div class="modal fade" id="modal_{{ $img->id }}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-body p-0">
                <img src="{{ asset('storage/' . $img->shield_image_path) }}" class="img-fluid w-100">
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <div class="col-md-4">
      <div class="card">
        <div class="card-header fw-bold">
          {{ $editing ? 'Редактировать фотографию' : 'Добавить фотографию' }}
        </div>
        <div class="card-body">
          <form
            action="{{ $editing ? route('shield-images.update', $editing) : route('shield-images.store', $preselectedShield) }}"
            method="POST" enctype="multipart/form-data"
          >
            @csrf @if($editing) @method('PUT') @endif

            @php
            $selectedShieldId = old('shield_id', $editing?->shield_id ?? $preselectedShield ?? null);
            @endphp

            @if ($selectedShieldId)
            <div class="mb-3">
                <label class="form-label">Щит</label>
                <input type="hidden" name="shield_id" value="{{ $selectedShieldId }}">
                <input type="text" class="form-control bg-light" value="{{ $shields->firstWhere('id', $selectedShieldId)?->shield_number }}" readonly>
            </div>
            @else
            <div class="mb-3">
                <label class="form-label">Щит</label>
                <select name="shield_id" class="form-select" required>
                <option value="">-- Выберите щит --</option>
                @foreach ($shields as $shield)
                    <option value="{{ $shield->id }}" {{ $selectedShieldId == $shield->id ? 'selected' : '' }}>
                    {{ $shield->shield_number }}
                    </option>
                @endforeach
                </select>
                @error('shield_id')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            @endif

            @if (!$editing || request()->isMethod('put'))
              <div class="mb-3">
                <label class="form-label">{{ $editing ? 'Заменить фотографию' : 'Фотография' }}</label>
                <input type="file" name="shield_image" class="form-control" {{ $editing ? '' : 'required' }}>
                @error('shield_image')<div class="text-danger small">{{ $message }}</div>@enderror
              </div>
            @endif

            @if ($editing)
              <div class="mb-3">
                <img src="{{ asset('storage/' . $editing->shield_image_path) }}" class="img-thumbnail" style="height:120px">
              </div>
            @endif

            <div class="mb-3">
              <label class="form-label">Комментарий</label>
              <textarea name="shield_image_comments" class="form-control" rows="3">{{ old('shield_image_comments', $editing?->shield_image_comments) }}</textarea>
              @error('shield_image_comments')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-success">Сохранить</button>
              <a href="{{ route('shield-images.by-shield', $preselectedShield ?? $editing?->shield_id) }}" class="btn btn-dark">Отмена</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
