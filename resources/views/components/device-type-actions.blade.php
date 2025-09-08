<div class="d-flex gap-2">
    <a href="{{ route('device-types.edit', $type) }}" data-tippy-content="Редактировать">
        <button class="btn btn-sm btn-primary edit-btn"><i class="ti ti-pencil"></i></button>
    </a>
    <a href="{{ route('device-types.destroy', $type) }}" data-tippy-content="Удалить">
        <button class="btn btn-sm btn-danger edit-btn" onclick="return confirm('Удалить тип?')"><i class="ti ti-trash"></i></button>
    </a>
</div>