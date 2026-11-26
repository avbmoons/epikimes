@extends('layouts.admin')

@section('title', 'Guides')
@section('content')
  @include('admin.guides.' . app()->getLocale())  
@endsection

@push('js')
<script></script>
@endpush
