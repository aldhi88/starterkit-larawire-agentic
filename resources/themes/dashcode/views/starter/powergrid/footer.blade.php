@php($position = $position ?? 'bottom')

<footer id="pg-footer-{{ $tableName }}-{{ $position }}" class="starter-pg-footer starter-pg-footer-{{ $position }}">
    <div class="starter-pg-footer-inner starter-pg-footer-layout">
        <div class="starter-pg-footer-left">
            @if (filled(data_get($setUp, 'footer.perPage')) && count(data_get($setUp, 'footer.perPageValues')) > 1)
                <label class="starter-pg-per-page">
                    <span class="w-20">
                        <select wire:model.live="setUp.footer.perPage" class="form-control !py-1">
                            @foreach (data_get($setUp, 'footer.perPageValues') as $value)
                                <option value="{{ $value }}">{{ $value == 0 ? 'Semua' : $value }}</option>
                            @endforeach
                        </select>
                    </span>
                    <span>Data per halaman</span>
                </label>
            @endif
        </div>

        <div class="starter-pg-footer-center">
            @if (method_exists($records, 'links'))
                {!! $records->links('starter.powergrid.pagination', ['position' => $position]) !!}
            @endif
        </div>

        <div class="starter-pg-footer-right">
            @if ($records->count() > 0)
                @if (data_get($setUp, 'footer.recordCount') === 'full')
                    <div class="starter-pg-record-count">Menampilkan <strong>{{ $records->firstItem() }}</strong> sampai <strong>{{ $records->lastItem() }}</strong> dari <strong>{{ $records->total() }}</strong> data</div>
                @elseif (data_get($setUp, 'footer.recordCount') === 'short')
                    <div class="starter-pg-record-count"><strong>{{ $records->firstItem() }}–{{ $records->lastItem() }}</strong> dari <strong>{{ $records->total() }}</strong></div>
                @elseif (data_get($setUp, 'footer.recordCount') === 'min')
                    <div class="starter-pg-record-count"><strong>{{ $records->firstItem() }}–{{ $records->lastItem() }}</strong></div>
                @endif
            @endif
        </div>
    </div>
</footer>
