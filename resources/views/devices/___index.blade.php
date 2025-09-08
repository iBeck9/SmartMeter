@extends('layouts.app')
@section('title','Список устройств')

@section('content')
<div class="container-fluid">
  <h3 class="fw-semibold mb-4">Управление устройствами</h3>

  <div class="card mb-4">
    <div class="card-body">
      <form id="filtersForm" method="GET" class="row g-3 align-items-end">
        @php use Illuminate\Support\Str; @endphp

        @php
        $fields = [
          'address_id'     => ['label'=>'Адрес',           'options'=>$addresses, 'display'=>'address'],
          'object_id'      => ['label'=>'Объект 1С',       'options'=>$objects,   'display'=>'object_name'],
          'device_type_id' => ['label'=>'Тип устройства',  'options'=>$types,     'display'=>'type_name'],
          'shield_id'      => ['label'=>'Номер щита',      'options'=>$shields,   'display'=>'shield_number'],
          'panel_id'       => ['label'=>'Номер щитовой',   'options'=>$panels,    'display'=>'panel_number'],
          'floor_id'       => ['label'=>'Этаж',            'options'=>$floors,    'display'=>'floor_name'],
        ];
        @endphp

        @foreach($fields as $name => $cfg)
        <div class="col-md-2">
          <label class="form-label">{{ $cfg['label'] }}</label>
          <select
            name="{{ $name }}[]"
            class="multiple-select"
            multiple
            data-key="{{ Str::plural($name) }}"
            {{ $name !== 'address_id' ? 'disabled' : '' }}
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
          <a href="{{ route('devices.index') }}" class="btn btn-outline-dark btn-sm">⟲ Сбросить</a>
        </div>

  
      </form>
    </div>
  </div>

  <x-datatable-devices id="devicesTable" :headers="$headers" :rows="$rows" class="table-bordered table-striped" />

</div>
@endsection

@push('scripts')
<script>
$(function(){
  const order = [
    'address_id',
    'object_id',
    'device_type_id',
    'shield_id',
    'panel_id',
    'floor_id'
  ];
  const paramMap = {
    address_id:      'addresses',
    object_id:       'objects',
    device_type_id:  'types',
    shield_id:       'shields',
    panel_id:        'panels',
    floor_id:        'floors'
  };
  const keyMap = {
    object_id:       'objects',
    device_type_id:  'device_types',
    shield_id:       'shields',
    panel_id:        'panels',
    floor_id:        'floors'
  };
  const url = '{{ route("devices.filters") }}';
  let isLoading = false;

  // 1) Инициализация multiple-select и блокировка всех, кроме address_id
  order.forEach((lvl, idx) => {
    const $sel = $(`select[name="${lvl}[]"]`);
    $sel.multipleSelect({
      filter: true,
      placeholder:'— Выберите',
      selectAll:  false,
      allSelected:'Все выбраны',
      // если плагин поддерживает строку-плейсхолдер
      countSelectedText: '{0} из {1} выбрано',
      // если плагин поддерживает функцию
      countSelected: function(checked, total) {
        return checked + ' из ' + total + ' выбрано';
      },
      width: '100%'
    });
    
    if (idx > 0) $sel.multipleSelect('disable');
  });

  // 2) Функция блокировки/разблокировки по предыдущему выбору
  function updateDisabled() {
    order.forEach((lvl, idx) => {
      if (idx === 0) return;
      const prev = order[idx - 1];
      const hasPrev = $(`select[name="${prev}[]"]`)
                        .multipleSelect('getSelects').length > 0;
      $(`select[name="${lvl}[]"]`)
        .multipleSelect(hasPrev ? 'enable' : 'disable');
    });
  }

  // 3) Каскадная загрузка (только релевантных опций)
  function loadCascade(changedLvl) {
    if (isLoading) return;
    isLoading = true;
    $('#filtersLoader').fadeIn();

    // собираем параметры
    const params = {};
    order.forEach(lvl => {
      params[paramMap[lvl]] = 
        $(`select[name="${lvl}[]"]`).multipleSelect('getSelects');
    });

    $.get(url, params)
      .done(data => {
        // обновляем все уровни после changedLvl
        const start = order.indexOf(changedLvl) + 1;
        for (let i = start; i < order.length; i++) {
          const lvl  = order[i];
          const arr  = data[keyMap[lvl]] || [];
          const $sel = $(`select[name="${lvl}[]"]`);
          const prev = $sel.multipleSelect('getSelects');

          // перерисовываем только релевантные опции
          $sel.html(
            arr.map(o => `<option value="${o.id}">${o.label}</option>`).join('')
          );
          $sel.multipleSelect('refresh');

          // восстанавливаем прежний выбор, если ещё есть в arr
          const keep = prev.filter(v => arr.some(o => o.id == v));
          if (keep.length) {
            $sel.multipleSelect('setSelects', keep);
          }
        }

        updateDisabled();
      })
      .always(() => {
        isLoading = false;
        $('#filtersLoader').fadeOut();
      });
  }

  // 4) При изменении любого селекта — каскад по нему
  $('.multiple-select').on('change', function() {
    const lvl = $(this).attr('name').replace('[]','');
    loadCascade(lvl);
  });

  // 5) После загрузки страницы, если в любом селекте есть выбор,
  //    прогоняем каскад для каждого такого селекта по порядку
  order.forEach(lvl => {
    const $sel = $(`select[name="${lvl}[]"]`);
    if ($sel.multipleSelect('getSelects').length > 0) {
      $sel.multipleSelect('enable');
      loadCascade(lvl);
    }
  });

  // 6) Перед submit снимаем disable, чтобы все фильтры ушли в GET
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
