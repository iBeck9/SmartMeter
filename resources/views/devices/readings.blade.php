@extends('layouts.app')

@section('content')
  <h3 class="mb-4">Показания устройства: {{ $device->device_number ?? 'N/A' }} &nbsp; &nbsp; &nbsp;
  <a href="{{ url()->previous() }}" class="justify-content-center btn-sm btn mb-1 btn-rounded btn-outline-dark align-items-center"><i class="ti ti-arrow-narrow-left"></i> Назад к устройствам</a>
  </h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning">
            {{ session('warning') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
            </ul>
        </div>
    @endif

  <div class="row">
    {{-- 1) Слева: DataTable-компонент --}}
    <div class="col-md-8">
      <x-datatable id="readingsTable" :headers="$headers" :rows="$rows" :order="[2, 'desc']" class="table-bordered"
      />
    </div>

    {{-- 2) Справа: Форма добавления нового показания --}}
    <div class="col-md-4">
      <div class="card">
        <div class="card-header">Новое показание</div>
        <div class="card-body">
          <form
            action="{{ route('devices.readings.store', $device) }}"
            method="POST"
            enctype="multipart/form-data"
          >
            @csrf

            <div class="mb-3">
              <label for="reading_value" class="form-label">Значение</label>
              <input
                type="number"
                step="0.01"
                name="reading_value"
                id="reading_value"
                class="form-control"
                value="{{ old('reading_value') }}"
                required
              >
            </div>

            <div class="mb-3">
              <label for="reading_date" class="form-label">Дата</label>
              <input
                type="date"
                name="reading_date"
                id="reading_date"
                class="form-control"
                value="{{ old('reading_date', now()->format('Y-m-d')) }}"
                required
              >
            </div>

            <div class="mb-3">
              <label for="reading_image" class="form-label">
                Фото (необязательно)
              </label>
              <input
                type="file"
                name="reading_image"
                id="reading_image"
                class="form-control"
              >
            </div>

            <div class="mb-3">
              <label for="reading_comments" class="form-label">
                Комментарий
              </label>
              <textarea
                name="reading_comments"
                id="reading_comments"
                class="form-control"
                rows="2"
              >{{ old('reading_comments') }}</textarea>
            </div>

            <button type="submit" class="btn btn-success w-100">
              Добавить
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>

  {{-- 3) Под таблицей: линейный график --}}
  <div class="mt-5">
    <canvas id="readingsChart"></canvas>
  </div>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const data = @json($chartData);

      const ctx = document.getElementById('readingsChart').getContext('2d');
      new Chart(ctx, {
        type: 'line',
        data: {
          labels: data.map(o => o.date),
          datasets: [{
            label: 'Показание',
            data: data.map(o => o.value),
            borderColor: 'rgba(75, 192, 192, 1)',
            tension: 0.2,
          }]
        },
        options: {
          scales: {
            x: { title: { display: true, text: 'Дата' } },
            y: { title: { display: true, text: 'Значение' } }
          }
        }
      });
    });
  </script>
@endpush
