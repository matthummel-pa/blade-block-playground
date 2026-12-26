{{-- resources/views/components/hero-split.blade.php --}}
@props(['title', 'text', 'primary', 'secondary' => null, 'image'])
@php($id = wp_unique_id('hero-'))

<section aria-labelledby="{{ $id }}" {{ $attributes->class('mx-auto max-w-5xl px-4 py-12 grid items-center gap-8 md:grid-cols-2') }}>
  <div>
    <h2 id="{{ $id }}" class="text-4xl font-bold tracking-tight text-slate-900">{{ $title }}</h2>
    <p class="mt-4 text-lg text-slate-700">{{ $text }}</p>
    <div class="mt-6 flex flex-wrap gap-3">
      <a href="{!! esc_url($primary['url']) !!}" class="inline-flex min-h-12 items-center justify-center rounded-lg px-6 py-3 font-semibold focus-visible:outline-3 focus-visible:outline-offset-3 focus-visible:outline-blue-700 bg-blue-700 text-white hover:bg-blue-800">{{ $primary['label'] }}</a>
      @if ($secondary)
        <a href="{!! esc_url($secondary['url']) !!}" class="inline-flex min-h-12 items-center justify-center rounded-lg px-6 py-3 font-semibold focus-visible:outline-3 focus-visible:outline-offset-3 focus-visible:outline-blue-700 border-2 border-slate-500 text-slate-900 hover:bg-slate-100">{{ $secondary['label'] }}</a>
      @endif
    </div>
  </div>
  {{-- wp_get_attachment_image() adds srcset, sizes, width, height and the saved alt text. --}}
  {!! wp_get_attachment_image($image, 'large', false, ['class' => 'aspect-4/3 w-full rounded-xl object-cover']) !!}
</section>
