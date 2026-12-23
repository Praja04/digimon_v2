@extends('layouts.component.main')
@section('title', 'Profile')
@section('styles')
    <style>
        .profile-simple-wrapper {
            min-height: calc(100vh - 210px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 12px;
        }

        .profile-simple-card {
            width: 100%;
            max-width: 620px;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(15, 23, 42, 0.08);
            overflow: visible;
            border: 1px solid #eef2f6;
        }

        .profile-simple-banner {
            background: linear-gradient(135deg, #4b6575 0%, #2b3248 100%);
            border-top-left-radius: 14px;
            border-top-right-radius: 14px;
            padding: 34px 24px 72px;
            text-align: center;
            position: relative;
        }

        .profile-simple-banner h3 {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.45rem;
            margin-bottom: 8px;
        }

        .profile-role-pill {
            display: inline-block;
            background: #ffffff;
            color: #1e293b;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 3px 14px;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
        }

        .profile-avatar-float {
            position: relative;
            width: 112px;
            height: 112px;
            margin: -56px auto 12px;
            z-index: 2;
        }

        .profile-avatar-float img {
            width: 112px;
            height: 112px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #ffffff;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.18);
            background: #f8fafc;
        }

        .profile-img-overlay {
            position: absolute;
            top: 4px;
            left: 4px;
            width: 104px;
            height: 104px;
            background: rgba(0, 0, 0, 0.45);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.2s ease;
            cursor: pointer;
            border-radius: 50%;
        }

        .profile-avatar-float:hover .profile-img-overlay {
            opacity: 1;
        }

        .profile-camera-btn {
            position: absolute;
            bottom: 4px;
            right: 4px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #405189;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 2px solid #ffffff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
            margin: 0;
        }

        .profile-simple-body {
            padding: 10px 44px 36px;
        }

        .profile-info-row {
            display: flex;
            align-items: center;
            padding: 15px 4px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.96rem;
        }

        .profile-info-row:last-of-type {
            border-bottom: none;
        }

        .profile-info-label {
            width: 36%;
            color: #64748b;
            font-weight: 500;
        }

        .profile-info-value {
            width: 64%;
            color: #0f172a;
            font-weight: 600;
            word-break: break-word;
        }

        .profile-action-row {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 26px;
            flex-wrap: wrap;
        }

        .btn-change-pw {
            border: 1px solid #e5a99c;
            color: #d9735b;
            background: #ffffff;
            font-weight: 600;
            padding: 9px 18px;
            border-radius: 6px;
            font-size: 0.88rem;
            transition: all 0.15s ease;
        }

        .btn-change-pw:hover {
            background: #fef2f2;
            color: #c2410c;
            border-color: #d9735b;
        }

        .btn-edit-profile {
            background: #4b49ac;
            border: 1px solid #4b49ac;
            color: #ffffff;
            font-weight: 600;
            padding: 9px 22px;
            border-radius: 6px;
            font-size: 0.88rem;
            transition: all 0.15s ease;
        }

        .btn-edit-profile:hover {
            background: #3f3d96;
            border-color: #3f3d96;
            color: #ffffff;
        }

        @media (max-width: 576px) {
            .profile-simple-body {
                padding: 10px 20px 28px;
            }
            .profile-action-row {
                justify-content: center;
            }
        }
    </style>
@endsection

@section('content')
    <div class="page-content">
        <div class="container-fluid">
            <div class="profile-simple-wrapper">
                <div class="profile-simple-card">
                    {{-- Dark Gradient Top Banner --}}
                    <div class="profile-simple-banner">
                        <h3>{{ auth()->user()->name }}</h3>
                        <span class="profile-role-pill">{{ auth()->user()->role }}</span>
                    </div>

                    {{-- Centered Overlapping Avatar --}}
                    <div class="profile-avatar-float">
                        <img src="{{ auth()->user()->image ? Storage::url('users/' . auth()->user()->image) : asset('assets/images/users/user-dummy-img.jpg') }}"
                            id="profile-img-preview" alt="Profile Avatar">

                        @if (auth()->user()->image)
                            <div class="profile-img-overlay" id="btnDeleteImage" title="Hapus Foto Profil">
                                <i class="ri-delete-bin-fill text-white" style="font-size: 20px;"></i>
                            </div>
                        @endif

                        <label for="profile-img-file-input" class="profile-camera-btn" title="Ganti Foto Profil">
                            <i class="ri-camera-fill" style="font-size: 13px;"></i>
                        </label>
                        <input id="profile-img-file-input" type="file" name="image" accept="image/*" style="display: none;">
                    </div>

                    {{-- Clean Profile Details --}}
                    <div class="profile-simple-body">
                        <div class="profile-info-row">
                            <div class="profile-info-label">Email:</div>
                            <div class="profile-info-value">{{ auth()->user()->email }}</div>
                        </div>
                        <div class="profile-info-row">
                            <div class="profile-info-label">NIK:</div>
                            <div class="profile-info-value">
                                @if (auth()->user()->nik)
                                    {{ auth()->user()->nik }}
                                @else
                                    <span class="text-muted fw-normal fst-italic">-</span>
                                @endif
                            </div>
                        </div>
                        <div class="profile-info-row">
                            <div class="profile-info-label">Departemen:</div>
                            <div class="profile-info-value">
                                @if (auth()->user()->departemen)
                                    {{ auth()->user()->departemen }}
                                @else
                                    <span class="text-muted fw-normal fst-italic">-</span>
                                @endif
                            </div>
                        </div>
                        <div class="profile-info-row">
                            <div class="profile-info-label">Bagian:</div>
                            <div class="profile-info-value">
                                @if (auth()->user()->bagian)
                                    {{ auth()->user()->bagian }}
                                @else
                                    <span class="text-muted fw-normal fst-italic">-</span>
                                @endif
                            </div>
                        </div>
                        <div class="profile-info-row">
                            <div class="profile-info-label">Tanda Tangan:</div>
                            <div class="profile-info-value">
                                @php $userSigPath = auth()->user()->getSignaturePath(); @endphp
                                @if ($userSigPath)
                                    <img src="{{ asset('storage/' . $userSigPath) }}?v={{ time() }}" alt="TTD"
                                        style="max-height: 44px; border: 1px solid #e2e8f0; border-radius: 6px; padding: 2px; background: #fff;">
                                @else
                                    <span class="text-muted fw-normal fst-italic small">Belum ada tanda tangan tersimpan</span>
                                @endif
                            </div>
                        </div>

                        <div class="profile-action-row">
                            <button type="button" class="btn btn-change-pw" data-bs-toggle="modal" data-bs-target="#modalChangePassword">
                                <i class="ri-key-2-line me-1"></i> Change Password
                            </button>
                            <button type="button" class="btn btn-edit-profile" data-bs-toggle="modal" data-bs-target="#modalEditProfile">
                                <i class="ri-user-settings-line me-1"></i> Edit Profile
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Edit Profile --}}
    <div class="modal fade" id="modalEditProfile" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <form id="formProfile" class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                        <input type="hidden" name="id" value="{{ auth()->user()->id }}">
                        <input type="hidden" name="signature_data" id="signatureData">
                        <input type="hidden" name="clear_signature" id="clearSignature" value="0">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ auth()->user()->name }}">
                                <small class="text-danger errorName"></small>
                            </div>
                            <div class="col-md-6">
                                <label for="nik" class="form-label fw-semibold">NIK</label>
                                <input type="text" class="form-control" id="nik" name="nik" maxlength="50"
                                    value="{{ auth()->user()->nik }}">
                                <small class="text-danger errorNik"></small>
                            </div>
                            <div class="col-md-6">
                                <label for="departemen" class="form-label fw-semibold">Departemen</label>
                                <input type="text" class="form-control" id="departemen" name="departemen" maxlength="150"
                                    value="{{ auth()->user()->departemen }}" placeholder="Contoh: Quality Control (QC)">
                                <small class="text-danger errorDepartemen"></small>
                            </div>
                            <div class="col-md-6">
                                <label for="bagian" class="form-label fw-semibold">Bagian</label>
                                <input type="text" class="form-control" id="bagian" name="bagian" maxlength="150"
                                    value="{{ auth()->user()->bagian }}" placeholder="Contoh: QC RM / QC Lab">
                                <small class="text-danger errorBagian"></small>
                            </div>
                            <div class="col-12">
                                <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ auth()->user()->email }}">
                                <small class="text-danger errorEmail"></small>
                            </div>

                            {{-- Tanda Tangan Digital (Model WPM) --}}
                            <div class="col-12">
                                <label class="form-label fw-semibold">Tanda Tangan Digital <span class="text-muted fw-normal">(opsional)</span></label>
                                <div class="border rounded p-3 bg-light">
                                    <canvas id="signatureCanvas" style="width: 100%; height: 150px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; touch-action: none; cursor: crosshair;"></canvas>
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-danger" id="btnClearSignature">
                                            <i class="ri-eraser-line me-1"></i> Hapus Coretan
                                        </button>
                                        <small class="text-muted">Gambarkan tanda tangan Anda menggunakan mouse atau layar sentuh.</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="text-center border rounded p-3 bg-light-subtle">
                                    <div class="fw-semibold small mb-2">Tanda Tangan Saat Ini</div>
                                    <div id="currentSignaturePreview">
                                        @if ($userSigPath)
                                            <img src="{{ asset('storage/' . $userSigPath) }}?v={{ time() }}" alt="Tanda Tangan Saat Ini"
                                                style="max-height: 90px; background: #fff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 6px;">
                                        @else
                                            <div class="text-muted small py-3 border rounded bg-white">Belum ada tanda tangan tersimpan</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light py-2">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btnProfile" class="btn btn-edit-profile py-2 px-3">Simpan Perubahan</button>
                    </div>
            </form>
        </div>
    </div>

    {{-- Modal Change Password --}}
    <div class="modal fade" id="modalChangePassword" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Change Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formPassword">
                    <div class="modal-body">
                        <input type="hidden" name="id" value="{{ auth()->user()->id }}">
                        <div class="mb-3">
                            <label for="old_password" class="form-label fw-semibold">Kata Sandi Lama <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="old_password" name="old_password"
                                placeholder="Masukkan kata sandi lama">
                            <small class="text-danger errorOldPassword"></small>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Kata Sandi Baru <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="password" name="password"
                                placeholder="Masukkan kata sandi baru">
                            <small class="text-danger errorPassword"></small>
                        </div>
                        <div class="mb-0">
                            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="password_confirmation"
                                name="password_confirmation" placeholder="Masukkan konfirmasi kata sandi">
                            <small class="text-danger errorPasswordConfirmation"></small>
                        </div>
                    </div>
                    <div class="modal-footer bg-light py-2">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btnPassword" class="btn btn-primary py-2 px-3">Perbarui Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Signature Pad (Canvas mouse + layar sentuh)
            const sigCanvas = document.getElementById('signatureCanvas');
            const sigCtx = sigCanvas ? sigCanvas.getContext('2d') : null;
            let isDrawingSig = false;
            let hasDrawnSig = false;

            function resizeSignatureCanvas() {
                if (!sigCanvas || !sigCtx) return;
                const rect = sigCanvas.getBoundingClientRect();
                if (rect.width > 0) {
                    sigCanvas.width = rect.width;
                    sigCanvas.height = 150;
                    sigCtx.lineWidth = 2.2;
                    sigCtx.lineCap = 'round';
                    sigCtx.lineJoin = 'round';
                    sigCtx.strokeStyle = '#0f172a';
                }
            }

            $('#modalEditProfile').on('shown.bs.modal', function() {
                resizeSignatureCanvas();
                hasDrawnSig = false;
                $('#signatureData').val('');
                $('#clearSignature').val('0');
            });

            if (sigCanvas && sigCtx) {
                const getPos = (e) => {
                    const rect = sigCanvas.getBoundingClientRect();
                    return { x: e.clientX - rect.left, y: e.clientY - rect.top };
                };
                sigCanvas.addEventListener('pointerdown', (e) => {
                    isDrawingSig = true;
                    hasDrawnSig = true;
                    $('#clearSignature').val('0');
                    const pos = getPos(e);
                    sigCtx.beginPath();
                    sigCtx.moveTo(pos.x, pos.y);
                });
                sigCanvas.addEventListener('pointermove', (e) => {
                    if (!isDrawingSig) return;
                    const pos = getPos(e);
                    sigCtx.lineTo(pos.x, pos.y);
                    sigCtx.stroke();
                });
                window.addEventListener('pointerup', () => { isDrawingSig = false; });
            }

            $('#btnClearSignature').on('click', function() {
                if (sigCtx && sigCanvas) {
                    sigCtx.clearRect(0, 0, sigCanvas.width, sigCanvas.height);
                }
                hasDrawnSig = false;
                $('#signatureData').val('');
                $('#clearSignature').val('1');
            });

            $('#formProfile').submit(function(e) {
                e.preventDefault();
                if (hasDrawnSig && sigCanvas) {
                    $('#signatureData').val(sigCanvas.toDataURL('image/png'));
                }
                $.ajax({
                    data: new FormData(this),
                    url: "{{ route('profile.update') }}",
                    type: "POST",
                    dataType: 'json',
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $('#btnProfile').prop('disabled', true).html('Proses...');
                        $('#formProfile .form-control').removeClass('is-invalid');
                        $('#formProfile .text-danger').html('');
                    },
                    complete: function() {
                        $('#btnProfile').prop('disabled', false).text('Simpan');
                    },
                    success: function(response) {
                        $('#modalEditProfile').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Sukses',
                            text: response.message,
                        }).then(function() {
                            window.location.reload();
                        });
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            if (errors.name) {
                                $('#name').addClass('is-invalid');
                                $('#formProfile .errorName').html(errors.name.join('<br>'));
                            }
                            if (errors.nik) {
                                $('#nik').addClass('is-invalid');
                                $('#formProfile .errorNik').html(errors.nik.join('<br>'));
                            }
                            if (errors.departemen) {
                                $('#departemen').addClass('is-invalid');
                                $('#formProfile .errorDepartemen').html(errors.departemen.join('<br>'));
                            }
                            if (errors.bagian) {
                                $('#bagian').addClass('is-invalid');
                                $('#formProfile .errorBagian').html(errors.bagian.join('<br>'));
                            }
                            if (errors.email) {
                                $('#email').addClass('is-invalid');
                                $('#formProfile .errorEmail').html(errors.email.join('<br>'));
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Kesalahan',
                                text: 'Terjadi kesalahan, silakan coba lagi.',
                            });
                        }
                    }
                });
            });

            $('#formPassword').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    data: $(this).serialize(),
                    url: "{{ route('profile.updatePassword') }}",
                    type: "POST",
                    dataType: 'json',
                    beforeSend: function() {
                        $('#btnPassword').prop('disabled', true).html('Proses...');
                        $('#formPassword .form-control').removeClass('is-invalid');
                        $('#formPassword .text-danger').html('');
                    },
                    complete: function() {
                        $('#btnPassword').prop('disabled', false).text('Perbarui Password');
                    },
                    success: function(response) {
                        $('#formPassword').trigger('reset');
                        $('#modalChangePassword').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Sukses',
                            text: response.message,
                        }).then(function() {
                            window.location.reload();
                        });
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            if (errors.old_password) {
                                $('#old_password').addClass('is-invalid');
                                $('#formPassword .errorOldPassword').html(errors.old_password.join('<br>'));
                            }
                            if (errors.password) {
                                $('#password').addClass('is-invalid');
                                $('#formPassword .errorPassword').html(errors.password.join('<br>'));
                            }
                            if (errors.password_confirmation) {
                                $('#password_confirmation').addClass('is-invalid');
                                $('#formPassword .errorPasswordConfirmation').html(errors.password_confirmation.join('<br>'));
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Kesalahan',
                                text: 'Terjadi kesalahan, silakan coba lagi.',
                            });
                        }
                    }
                });
            });

            $('#profile-img-file-input').change(function() {
                var file = this.files[0];
                if (file) {
                    var formData = new FormData();
                    formData.append('image', file);
                    formData.append('id', '{{ auth()->user()->id }}');

                    $.ajax({
                        data: formData,
                        url: "{{ route('profile.updateImage') }}",
                        type: "POST",
                        dataType: 'json',
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            var reader = new FileReader();
                            reader.onload = function(e) {
                                $('#profile-img-preview').attr('src', e.target.result);
                            };
                            reader.readAsDataURL(file);

                            Swal.fire({
                                icon: 'success',
                                title: 'Sukses',
                                text: response.message,
                            }).then(function() {
                                window.location.reload();
                            });
                        },
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                let errors = xhr.responseJSON.errors;
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Kesalahan',
                                    text: errors.image ? errors.image[0] : 'Terjadi kesalahan.',
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Kesalahan',
                                    text: 'Terjadi kesalahan, silakan coba lagi.',
                                });
                            }
                        }
                    });
                }
            });

            $('#btnDeleteImage').click(function() {
                Swal.fire({
                    icon: 'warning',
                    title: 'Hapus Foto Profil',
                    text: 'Apakah Anda yakin ingin menghapus foto profil?',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#d33',
                }).then(function(result) {
                    if (result.isConfirmed) {
                        $.ajax({
                            data: {
                                id: '{{ auth()->user()->id }}'
                            },
                            url: "{{ route('profile.deleteImage') }}",
                            type: "POST",
                            dataType: 'json',
                            success: function(response) {
                                $('#profile-img-preview').attr('src',
                                    "{{ asset('assets/images/users/user-dummy-img.jpg') }}"
                                );
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Sukses',
                                    text: response.message,
                                }).then(function() {
                                    window.location.reload();
                                });
                            },
                            error: function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Kesalahan',
                                    text: 'Terjadi kesalahan, silakan coba lagi.',
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
