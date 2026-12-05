@extends('layouts.main')

@section('title', 'Catalog.item')
@section('content')

<div class="item-card-block" style="margin-top: 10px;">
  <div class="item-card-image-box">
    <a href="{{ route('catalog') }}" class="back-link">
      <svg width="62" height="62" viewBox="0 0 62 62" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path fill-rule="evenodd" clip-rule="evenodd" d="M2.58337 31C2.58337 46.6938 15.3063 59.4167 31 59.4167C46.6938 59.4167 59.4167 46.6938 59.4167 31C59.4167 15.3063 46.6938 2.58336 31 2.58336C15.3063 2.58336 2.58337 15.3063 2.58337 31ZM36.7015 39.5069C37.172 39.9942 37.4324 40.6467 37.4265 41.3241C37.4206 42.0014 37.149 42.6493 36.67 43.1283C36.191 43.6073 35.5431 43.879 34.8657 43.8848C34.1884 43.8907 33.5358 43.6303 33.0486 43.1598L22.7153 32.8264C22.231 32.342 21.9589 31.685 21.9589 31C21.9589 30.315 22.231 29.6581 22.7153 29.1736L33.0486 18.8403C33.5358 18.3697 34.1884 18.1093 34.8657 18.1152C35.5431 18.1211 36.191 18.3928 36.67 18.8717C37.149 19.3507 37.4206 19.9986 37.4265 20.676C37.4324 21.3533 37.172 22.0059 36.7015 22.4931L28.1945 31L36.7015 39.5069Z" fill="#d2d0cf"/>
      </svg>
    </a>
    {{-- <img src="{{ asset('storage/catalog/'.$item->file_path)}}" alt="image" class="item-card-image"> --}}
    <img src="{{ $item->cover_url }}" alt="{{ $item->title }}" class="item-card-image" id="js-main-card-image">
  </div>

  {{-- Thumbnails show if this object have more then one images --}}
  @if ($item->images->count() > 1)
      <div class="item-card-thumbnails">
        @foreach ($item->images as $image)
            <button type="button" class="item-card-thumb {{ $image->is_main ? 'is-active' : '' }}" data-src="{{ asset('storage/catalog/' . $image->file_path) }}">
              <img src="{{ asset('storage/catalog/' . $image->file_path) }}" alt="{{ $item->title }}" class="thumb-img">
            </button>
        @endforeach
      </div>
  @endif



  <div class="item-card-text-block">
    <div class="text-left">
      <p class="text-title">{{ $item->trans('title') }}</p>
      @if (isset($elements['cost_field']) && $elements['cost_field']->is_visible) 
        <p class="item-title cost" style="padding: 10px 0 10px 10px; color: {{ $elements['cost_field']->color }}">{{ $item->cost }}&nbsp;{{ $item->currency->symbol() }}</p>
      @endif
      <p class="text-series">{{ $item->categories?->trans('title') }}&nbsp;{{ ___('series') }}</p>
    </div>
    <div class="text-center">
      <div class="text-description">{!! $item->trans('description') !!}</div>
    </div>
    <div class="text-right">
      <p class="text-other">{{ ___($item->palette) }}</p>
      <p class="text-other">{{ $item->colors->map(fn($item) => $item->trans('title'))->implode(", ") }}</p>
      <p class="text-other">{{ $item->size }}</p>
      <p class="text-other">{{ $item->year }}</p>
    </div>
  </div>
</div>

@endsection

@push('js')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const mainImage = document.getElementById('js-main-card-image');
    const thumbs = document.querySelectorAll('.item-card-thumb');

    if (mainImage && thumbs.length) {
      thumbs.forEach((btn) => {
        btn.addEventListener('click', () => {
          mainImage.src = btn.dataset.src;
          thumbs.forEach((el) => el.classList.remove('is-active'));
          btn.classList.add('is-active');
        });
      });
    }
  });
</script>
@endpush