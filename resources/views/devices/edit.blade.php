@extends('layouts.app')

@section('content')
  <h3 class="mb-4">Редактировать устройство</h3>

  <form id="deviceForm"
        action="{{ route('devices.update', $device) }}"
        method="POST">
    @csrf
    @method('PUT')

    <div class="row g-3">
      {{-- Адрес --}}
      <div class="col-md-4">
        <label for="address_id" class="form-label">Адрес</label>
        <select id="address_id" name="address_id" class="form-select">
          <option value="">— выберите —</option>
          @foreach($addresses as $id => $addr)
            <option value="{{ $id }}" @selected(old('address_id', $device->address_id) == $id)>{{ $addr }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label for="device_type_id" class="form-label">Тип устройства</label>
        <select id="device_type_id" name="device_type_id" class="form-select" disabled>
          <option value="">— выберите —</option>
          @foreach($types as $id => $type)
            <option value="{{ $id }}" @selected(old('device_type_id', $device->device_type_id) == $id)>{{ $type }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label for="object_id" class="form-label">Объект 1С</label>
        <select id="object_id" name="object_id" class="form-select" disabled>
          <option value="">— выберите —</option>
          @foreach($objects as $id => $obj)
            <option value="{{ $id }}" @selected(old('object_id', $device->object_id) == $id)>{{ $obj }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label for="shield_id" class="form-label">Номер щита</label>
        <select id="shield_id" name="shield_id" class="form-select" disabled>
          <option value="">— выберите —</option>
          @foreach($shields as $id => $num)
            <option value="{{ $id }}" @selected(old('shield_id', $device->shield_id) == $id)>{{ $num }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label for="panel_id" class="form-label">Щитовая</label>
        <select id="panel_id" name="panel_id" class="form-select">
          <option value="">— выберите —</option>
          @foreach($panels as $id => $num)
            <option value="{{ $id }}" @selected(old('panel_id', $selectedPanelId) == $id)>{{ $num }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label for="floor_id" class="form-label">Этаж</label>
        <select id="floor_id" name="floor_id" class="form-select">
          <option value="">— выберите —</option>
          @foreach($floors as $id => $fl)
            <option value="{{ $id }}" @selected(old('floor_id', $selectedFloorId) == $id)>{{ $fl }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label for="actualization_date" class="form-label">Дата актуализации</label>
        <input
          id="actualization_date"
          name="actualization_date"
          type="date"
          class="form-control"
          value="{{ old('actualization_date', $device->actualization_date?->format('Y-m-d')) }}"
        >
      </div>

      <div class="col-md-4">
        <label for="object_code" class="form-label">Код (объекта недиж-и)</label>
        <input
          id="object_code"
          name="object_code"
          type="text"
          class="form-control"
          value="{{ old('object_code', $device->object_code) }}"
        >
      </div>

      <div class="col-md-4">
        <label for="device_number" class="form-label">ID устройства</label>
        <input
          id="device_number"
          name="device_number"
          type="text"
          class="form-control"
          value="{{ old('device_number', $device->device_number) }}"
          required
        >
      </div>

      <div class="col-md-4">
        <label for="device_power" class="form-label">Мощность (Ампер)</label>
        <input
          id="device_power"
          name="device_power"
          type="text"
          class="form-control"
          value="{{ old('device_power', $device->device_power) }}"
        >
      </div>

      <div class="col-md-4">
        <label for="emeter_number" class="form-label">Заводской номер счётчика</label>
        <input
          id="emeter_number"
          name="emeter_number"
          type="text"
          class="form-control"
          value="{{ old('emeter_number', $device->emeter_number) }}"
        >
      </div>
  
      <div class="col-md-4 d-flex align-items-center">
        <div class="form-check mt-4">
          <input type="hidden" name="in_1c" value="0">
          <input
            id="in_1c"
            name="in_1c"
            type="checkbox"
            class="form-check-input"
            value="1"
            @checked(old('in_1c', $device->in_1c))
          >
          <label for="in_1c" class="form-check-label">Добавлен в 1С?</label>
        </div>
      </div>

      <div class="col-md-12">
        <label for="consumer" class="form-label">Потребитель</label>
        <textarea
          id="consumer"
          name="consumer"
          class="form-control"
          rows="2"
        >{{ old('consumer', $device->consumer) }}</textarea>
      </div>

    </div>

    <div class="d-flex justify-content-end mt-4">
      <button type="submit" class="btn btn-success"><i class="ti ti-edit"></i> Сохранить изменения</button> &nbsp; &nbsp;
      <a href="{{ url()->previous() }}" class="btn btn-dark">Отмена</a>
    </div>
  </form>
@endsection

@push('scripts')
<script>
  $(function(){
    const order = [
      'address_id','device_type_id','object_id',
      'shield_id','panel_id','floor_id'
    ];
    const paramMap = {
      address_id: 'addresses',
      device_type_id: 'types',
      object_id: 'objects',
      shield_id: 'shields',
      panel_id: 'panels',
      floor_id: 'floors'
    };
    const keyMap = {
      device_type_id: 'device_types',
      object_id: 'objects',
      shield_id: 'shields',
      panel_id: 'panels',
      floor_id: 'floors'
    };
    const url      = '{{ route("devices.masters") }}';

    function updateDisabled(){
      order.forEach((lvl,i)=>{
        if(i===0) return;
        $('#'+lvl).prop('disabled', !$('#'+order[i-1]).val());
      });
    }

    function loadCascade(changed){
      const params = {};
      order.forEach(lvl=>{
        const v = $('#'+lvl).val();
        params[paramMap[lvl]] = v ? [v] : [];
      });
      $.get(url, params).done(data=>{
        const start = order.indexOf(changed)+1;
        for(let i=start; i<order.length; i++){
          const lvl = order[i];
          const $sel = $('#'+lvl).html('<option value="">— выберите —</option>');
          (data[keyMap[lvl]]||[]).forEach(o=>{
            $sel.append(`<option value="${o.id}">${o.label}</option>`);
          });
        }
        updateDisabled();
      });
    }

    order.forEach(lvl=>{
      $('#'+lvl).on('change', ()=> loadCascade(lvl));
    });
    
    updateDisabled();
  });
</script>
@endpush