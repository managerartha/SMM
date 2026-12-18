@props(['url', 'title', 'label' => 'Lihat'])
{{-- Tombol pratinjau berkas; membuka <x-pdf-preview> yang ada di tata letak utama. Tanpa class: tampil sebagai tautan. --}}
<button type="button" x-data @click="$dispatch('pdf-preview', @js(['url' => $url, 'title' => $title]))" {{ $attributes->except('class') }} class="{{ $attributes->get('class', 'link') }}">{{ $label }}</button>
