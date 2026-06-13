@props([
    'name' => 'content',
    'id' => null,
    'value' => '',
    'height' => 500,
    'placeholder' => __('Write content...'),
])

@php
    $textareaId = $id ?? $name;
@endphp

<div
    x-data="richEditor('{{ $textareaId }}')"
    x-init="init({{ json_encode($value) }})"
    class="rich-editor border border-border rounded-radius-lg overflow-hidden bg-surface"
>
    {{-- Toolbar --}}
    <div class="rich-editor-toolbar flex flex-wrap items-center gap-0.5 px-2 py-1.5 bg-surface-secondary border-b border-border select-none">
        <button type="button" @click="exec('undo')" class="editor-btn" title="{{ __('Undo') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
        </button>
        <button type="button" @click="exec('redo')" class="editor-btn" title="{{ __('Redo') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
        </button>

        <span class="w-px h-5 bg-border mx-1"></span>

        <button type="button" @click="exec('bold')" class="editor-btn font-bold" title="{{ __('Bold') }}">B</button>
        <button type="button" @click="exec('italic')" class="editor-btn italic" title="{{ __('Italic') }}">I</button>
        <button type="button" @click="exec('underline')" class="editor-btn underline" title="{{ __('Underline') }}">U</button>
        <button type="button" @click="exec('strikeThrough')" class="editor-btn line-through" title="{{ __('Strikethrough') }}">S</button>

        <span class="w-px h-5 bg-border mx-1"></span>

        <div class="relative" x-data="{ open: false }">
            <button type="button" @click="open = !open" @click.outside="open = false" class="editor-btn gap-1" title="{{ __('Heading') }}">
                <span x-text="headingLabel" class="text-xs">P</span>
                <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div x-show="open" x-cloak class="absolute top-full left-0 mt-1 w-36 bg-surface border border-border rounded-radius-lg shadow-lg z-50 py-1">
                <button type="button" @click="setHeading('p'); open = false" class="w-full text-left px-3 py-1.5 text-sm hover:bg-surface-secondary text-text-primary">{{ __('Paragraph') }}</button>
                <button type="button" @click="setHeading('h1'); open = false" class="w-full text-left px-3 py-1.5 text-sm hover:bg-surface-secondary text-text-primary text-lg font-bold">H1</button>
                <button type="button" @click="setHeading('h2'); open = false" class="w-full text-left px-3 py-1.5 text-sm hover:bg-surface-secondary text-text-primary text-base font-bold">H2</button>
                <button type="button" @click="setHeading('h3'); open = false" class="w-full text-left px-3 py-1.5 text-sm hover:bg-surface-secondary text-text-primary text-sm font-bold">H3</button>
                <button type="button" @click="setHeading('h4'); open = false" class="w-full text-left px-3 py-1.5 text-sm hover:bg-surface-secondary text-text-primary text-xs font-bold">H4</button>
            </div>
        </div>

        <span class="w-px h-5 bg-border mx-1"></span>

        <button type="button" @click="exec('insertUnorderedList')" class="editor-btn" title="{{ __('Bullet list') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
        </button>
        <button type="button" @click="exec('insertOrderedList')" class="editor-btn" title="{{ __('Numbered list') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><line x1="10" y1="6" x2="21" y2="6"/><line x1="10" y1="12" x2="21" y2="12"/><line x1="10" y1="18" x2="21" y2="18"/><path d="M4 6h1v4"/><path d="M4 10h2"/><path d="M6 18H4c0-1 2-2 2-3s-1-1.5-2-1"/></svg>
        </button>

        <span class="w-px h-5 bg-border mx-1"></span>

        <button type="button" @click="exec('justifyLeft')" class="editor-btn" title="{{ __('Align left') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><line x1="17" y1="10" x2="3" y2="10"/><line x1="21" y1="6" x2="3" y2="6"/><line x1="17" y1="14" x2="3" y2="14"/><line x1="21" y1="18" x2="3" y2="18"/></svg>
        </button>
        <button type="button" @click="exec('justifyCenter')" class="editor-btn" title="{{ __('Align center') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><line x1="18" y1="10" x2="6" y2="10"/><line x1="21" y1="6" x2="3" y2="6"/><line x1="18" y1="14" x2="6" y2="14"/><line x1="21" y1="18" x2="3" y2="18"/></svg>
        </button>
        <button type="button" @click="exec('justifyRight')" class="editor-btn" title="{{ __('Align right') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><line x1="21" y1="10" x2="7" y2="10"/><line x1="21" y1="6" x2="3" y2="6"/><line x1="21" y1="14" x2="7" y2="14"/><line x1="21" y1="18" x2="3" y2="18"/></svg>
        </button>

        <span class="w-px h-5 bg-border mx-1"></span>

        <button type="button" @click="insertLink" class="editor-btn" title="{{ __('Insert link') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
        </button>
        <button type="button" @click="insertImage" class="editor-btn" title="{{ __('Insert image') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
        </button>
        <button type="button" @click="insertMedia" class="editor-btn" title="{{ __('Insert video') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>
        </button>
        <button type="button" @click="exec('insertHorizontalRule')" class="editor-btn" title="{{ __('Horizontal rule') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><line x1="3" y1="12" x2="21" y2="12"/></svg>
        </button>

        <span class="w-px h-5 bg-border mx-1"></span>

        <button type="button" @click="toggleCodeView" class="editor-btn" title="{{ __('Source code') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="w-4 h-4"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
        </button>
    </div>

    {{-- Textarea (always visible, works without JS) --}}
    <textarea
        name="{{ $name }}"
        id="{{ $textareaId }}"
        class="w-full px-4 py-3 outline-none text-text-primary text-sm font-mono leading-relaxed border-0 resize-y bg-surface"
        style="min-height:{{ $height }}px"
        placeholder="{{ $placeholder }}"
    >{{ $value }}</textarea>
