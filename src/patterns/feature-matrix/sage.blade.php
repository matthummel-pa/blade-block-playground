{{-- resources/views/components/feature-matrix.blade.php
     $columns = ['Basic', 'Plus']; $rows = [['label' => '', 'values' => [true, false]]] --}}
@props(['title', 'caption', 'columns' => [], 'rows' => []])
@php($id = wp_unique_id('matrix-'))

<section aria-labelledby="{{ $id }}" {{ $attributes->class('mx-auto max-w-2xl px-4 py-12') }}>
  <h2 id="{{ $id }}" class="text-3xl font-bold tracking-tight text-slate-900">{{ $title }}</h2>
  <div class="mt-6 overflow-x-auto" role="region" aria-labelledby="{{ $id }}-caption" tabindex="0">
    <table class="w-full border-collapse text-slate-800">
      <caption id="{{ $id }}-caption" class="pb-2 text-left text-slate-700">{{ $caption }}</caption>
      <thead class="bg-slate-900 text-white">
        <tr>
          <th scope="col" class="p-3 text-left">{{ __('Feature', 'sage') }}</th>
          @foreach ($columns as $column)
            <th scope="col" class="p-3 text-left">{{ $column }}</th>
          @endforeach
        </tr>
      </thead>
      <tbody>
        @foreach ($rows as $row)
          <tr>
            <th scope="row" class="border-b border-slate-300 p-3 text-left">{{ $row['label'] }}</th>
            @foreach ($row['values'] as $value)
              <td class="border-b border-slate-300 p-3 text-left">{{ $value ? __('Yes', 'sage') : __('No', 'sage') }}</td>
            @endforeach
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</section>
