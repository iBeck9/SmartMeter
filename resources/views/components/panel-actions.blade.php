<div class="d-flex gap-2">
    <a href="{{ route('panel-images.by-panel', $panel->id) }}" data-tippy-content="Фотографии">
        <button class="btn btn-sm btn-dark edit-btn"><i class="ti ti-photo"></i>&nbsp;&nbsp;{{ $photoCount }}</button>
    </a>

    <a href="{{ route('panels.edit', $panel) }}" data-tippy-content="Редактировать">
        <button class="btn btn-sm btn-primary edit-btn"><i class="ti ti-pencil"></i></button>
    </a>
    <a href="{{ route('panels.destroy', $panel) }}" data-tippy-content="Удалить">
        <button class="btn btn-sm btn-danger edit-btn" onclick="return confirm('Удалить щитовую?')"><i class="ti ti-trash"></i></button>
    </a>
</div>