{{-- resources/views/components/testimonial-strip.blade.php
     $quotes = [['text' => '', 'name' => '']] — real, approved quotes only --}}
@props(['title', 'quotes' => []])
@php($id = wp_unique_id('quotes-'))

{{-- Prints nothing when there are no real quotes yet. --}}
@if ($quotes)
  <section aria-labelledby="{{ $id }}" {{ $attributes->class('mx-auto max-w-5xl px-4 py-12') }}>
    <h2 id="{{ $id }}" class="text-3xl font-bold tracking-tight text-slate-900">{{ $title }}</h2>
    <div class="mt-6 grid gap-4 md:grid-cols-3">
      @foreach ($quotes as $quote)
        <figure class="rounded-xl border border-slate-300 bg-white p-6">
          <blockquote class="text-slate-800"><p>{{ $quote['text'] }}</p></blockquote>
          <figcaption class="mt-3 font-semibold text-slate-900">{{ $quote['name'] }}</figcaption>
        </figure>
      @endforeach
    </div>
  </section>
@endif
