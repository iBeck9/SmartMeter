@extends('layouts.app')
@section('title', 'Фотографии щитовой')

@section('content')
<div class="container-fluid">
  <h3 class="fw-semibold mb-4">
    Фотографии щитовой: {{ $panel->panel_number ?? 'N/A' }} &nbsp; &nbsp; &nbsp;
    <a href="{{ route('panels.index') }}" class="justify-content-center btn-sm btn mb-1 btn-rounded btn-outline-dark align-items-center">
      <i class="ti ti-arrow-narrow-left"></i> Назад к щитовым
    </a>
  </h3>

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="row g-4">
    <div class="col-md-8">
      <x-datatable 
        id="panelsImagesTable" 
        :headers="$headers" 
        :rows="$rows" 
        :order="[0, 'desc']" 
        class="table-bordered" 
      />

      @foreach ($images as $img)
        <div class="modal fade" id="modal_{{ $img->id }}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-body p-0">
                <img src="{{ asset('storage/' . $img->panel_image_path) }}" class="img-fluid w-100">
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
            action="{{ $editing 
              ? route('panel-images.update', $editing) 
              : route('panel-images.store') }}"
            method="POST" 
            enctype="multipart/form-data"
          >
            @csrf @if($editing) @method('PUT') @endif

            @php
              $selectedPanelId = old('panel_id', $editing?->panel_id ?? $preselectedPanel ?? null);
            @endphp

            @if ($selectedPanelId)
              <div class="mb-3">
                <label class="form-label">Щитовая</label>
                <input type="hidden" name="panel_id" value="{{ $selectedPanelId }}">
                <input type="text" class="form-control bg-light" value="{{ $panels->firstWhere('id', $selectedPanelId)?->panel_number }}" readonly>
              </div>
            @else
              <div class="mb-3">
                <label class="form-label">Щитовая</label>
                <select name="panel_id" class="form-select" required>
                  <option value="">Выберите -</option>
                  @foreach ($panels as $panelItem)
                    <option value="{{ $panelItem->id }}" {{ $selectedPanelId == $panelItem->id ? 'selected' : '' }}>
                      {{ $panelItem->panel_number }}
                    </option>
                  @endforeach
                </select>
                @error('panel_id')<div class="text-danger small">{{ $message }}</div>@enderror
              </div>
            @endif

            @if (!$editing || request()->isMethod('put'))
              <div class="mb-3">
                <label class="form-label">{{ $editing ? 'Заменить фотографию' : 'Фотография' }}</label>
                <input type="file" name="panel_image" class="form-control" {{ $editing ? '' : 'required' }}>
                @error('panel_image')<div class="text-danger small">{{ $message }}</div>@enderror
              </div>
            @endif

            @if ($editing)
              <div class="mb-3">
                <img src="{{ asset('storage/' . $editing->panel_image_path) }}" class="img-thumbnail" style="height:120px">
              </div>
            @endif

            <div class="mb-3">
              <label class="form-label">Комментарий</label>
              <textarea name="panel_image_comments" class="form-control" rows="3">{{ old('panel_image_comments', $editing?->panel_image_comments) }}</textarea>
              @error('panel_image_comments')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-success">Сохранить</button>
              <a href="{{ route('panel-images.by-panel', $preselectedPanel ?? $editing?->panel_id) }}" class="btn btn-dark">Отмена</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
