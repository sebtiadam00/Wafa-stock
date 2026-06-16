@extends('layouts.app')

@section('title', __('messages.types.edit_title'))

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h3 class="card-title">{{ __('messages.types.edit_heading', ['name' => $type->nom_type]) }}</h3>

        <form action="{{ route('types.update', $type) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nom_type" class="form-label">{{ __('messages.types.type_name') }}</label>
                <input type="text" id="nom_type" name="nom_type" class="form-control" value="{{ old('nom_type', $type->nom_type) }}" required>
                @error('nom_type') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="seuil_alerte" class="form-label">{{ __('messages.types.alert_threshold') }}</label>
                <input type="number" id="seuil_alerte" name="seuil_alerte" class="form-control" value="{{ old('seuil_alerte', $type->seuil_alerte) }}" required min="0">
                @error('seuil_alerte') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex justify-between mt-4">
                <a href="{{ route('types.index') }}" class="btn btn-outline">{{ __('messages.common.cancel') }}</a>
                <button type="submit" class="btn btn-primary">{{ __('messages.common.update') }}</button>
            </div>
        </form>
    </div>
@endsection
