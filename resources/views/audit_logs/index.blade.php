@extends('layouts.app')

@section('title', __('messages.audit.title'))

@section('content')
    <div class="card">
        <h3 class="card-title">{{ __('messages.audit.history') }}</h3>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('messages.audit.datetime') }}</th>
                        <th>{{ __('messages.common.user') }}</th>
                        <th>{{ __('messages.common.role') }}</th>
                        <th>{{ __('messages.audit.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td style="white-space: nowrap;">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                            <td><strong>{{ $log->user->name ?? __('messages.common.system') }}</strong></td>
                            <td>
                                @if($log->user)
                                    <span class="badge {{ $log->user->role === 'Administrateur' ? 'badge-primary' : '' }}" style="{{ $log->user->role !== 'Administrateur' ? 'background-color: var(--color-text-muted);' : '' }}">
                                        {{ __('messages.roles.' . $log->user->role) }}
                                    </span>
                                @else
                                    {{ __('messages.common.na') }}
                                @endif
                            </td>
                            <td>{{ $log->action }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">{{ __('messages.audit.no_logs') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $logs->links() }}
        </div>
    </div>
@endsection
