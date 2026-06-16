@extends('layouts.guest')

@section('content')
    <form method="POST" action="{{ route('login') }}">
        @csrf

        @if ($errors->any())
            <div class="mb-4" style="color: var(--color-danger); padding: 1rem; border: 1px solid var(--color-danger); border-radius: 0.375rem; background-color: rgba(220,53,69,0.05);">
                <strong>{{ __('messages.common.attention') }}</strong>
                <ul style="margin-top: 0.5rem; margin-left: 1.5rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-group">
            <label for="email" class="form-label">{{ __('messages.common.email') }}</label>
            <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus placeholder="{{ __('messages.auth.email_placeholder') }}">
        </div>

        <div class="form-group">
            <label for="password" class="form-label">{{ __('messages.common.password') }}</label>
            <input id="password" type="password" class="form-control" name="password" required>
        </div>

        <div class="form-group d-flex align-center gap-2 mb-4">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember" style="font-size: 0.9rem;">{{ __('messages.auth.remember') }}</label>
        </div>

        <div class="d-flex" style="justify-content: flex-end;">
            <button type="submit" class="btn btn-primary w-100" style="padding: 0.75rem;">
                {{ __('messages.auth.login') }}
            </button>
        </div>
    </form>
@endsection
