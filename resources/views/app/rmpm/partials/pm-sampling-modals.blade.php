@php
    $pmCheck = $packagingIncoming->samplingCheck ?? null;
    $pmCheckReadOnly = (bool) ($isLocked ?? false);

    $pmMobilItems = [
        'bersih'      => 'a. Bersih',
        'kering'      => 'b. Kering',
        'benda_asing' => 'c. Tidak Ada Benda Asing',
        'berbau'      => 'd. Tidak Berbau',
        'cacat'       => 'e. Tidak Cacat / Bolong',
        'segel'       => 'f. Segel Container',
    ];

    $pmDokumenItems = [
        'dok_coa'               => ['label' => 'a. CoA', 'yes' => 'Ada', 'no' => 'Tidak'],
        'dok_surat_jalan'       => ['label' => 'b. Surat Jalan Vendor', 'yes' => 'Ada', 'no' => 'Tidak'],
        'dok_packing_list'      => ['label' => 'c. Packing List', 'yes' => 'Ada', 'no' => 'Tidak'],
        'dok_identitas_kemasan' => ['label' => 'd. Identitas PM di Kemasan', 'yes' => 'Ada', 'no' => 'Tidak'],
        'dok_logo_halal'        => ['label' => 'e. Logo Halal di Kemasan', 'yes' => 'Ada', 'no' => 'Tidak'],
        'dok_matriks_bahan'     => ['label' => 'f. Kesesuaian dengan Matriks Bahan Baku', 'yes' => 'Iya', 'no' => 'Tidak'],
    ];

    $pmKemasanItems = [
        'rusak'    => 'a. Rusak / Sobek',
        'kotor'    => 'b. Kotor',
        'aroma'    => 'c. Aroma',
        'basah'    => 'd. Basah',
        'campuran' => 'e. Campuran',
    ];
@endphp

<style>
    .btn-pm-sampling-trigger {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 13.5px;
        background: linear-gradient(135deg, #405189 0%, #4f46e5 100%);
        color: #ffffff !important;
        border: none;
        box-shadow: 0 4px 12px rgba(64, 81, 137, 0.28);
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.18s ease;
    }

    .btn-pm-sampling-trigger:hover {
        background: linear-gradient(135deg, #364574 0%, #4338ca 100%);
        color: #ffffff !important;
        box-shadow: 0 6px 16px rgba(64, 81, 137, 0.36);
        transform: translateY(-1px);
    }

    .btn-pm-sampling-trigger.is-complete {
        background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(22, 163, 74, 0.28);
    }

    .btn-pm-sampling-trigger.is-complete:hover {
        background: linear-gradient(135deg, #15803d 0%, #166534 100%);
        color: #ffffff !important;
    }

    .pm-sampling-progress-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.35);
    }

    .btn-pm-sampling-trigger.is-complete .pm-sampling-progress-badge {
        background: #ffffff;
        color: #15803d;
        border-color: #ffffff;
    }

    .pm-sampling-category-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 14px;
        border-radius: 10px !important;
        margin-bottom: 8px;
        border: 1px solid #e2e8f0 !important;
        transition: all 0.15s ease;
    }

    .pm-sampling-category-item:hover {
        background-color: #f8fafc;
        border-color: #94a3b8 !important;
    }

    .pm-sampling-sub-input {
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 8px;
        padding: 10px 12px;
        margin-top: 8px;
    }
</style>

