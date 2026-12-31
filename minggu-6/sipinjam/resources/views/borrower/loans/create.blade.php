<x-layout title="Ajukan Peminjaman">
  <section class="page-header">
    <div class="wrap row-between">
      <div>
        <span class="badge badge-info">Formulir Peminjaman</span>
        <h1>Ajukan Peminjaman Barang</h1>
        <p class="muted">Anda dapat memilih lebih dari satu barang sekaligus dalam satu pengajuan.</p>
      </div>
      <a href="{{ route('borrower.loans.index') }}" class="btn btn-soft">&larr; Riwayat Saya</a>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack" style="max-width: 56rem;">
      @include('partials.flash')

      <div class="card form-card">
        <form method="POST" action="{{ route('borrower.loans.store') }}" class="stack" id="loan-form">
          @csrf

          <div class="grid-2">
            <div class="field">
              <label for="loan_date">Tanggal Pinjam *</label>
              <input type="date" id="loan_date" name="loan_date" value="{{ old('loan_date', now()->toDateString()) }}" required />
            </div>
            <div class="field">
              <label for="planned_return_date">Tanggal Rencana Kembali *</label>
              <input type="date" id="planned_return_date" name="planned_return_date" value="{{ old('planned_return_date', now()->addDays(2)->toDateString()) }}" required />
            </div>
          </div>

          <div class="field">
            <label for="purpose">Keperluan Peminjaman *</label>
            <textarea id="purpose" name="purpose" rows="2" placeholder="Contoh: Workshop Flutter Batch 15 di ruang kelas B" required>{{ old('purpose') }}</textarea>
          </div>

          <div class="stack-sm">
            <div class="row-between">
              <div>
                <strong>Daftar Barang yang Dipinjam *</strong>
                <p class="muted small">Jumlah pinjam tidak boleh melebihi stok tersedia.</p>
              </div>
              <button type="button" class="btn btn-sm btn-teal" id="add-item-row">+ Tambah Barang</button>
            </div>

            <div id="loan-items-container" class="stack-sm">
              @php
                $oldItems = old('items', [['item_id' => $preselectedItemId, 'quantity' => 1]]);
              @endphp

              @foreach ($oldItems as $idx => $oldRow)
                <div class="loan-item-row">
                  <div class="field">
                    <label>Pilih Barang *</label>
                    <select name="items[{{ $idx }}][item_id]" class="item-select" required>
                      <option value="">-- Pilih Barang --</option>
                      @foreach ($availableItems as $item)
                        <option value="{{ $item->id }}" data-stock="{{ $item->stock }}" @selected(($oldRow['item_id'] ?? '') == $item->id)>
                          [{{ $item->code }}] {{ $item->name }} (Stok: {{ $item->stock }})
                        </option>
                      @endforeach
                    </select>
                  </div>
                  <div class="field">
                    <label>Jumlah *</label>
                    <input type="number" name="items[{{ $idx }}][quantity]" class="qty-input" value="{{ $oldRow['quantity'] ?? 1 }}" min="1" required />
                  </div>
                  <button type="button" class="btn btn-sm btn-danger remove-row">Hapus</button>
                </div>
              @endforeach
            </div>
          </div>

          <button type="submit" class="btn btn-full">Kirim Pengajuan Peminjaman</button>
        </form>
      </div>
    </div>
  </section>

  <template id="item-row-template">
    <div class="loan-item-row">
      <div class="field">
        <label>Pilih Barang *</label>
        <select name="items[__INDEX__][item_id]" class="item-select" required>
          <option value="">-- Pilih Barang --</option>
          @foreach ($availableItems as $item)
            <option value="{{ $item->id }}" data-stock="{{ $item->stock }}">
              [{{ $item->code }}] {{ $item->name }} (Stok: {{ $item->stock }})
            </option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label>Jumlah *</label>
        <input type="number" name="items[__INDEX__][quantity]" class="qty-input" value="1" min="1" required />
      </div>
      <button type="button" class="btn btn-sm btn-danger remove-row">Hapus</button>
    </div>
  </template>

  <script>
    (function () {
      const container = document.getElementById('loan-items-container');
      const addBtn = document.getElementById('add-item-row');
      const template = document.getElementById('item-row-template');
      let nextIndex = container.querySelectorAll('.loan-item-row').length;

      function syncRowMax(row) {
        const select = row.querySelector('.item-select');
        const qtyInput = row.querySelector('.qty-input');
        const selected = select.options[select.selectedIndex];
        const stock = selected ? parseInt(selected.dataset.stock || '0', 10) : 0;
        if (stock > 0) {
          qtyInput.max = stock;
          if (parseInt(qtyInput.value || '1', 10) > stock) {
            qtyInput.value = stock;
          }
        } else {
          qtyInput.removeAttribute('max');
        }
      }

      function bindRow(row) {
        const select = row.querySelector('.item-select');
        const removeBtn = row.querySelector('.remove-row');
        select.addEventListener('change', () => syncRowMax(row));
        removeBtn.addEventListener('click', () => {
          if (container.querySelectorAll('.loan-item-row').length > 1) {
            row.remove();
          }
        });
        syncRowMax(row);
      }

      container.querySelectorAll('.loan-item-row').forEach(bindRow);

      addBtn.addEventListener('click', () => {
        const html = template.innerHTML.replaceAll('__INDEX__', String(nextIndex++));
        const wrapper = document.createElement('div');
        wrapper.innerHTML = html.trim();
        const newRow = wrapper.firstElementChild;
        container.appendChild(newRow);
        bindRow(newRow);
      });
    })();
  </script>
</x-layout>
