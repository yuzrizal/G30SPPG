<div class="item">
    <select name="items[{{ $i }}][layanan_id]" aria-label="Layanan" required>
        <option value="">Pilih layanan</option>
        @foreach($layanan as $l)
            <option value="{{ $l->id }}" data-tarif="{{ $l->tarif }}" data-satuan="{{ $l->satuan }}" @selected(($item['layanan_id'] ?? '') == $l->id)>
                {{ $l->nama }} - Rp {{ number_format($l->tarif, 0, ',', '.') }}/{{ $l->satuan }}
            </option>
        @endforeach
    </select>
    <input type="number" name="items[{{ $i }}][jumlah]" value="{{ $item['jumlah'] ?? '' }}" step="0.01" min="0.1" max="1000" aria-label="Berat atau jumlah pakaian" required>
    <output>Rp 0</output>
    <button type="button" class="btn del sm buang">Buang</button>
</div>