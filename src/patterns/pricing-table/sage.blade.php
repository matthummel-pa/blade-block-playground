{{-- resources/views/components/pricing-table.blade.php
     $plans = [['name' => '', 'price' => '', 'items' => [], 'url' => '']] --}}
@props(['title', 'plans' => []])
@php($id = wp_unique_id('pricing-'))

@if ($plans)
  <section aria-labelledby="{{ $id }}" {{ $attributes->class('mx-auto max-w-5xl px-4 py-12') }}>
    <h2 id="{{ $id }}" class="text-3xl font-bold tracking-tight text-slate-900">{{ $title }}</h2>
    <ul class="mt-6 grid gap-4 md:grid-cols-3">
      @foreach ($plans as $plan)
        <li class="flex flex-col rounded-xl border border-slate-300 bg-white p-6">
          <h3 class="text-xl font-bold text-slate-900">{{ $plan['name'] }}</h3>
          <p class="mt-2 text-slate-700"><span class="text-3xl font-bold text-slate-900">{{ $plan['price'] }}</span> {{ __('per month', 'sage') }}</p>
          <ul class="mt-4 mb-6 list-disc space-y-1 pl-5 text-slate-700">
            @foreach ($plan['items'] ?? [] as $item)
              <li>{{ $item }}</li>
            @endforeach
          </ul>
          <a href="{!! esc_url($plan['url']) !!}" class="inline-flex min-h-12 items-center justify-center rounded-lg px-6 py-3 font-semibold focus-visible:outline-3 focus-visible:outline-offset-3 focus-visible:outline-blue-700 bg-blue-700 text-white hover:bg-blue-800 mt-auto">{{ sprintf(__('Choose %s', 'sage'), $plan['name']) }}</a>
        </li>
      @endforeach
    </ul>
  </section>
@endif
