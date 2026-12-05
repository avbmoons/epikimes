@extends('layouts.admin')

@section('title', 'Category.Create')

@section('content')

    <section class="forms-head-block admin">
      <div class="title-block">
        <div class="title-box">
          <p class="title">{{ ___('Category create')}}</p>
        </div>
      </div>
    </section>
    @if ($errors->any())
      @foreach ($errors->all() as $error)
        <x-alert type="danger" :message="$error"></x-alert>        
      @endforeach        
    @endif
    <form method="post" action="{{ route('admin.categories.store') }}" class="form-input admin">
      @csrf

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
      <div class="input-box" name="image-box">
        <div class="input-group">
          {{-- <div class="input-box mini" name="code-box">
            <label for="code" class="input-lable">Code</label>
            <input type="number" class="input-text" name="code" id="code" value="{{ old('code') }}" @error('code') is-invalid @enderror>            
          </div> --}}
          <div class="input-box mini" name="status-box">
            <label for="status" class="input-lable">{{ ___('Status')}}</label>            
            <select class="input-text" name="status" id="status">
              @foreach ($statuses as $status)
                 <option @if(old('status') === $status) selected @endif>{{ $status }}</option> 
              @endforeach              
            </select>
          </div>
        </div>
      </div>
      <div class="input-box" name="btns-box">
        <div class="input-group">
          <button type="submit" class="btn-form">{{ ___('Save & close')}}</button>          
          <button type="reset" class="btn-form cancel">{{ ___('Clear')}}</button> 
          <a class="btn-form cancel" href="{{ route('admin.categories.index') }}">{{ ___('Cancel')}}</a>       
        </div>
      </div> 
      @error('title')
          <div class="alert alert-danger">{{ $message }}</div>
      @enderror
    </form>
    
@endsection
    



