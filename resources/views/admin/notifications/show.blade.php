@extends('layouts.admin')

@section('title', 'Notification.Show')

@section('content')
    <section class="forms-head-block admin">
      <div class="title-block">
        <div class="title-box">
          <p class="title">{{ ___('Notification details') }}</p>
        </div>
      </div>
    </section>

    <div class="form-input admin">
      <div class="input-group admin">
        <div class="input-box middle">
          <label class="input-lable">{{ ___('User ID') }}</label>
          <div class="input-text" style="display: flex; align-items: center; background: #f8fafc;">
            {{ $notification->notifiable_id }}
          </div>
        </div>
        <div class="input-box middle">
          <label class="input-lable">{{ ___('User name') }}</label>
          <div class="input-text" style="display: flex; align-items: center; background: #f8fafc;">
            {{ $notification->notifiable->name ?? 'Deleted user' }}
          </div>
        </div>
      </div>

      <div class="input-group admin">
        <div class="input-box middle">
          <label class="input-lable">{{ ___('Date') }}</label>
          <div class="input-text" style="display: flex; align-items: center; background: #f8fafc;">
            {{ $notification->created_at?->format('d.m.Y H:i') }}
          </div>
        </div>
        <div class="input-box middle">
          <label class="input-lable">{{ ___('Read At') }}</label>
          <div class="input-text" style="display: flex; align-items: center; background: #f8fafc;">
            {{ $notification->read_at ? $notification->read_at->format('d.m.Y H:i') : ___('Unread') }}
          </div>
        </div>
      </div>

      <div class="input-box admin">
        <label class="input-lable">{{ ___('Subject') }}</label>
        <div class="input-text" style="display: flex; align-items: center; background: #f8fafc;">
          {{ $notification->data['title'] ?? 'No subject' }}
        </div>
      </div>

      <div class="input-box admin">
        <label class="input-lable">{{ ___('Message') }}</label>
        <div class="input-text area" style="background: #f8fafc; min-height: 140px; padding: 12px; height: auto;">
          {!! $notification->data['message'] ?? '' !!}
        </div>
      </div>

      <div class="input-box admin" name="btns-box">
        <div class="input-group">
          @php
              $returnQuery = request()->getQueryString();
              $backUrl = route('admin.notifications.index') . ($returnQuery ? '?' . $returnQuery : '');
          @endphp
          <a class="btn-form cancel" href="{{ $backUrl }}">{{ ___('Back') }}</a>
        </div>
      </div>
    </div>
@endsection
