{{-- resources/views/components/cta-banner.blade.php --}}
@props(['title', 'text' => '', 'url', 'label'])
@php($id = wp_unique_id('cta-'))

<section aria-labelledby="{{ $id }}" {{ $attributes->class('bg-slate-900 px-4 py-14 text-center') }}>
  <h2 id="{{ $id }}" class="text-3xl font-bold tracking-tight text-white">{{ $title }}</h2>
  @if ($text)
    <p class="mt-3 text-slate-200">{{ $text }}</p>
  @endif
  <a href="{!! esc_url($url) !!}" class="inline-flex min-h-12 items-center justify-center rounded-lg px-6 py-3 font-semibold focus-visible:outline-3 focus-visible:outline-offset-3 focus-visible:outline-white mt-6 bg-white text-slate-900 hover:bg-slate-200">{{ $label }}</a>
</section>
