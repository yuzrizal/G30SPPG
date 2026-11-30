@if ($data instanceof \Illuminate\Pagination\AbstractPaginator && $data->hasPages())
    <div class="pager">
        {{ $data->links() }}
    </div>
@endif
