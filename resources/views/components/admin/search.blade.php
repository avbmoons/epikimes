@props(['routeFirst', 'routeSecond'])

<form method="GET" action="{{ route($routeFirst) }}" class="search-block">
  {{-- save all current GET-parameters (search ect.), but reset only sort and page --}}
  @foreach (request()->except(['sort', 'page']) as $key => $value)
    @if (is_array($value))
      @foreach ($value as $subValue)
          <input type="hidden" name="{{ $key }}[]" value="{{ $subValue }}">
      @endforeach      
    @else
        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
    @endif      
  @endforeach

  <div class="search-box">
    <input type="text" name="search" class="input-search" id="searchLangs" placeholder="{{ ___('record search')}}..." value="{{ request('search') }}"/>

    {{-- Reset search , but save selected sorting --}}
    <a class="btn-search link" href="{{ request('sort') ? route($routeSecond, ['sort' => request('sort')]) : route($routeSecond) }}">&#10006;</a>
    <button type="submit" class="btn-search">


    {{-- <a class="btn-search link" href="{{ route($routeSecond) }}">&#10006;</a>
    <button type="submit" class="btn-search"> --}}
      {{-- <img src="{{ Vite::asset('public/assets/icons/icon-search.svg') }}" alt="search"> --}}
      <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M31.5 31.5L24.771 24.759M28.5 15.75C28.5 19.1315 27.1567 22.3745 24.7656 24.7656C22.3745 27.1567 19.1315 28.5 15.75 28.5C12.3685 28.5 9.12548 27.1567 6.73439 24.7656C4.3433 22.3745 3 19.1315 3 15.75C3 12.3685 4.3433 9.12548 6.73439 6.73439C9.12548 4.3433 12.3685 3 15.75 3C19.1315 3 22.3745 4.3433 24.7656 6.73439C27.1567 9.12548 28.5 12.3685 28.5 15.75Z" stroke="#453B3A" stroke-width="2" stroke-linecap="round"/>
      </svg>
    </button>            
  </div>
</form>