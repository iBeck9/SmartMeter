<div class="d-flex gap-2">
    <a href="{{ route('shield-images.edit', $img) }}">
        <button class="btn btn-sm btn-primary edit-btn" data-tippy-content="Редактировать"><i class="ti ti-pencil"></i></button>
    </a>
    <a href="{{ route('shield-images.destroy', $img) }}" data-tippy-content="Удалить">
        <button class="btn btn-sm btn-danger edit-btn" onclick="return confirm('Удалить изображение?')"><i class="ti ti-trash"></i></button>
    </a>
</div>