{{-- 0. Modal Pilih Kategori Menu Sampling PM --}}
<div class="modal fade" id="modalPmSamplingMenu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <div>
                    <h5 class="modal-title fw-bold mb-0">
                        <i class="mdi mdi-clipboard-list-outline text-primary me-1"></i>
                        Menu Sampling PM
                    </h5>
                    <small class="text-muted">SPB: {{ $packagingIncoming->no_spb ?? '-' }}</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">
                    Pilih kategori sampling yang ingin diisi atau diperbarui:
                </p>

                <div class="list-group list-group-flush">
                    <button type="button" class="list-group-item list-group-item-action pm-sampling-category-item btn-open-pm-sampling-modal" data-target-modal="#modalPmKondisiMobil">
                        <div class="d-flex align-items-center gap-2">
                            <i class="mdi mdi-truck-check-outline fs-4 text-primary"></i>
                            <div class="text-start">
                                <div class="fw-semibold text-dark">Sampling Kondisi Mobil</div>
                                <small class="text-muted">Bersih, Kering, Benda Asing, Bau, Cacat, Segel</small>
                            </div>
                        </div>
                        <span id="badgePmMobilStatus" class="badge {{ $pmCheck?->mobil_completed_at ? 'bg-success' : 'bg-secondary-subtle text-secondary' }}">
                            {{ $pmCheck?->mobil_completed_at ? 'Sudah Diisi' : 'Belum Diisi' }}
                        </span>
                    </button>

                    <button type="button" class="list-group-item list-group-item-action pm-sampling-category-item btn-open-pm-sampling-modal" data-target-modal="#modalPmDokumen">
                        <div class="d-flex align-items-center gap-2">
                            <i class="mdi mdi-file-document-check-outline fs-4 text-success"></i>
                            <div class="text-start">
                                <div class="fw-semibold text-dark">Sampling Dokumen</div>
                                <small class="text-muted">CoA, Surat Jalan, Packing List, Identitas, Halal, Matriks</small>
                            </div>
                        </div>
                        <span id="badgePmDokumenStatus" class="badge {{ $pmCheck?->dokumen_completed_at ? 'bg-success' : 'bg-secondary-subtle text-secondary' }}">
                            {{ $pmCheck?->dokumen_completed_at ? 'Sudah Diisi' : 'Belum Diisi' }}
                        </span>
                    </button>

                    <button type="button" class="list-group-item list-group-item-action pm-sampling-category-item btn-open-pm-sampling-modal" data-target-modal="#modalPmKemasan">
                        <div class="d-flex align-items-center gap-2">
                            <i class="mdi mdi-package-variant-closed fs-4 text-warning"></i>
                            <div class="text-start">
                                <div class="fw-semibold text-dark">Sampling Kemasan</div>
                                <small class="text-muted">Rusak/Sobek, Kotor, Aroma, Basah, Campuran</small>
                            </div>
                        </div>
                        <span id="badgePmKemasanStatus" class="badge {{ $pmCheck?->kemasan_completed_at ? 'bg-success' : 'bg-secondary-subtle text-secondary' }}">
                            {{ $pmCheck?->kemasan_completed_at ? 'Sudah Diisi' : 'Belum Diisi' }}
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 1. Modal Sampling Kondisi Mobil --}}
<div class="modal fade" id="modalPmKondisiMobil" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">
                    <i class="mdi mdi-truck-check-outline text-primary me-1"></i>
                    Sampling Kondisi Mobil — PM
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <form id="formPmKondisiMobil">
                    @csrf
                    @foreach ($pmMobilItems as $field => $label)
                        @php
                            $savedVal = $pmCheck?->{"mobil_{$field}"};
                            $savedKet = $pmCheck?->{"mobil_ket_{$field}"};
                        @endphp
                        <div class="mb-3 pm-mobil-row" data-field="{{ $field }}">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <label class="form-label mb-0 fw-semibold">{{ $label }}</label>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="form-check form-check-inline mb-0">
                                        <input
                                            class="form-check-input pm-mobil-radio"
                                            type="radio"
                                            name="{{ $field }}"
                                            id="pm_mobil_{{ $field }}_yes"
                                            value="yes"
                                            @checked($savedVal === 'yes')
                                            @disabled($pmCheckReadOnly)
                                            required
                                        >
                                        <label class="form-check-label" for="pm_mobil_{{ $field }}_yes">Iya</label>
                                    </div>
                                    <div class="form-check form-check-inline mb-0">
                                        <input
                                            class="form-check-input pm-mobil-radio"
                                            type="radio"
                                            name="{{ $field }}"
                                            id="pm_mobil_{{ $field }}_no"
                                            value="no"
                                            @checked($savedVal === 'no')
                                            @disabled($pmCheckReadOnly)
                                            required
                                        >
                                        <label class="form-check-label" for="pm_mobil_{{ $field }}_no">Tidak</label>
                                    </div>
                                </div>
                            </div>
                            <div class="pm-sampling-sub-input pm-mobil-ket-wrap" style="{{ $savedVal === 'no' ? '' : 'display:none;' }}">
                                <label class="form-label small text-muted mb-1">Keterangan Temuan / Alasan:</label>
                                <input
                                    type="text"
                                    class="form-control form-control-sm"
                                    name="keterangan_{{ $field }}"
                                    value="{{ $savedKet }}"
                                    placeholder="Masukkan keterangan temuan / alasan tidak sesuai..."
                                    @disabled($pmCheckReadOnly)
                                >
                            </div>
                        </div>
                        @if (!$loop->last)
                            <hr class="my-2">
                        @endif
                    @endforeach

                    @if (!$pmCheckReadOnly)
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary" id="btnSavePmMobil">
                                <i class="mdi mdi-content-save-outline me-1"></i> Simpan Kondisi Mobil
                            </button>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>

