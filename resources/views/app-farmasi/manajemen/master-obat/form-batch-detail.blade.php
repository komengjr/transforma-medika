<style>
    .ent-batch-detail-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border-bottom: 1px solid rgba(99, 102, 241, 0.35);
        color: #ffffff;
        border-radius: 12px 12px 0 0;
    }

    .ent-grn-pill {
        background-color: rgba(79, 70, 229, 0.1);
        border: 1px solid rgba(99, 102, 241, 0.28);
        color: var(--bs-body-color);
        border-radius: 8px;
        padding: 3px 8px;
        font-weight: 700;
        font-size: 0.72rem;
        display: inline-block;
    }

    [data-bs-theme="dark"] .ent-grn-pill,
    .dark .ent-grn-pill {
        background-color: rgba(129, 140, 248, 0.15);
        border-color: rgba(129, 140, 248, 0.32);
        color: #e2e8f0;
    }

    .ent-exp-item {
        background-color: rgba(79, 70, 229, 0.04);
        border: 1px solid rgba(99, 102, 241, 0.22);
        border-radius: 10px;
        padding: 8px 10px;
        font-size: 0.74rem;
    }

    [data-bs-theme="dark"] .ent-exp-item,
    .dark .ent-exp-item {
        background-color: rgba(15, 23, 42, 0.65);
        border-color: rgba(129, 140, 248, 0.24);
    }

    .ent-stok-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 6px;
        margin-top: 8px;
    }

    .ent-stok-box {
        border: 1px solid rgba(99, 102, 241, 0.2);
        border-radius: 8px;
        padding: 5px 6px;
        text-align: center;
        background-color: var(--bs-body-bg);
    }

    .ent-batch-footer {
        background-color: rgba(79, 70, 229, 0.04);
        border-top: 1px solid rgba(99, 102, 241, 0.22);
        border-radius: 0 0 12px 12px;
    }
</style>

<div class="card border-0 mb-0 bg-transparent">
    <!-- Header Banner Panel Kanan -->
    <div class="card-header ent-batch-detail-banner py-3 px-3 px-md-4">
        <div class="d-flex align-items-center justify-content-between gap-2">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge bg-primary text-white text-uppercase fw-bold" style="font-size: 0.64rem; letter-spacing: 0.04em;">
                        <i class="fas fa-boxes me-1"></i> Detail Batch Obat
                    </span>
                    <span class="font-mono-code" style="color: #94a3b8; font-size: 0.7rem;">{{ $obat->farm_data_obat_code ?? '' }}</span>
                </div>
                <h6 class="mb-0 text-white fw-bold" id="staticBackdropLabel">
                    {{ $obat->farm_data_obat_name ?? 'Detail Batch' }}
                </h6>
                <small style="color: #cbd5e1; font-size: 0.7rem;">Jumlah Awal GRN, Pemakaian Mutasi &amp; Sisa Stok Gudang</small>
            </div>
        </div>
    </div>

    <!-- Body Panel -->
    <div class="card-body p-3">
        <div class="table-responsive">
            <table id="data-batch-panel" class="table table-custom align-middle w-100 mb-0">
                <thead>
                    <tr>
                        <th class="text-center">GRN / Info</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-start">Batch, Exp &amp; Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $datas)
                    <tr>
                        <td class="text-center">
                            <span class="ent-grn-pill font-mono-code">{{ $datas->farm_grn_code }}</span>
                            <div class="text-secondary fw-semibold mt-1" style="font-size: 0.68rem;">
                                {{ $datas->farm_supplier_name ?? '-' }}
                            </div>
                            <div class="text-secondary" style="font-size: 0.65rem;">
                                PO: <span class="font-mono-code">{{ $datas->farm_po_code ?? '-' }}</span> | {{ $datas->farm_grn_date ?? '-' }}
                            </div>
                            <div class="text-secondary mt-1" style="font-size: 0.64rem;">
                                Gudang: <span class="font-mono-code fw-semibold">{{ $datas->farm_gudang_code ?? 'GDG-UTAMA' }}</span>
                            </div>
                        </td>
                        <td class="text-end text-nowrap font-mono-code">
                            <div class="text-secondary d-block" style="font-size: 0.72rem;">
                                Beli: <strong class="text-body">@currency($datas->farm_grn_harga_beli ?? 0)</strong>
                            </div>
                            <div class="text-secondary mt-1" style="font-size: 0.68rem;">
                                Subtotal: <strong class="text-body">@currency($datas->farm_grn_subtotal ?? 0)</strong>
                            </div>
                            <div class="text-secondary mt-1" style="font-size: 0.66rem;">
                                Satuan: <strong>{{ $datas->farm_grn_satuan ?? 'PCS' }}</strong>
                            </div>
                        </td>
                        <td class="text-start">
                            <div class="ent-exp-item">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                    <span class="fw-bold font-mono-code">
                                        <i class="fas fa-barcode text-primary me-1"></i> {{ $datas->farm_grn_batch_no ?? '-' }}
                                    </span>
                                    <span class="text-danger font-mono-code fw-bold" style="font-size: 0.7rem;">
                                        <i class="fas fa-hourglass-end me-1"></i> Exp: {{ $datas->farm_grn_exp_date ?? '-' }}
                                    </span>
                                </div>

                                <div class="ent-stok-grid font-mono-code">
                                    <div class="ent-stok-box">
                                        <div class="text-secondary" style="font-size: 0.62rem;">AWAL</div>
                                        <div class="fw-bold text-body" style="font-size: 0.76rem;">{{ $datas->qty_awal }}</div>
                                    </div>
                                    <div class="ent-stok-box">
                                        <div class="text-secondary" style="font-size: 0.62rem;">TERPAKAI</div>
                                        <div class="fw-bold text-warning" style="font-size: 0.76rem;">{{ $datas->qty_terpakai }}</div>
                                    </div>
                                    <div class="ent-stok-box">
                                        <div class="text-secondary" style="font-size: 0.62rem;">SISA</div>
                                        <div class="fw-bold text-success" style="font-size: 0.76rem;">{{ $datas->qty_sisa }}</div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="text-center text-secondary py-4 fw-semibold">-</td>
                        <td class="text-center text-secondary py-4 fw-semibold">Belum ada data batch / GRN untuk obat ini.</td>
                        <td class="text-center text-secondary py-4 fw-semibold">-</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer ent-batch-footer py-2 px-3 d-flex justify-content-between align-items-center">
        <small class="text-secondary fw-semibold" style="font-size: 0.72rem;">
            Total Batch / GRN: <strong class="text-body font-mono-code">{{ count($data) }}</strong>
        </small>
    </div>
</div>

<script>
    (function () {
        if (!window.jQuery || !$.fn.DataTable) return;

        if ($.fn.DataTable.isDataTable('#data-batch-panel')) {
            $('#data-batch-panel').DataTable().destroy();
        }

        $('#data-batch-panel').DataTable({
            responsive: true,
            autoWidth: false,
            pageLength: 5,
            lengthMenu: [5, 10, 25],
            columnDefs: [
                { targets: '_all', defaultContent: '-' }
            ],
            language: {
                search: "",
                searchPlaceholder: "Cari batch...",
                zeroRecords: "Belum ada data batch / GRN yang cocok."
            }
        });
    })();
</script>
