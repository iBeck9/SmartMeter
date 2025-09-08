<div class="d-flex gap-2">
    <a href="{{ route('shield-images.by-shield', $shield->id) }}" data-tippy-content="Фотографии">
        <button class="btn btn-sm btn-dark edit-btn"><i class="ti ti-photo"></i>&nbsp;&nbsp;{{ $photoCount }}</button>
    </a>
    <a href="{{ route('shields.edit', $shield) }}">
        <button class="btn btn-sm btn-primary edit-btn" data-tippy-content="Редактировать"><i class="ti ti-pencil"></i></button>
    </a>
    <a href="{{ route('shields.destroy', $shield) }}">
        <button class="btn btn-sm btn-danger edit-btn"  data-tippy-content="Удалить" onclick="return confirm('Удалить щит?')"><i class="ti ti-trash"></i></button>
    </a>
</div>