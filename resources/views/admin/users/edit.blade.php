@extends('layouts.admin')

@section('title', 'User.Edit')

@section('content')

    <section class="forms-head-block admin">
      <div class="title-block">
        <div class="title-box">
          <p class="title">{{ ___('User edit')}}</p>
        </div>
      </div>
    </section>
    @if ($errors->any())
      @foreach ($errors->all() as $error)
        <x-alert type="danger" :message="$error"></x-alert>        
      @endforeach        
    @endif
    @if (session('error'))
      <x-alert type="danger" :message="session('error')"></x-alert>
    @endif

    <form method="post" action="{{ route('admin.users.update', ['user' => $user]) }}" class="form-input admin" enctype="multipart/form-data">
      @csrf
      @method('put')

      <input type="hidden" name="return_query" value="{{ old('return_query', request()->getQueryString()) }}">

      <div class="input-box admin" name="is-admin">
        <div class="input-group">
          <div class="input-box mini" name="status-box" style="margin-left: 0;">
            <label for="is_admin" class="input-lable">{{ ___('IsAdmin')}}</label>            
            <select class="input-text" name="is_admin" id="is_admin">
              @foreach ($isAdmins as $isAdmin)
              @php
                  $val = $isAdmin instanceof \App\Enums\UserRole ? $isAdmin->value : $isAdmin;
                  $dbVal = $user->is_admin instanceof \App\Enums\UserRole ? $user->is_admin->value : $user->is_admin;
              @endphp
                 {{-- <option @if($user->is_admin === $isAdmin) selected @endif>{{ $isAdmin }}</option>  --}}
                 <option value="{{ $val}}" @selected(old('is_admin', $dbVal) == $val)>{{ $val }}</option>
              @endforeach              
            </select>
          </div>
          <div class="input-box mini edit" name="id-box">
            <label for="id-field" class="input-lable">ID#</label>
            <input type="text" class="input-text notread" name="id-field" id="id-field" value="{{ $user->id }}" readonly>            
          </div>
        </div>
      </div>
      <div class="input-box admin" name="name-box">
        <label for="name" class="input-lable">{{ ___('Name')}}</label>            
        <input type="text" class="input-text" name="name" id="name" value="{{ old('name', $user->name) }}" @error('name') is-invalid @enderror>              
      </div>
      <div class="input-box admin" name="email-box">
        <label for="email" class="input-lable">{{ ___('E-mail')}}</label>            
        <input type="email" class="input-text" name="email" id="email" value="{{ old('email', $user->email) }}" @error('email') is-invalid @enderror>              
      </div>
      <div class="input-box admin" name="password-box" style="height: fit-content">
        <div class="input-group" >
          <div class="input-box admin" name="input-password-box">
            <label for="password" class="input-lable">{{ ___('Password')}}</label> 
            {{-- <div class="password-add" style="display: flex; gap: 8px; align-items:center;"> --}}
            <div class="password-add" >
              <input type="text" class="input-text" name="password" id="password" autocomplete="new-password" @error('password') is-invalid @enderror> 
              {{-- <button type="button" id="copy-password-btn" style="padding: 8px 12px; cursor: pointer;">{{___('Copy')}}</button> --}}
              <button type="button" id="copy-password-btn" style="border: none; background: none;" title="{{ ___('Copy password')}}">
                <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M12 9.75H21C22.2426 9.75 23.25 10.7574 23.25 12V27C23.25 28.2426 22.2426 29.25 21 29.25H12C10.7574 29.25 9.75 28.2426 9.75 27V12C9.75 10.7574 10.7574 9.75 12 9.75Z" stroke="#453B3A"/>
                  <path d="M12.75 9C12.75 8.40326 12.9871 7.83097 13.409 7.40901C13.831 6.98705 14.4033 6.75 15 6.75H24C24.5967 6.75 25.169 6.98705 25.591 7.40901C26.0129 7.83097 26.25 8.40326 26.25 9V24C26.25 24.5967 26.0129 25.169 25.591 25.591C25.169 26.0129 24.5967 26.25 24 26.25" stroke="#453B3A"/>
                </svg>  
              </button>             
            </div>                         
          </div>
          <div class="input-box middle" name="regenerate-password-box" style="margin-right: 0; justify-content: center;">
            <label for="regenerate_password" class="input-lable" style="text-align: center; font-size: 14px;">{{ ___('Generate random password')}}</label>            
            <input type="checkbox" class="input-text" name="regenerate_password" id="regenerate_password" value="1" @error('regenerate_password') is-invalid @enderror>              
          </div>
        </div>
            
      </div>
      <div class="input-box admin" name="btns-box">
        <div class="input-group">
          <button type="submit" class="btn-form">{{ ___('Save & close')}}</button>          
          <button type="reset" class="btn-form cancel">{{ ___('Clear')}}</button> 
          @php
              $returnQuery = old('return_query', request()->getQueryString());
              $cancelUrl = route('admin.users.index') . ($returnQuery ? '?' . $returnQuery : '');
          @endphp
          {{-- <a class="btn-form cancel" href="{{ route('admin.users.index') }}">{{ ___('Cancel')}}</a>  --}}
          <a class="btn-form cancel" href="{{ $cancelUrl }}">{{ ___('Cancel')}}</a>      
        </div>
      </div> 
      @error('name', 'email', 'password')
          <div class="alert alert-danger">{{ $message }}</div>
      @enderror
    </form>
    
@endsection

@push('js')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const checkbox = document.getElementById('regenerate_password');
      const passwordInput = document.getElementById('password');
      const copyBtn = document.getElementById('copy-password-btn');

      function generatePassword() {
        const lower = 'abcdefghijklmnopqrstuvwxyz';
        const upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        const numbers = '0123456789';
        const symbols = '!@#$%^&*()-_=+[]{}|;:,.<>?';
        const all = lower + upper + numbers + symbols;

        let password = [
          lower[Math.floor(Math.random()*lower.length)],
          upper[Math.floor(Math.random()*upper.length)],
          numbers[Math.floor(Math.random()*numbers.length)],
          symbols[Math.floor(Math.random()*symbols.length)]
        ];

        const values = new Uint32Array(8);
        window.crypto.getRandomValues(values);
        for (let i=0; i<8; i++) {
          password.push(all[values[i] % all.length]);
        }
        return password.sort(() => Math.random() - 0.5).join('');
      }

      checkbox.addEventListener('change', function () {
        passwordInput.value = this.checked ? generatePassword() : '';
      });

      copyBtn.addEventListener('click', function () {
        if (!passwordInput.value) return;
        navigator.clipboard.writeText(passwordInput.value).then(() => {
          const orig = copyBtn.innerText;
          copyBtn.innerText = '✓';
          setTimeout(() => copyBtn.innerText = orig, 1500);
        });
      });
    });
  </script>
@endpush
