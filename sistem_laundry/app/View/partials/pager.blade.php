@if($data->hasPages())
    <div class="pager">
        @if($data->onFirstPage())<span></span>@else<a class="btn sec sm" href="{{ $data->previousPageUrl() }}">Sebelumnya</a>@endif
        <small>Halaman {{ $data->currentPage() }} dari {{ $data->lastPage() }}</small>
        @if($data->hasMorePages())<a class="btn sec sm" href="{{ $data->nextPageUrl() }}">Berikutnya</a>@else<span></span>@endif
    </div>
@endif