{{-- 2. Modal Sampling Dokumen --}}
<div class="modal fade" id="modalPmDokumen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">
                    <i class="mdi mdi-file-document-check-outline text-success me-1"></i>
                    Sampling Dokumen — PM
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <form id="formPmDokumen">
                    @csrf
                    @foreach ($pmDokumenItems as $field => $cfg)
                        @php
                            $savedVal = $pmCheck?->{$field};
                        @endphp
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-2">
                            <label class="form-label mb-0 fw-semibold">{{ $cfg['label'] }}</label>
                            <div class="d-flex align-items-center gap-3">
                                <div class="form-check form-check-inline mb-0">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="{{ $field }}"
                                        id="pm_{{ $field }}_yes"
                                        value="{{ $cfg['yes'] }}"
                                        @checked($savedVal === $cfg['yes'])
                                        @disabled($pmCheckReadOnly)
                                        required
                                    >
                                    <label class="form-check-label" for="pm_{{ $field }}_yes">{{ $cfg['yes'] }}</label>
                                </div>
                                <div class="form-check form-check-inline mb-0">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="{{ $field }}"
                                        id="pm_{{ $field }}_no"
                                        value="{{ $cfg['no'] }}"
                                        @checked($savedVal === $cfg['no'])
                                        @disabled($pmCheckReadOnly)
                                        required
                                    >
                                    <label class="form-check-label" for="pm_{{ $field }}_no">{{ $cfg['no'] }}</label>
                                </div>
                            </div>
                        </div>
                        @if (!$loop->last)
                            <hr class="my-1">
                        @endif
                    @endforeach

                    @if (!$pmCheckReadOnly)
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success" id="btnSavePmDokumen">
                                <i class="mdi mdi-content-save-outline me-1"></i> Simpan Dokumen
                            </button>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>

