@extends('layouts.app')

@section('title', __('messages.dashboard.title'))

@section('content')

    @if($alerts->count() > 0)
        <div class="card" style="border-left: 4px solid var(--color-danger);">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <span style="font-size: 2rem;">⚠️</span>
                <div>
                    <h3 style="margin-bottom: 0.25rem; color: var(--color-danger);">{{ __('messages.dashboard.stock_alerts') }}</h3>
                    <p style="margin-bottom: 0;">{{ __('messages.dashboard.alerts_description') }}</p>
                </div>
            </div>

            <div class="mt-3">
                @foreach($alerts as $alert)
                    <div style="display: inline-block; background: rgba(220,53,69,0.1); padding: 0.5rem 1rem; border-radius: 0.5rem; margin-right: 0.5rem; margin-bottom: 0.5rem;">
                        <strong>{{ $alert->nom_type }}</strong> : {{ $alert->quantite_stock }} {{ __('messages.dashboard.remaining') }} ({{ __('messages.dashboard.threshold') }}: {{ $alert->seuil_alerte }})
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid grid-cols-3 gap-3 mb-4">
        <div class="card interactive">
            <h4 style="color: var(--color-text-muted);">{{ __('messages.dashboard.total_stock') }}</h4>
            <div style="font-size: 2.5rem; font-weight: 700; color: var(--color-primary);">
                {{ number_format($totalStock, 0, ',', ' ') }}
            </div>
        </div>

        <div class="card interactive">
            <h4 style="color: var(--color-text-muted);">{{ __('messages.dashboard.types_count') }}</h4>
            <div style="font-size: 2.5rem; font-weight: 700;">
                {{ $types->count() }}
            </div>
        </div>

        <div class="card interactive">
            <h4 style="color: var(--color-text-muted);">{{ __('messages.dashboard.active_alerts') }}</h4>
            <div style="font-size: 2.5rem; font-weight: 700; color: {{ $alerts->count() > 0 ? 'var(--color-danger)' : 'var(--color-success)' }};">
                {{ $alerts->count() }}
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-3">
        <div class="card">
            <h3 class="card-title">{{ __('messages.dashboard.stock_status') }}</h3>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('messages.common.type') }}</th>
                            <th>{{ __('messages.common.quantity') }}</th>
                            <th>{{ __('messages.common.status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($types as $type)
                            <tr>
                                <td>{{ $type->nom_type }}</td>
                                <td><strong>{{ $type->quantite_stock }}</strong></td>
                                <td>
                                    @if($type->quantite_stock <= $type->seuil_alerte)
                                        <span class="badge badge-danger">{{ __('messages.dashboard.critical') }}</span>
                                    @elseif($type->quantite_stock <= $type->seuil_alerte * 1.5)
                                        <span class="badge badge-warning">{{ __('messages.dashboard.watch') }}</span>
                                    @else
                                        <span class="badge badge-success">{{ __('messages.dashboard.normal') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">{{ __('messages.dashboard.no_types') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h3 class="card-title">{{ __('messages.dashboard.recent_movements') }}</h3>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('messages.common.date') }}</th>
                            <th>{{ __('messages.common.type') }}</th>
                            <th>{{ __('messages.dashboard.movement') }}</th>
                            <th>{{ __('messages.dashboard.qty') }}</th>
                            <th>{{ __('messages.common.user') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentMovements as $mvt)
                            <tr>
                                <td>{{ $mvt->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $mvt->typeAttestation->nom_type ?? __('messages.common.na') }}</td>
                                <td>
                                    @if($mvt->type_mouvement == 'ENTREE')
                                        <span class="badge badge-success">{{ __('messages.dashboard.entry') }}</span>
                                    @else
                                        <span class="badge badge-warning">{{ __('messages.dashboard.exit') }}</span>
                                    @endif
                                </td>
                                <td><strong>{{ $mvt->quantite }}</strong></td>
                                <td>{{ $mvt->user->name ?? __('messages.common.na') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">{{ __('messages.dashboard.no_movements') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
