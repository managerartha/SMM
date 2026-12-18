@if ($files->isNotEmpty())
    <ul class="mt-1 space-y-0.5 text-xs">
        @foreach ($files as $f)
            <li>📎 <a class="link" href="{{ route('attachments.download', $f->uuid) }}">{{ $f->original_name }}</a> <span class="text-slate-400">({{ $f->sizeLabel() }})</span>
                @if ($f->isPreviewable()) · <x-preview-link :url="route('attachments.preview', $f->uuid)" :title="$f->original_name" />@endif</li>
        @endforeach
    </ul>
@endif
