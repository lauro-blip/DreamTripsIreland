{{-- Recursive content editor: renders every leaf of a page's content structure as a labelled field. --}}
@php
    use Illuminate\Support\Str;
    $label = is_int($key) ? '#'.($key + 1) : Str::headline((string) $key);
    $fieldName = 'content'.collect($path)->map(fn ($p) => '['.$p.']')->implode('');
    $fid = 'c_'.md5($fieldName);
@endphp
@if (is_array($value))
    @php
        $summary = $value['type'] ?? $value['heading'] ?? $value['title'] ?? $value['name'] ?? $value['question'] ?? null;
        $summary = is_string($summary) ? Str::limit(strip_tags(str_replace(['[[', ']]', '|'], ['', '', ' '], $summary)), 60) : null;
    @endphp
    <details class="a-block" @if ($depth === 0) open @endif>
        <summary>{{ $label }}@if ($summary) — <span style="font-weight:400">{{ Str::headline($summary) === $summary ? $summary : $summary }}</span>@endif</summary>
        <div style="margin-top:.75rem">
            @foreach ($value as $k => $v)
                @include('admin.pages._node', ['key' => $k, 'value' => $v, 'path' => array_merge($path, [$k]), 'depth' => $depth + 1])
            @endforeach
        </div>
    </details>
@elseif (is_bool($value))
    <div class="a-field">
        <input type="hidden" name="{{ $fieldName }}" value="0">
        <label class="a-check"><input type="checkbox" name="{{ $fieldName }}" value="1" @checked($value)> {{ $label }}</label>
    </div>
@elseif ($key === 'type' || $key === 'template' || $key === 'icon' || $key === 'form')
    {{-- structural keys are not edited here (use the advanced JSON editor) --}}
    <p class="a-help" style="margin:0 0 .5rem">{{ $label }}: <code>{{ $value }}</code></p>
@else
    @php $str = (string) $value; $isImg = preg_match('#\.(webp|jpe?g|png|gif|svg)$#i', $str); @endphp
    <div class="a-field">
        <label for="{{ $fid }}" style="font-weight:500">{{ $label }}</label>
        @if (is_int($value))
            <input type="number" id="{{ $fid }}" name="{{ $fieldName }}" value="{{ $value }}">
        @elseif (mb_strlen($str) > 90 || str_contains($str, "\n") || str_contains($str, '<'))
            <textarea id="{{ $fid }}" name="{{ $fieldName }}" rows="{{ min(12, max(3, intdiv(mb_strlen($str), 90) + 1)) }}">{{ $str }}</textarea>
        @else
            <div style="display:flex;gap:.75rem;align-items:center">
                @if ($isImg)<img class="a-thumb" style="width:72px;height:48px" src="{{ img_url($str) }}" alt="" loading="lazy">@endif
                <input type="text" id="{{ $fid }}" name="{{ $fieldName }}" value="{{ $str }}">
            </div>
        @endif
    </div>
@endif
