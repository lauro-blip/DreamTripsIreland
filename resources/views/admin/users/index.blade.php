@extends('admin.layout')
@section('title', 'Admin users')
@section('actions')<x-admin.button :href="route('admin.users.create')" variant="secondary">Add new</x-admin.button>@endsection

@section('content')
<div class="overflow-x-auto rounded-xl border border-line bg-white">
    <table class="w-full text-sm">
        <thead class="bg-sand text-left"><tr><th class="p-3">Name</th><th class="p-3">Email</th><th class="p-3">Role</th><th class="hidden p-3 md:table-cell">Last sign-in</th><th class="p-3 text-right">Actions</th></tr></thead>
        <tbody>
        @foreach ($users as $u)
            <tr class="border-t border-line {{ $u->is_active ? '' : 'opacity-60' }}">
                <td class="p-3">{{ $u->name }} @unless ($u->is_active)<span class="ml-1 rounded-full bg-sand px-2 py-0.5 text-xs">inactive</span>@endunless</td>
                <td class="p-3">{{ $u->email }}</td>
                <td class="p-3"><span class="rounded-full bg-brand-soft px-2.5 py-0.5 text-xs font-semibold text-brand">{{ $u->role_label }}</span></td>
                <td class="hidden p-3 md:table-cell">{{ $u->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                <td class="p-3">
                    <div class="flex flex-wrap items-center gap-2 md:justify-end">
                        <a class="rounded bg-brand px-3 py-1 text-white" href="{{ route('admin.users.edit', $u) }}">Edit</a>
                        @if ($u->id !== auth('admin')->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" data-confirm="Delete {{ $u->name }}'s account?">@csrf @method('DELETE')<button class="rounded border border-red-300 px-3 py-1 text-red-800">Delete</button></form>
                        @endif
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<section class="mt-6 max-w-3xl rounded-xl border border-line bg-white p-5 text-sm">
    <h2 class="font-display text-xl">Roles</h2>
    <ul class="mt-2 space-y-1 text-muted">@foreach (\App\Support\Roles::ROLES as [$label, $desc])<li><b class="text-ink">{{ $label }}</b>: {{ $desc }}</li>@endforeach</ul>
</section>
@endsection
