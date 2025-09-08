@extends('layouts.app') {{-- Подключение основного шаблона Modernize --}}
@section('title', 'Управление адресами')

@section('content')
        <h3 class="fw-semibold mb-4">Управление адресами</h3>

        @if (session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
          <!-- Левая колонка: таблица -->
          <div class="col-md-8">
            <x-datatable id="addressesTable" :headers="$headers" :rows="$rows" :order="[0, 'asc']" class="table-bordered" />
          </div>

          <!-- Правая колонка: форма -->
          <div class="col-md-4">
            <div class="card">
              <div class="card-header fw-bold">
                {{ $editing ? 'Редактировать адрес' : 'Добавить адрес' }}
              </div>
              <div class="card-body">
                <form action="{{ $editing ? route('address.update', $editing) : route('address.store') }}" method="POST">
                    @csrf
                    @if($editing)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="address" class="form-label">Адрес</label>
                        <input type="text" name="address" id="address" class="form-control"
                        value="{{ old('address', $editing?->address) }}" required />
                        @error('address')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success">Сохранить</button>
                        <a href="{{ route('address.index') }}" class="btn btn-dark">Сбросить</a>
                    </div>
                </form>
              </div>
            </div>
          </div>
        </div>

@endsection