{{-- 3. Modal Sampling Kemasan --}}
<div class="modal fade" id="modalPmKemasan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">
                    <i class="mdi mdi-package-variant-closed text-warning me-1"></i>
                    Sampling Kemasan — PM
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <form id="formPmKemasan">
                    @csrf
                    <div class="alert alert-light border small text-muted py-2 mb-3">
                        <i class="mdi mdi-information-outline text-primary me-1"></i>
                        Jika dipilih <strong>Iya</strong>, isi <strong>Jumlah Temuan (pcs/roll — angka saja)</strong> dan <strong>Keterangan</strong> (akan otomatis ditarik ke bagian <em>Catatan</em> pada form dokumen).
                    </div>

                    @foreach ($pmKemasanItems as $field => $label)
                        @php
                            $savedVal = $pmCheck?->{"kem_{$field}"};
                            $savedQty = $pmCheck?->{"kem_qty_{$field}"};
                            $savedKet = $pmCheck?->{"kem_ket_{$field}"};
                        @endphp
                        <div class="mb-3 pm-kemasan-row" data-field="{{ $field }}">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <label class="form-label mb-0 fw-semibold">{{ $label }}</label>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="form-check form-check-inline mb-0">
                                        <input
                                            class="form-check-input pm-kemasan-radio"
                                            type="radio"
                                            name="{{ $field }}"
                                            id="pm_kem_{{ $field }}_yes"
                                            value="yes"
                                            @checked($savedVal === 'yes')
                                            @disabled($pmCheckReadOnly)
                                            required
                                        >
                                        <label class="form-check-label" for="pm_kem_{{ $field }}_yes">Iya</label>
                                    </div>
                                    <div class="form-check form-check-inline mb-0">
                                        <input
                                            class="form-check-input pm-kemasan-radio"
                                            type="radio"
                                            name="{{ $field }}"
                                            id="pm_kem_{{ $field }}_no"
                                            value="no"
                                            @checked($savedVal === 'no')
                                            @disabled($pmCheckReadOnly)
                                            required
                                        >
                                        <label class="form-check-label" for="pm_kem_{{ $field }}_no">Tidak</label>
                                    </div>
                                </div>
                            </div>

                            <div class="pm-sampling-sub-input pm-kemasan-detail-wrap" style="{{ $savedVal === 'yes' ? '' : 'display:none;' }}">
                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <label class="form-label small text-muted mb-1">Jumlah Temuan (pcs/roll):</label>
                                        <input
                                            type="number"
                                            step="any"
                                            min="0"
                                            inputmode="decimal"
                                            class="form-control form-control-sm"
                                            name="qty_{{ $field }}"
                                            value="{{ $savedQty !== null ? $savedQty : '' }}"
                                            placeholder="Angka saja (mis. 5)"
                                            @disabled($pmCheckReadOnly)
                                        >
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label small text-muted mb-1">Keterangan (ditarik ke Catatan form):</label>
                                        <input
                                            type="text"
                                            class="form-control form-control-sm"
                                            name="ket_{{ $field }}"
                                            value="{{ $savedKet }}"
                                            placeholder="Tulis keterangan temuan..."
                                            @disabled($pmCheckReadOnly)
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if (!$loop->last)
                            <hr class="my-2">
                        @endif
                    @endforeach

                    @if (!$pmCheckReadOnly)
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning text-dark fw-semibold" id="btnSavePmKemasan">
                                <i class="mdi mdi-content-save-outline me-1"></i> Simpan Kemasan
                            </button>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const PM_SAMPLING_ROUTES = {
        mobil: @json(route('rmpm.pm.sampling-check.mobil', $packagingIncoming)),
        dokumen: @json(route('rmpm.pm.sampling-check.dokumen', $packagingIncoming)),
        kemasan: @json(route('rmpm.pm.sampling-check.kemasan', $packagingIncoming)),
    };
    const PM_SAMPLING_CSRF = @json(csrf_token());

    function pmSamplingToast(icon, title) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: icon,
                title: title,
                showConfirmButton: false,
                timer: 2200
            });
        } else {
            alert(title);
        }
    }

    function updatePmSamplingBadges(data) {
        if (!data) return;
        let done = 0;

        const setBadge = (elId, isDone) => {
            const el = document.getElementById(elId);
            if (!el) return;
            if (isDone) {
                done++;
                el.className = 'badge bg-success';
                el.textContent = 'Sudah Diisi';
            } else {
                el.className = 'badge bg-secondary-subtle text-secondary';
                el.textContent = 'Belum Diisi';
            }
        };

        setBadge('badgePmMobilStatus', !!data.mobil_completed_at);
        setBadge('badgePmDokumenStatus', !!data.dokumen_completed_at);
        setBadge('badgePmKemasanStatus', !!data.kemasan_completed_at);

        const progressBadge = document.getElementById('pmSamplingProgressBadge');
        if (progressBadge) progressBadge.textContent = `${done}/3`;

        const triggerBtn = document.getElementById('btnOpenPmSamplingMenu');
        if (triggerBtn) {
            triggerBtn.classList.toggle('is-complete', done === 3);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Switch from category menu modal to specific sampling modal cleanly
        document.querySelectorAll('.btn-open-pm-sampling-modal').forEach(btn => {
            btn.addEventListener('click', function () {
                const targetSelector = this.dataset.targetModal;
                const menuModalEl = document.getElementById('modalPmSamplingMenu');
                const targetModalEl = document.querySelector(targetSelector);
                if (!targetModalEl || typeof bootstrap === 'undefined') return;

                const menuInstance = menuModalEl ? bootstrap.Modal.getOrCreateInstance(menuModalEl) : null;
                if (menuInstance) {
                    menuModalEl.addEventListener('hidden.bs.modal', function onHidden() {
                        menuModalEl.removeEventListener('hidden.bs.modal', onHidden);
                        bootstrap.Modal.getOrCreateInstance(targetModalEl).show();
                    });
                    menuInstance.hide();
                } else {
                    bootstrap.Modal.getOrCreateInstance(targetModalEl).show();
                }
            });
        });

        // Toggle Kondisi Mobil keterangan when "Tidak" is selected
        document.querySelectorAll('.pm-mobil-radio').forEach(radio => {
            radio.addEventListener('change', function () {
                const row = this.closest('.pm-mobil-row');
                const wrap = row?.querySelector('.pm-mobil-ket-wrap');
                if (!wrap) return;
                wrap.style.display = (this.value === 'no' && this.checked) ? '' : 'none';
            });
        });

        // Toggle Kemasan qty & keterangan when "Iya" is selected
        document.querySelectorAll('.pm-kemasan-radio').forEach(radio => {
            radio.addEventListener('change', function () {
                const row = this.closest('.pm-kemasan-row');
                const wrap = row?.querySelector('.pm-kemasan-detail-wrap');
                if (!wrap) return;
                wrap.style.display = (this.value === 'yes' && this.checked) ? '' : 'none';
            });
        });

        async function submitPmSamplingForm(formEl, url, modalId, btnId) {
            const btn = document.getElementById(btnId);
            const origHtml = btn ? btn.innerHTML : '';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';
            }

            try {
                const formData = new FormData(formEl);
                const resp = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': PM_SAMPLING_CSRF,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const json = await resp.json();
                if (!resp.ok || json.status !== 'success') {
                    const errMsg = json.message || 'Gagal menyimpan data sampling.';
                    pmSamplingToast('error', errMsg);
                    return;
                }

                updatePmSamplingBadges(json.data);
                const modalEl = document.getElementById(modalId);
                if (modalEl && typeof bootstrap !== 'undefined') {
                    bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                }
                pmSamplingToast('success', json.message || 'Data sampling PM berhasil disimpan.');
            } catch (err) {
                pmSamplingToast('error', 'Terjadi kesalahan jaringan saat menyimpan sampling.');
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = origHtml;
                }
            }
        }

        const formMobil = document.getElementById('formPmKondisiMobil');
        if (formMobil) {
            formMobil.addEventListener('submit', function (e) {
                e.preventDefault();
                submitPmSamplingForm(this, PM_SAMPLING_ROUTES.mobil, 'modalPmKondisiMobil', 'btnSavePmMobil');
            });
        }

        const formDokumen = document.getElementById('formPmDokumen');
        if (formDokumen) {
            formDokumen.addEventListener('submit', function (e) {
                e.preventDefault();
                submitPmSamplingForm(this, PM_SAMPLING_ROUTES.dokumen, 'modalPmDokumen', 'btnSavePmDokumen');
            });
        }

        const formKemasan = document.getElementById('formPmKemasan');
        if (formKemasan) {
            formKemasan.addEventListener('submit', function (e) {
                e.preventDefault();
                submitPmSamplingForm(this, PM_SAMPLING_ROUTES.kemasan, 'modalPmKemasan', 'btnSavePmKemasan');
            });
        }
    });
})();
</script>
