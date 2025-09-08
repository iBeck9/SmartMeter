@extends('layouts.app')
@section('title','Показания устройств')

@section('content')
<div class="container-fluid">
  <h3 class="fw-semibold mb-4">Показания устройств</h3>

  <div class="card mb-4">
    <div class="card-body">
      <form id="filtersForm" method="GET" class="row g-3 align-items-end">
        @php use Illuminate\Support\Str; @endphp

        @php
        $fields = [
          'device_type_id' => ['label'=>'Тип устройства',  'options'=>$types,     'display'=>'type_name'],
          'address_id'     => ['label'=>'Адрес',           'options'=>$addresses, 'display'=>'address'],
          'device_id'      => ['label'=>'Устройство',      'options'=>$devices,   'display'=>'device_number'],
          'user_id'        => ['label'=>'Пользователь',    'options'=>$users,     'display'=>'name'],
        ];
        @endphp

        @foreach($fields as $name => $cfg)
        <div class="col-md-3">
          <label class="form-label">{{ $cfg['label'] }}</label>
          <select
            name="{{ $name }}[]"
            class="multiple-select"
            multiple
            data-key="{{ Str::plural($name) }}"
          >
            @foreach($cfg['options'] as $opt)
              <option
                value="{{ $opt->id }}"
                {{ collect(request($name))->contains($opt->id) ? 'selected' : '' }}
              >{{ $opt->{$cfg['display']} }}</option>
            @endforeach
          </select>
        </div>
        @endforeach

        <div class="col-md-6 d-flex gap-2">
          <div id="filtersLoader" class="text-left text-muted" style="display:none;">
            <i class="ti ti-refresh"></i> Загрузка фильтров ...
          </div>
        </div>

        <div class="col-md-6 d-flex gap-2 justify-content-end">
          <button type="submit" class="btn btn-dark btn-sm">
            <i class="ti ti-filter"></i> Применить
          </button>
          <a href="{{ route('readings.index') }}" class="btn btn-outline-dark btn-sm">⟲ Сбросить</a>
        </div>
      </form>
    </div>
  </div>

  <x-datatable-readings id="readingsTable" :headers="$headers" :rows="$rows" class="table-bordered table-striped" />
</div>
@endsection

@push('scripts')
<script>
$(function(){
  const order = [
    'device_type_id',
    'address_id',
    'device_id',
    'user_id'
  ];
  const paramMap = {
    device_type_id:  'types',
    address_id:      'addresses',
    device_id:       'devices',
    user_id:         'users'
  };
  const keyMap = paramMap;
  const url = '{{ route("readings.filters") }}';
  let isLoading = false;

  order.forEach((lvl) => {
    const $sel = $(`select[name="${lvl}[]"]`);
    $sel.multipleSelect({
      filter: true,
      placeholder:'Выберите -',
      selectAll:  false,
      allSelected:'Все выбраны',
      countSelectedText: '{0} из {1} выбрано',
      countSelected: function(checked, total) {
        return checked + ' из ' + total + ' выбрано';
      },
      width: '100%'
    });
  });

  function loadFlexibleCascade(changedLvl) {
    if (isLoading) return;
    isLoading = true;
    $('#filtersLoader').fadeIn();

    const params = {};
    order.forEach(lvl => {
      params[paramMap[lvl]] = $(`select[name="${lvl}[]"]`).multipleSelect('getSelects');
    });

    $.get(url, params)
      .done(data => {
        order.forEach(lvl => {
          if (lvl === changedLvl) return;

          const arr  = data[keyMap[lvl]] || [];
          const $sel = $(`select[name="${lvl}[]"]`);
          const prev = $sel.multipleSelect('getSelects');

          $sel.html(
            arr.map(o => `<option value="${o.id}">${o.label}</option>`).join('')
          );
          $sel.multipleSelect('refresh');

          const keep = prev.filter(v => arr.some(o => o.id == v));
          if (keep.length) {
            $sel.multipleSelect('setSelects', keep);
          }
        });
      })
      .always(() => {
        isLoading = false;
        $('#filtersLoader').fadeOut();
      });
  }

  $('.multiple-select').on('change', function() {
    const lvl = $(this).attr('name').replace('[]','');
    loadFlexibleCascade(lvl);
  });

  order.forEach(lvl => {
    const $sel = $(`select[name="${lvl}[]"]`);
    if ($sel.multipleSelect('getSelects').length > 0) {
      loadFlexibleCascade(lvl);
    }
  });

  $('#filtersForm').on('submit', function(){
    order.forEach(lvl => {
      const $sel = $(`select[name="${lvl}[]"]`);
      $sel.multipleSelect('enable');
      $sel.prop('disabled', false);
    });
  });
});
</script>
@endpush
