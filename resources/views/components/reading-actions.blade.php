@props(['reading'])

<div class="d-flex justify-content-end gap-2">
  <a href="{{ route('readings.edit', $reading) }}">
    <button class="btn btn-sm btn-primary edit-btn" data-tippy-content="Редактировать показание">
      <i class="ti ti-pencil"></i>
    </button>
  </a>
</div>