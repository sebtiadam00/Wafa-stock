@extends('layouts.app')

@section('title', __('messages.users.title'))

@section('content')
    <div class="card">
        <div class="d-flex justify-between align-center mb-4" style="border-bottom: 1px solid var(--color-border); padding-bottom: 1rem;">
            <h3 style="margin: 0;">{{ __('messages.users.list') }}</h3>
            <a href="{{ route('users.create') }}" class="btn btn-primary">{{ __('messages.users.new') }}</a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('messages.common.name') }}</th>
                        <th>{{ __('messages.common.email') }}</th>
                        <th>{{ __('messages.common.role') }}</th>
                        <th>{{ __('messages.users.creation_date') }}</th>
                        <th>{{ __('messages.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->role === 'Administrateur')
                                    <span class="badge badge-primary">{{ __('messages.roles.' . $user->role) }}</span>
                                @else
                                    <span class="badge" style="background-color: var(--color-text-muted);">{{ __('messages.roles.' . $user->role) }}</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-outline" style="padding: 0.3rem 0.6rem; font-size: 0.85rem;">{{ __('messages.common.edit') }}</a>
                                @if(auth()->id() !== $user->id)
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline;" onsubmit="return confirm('{{ __('messages.users.confirm_delete') }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" style="padding: 0.3rem 0.6rem; font-size: 0.85rem;">{{ __('messages.common.delete') }}</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
