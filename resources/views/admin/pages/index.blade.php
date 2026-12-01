@extends('admin.layout')
@section('title', 'Pages')
@section('actions')
    <div x-data="{ o: false }" class="relative">
        <button type="button" class="inline-flex items-center justify-center gap-2 rounded-full bg-brand px-6 py-3 text-sm font-semibold text-white hover:bg-brand-dark" @click="o = ! o" :aria-expanded="o">New page</button>
        <div x-show="o" x-cloak @click.outside="o = false" class="absolute right-0 z-20 mt-2 w-80 rounded-xl border border-line bg-white p-2 shadow-lg">
            <p class="px-2 py-1 text-xs text-muted">Start from the layout of:</p>
            @foreach ($templates as $k => $label)
                <a href="{{ route('admin.pages.create', ['template' => $k]) }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-brand-soft">{{ $label }}</a>
            @endforeach
        </div>
    </div>
@endsection

@section('content')
<p class="mb-4 max-w-3xl text-sm text-muted">Edit the sections, text and photos of every page with a live preview. Packages, FAQs, testimonials and blog posts shown on pages are managed in their own screens. Every save keeps the previous version in the page's history.</p>
@foreach ($groups as $label => $list)
    @continue($list->isEmpty() && $label !== 'Your pages')
    <h2 class="mb-2 mt-6 text-2xl first:mt-0">{{ $label }}</h2>
    <div class="overflow-x-auto rounded-xl border border-line bg-white">
        <table class="w-full text-sm">
            <thead class="bg-sand text-left"><tr><th class="p-3">Page</th><th class="p-3">Address</th><th class="hidden p-3 md:table-cell">Layout</th><th class="p-3">Status</th><th class="hidden p-3 md:table-cell">Updated</th><th class="p-3 text-right">Actions</th></tr></thead>
            <tbody>
            @forelse ($list as $p)
                @php $url = $p->slug === 'home' ? '/' : '/'.$p->slug.'/'; @endphp
                <tr class="border-t border-line">
                    <td class="p-3"><a class="font-medium text-brand underline" href="{{ route('admin.pages.edit', $p) }}">{{ $p->title }}</a></td>
                    <td class="p-3"><a class="text-muted underline" href="{{ u($url) }}" target="_blank" rel="noopener">{{ $url }}</a></td>
                    <td class="hidden p-3 md:table-cell">{{ ucfirst($p->template) }}</td>
                    <td class="p-3">
                        <span class="rounded-full px-2.5 py-0.5 text-xs {{ $p->is_published ? 'bg-green-100 text-green-900' : 'bg-sand' }}">{{ $p->is_published ? 'Published' : 'Draft' }}</span>
                        @if ($p->noindex)<span class="ml-1 rounded-full bg-amber-100 px-2 py-0.5 text-xs text-amber-900">noindex</span>@endif
                    </td>
                    <td class="hidden p-3 md:table-cell">{{ $p->updated_at?->diffForHumans() }}</td>
                    <td class="p-3">
                        <div class="flex flex-wrap items-center gap-2 md:justify-end">
                            <a class="rounded bg-brand px-3 py-1 text-white" href="{{ route('admin.pages.edit', $p) }}">Edit</a>
                            @if ($p->slug !== 'home')
                                <form method="POST" action="{{ route('admin.pages.duplicate', $p) }}">@csrf<button class="rounded border border-line px-3 py-1">Duplicate</button></form>
                            @endif
                            @unless ($p->is_system)
                                <form method="POST" action="{{ route('admin.pages.destroy', $p) }}" data-confirm="Delete the page &quot;{{ $p->title }}&quot;? This cannot be undone.">@csrf @method('DELETE')<button class="rounded border border-red-300 px-3 py-1 text-red-800">Delete</button></form>
                            @endunless
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-6 text-center text-muted">No pages of your own yet. Use "New page", or duplicate a built-in page.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endforeach
@endsection
