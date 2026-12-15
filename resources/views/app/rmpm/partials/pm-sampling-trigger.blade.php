@php
    $pmSamplingCheck = $packagingIncoming->samplingCheck ?? null;
    $pmSamplingDoneCount = 0;
    if ($pmSamplingCheck?->mobil_completed_at) $pmSamplingDoneCount++;
    if ($pmSamplingCheck?->dokumen_completed_at) $pmSamplingDoneCount++;
    if ($pmSamplingCheck?->kemasan_completed_at) $pmSamplingDoneCount++;
@endphp

<a
    href="javascript:void(0)"
    role="button"
    id="btnOpenPmSamplingMenu"
    class="btn btn-sm btn-pm-sampling-trigger {{ $pmSamplingDoneCount === 3 ? 'is-complete' : '' }}"
    data-bs-toggle="modal"
    data-bs-target="#modalPmSamplingMenu"
    title="Buka Menu Sampling PM (Kondisi Mobil, Dokumen, Kemasan)"
>
    <i class="mdi mdi-clipboard-list-outline"></i>
    <span>Menu Sampling PM</span>
    <span class="pm-sampling-progress-badge" id="pmSamplingProgressBadge">{{ $pmSamplingDoneCount }}/3</span>
</a>
