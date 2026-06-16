@extends('layouts.app')

@section('title', __('messages.types.title'))

@section('content')
    <div class="card">
        <div class="d-flex justify-between align-center mb-4" style="border-bottom: 1px solid var(--color-border); padding-bottom: 1rem;">
            <h3 style="margin: 0;">{{ __('messages.types.list') }}</h3>
            <a href="{{ route('types.create') }}" class="btn btn-primary">{{ __('messages.types.new') }}</a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('messages.types.type_name') }}</th>
                        <th>{{ __('messages.types.stock_quantity') }}</th>
                        <th>{{ __('messages.types.alert_threshold') }}</th>
                        <th>{{ __('messages.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($types as $type)
                        <tr>
                            <td><strong>{{ $type->nom_type }}</strong></td>
                            <td>
                                @if($type->quantite_stock <= $type->seuil_alerte)
                                    <span style="color: var(--color-danger); font-weight: bold;">{{ $type->quantite_stock }} ⚠️</span>
                                @else
                                    <span style="color: var(--color-success); font-weight: bold;">{{ $type->quantite_stock }}</span>
                                @endif
                            </td>
                            <td>{{ $type->seuil_alerte }}</td>
                            <td>
                                <a href="{{ route('types.edit', $type) }}" class="btn btn-outline" style="padding: 0.3rem 0.6rem; font-size: 0.85rem;">{{ __('messages.common.edit') }}</a>
                                <form action="{{ route('types.destroy', $type) }}" method="POST" style="display:inline;" onsubmit="return confirm('{{ __('messages.types.confirm_delete') }}');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.3rem 0.6rem; font-size: 0.85rem;">{{ __('messages.common.delete') }}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">{{ __('messages.types.no_types') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
