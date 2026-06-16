@extends('layouts.app')

@section('title', __('messages.stocks.create_title'))

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h3 class="card-title">{{ __('messages.stocks.new_batch') }}</h3>

        <form action="{{ route('stocks.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="type_attestation_id" class="form-label">{{ __('messages.stocks.certification_type_label') }}</label>
                <select id="type_attestation_id" name="type_attestation_id" class="form-control" required>
                    <option value="">{{ __('messages.common.select_type') }}</option>
                    @foreach($types as $type)
                        <option value="{{ $type->id }}" {{ old('type_attestation_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->nom_type }}
                        </option>
                    @endforeach
                </select>
                @error('type_attestation_id') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="numero_serie_debut" class="form-label">{{ __('messages.stocks.serial_start_digits') }}</label>
                <input type="number" id="numero_serie_debut" name="numero_serie_debut" class="form-control" value="{{ old('numero_serie_debut') }}" required min="0">
                @error('numero_serie_debut') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="numero_serie_fin" class="form-label">{{ __('messages.stocks.serial_end_digits') }}</label>
                <input type="number" id="numero_serie_fin" name="numero_serie_fin" class="form-control" value="{{ old('numero_serie_fin') }}" required min="0">
                <small style="color:var(--color-text-muted);">{{ __('messages.stocks.auto_quantity_hint') }}</small>
                @error('numero_serie_fin') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex justify-between mt-4">
                <a href="{{ route('stocks.index') }}" class="btn btn-outline">{{ __('messages.common.cancel') }}</a>
                <button type="submit" class="btn btn-primary">{{ __('messages.stocks.save_batch') }}</button>
            </div>
        </form>
    </div>
@endsection
