@extends('layouts.app')

@section('title', __('messages.users.create_title'))

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h3 class="card-title">{{ __('messages.users.create_heading') }}</h3>

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">{{ __('messages.users.full_name') }}</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="email" class="form-label">{{ __('messages.common.email') }}</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                @error('email') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">{{ __('messages.common.password') }}</label>
                <input type="password" id="password" name="password" class="form-control" required minlength="8">
                @error('password') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="role" class="form-label">{{ __('messages.common.role') }}</label>
                <select id="role" name="role" class="form-control" required>
                    <option value="">{{ __('messages.common.select_role') }}</option>
                    <option value="Administrateur" {{ old('role') == 'Administrateur' ? 'selected' : '' }}>{{ __('messages.roles.Administrateur') }}</option>
                    <option value="Agent d'Assurance" {{ old('role') == 'Agent d\'Assurance' ? 'selected' : '' }}>{{ __('messages.roles.Agent d\'Assurance') }}</option>
                </select>
                @error('role') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex justify-between mt-4">
                <a href="{{ route('users.index') }}" class="btn btn-outline">{{ __('messages.common.cancel') }}</a>
                <button type="submit" class="btn btn-primary">{{ __('messages.common.create') }}</button>
            </div>
        </form>
    </div>
@endsection
