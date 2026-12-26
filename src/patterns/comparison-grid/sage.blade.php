{{-- resources/views/components/comparison-grid.blade.php
     $options = [['name' => '', 'points' => []]] --}}
@props(['title', 'options' => []])
@php($id = wp_unique_id('compare-'))

<section aria-labelledby="{{ $id }}" {{ $attributes->class('mx-auto max-w-5xl px-4 py-12') }}>
  <h2 id="{{ $id }}" class="text-3xl font-bold tracking-tight text-slate-900">{{ $title }}</h2>
  <div class="mt-6 grid gap-4 md:grid-cols-2">
    @foreach ($options as $option)
      <div class="rounded-xl border border-slate-300 bg-white p-6">
        <h3 class="text-xl font-bold text-slate-900">{{ $option['name'] }}</h3>
        <ul class="mt-3 list-disc space-y-1 pl-5 text-slate-700">
          @foreach ($option['points'] ?? [] as $point)
            <li>{{ $point }}</li>
          @endforeach
        </ul>
      </div>
    @endforeach
  </div>
</section>
