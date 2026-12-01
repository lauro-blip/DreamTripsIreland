@extends('admin.layout')
@section('title', 'Homepage quiz')
@section('actions')<x-admin.button :href="route('admin.quiz.create')" variant="secondary">Add a step</x-admin.button>@endsection

@section('content')
<p class="mb-4 max-w-3xl text-sm text-muted">The questions in the homepage hero quiz (also on the info-page heroes), in order. The contact step is always last. "Saves to" shows where the answer is stored on the enquiry; custom answers appear under Quiz answers and in GoHighLevel / the Google Sheet.</p>
<div class="overflow-x-auto rounded-xl border border-line bg-white">
    <table class="w-full text-sm">
        <thead class="bg-sand text-left"><tr><th class="p-3">#</th><th class="p-3">Question</th><th class="p-3">Saves to</th><th class="p-3">Style</th><th class="p-3">Answers</th><th class="p-3 text-right">Actions</th></tr></thead>
        <tbody>
        @foreach ($steps as $s)
            <tr class="border-t border-line {{ $s->is_active ? '' : 'opacity-60' }}">
                <td class="p-3">{{ $loop->iteration }}</td>
                <td class="p-3">{{ $s->question }} @unless ($s->is_active)<span class="ml-1 rounded-full bg-sand px-2 py-0.5 text-xs">hidden</span>@endunless</td>
                <td class="p-3"><code class="text-xs">{{ $s->key }}</code><span class="block text-xs text-muted">{{ \App\Models\QuizStep::CORE_KEYS[$s->key] ?? 'Custom answer' }}</span></td>
                <td class="p-3">{{ \Illuminate\Support\Str::before(\App\Models\QuizStep::KINDS[$s->kind] ?? $s->kind, ' (') }}</td>
                <td class="p-3">{{ $s->kind === 'date' ? '—' : $s->options_count }}</td>
                <td class="p-3">
                    <div class="flex flex-wrap items-center gap-2 md:justify-end">
                        <form method="POST" action="{{ route('admin.quiz.move', [$s, 'up']) }}">@csrf<button class="rounded border border-line px-2 py-1 disabled:opacity-30" aria-label="Move up" @disabled($loop->first)>&uarr;</button></form>
                        <form method="POST" action="{{ route('admin.quiz.move', [$s, 'down']) }}">@csrf<button class="rounded border border-line px-2 py-1 disabled:opacity-30" aria-label="Move down" @disabled($loop->last)>&darr;</button></form>
                        <form method="POST" action="{{ route('admin.quiz.toggle', $s) }}">@csrf<button class="rounded border border-line px-3 py-1">{{ $s->is_active ? 'Hide' : 'Show' }}</button></form>
                        @if ($s->kind !== 'date')<a class="rounded border border-line px-3 py-1" href="{{ route('admin.quiz.options', $s) }}">Answers</a>@endif
                        <a class="rounded bg-brand px-3 py-1 text-white" href="{{ route('admin.quiz.edit', $s) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.quiz.destroy', $s) }}" data-confirm="Delete this step and its answers?">@csrf @method('DELETE')<button class="rounded border border-red-300 px-3 py-1 text-red-800">Delete</button></form>
                    </div>
                </td>
            </tr>
        @endforeach
        <tr class="border-t border-line bg-sand/30"><td class="p-3">{{ $steps->count() + 1 }}</td><td class="p-3" colspan="5">Your contact details (fixed: name, email, phone, special request, consent)</td></tr>
        </tbody>
    </table>
</div>
<form method="POST" action="{{ route('admin.quiz.reset') }}" class="mt-4" data-confirm="Replace all steps with the original quiz questions?">@csrf<button class="text-sm text-red-800 underline">Reset to the original quiz</button></form>
@endsection
