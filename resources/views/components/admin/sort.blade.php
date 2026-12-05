@props(['route', 'options' => [],]) 
{{-- the 'options' is the array sample ['value' => 'Label', ...] --}}

<form action="{{ route($route) }}" method="GET" class="catalog-sort">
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

  <div class="catalog-sort__wrapper">
    <select name="sort" class="catalog-sort__select" aria-label="{{ ___('Sort by') }}" onchange="this.form.submit()" id="sort-list">
      <option value="default" @selected(!request('sort') || request('sort') === 'default')>
        {{ ___('Sort: Default') }}
      </option>
      {{-- custom options for current page --}}
      @foreach ($options as $value => $label)
          <option value="{{ $value }}" @selected(request('sort') === $value)>
            {{ ___($label) }}
          </option>
      @endforeach
      {{-- general options for all pages --}}
      <option value="created_desc" @selected(request('sort') === 'created_desc')>
        {{ ___('Created: Newest first') }}
      </option>
      <option value="created_asc" @selected(request('sort') === 'created_asc')>
        {{ ___('Created: Oldest first') }}
      </option>
      <option value="updated_desc" @selected(request('sort') === 'updated_desc')>
        {{ ___('Updated: Newest first') }}
      </option>
      <option value="updated_asc" @selected(request('sort') === 'updated_asc')>
        {{ ___('Updated: Oldest first') }}
      </option>
    </select>
  </div>

</form>
