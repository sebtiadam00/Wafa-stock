@extends('layouts.app')

@section('title', __('messages.stocks.index_title'))

@section('content')

    <div class="grid grid-cols-2 gap-3">
        <div class="card">
            <h3 class="card-title">{{ __('messages.stocks.current_status') }}</h3>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('messages.stocks.certification_type') }}</th>
                            <th>{{ __('messages.stocks.available_quantity') }}</th>
                            <th>{{ __('messages.common.status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($types as $type)
                            <tr>
                                <td>{{ $type->nom_type }}</td>
                                <td><strong style="font-size: 1.1rem;">{{ $type->quantite_stock }}</strong></td>
                                <td>
                                    @if($type->quantite_stock <= $type->seuil_alerte)
                                        <span class="badge badge-danger">{{ __('messages.stocks.critical_threshold', ['threshold' => $type->seuil_alerte]) }}</span>
                                    @else
                                        <span class="badge badge-success">{{ __('messages.stocks.ok') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">{{ __('messages.stocks.no_types') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h3 class="card-title">{{ __('messages.stocks.record_consumption') }}</h3>

            <form action="{{ route('stocks.consume') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="type_attestation_id" class="form-label">{{ __('messages.stocks.certification_type_label') }}</label>
                    <select id="type_attestation_id" name="type_attestation_id" class="form-control" required>
                        <option value="">{{ __('messages.common.select_type') }}</option>
                        @foreach($types as $type)
                            <option value="{{ $type->id }}" {{ old('type_attestation_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->nom_type }} ({{ __('messages.stocks.stock_label', ['count' => $type->quantite_stock]) }})
                            </option>
                        @endforeach
                    </select>
                    @error('type_attestation_id') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="form-group">
                        <label for="numero_serie_debut" class="form-label">{{ __('messages.stocks.serial_start') }}</label>
                        <input type="text" id="numero_serie_debut" name="numero_serie_debut" class="form-control" value="{{ old('numero_serie_debut') }}" required>
                        @error('numero_serie_debut') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="numero_serie_fin" class="form-label">{{ __('messages.stocks.serial_end') }}</label>
                        <input type="text" id="numero_serie_fin" name="numero_serie_fin" class="form-control" value="{{ old('numero_serie_fin') }}" required>
                        @error('numero_serie_fin') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="quantite" class="form-label">{{ __('messages.stocks.consumed_quantity') }}</label>
                    <input type="number" id="quantite" name="quantite" class="form-control" value="{{ old('quantite') }}" required min="1">
                    <small style="color:var(--color-text-muted);">{{ __('messages.stocks.quantity_hint') }}</small>
                    @error('quantite') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex" style="justify-content: flex-end; margin-top: 1.5rem;">
                    <button type="submit" class="btn btn-primary" style="background-color: var(--color-danger); border-color: var(--color-danger);">
                        {{ __('messages.stocks.record_exit') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection
