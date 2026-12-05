@extends('layouts.admin')

@section('title', 'Item.Create')

@section('content')

    <section class="forms-head-block admin">
      <div class="title-block">
        <div class="title-box">
          <p class="title">{{ ___('Item create')}}</p>
        </div>
      </div>
    </section>
    @if ($errors->any())
      @foreach ($errors->all() as $error)
        <x-alert type="danger" :message="$error"></x-alert>        
      @endforeach        
    @endif
    <form method="post" action="{{ route('admin.catalog.store') }}" class="form-input admin" enctype="multipart/form-data">
      @csrf

      <x-admin.gallery :existing-files="$existingFiles" />

      {{-- <div class="input-box admin" name="btns-box" >
        <label for="picture" class="input-lable">{{ ___('Image')}}</label>
        <div class="input-group admin" >
          <div class="input-box file-button" name="file-box" style="margin-bottom: 0; height: calc(3*$input-height); justify-content: center;">
            <label for="image" class="input-lable file-label" style="width: 45%;">{{ ___('Select file')}}</label>
            <input type="file" class="input-text file-input" name="image" id="image" accept="image/*" required onchange="previewImage(event)" style="height: 60px;">@error('image')<span class="error">{{ $message }}</span> @enderror
            <span class="file-name" id="file-name">{{ ___('File not selected')}}</span>
          </div>
          <div class="input-box" name="preview-box" style="margin-bottom: 0; height: calc(3*$input-height); justify-content: center;">
            <img class="image-preview" id="image-preview" src="#" alt="{{ ___('Preview')}}">
          </div>
        </div>
      </div>       --}}

      <div class="input-group admin">
        <div class="input-box middle" name="title-box">
          <label for="title" class="input-lable">{{ ___('Title')}}</label>            
          <input type="text" class="input-text" name="title" id="title" value="{{ old('title') }}" @error('title') is-invalid @enderror>              
        </div>
        <div class="input-box middle" name="title-ru-box">
          <label for="title_ru" class="input-lable">{{ ___('Title RU')}}</label>            
          <input type="text" class="input-text" name="title_ru" id="title_ru" value="{{ old('title_ru') }}" @error('title_ru') is-invalid @enderror>              
        </div>
      </div>
      <div class="input-box admin" name="description-box">
        <label for="description" class="input-lable">{{ ___('Description')}}</label>
        <textarea class="input-text area editor" name="description" id="description">{{ old('description') }}</textarea>            
      </div>
      <div class="input-box admin" name="description-ru-box">
        <label for="description_ru" class="input-lable">{{ ___('Description RU')}}</label>
        <textarea class="input-text area editor" name="description_ru" id="description_ru">{{ old('description_ru') }}</textarea>            
      </div>
      <div class="input-group admin">
        <div class="input-box middle" name="category-box">
          <label class="input-lable" for="category_id">{{ ___('Category')}}</label>
          <select class="input-text" name="category_id" id="category_id" @error('category_id') is-invalid @enderror>
            <option value="0">--{{ ___('Select category')}}--</option>
            @foreach ($categories as $category)
              <option @if ((int) old('category_id') === $category->id) selected @endif value="{{ $category->id }}">{{ $category->title }}</option>
            @endforeach
          </select>
          @error('category_id') @enderror
        </div>
        <div class="input-box middle" name="colors-box">
          <label class="input-lable" for="color_ids">{{ ___('Colors')}}</label>
          <select class="input-text multiple" name="color_ids[]" id="color_ids" @error('color_ids[]') is-invalid @enderror multiple>
            <option value="0">--{{ ___('Select colors')}}--</option>
            @foreach ($colors as $color)
              <option @if ((int) old('color_id') === $color->id) selected @endif value="{{ $color->id }}">{{ $color->title }}</option>
            @endforeach
          </select>
          @error('color_ids') @enderror
        </div>
      </div>
      <div class="input-group admin">
        <div class="input-box middle" name="size-box">
          <label for="size" class="input-lable">{{ ___('Size')}}</label>            
          <input type="text" class="input-text" name="size" id="size" value="{{ old('size') }}" placeholder="20x20 cm (for example)" @error('size') is-invalid @enderror>              
        </div>
        <div class="input-box middle" name="year-box">
          <label for="itemYear" class="input-lable">{{ ___('Year')}}</label>            
          <input type="number" class="input-text" name="year" id="itemYear" value="{{ old('year') }}" placeholder="2026 (for example)" @error('year') is-invalid @enderror>              
        </div> 
      </div>
      <div class="input-group admin">
        <div class="input-box middle" name="cost-box">
          <label for="cost" class="input-lable">{{ ___('Cost')}}</label>            
          <input type="number" class="input-text" name="cost" id="cost" step="0.01" min="0" value="{{ old('cost') }}" placeholder="0.00" @error('cost') is-invalid @enderror>              
        </div>
        <div class="input-box middle" name="currency-box">
          <label for="currency" class="input-lable">{{ ___('Currency')}}</label>
          <select class="input-text" name="currency" id="currency">
              @foreach ($currency as $curr => $symbol)
                 {{-- <option @if(old('currency') === $curr) selected @endif>{{ $curr }}</option>  --}}
                 <option value="{{ $curr }}" @selected(old('currency') === $curr)>{{ $symbol }}</option>
              @endforeach              
          </select>            
          {{-- <input type="number" class="input-text" name="currency" id="itemCurrency" value="{{ old('year') }}" @error('year') is-invalid @enderror>               --}}
        </div> 
      </div>
      <div class="input-box admin" name="image-box">
        <div class="input-group">
          <div class="input-box mini" name="status-box" style="margin-left: 0;">
            <label for="status" class="input-lable">{{ ___('Status')}}</label>            
            <select class="input-text" name="status" id="status">
              @foreach ($statuses as $status)
                 <option @if(old('status') === $status) selected @endif>{{ $status }}</option> 
              @endforeach              
            </select>
          </div>
          <div class="input-box mini" name="palette-box" style="margin-right: 0;">
            <label for="palette" class="input-lable">{{ ___('Palette')}}</label>            
            <select class="input-text" name="palette" id="palette">
              @foreach ($palettes as $palette)
                 <option @if(old('palette') === $palette) selected @endif>{{ $palette }}</option> 
              @endforeach              
            </select>
          </div>
          <div class="input-box mini" name="is-new-box" style="margin-right: 0;">
            <label for="is_new" class="input-lable" style="text-align: center;">{{ ___('Is New')}}</label>            
            <input type="checkbox" class="input-text" name="is_new" id="is_new" value="{{ old('is_new') }}" @error('is_new') is-invalid @enderror>              
          </div>
        </div>
      </div>
      <div class="input-box admin" name="btns-box">
        <div class="input-group">
          <button type="submit" class="btn-form">{{ ___('Save & close')}}</button>          
          <button type="reset" class="btn-form cancel">{{ ___('Clear')}}</button> 
          <a class="btn-form cancel" href="{{ route('admin.catalog.index') }}">{{ ___('Cancel')}}</a>       
        </div>
      </div> 
      @error('category_id', 'color_ids', 'theme_ids', 'num_enjoy', 'num_normal', 'num_worry')
          <div class="alert alert-danger">{{ $message }}</div>
      @enderror
    </form>
    
@endsection

@push('js')
    <script>
      function previewImage(event) {
        const input = event.target;
        const file = input.files[0];

        const preview = document.getElementById("image-preview");
        const fileNameSpan = document.getElementById("file-name");
        if (!file) {
          return;
        }

        fileNameSpan.textContent = file.name;

        const reader = new FileReader();

        reader.onload = function() {
          preview.src = reader.result;
          preview.style.display = 'block';
        }

          reader.readAsDataURL(file);
      }
    </script>
@endpush
