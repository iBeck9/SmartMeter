@extends('layouts.app')

@section('content')
  <h3 class="mb-4">Добавить показание счетчика</h3>

  {{-- Flash-уведомления --}}
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if(session('warning'))
    <div class="alert alert-warning">{{ session('warning') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form
    action="{{ route('readings.store') }}"
    method="POST"
    enctype="multipart/form-data"
  >
    @csrf

    <div class="row g-3">
    <div class="col-md-3">
      <label for="device_id" class="form-label">Устройство</label>
      <select
        name="device_id"
        id="device_id"
        class="select2 form-select @error('device_id') is-invalid @enderror"
        required
      >
        <option value="">Выберите ...</option>
        @foreach($devices as $id => $label)
          <option value="{{ $id }}"
            @selected(old('device_id') == $id)
          >{{ $label }}</option>
        @endforeach
      </select>
      @error('device_id')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    <div class="col-md-3">
      <label for="reading_value" class="form-label">Показание счетчика</label>
      <input
        type="number" step="0.01"
        name="reading_value"
        id="reading_value"
        class="form-control @error('reading_value') is-invalid @enderror"
        value="{{ old('reading_value') }}"
        required
      >
      @error('reading_value')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    <div class="col-md-3">
      <label for="reading_date" class="form-label">Дата снятия пкоазания</label>
      <input
        type="date"
        name="reading_date"
        id="reading_date"
        class="form-control @error('reading_date') is-invalid @enderror"
        value="{{ old('reading_date', now()->format('Y-m-d')) }}"
        required
      >
      @error('reading_date')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    <div class="col-md-3">
      <label for="reading_image" class="form-label">Фото (необязательно)</label>
      <input
        type="file"
        name="reading_image"
        id="reading_image"
        class="form-control @error('reading_image') is-invalid @enderror"
      >
      @error('reading_image')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    <div class="col-md-12">
      <label for="reading_comments" class="form-label">Введите комментарии (необязательно)</label>
      <textarea
        name="reading_comments"
        id="reading_comments"
        class="form-control @error('reading_comments') is-invalid @enderror"
        rows="3"
      >{{ old('reading_comments') }}</textarea>
      @error('reading_comments')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    <div class="d-flex justify-content-end mt-4">
      <button type="submit" class="btn btn-success"><i class="ti ti-plus"></i> Добавить показание</button> &nbsp; &nbsp; 
      <a href="{{ url()->previous() }}" class="btn btn-dark">Отмена</a>
    </div>
    </div>

  </form>
@endsection
