{{-- resources/views/components/author-bio-card.blade.php
     <x-author-bio-card :author-id="get_the_author_meta('ID')" /> --}}
@props(['authorId'])
@php
  $id = wp_unique_id('author-');
  $name = get_the_author_meta('display_name', $authorId);
  $bio = get_the_author_meta('description', $authorId);
@endphp

@if ($name && $bio)
  <aside aria-labelledby="{{ $id }}" {{ $attributes->class('mx-auto my-12 flex max-w-2xl flex-col gap-4 rounded-xl border border-slate-300 bg-white p-6 sm:flex-row') }}>
    {!! get_avatar($authorId, 96, '', sprintf(__('Portrait of %s', 'sage'), $name), ['class' => 'size-24 shrink-0 rounded-full']) !!}
    <div>
      <h2 id="{{ $id }}" class="text-xl font-bold text-slate-900">{{ $name }}</h2>
      <p class="mt-1 text-slate-700">{{ $bio }}</p>
      <a href="{!! esc_url(get_author_posts_url($authorId)) !!}" class="mt-2 inline-block py-2 font-semibold text-blue-700 underline underline-offset-4">{{ sprintf(__('More posts by %s', 'sage'), $name) }}</a>
    </div>
  </aside>
@endif
