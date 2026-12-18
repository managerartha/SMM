@props(['url', 'title', 'label' => 'Lihat'])
{{-- Tombol pratinjau berkas; membuka <x-pdf-preview> yang ada di tata letak utama. --}}
<button type="button" x-data @click="$dispatch('pdf-preview', @js(['url' => $url, 'title' => $title]))" {{ $attributes->merge(['class' => 'link']) }}>{{ $label }}</button>
