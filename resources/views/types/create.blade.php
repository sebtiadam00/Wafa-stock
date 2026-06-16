@extends('layouts.app')

@section('title', __('messages.types.create_title'))

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h3 class="card-title">{{ __('messages.types.create_heading') }}</h3>

        <form action="{{ route('types.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nom_type" class="form-label">{{ __('messages.types.name_hint') }}</label>
                <input type="text" id="nom_type" name="nom_type" class="form-control" value="{{ old('nom_type') }}" required>
                @error('nom_type') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="seuil_alerte" class="form-label">{{ __('messages.types.threshold_hint') }}</label>
                <input type="number" id="seuil_alerte" name="seuil_alerte" class="form-control" value="{{ old('seuil_alerte', 50) }}" required min="0">
                @error('seuil_alerte') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="quantite_stock" class="form-label">{{ __('messages.types.initial_quantity') }}</label>
                <input type="number" id="quantite_stock" name="quantite_stock" class="form-control" value="{{ old('quantite_stock', 0) }}" min="0">
                <small style="color:var(--color-text-muted);">{{ __('messages.types.initial_quantity_hint') }}</small>
                @error('quantite_stock') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex justify-between mt-4">
                <a href="{{ route('types.index') }}" class="btn btn-outline">{{ __('messages.common.cancel') }}</a>
                <button type="submit" class="btn btn-primary">{{ __('messages.common.create') }}</button>
            </div>
        </form>
    </div>
@endsection
