@extends('admin.layout')
@section('title', 'Admin users')
@section('heading', $user->exists ? 'Edit user' : 'New user')

@section('content')
<form method="POST" class="max-w-3xl space-y-5 rounded-xl border border-line bg-white p-6" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" autocomplete="off">
    @csrf
    @if ($user->exists) @method('PUT') @endif
    <x-admin.field name="name" label="Name" :value="$user->name" required id="u" />
    <x-admin.field name="email" type="email" label="Email (used to sign in)" :value="$user->email" required id="u" autocomplete="off" />
    <x-admin.field name="role" type="select" label="Role" id="u" :help="collect(\App\Support\Roles::ROLES)->map(fn ($r) => '<b>'.e($r[0]).'</b>: '.e($r[1]))->implode('<br>')">
        @foreach (\App\Support\Roles::options() as $k => $label)<option value="{{ $k }}" @selected(old('role', $user->role ?: 'admin') === $k)>{{ $label }}</option>@endforeach
    </x-admin.field>
    <x-admin.field name="password" type="password" :label="$user->exists ? 'Password (leave blank to keep the current one; minimum 12 characters)' : 'Password (minimum 12 characters)'" id="u" autocomplete="new-password" :required="! $user->exists" />
    <label class="flex items-center gap-3 text-sm"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" class="size-5 accent-brand" @checked(old('is_active', $user->is_active ?? true))> Active (can sign in)</label>
    <div class="flex gap-3 pt-2">
        <x-admin.button type="submit" variant="secondary">Save</x-admin.button>
        <x-admin.button :href="route('admin.users.index')" variant="outline">Cancel</x-admin.button>
    </div>
</form>
@endsection
