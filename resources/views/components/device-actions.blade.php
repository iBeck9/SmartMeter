<div class="d-flex justify-content-end gap-2">
    @if ($has_readings == 1)
    <a href="{{ route('devices.readings.index', $device) }}">
        <button class="btn btn-sm btn-warning edit-btn" data-tippy-content="Показания счетчика"><i class="ti ti-bolt"></i></button>
    </a>
    @endif
    <a href="{{ route('devices.edit', $device) }}">
        <button class="btn btn-sm btn-primary edit-btn" data-tippy-content="Редактировать"><i class="ti ti-pencil"></i></button>
    </a>
    <a href="{{ route('devices.delete', $device) }}">
        <button class="btn btn-sm btn-danger edit-btn" data-tippy-content="Удалить" onclick="return confirm('Удалить устройство?')"><i class="ti ti-trash"></i></button>
    </a>
</div>