</div>

@once
    @push('admin-scripts')
<script>
    function richEditor(textareaId) {
        return {
            codeView: false,
            codeContent: '',
            headingLabel: 'P',

            get ta() {
                return document.getElementById(textareaId);
            },

            init(initialContent) {
            },

            exec(command, value = null) {
                const ta = this.ta;
                if (!ta) return;
                const start = ta.selectionStart;
                const end = ta.selectionEnd;
                const text = ta.value;
                let newText, newPos;

                switch (command) {
                    case 'bold':
                        newText = text.substring(0, start) + '<strong>' + text.substring(start, end) + '</strong>' + text.substring(end);
                        newPos = end + 17;
                        break;
                    case 'italic':
                        newText = text.substring(0, start) + '<em>' + text.substring(start, end) + '</em>' + text.substring(end);
                        newPos = end + 9;
                        break;
                    case 'underline':
                        newText = text.substring(0, start) + '<u>' + text.substring(start, end) + '</u>' + text.substring(end);
                        newPos = end + 7;
                        break;
                    case 'strikeThrough':
                        newText = text.substring(0, start) + '<s>' + text.substring(start, end) + '</s>' + text.substring(end);
                        newPos = end + 7;
                        break;
                    case 'insertUnorderedList':
                        newText = text.substring(0, start) + '\n<ul>\n  <li>' + text.substring(start, end) + '</li>\n</ul>\n' + text.substring(end);
                        newPos = end + 15;
                        break;
                    case 'insertOrderedList':
                        newText = text.substring(0, start) + '\n<ol>\n  <li>' + text.substring(start, end) + '</li>\n</ol>\n' + text.substring(end);
                        newPos = end + 14;
                        break;
                    case 'insertHTML':
                        newText = text.substring(0, start) + (value || '') + text.substring(end);
                        newPos = start + (value || '').length;
                        break;
                    case 'createLink':
                        const linkHtml = '<a href="' + (value || '#') + '">' + text.substring(start, end) + '</a>';
                        newText = text.substring(0, start) + linkHtml + text.substring(end);
                        newPos = end + 15 + (value || '').length;
                        break;
                    case 'insertImage':
                        const imgHtml = '<img src="' + (value || '') + '" alt="" style="max-width:100%">';
                        newText = text.substring(0, start) + imgHtml + text.substring(end);
                        newPos = start + imgHtml.length;
                        break;
                    case 'insertText':
                        newText = text.substring(0, start) + (value || '') + text.substring(end);
                        newPos = start + (value || '').length;
                        break;
                    case 'formatBlock':
                        const tag = value ? value.replace(/[<>]/g, '') : 'p';
                        const selectedText = text.substring(start, end) || ' ';
                        const block = '<' + tag + '>' + selectedText + '</' + tag + '>';
                        newText = text.substring(0, start) + block + text.substring(end);
                        newPos = start + block.length;
                        break;
                    case 'justifyLeft':
                    case 'justifyCenter':
                    case 'justifyRight':
                        const align = command.replace('justify', '').toLowerCase();
                        const alignText = text.substring(start, end) || ' ';
                        const alignHtml = '<p style="text-align:' + align + '">' + alignText + '</p>';
                        newText = text.substring(0, start) + alignHtml + text.substring(end);
                        newPos = start + alignHtml.length;
                        break;
                    case 'insertHorizontalRule':
                        newText = text.substring(0, start) + '\n<hr>\n' + text.substring(end);
                        newPos = end + 5;
                        break;
                    case 'undo':
                    case 'redo':
                        return;
                    default:
                        return;
                }

                ta.value = newText;
                if (newPos !== undefined) {
                    ta.setSelectionRange(newPos, newPos);
                }
                ta.focus();
            },

            setHeading(tag) {
                this.exec('formatBlock', tag === 'p' ? 'p' : tag);
                this.headingLabel = tag.toUpperCase();
            },

            insertLink() {
                const url = prompt({{ json_encode(__('Enter URL:')) }});
                if (url && url.trim()) {
                    this.exec('createLink', url.trim());
                }
            },

            insertImage() {
                const url = prompt({{ json_encode(__('Enter image URL:')) }});
                if (url && url.trim()) {
                    this.exec('insertImage', url.trim());
                }
            },

            insertMedia() {
                const url = prompt({{ json_encode(__('Enter YouTube or video URL:')) }});
                if (!url || !url.trim()) return;

                const match = url.trim().match(
                    /(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/
                );

                if (match) {
                    const html = '<iframe width="560" height="315" src="https://www.youtube.com/embed/' +
                        match[1] + '" frameborder="0" allowfullscreen loading="lazy"></iframe>';
                    this.exec('insertHTML', html);
                } else {
                    this.exec('insertHTML', '<video controls src="' + url.trim() + '" style="max-width:100%"></video>');
                }
            },

            toggleCodeView() {
                this.codeView = !this.codeView;
                const ta = this.ta;
                if (!ta) return;
                if (this.codeView) {
                    ta.classList.remove('font-mono');
                    ta.readOnly = false;
                } else {
                    ta.classList.add('font-mono');
                    ta.readOnly = false;
                }
            },
        };
    }
</script>

<style>
    .rich-editor .editor-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2rem;
        height: 2rem;
        border-radius: 0.375rem;
        color: var(--color-text-secondary);
        background: transparent;
        border: none;
        cursor: pointer;
        transition: background .15s, color .15s;
    }
    .rich-editor .editor-btn:hover {
        background: var(--color-neutral-100);
        color: var(--color-text-primary);
    }
    .rich-editor .editor-btn:active {
        background: var(--color-neutral-200);
    }
</style>
@endpush
@endonce
