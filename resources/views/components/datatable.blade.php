@props([
  'id',
  'headers' => [],
  'rows' => [],
  'class' => 'table-bordered',
  'order' => [0, 'asc']
])

@once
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
@endonce

<table id="{{ $id }}" class="table {{ $class }}">
  <thead class="table-light">
    <tr>
      @foreach ($headers as $index => $header)
        @php
          $isFirst = $index === 0;
          $isLast = $index === count($headers) - 1;
          $style = $isFirst ? 'width: 7%;' : ($isLast ? 'width: 12%;' : '');
          $classes = $isFirst ? 'sorting sorting_asc' : 'sorting';
        @endphp
        <th style="{{ $style }}" class="{{ $classes }}">{{ $header }}</th>
      @endforeach
    </tr>
  </thead>
  <tbody>
    @foreach ($rows as $row)
      <tr>
        @foreach ($row as $index => $cell)
          @php
            $isFirst = $index === 0;
            $isLast = $index === count($row) - 1;
            $style = $isFirst ? 'width: 7%;' : ($isLast ? 'width: 12%;' : '');
          @endphp
          <td style="{{ $style }}">{!! $cell !!}</td>
        @endforeach
      </tr>
    @endforeach
  </tbody>
</table>

@push('scripts')
  <script>
    $(document).ready(function () {
      $('#{{ $id }}').DataTable({
        order: [@json($order)],
        language: {
          search: "Поиск:",
          lengthMenu: "Показать _MENU_ записей",
          info: "Показано от _START_ до _END_ из _TOTAL_ записей",
          infoFiltered: "(отфильтровано из _MAX_ записей)",
          paginate: {
            first: "Первая",
            last: "Последняя",
            next: "След.",
            previous: "Пред."
          },
          zeroRecords: "Ничего не найдено"
        }
      });
    });
  </script>
@endpush
