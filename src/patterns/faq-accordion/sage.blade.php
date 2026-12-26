{{-- resources/views/components/faq-accordion.blade.php
     $items = [['question' => '', 'answer' => '']] --}}
@props(['title', 'items' => []])
@php($id = wp_unique_id('faq-'))

@if ($items)
  <section aria-labelledby="{{ $id }}" {{ $attributes->class('mx-auto max-w-2xl px-4 py-12') }}>
    <h2 id="{{ $id }}" class="text-3xl font-bold tracking-tight text-slate-900">{{ $title }}</h2>
    <div class="mt-4 divide-y divide-slate-300 border-y border-slate-300">
      @foreach ($items as $item)
        <details>
          <summary class="cursor-pointer py-4 text-lg font-semibold text-slate-900 focus-visible:outline-3 focus-visible:outline-blue-700">{{ $item['question'] }}</summary>
          <div class="pb-4 text-slate-700">{!! wp_kses_post(wpautop($item['answer'])) !!}</div>
        </details>
      @endforeach
    </div>
  </section>
@endif
