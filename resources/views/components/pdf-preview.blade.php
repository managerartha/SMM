{{-- Jendela pratinjau berkas (PDF/gambar). Dibuka dengan: $dispatch('pdf-preview', { url, title }) atau <x-preview-link>. --}}
<div x-data="{ url: null, title: '', watermark: false }" x-cloak x-show="url"
     x-effect="document.body.classList.toggle('overflow-hidden', !!url)"
     @pdf-preview.window="url = $event.detail.url; title = $event.detail.title; watermark = !! $event.detail.watermark"
     @keydown.escape.window="url = null"
     class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-2 sm:p-6" role="dialog" aria-modal="true" aria-label="Pratinjau dokumen">
    <div @click.outside="url = null" class="flex h-full w-full max-w-5xl flex-col overflow-hidden rounded-lg bg-white shadow-xl">
        <div class="flex items-center gap-2 border-b border-slate-200 px-4 py-2">
            <h2 class="min-w-0 flex-1 truncate text-sm font-semibold" x-text="title"></h2>
            <a :href="url" target="_blank" rel="noopener" class="btn-secondary btn-sm">Buka di tab baru</a>
            <button type="button" @click="url = null" class="btn-primary btn-sm">Tutup</button>
        </div>
        <template x-if="url">
            <iframe :src="url" class="w-full flex-1 bg-slate-100" title="Pratinjau dokumen"></iframe>
        </template>
        <p class="border-t border-slate-200 px-4 py-1.5 text-xs text-slate-500">
            <span x-text="watermark ? 'Pratinjau memakai tanda air yang sama dengan salinan unduhan dan tercatat di log aktivitas.' : 'Pratinjau tercatat di log aktivitas.'"></span>
            <span class="sm:hidden">Bila berkas tidak tampil di HP, pakai tombol "Buka di tab baru".</span>
        </p>
    </div>
</div>
