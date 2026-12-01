@extends('admin.layout')
@section('title', 'Quiz answers')
@section('heading', 'Answers: '.$step->question)
@section('actions')<x-admin.button :href="route('admin.quiz.index')" variant="outline">Back to steps</x-admin.button>@endsection

@section('content')
@php $core = \App\Models\QuizStep::CORE_KEYS[$step->key] ?? null; @endphp
<p class="mb-4 max-w-3xl text-sm text-muted">Label is what visitors see. Value is what is stored and sent to the CRM (leave blank to use the label). Pictures show on tile questions.@if ($core) This step fills the standard "{{ $core }}" field that the other forms also use, so keep the values consistent with them.@endif</p>
<datalist id="quiz-imgs">@foreach ($images as $p)<option value="{{ $p }}"></option>@endforeach</datalist>
<div class="space-y-3">
    @foreach ($step->options as $o)
        <div class="flex flex-wrap items-center gap-2 rounded-xl border border-line bg-white p-3 {{ $o->is_active ? '' : 'opacity-60' }}">
            @if ($o->icon)<img src="{{ img_url($o->icon) }}" alt="" class="size-10 rounded bg-sand object-contain">@else<span class="size-10 rounded bg-sand"></span>@endif
            <form method="POST" action="{{ route('admin.quiz.options.save', [$step, $o]) }}" class="flex flex-1 flex-wrap items-center gap-2">
                @csrf
                <input name="label" value="{{ $o->label }}" required aria-label="Label" class="min-w-40 flex-1 rounded border border-line px-2 py-1.5">
                <input name="value" value="{{ $o->value }}" aria-label="Value" class="w-44 rounded border border-line px-2 py-1.5">
                <input name="icon" value="{{ $o->icon }}" list="quiz-imgs" aria-label="Picture" placeholder="Picture (images/...webp)" class="w-64 rounded border border-line px-2 py-1.5 text-sm">
                <label class="text-sm"><input type="checkbox" name="is_active" value="1" @checked($o->is_active)> Active</label>
                <button class="rounded bg-brand px-3 py-1.5 text-white">Save</button>
            </form>
            <form method="POST" action="{{ route('admin.quiz.options.move', [$step, $o, 'up']) }}">@csrf<button class="rounded border border-line px-2 py-1" aria-label="Move up">&uarr;</button></form>
            <form method="POST" action="{{ route('admin.quiz.options.move', [$step, $o, 'down']) }}">@csrf<button class="rounded border border-line px-2 py-1" aria-label="Move down">&darr;</button></form>
            <form method="POST" action="{{ route('admin.quiz.options.delete', [$step, $o]) }}" data-confirm="Remove this answer?">@csrf @method('DELETE')<button class="rounded border border-red-300 px-2 py-1 text-red-800">Delete</button></form>
        </div>
    @endforeach
</div>

<h2 class="mb-2 mt-8 text-2xl">Add an answer</h2>
<form method="POST" action="{{ route('admin.quiz.options.save', $step) }}" class="flex flex-wrap items-center gap-2 rounded-xl border border-line bg-white p-3">
    @csrf
    <input name="label" required placeholder="Label" aria-label="Label" class="min-w-40 flex-1 rounded border border-line px-2 py-1.5">
    <input name="value" placeholder="Value (optional)" aria-label="Value" class="w-44 rounded border border-line px-2 py-1.5">
    <input name="icon" list="quiz-imgs" placeholder="Picture (images/...webp)" aria-label="Picture" class="w-64 rounded border border-line px-2 py-1.5 text-sm">
    <label class="text-sm"><input type="checkbox" name="is_active" value="1" checked> Active</label>
    <button class="rounded bg-brand px-3 py-1.5 text-white">Add</button>
</form>
<p class="mt-2 text-xs text-muted">New pictures: upload them in Admin &gt; Media first, then pick the path here.</p>
@endsection
