@extends('admin.layout')
@section('title', 'Homepage quiz')
@section('heading', $step->exists ? 'Edit quiz step' : 'New quiz step')

@section('content')
<form method="POST" class="max-w-3xl space-y-5 rounded-xl border border-line bg-white p-6" action="{{ $step->exists ? route('admin.quiz.update', $step) : route('admin.quiz.store') }}">
    @csrf
    @if ($step->exists) @method('PUT') @endif
    <x-admin.field name="question" label="Question" :value="$step->question" required id="q" />
    <x-admin.field name="help" label="Small help text under the question (optional)" :value="$step->help" id="q" />
    <div>
        <label for="q-key" class="mb-1 block text-sm font-medium">Saves the answer to</label>
        <input id="q-key" name="key" list="core-keys" value="{{ old('key', $step->key) }}" required pattern="[a-z0-9_]+" maxlength="40" class="w-full rounded-lg border border-line bg-white px-3 py-2.5 font-mono">
        <datalist id="core-keys">@foreach (\App\Models\QuizStep::CORE_KEYS as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</datalist>
        <p class="mt-1 text-xs text-muted">Pick a standard enquiry field ({{ implode(', ', array_keys(\App\Models\QuizStep::CORE_KEYS)) }}), or type a new short name (e.g. <code>budget</code>) to store a custom answer. Each name can be used once.</p>
        @error('key')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
    </div>
    <x-admin.field name="kind" type="select" label="Answer style" id="q">
        @foreach (\App\Models\QuizStep::KINDS as $k => $l)<option value="{{ $k }}" @selected(old('kind', $step->kind) === $k)>{{ $l }}</option>@endforeach
    </x-admin.field>
    <label class="flex items-center gap-3 text-sm"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" class="size-5 accent-brand" @checked(old('is_active', $step->is_active ?? true))> Show this step</label>
    <div class="flex gap-3 pt-2">
        <x-admin.button type="submit" variant="secondary">Save</x-admin.button>
        <x-admin.button :href="route('admin.quiz.index')" variant="outline">Cancel</x-admin.button>
    </div>
</form>
@endsection
