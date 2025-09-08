@push('styles')
  <style>
    div.dataTables_wrapper {
        margin-bottom: 2rem;
    }

    div.dataTables_wrapper .dataTables_length,
    div.dataTables_wrapper .dataTables_filter {
        margin-bottom: 1.5rem;
    }

    div.dataTables_wrapper div.dataTables_paginate {
        margin-top: 1.5rem;
        white-space: nowrap;
        text-align: right;
    }

    div.dataTables_wrapper .dataTables_info,
    div.dataTables_wrapper .dataTables_paginate {
        margin-top: 1rem;
    }
  </style>
@endpush

<table id="{{ $id }}" class="table table-bordered">
  <thead class="table-light">
    <tr>
      @foreach ($headers as $h)
        <th>{{ $h }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    @foreach ($rows as $r)
      <tr>
        @foreach ($r as $cell)
          <td>{!! $cell !!}</td>
        @endforeach
      </tr>
    @endforeach
  </tbody>
</table>

@push('scripts')
<script>
  $(function () {
    $('#{{ $id }}').DataTable({
      pageLength: 50,
      lengthMenu: [[50, 100, 1000, -1], [50, 100, 1000, "Все"]],
      language: {
        search: "Поиск:",
        lengthMenu: "Показать _MENU_ записей",
        paginate: {
          first: "Начало", last: "Конец", next: "След.", previous: "Пред."
        },
        info: "Показано с _START_ по _END_ из _TOTAL_",
        zeroRecords: "Ничего не найдено",
        infoEmpty: "Нет данных для отображения",
        infoFiltered: "(отфильтровано из _MAX_ записей)"
      },
      responsive: true,
      autoWidth: false, 
      columns: [
        { width: '10%' },
        { width: '20%' },
        { width: '20%' },
        { width: '12%' },
        { width: '13%' },
        { width: '20%' },
        { width: '5%' }
      ],

    });
  });
</script>
@endpush
