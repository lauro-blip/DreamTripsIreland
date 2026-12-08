{{-- Toolbar for the visual editor (Alpine component "rte"). --}}
<div class="mb-1 flex flex-wrap items-center gap-1 rounded-lg border border-line bg-sand/60 p-1 text-sm" x-show="! source">
    <select class="rounded border border-line bg-white px-1.5 py-1" aria-label="Text style" @change="block($event.target.value); $event.target.value = ''">
        <option value="">Style</option><option value="p">Paragraph</option><option value="h2">Heading</option><option value="h3">Sub-heading</option><option value="h4">Small heading</option>
    </select>
    <button type="button" class="rte-btn font-bold" title="Bold" @click="cmd('bold')">B</button>
    <button type="button" class="rte-btn italic" title="Italic" @click="cmd('italic')">I</button>
    <button type="button" class="rte-btn" title="Bulleted list" @click="cmd('insertUnorderedList')">&bull; List</button>
    <button type="button" class="rte-btn" title="Numbered list" @click="cmd('insertOrderedList')">1. List</button>
    <button type="button" class="rte-btn" title="Add link" @click="link()">Link</button>
    <button type="button" class="rte-btn" title="Remove formatting" @click="cmd('removeFormat')">Clear</button>
    <button type="button" class="rte-btn ml-auto" @click="toggleSource()">HTML code</button>
</div>
<div class="mb-1 flex justify-end" x-show="source"><button type="button" class="rte-btn" @click="toggleSource()">Back to visual editor</button></div>
