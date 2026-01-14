{{-- resources/views/portal/avatar.blade.php --}}
@extends('layouts.portal')

@section('title', 'Ubah Foto Profil')

@push('head')
    {{-- CropperJS --}}
    <link rel="stylesheet" href="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.css" />

    <style>
        .account-bg {
            min-height: 100vh;
            width: 100%;
            background-image: url('{{ asset('portal/assets/img/bg/mine-page-bg.png') }}');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center 70%;
            background-attachment: fixed;
            padding-top: 90px;
            padding-bottom: 90px;
            overflow: hidden;
        }

        .card-wrap {
            background: rgba(255, 255, 255, .92);
            border-radius: 18px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, .10);
            border: 1px solid rgba(2, 132, 199, .10);
            padding: 24px;
            max-width: 1000px;
            margin: 0 auto;
        }

        .page-title-center {
            text-align: center;
            margin-bottom: 22px;
        }

        .page-title-center h2 {
            margin: 0;
            font-weight: 800;
            letter-spacing: .02em;
            color: #1e3a8a;
            font-size: 34px;
        }

        .page-title-center p {
            margin: 8px 0 0;
            color: #64748b;
        }

        .btn-primary-solid {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 18px;
            border-radius: 10px;
            border: none;
            font-weight: 700;
            background: #2563eb;
            color: #fff;
            box-shadow: 0 10px 18px rgba(37, 99, 235, .25);
        }

        .btn-primary-solid:hover {
            background: #1d4ed8;
            color: #fff;
        }

        .btn-soft {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border-radius: 10px;
            border: 1px solid rgba(2, 132, 199, .18);
            background: #ffffff;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
        }

        .btn-soft:hover {
            background: #f8fafc;
        }

        .help-text {
            font-size: 12px;
            color: #64748b;
            margin-top: 8px;
        }

        .preview-circle {
            width: 160px;
            height: 160px;
            border-radius: 999px;
            overflow: hidden;
            border: 3px solid rgba(37, 99, 235, .35);
            background: #fff;
            box-shadow: 0 12px 24px rgba(15, 23, 42, .08);
            margin: 0 auto;
        }

        .cropper-wrap {
            background: #fff;
            border-radius: 14px;
            border: 1px solid rgba(2, 132, 199, .18);
            box-shadow: 0 10px 20px rgba(15, 23, 42, .06);
            padding: 14px;
        }

        .crop-area {
            width: 100%;
            max-height: 420px;
            overflow: hidden;
            border-radius: 12px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #imageToCrop {
            max-width: 100%;
            display: none;
            /* tampil setelah pilih file */
        }

        .toolbar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-start;
            margin-top: 12px;
        }

        .range {
            width: 220px;
        }

        .divider {
            height: 1px;
            background: rgba(2, 132, 199, .12);
            margin: 16px 0;
        }
    </style>
@endpush

@section('content')
    <div class="account-bg">
        <div class="container">
            <div class="page-title-center">
                <h2>Ubah Foto Profil</h2>
                <p>Zoom, geser, dan crop foto. Lalu simpan.</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali:</strong>
                    <ul style="margin:8px 0 0 18px;">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card-wrap">
                <div class="row" style="align-items:flex-start;">

                    {{-- KIRI: PREVIEW BULAT --}}
                    <div class="col-md-4" style="text-align:center; margin-bottom:18px;">
                        @php
  $avatarSrc = !empty($user->photo_path)
    ? asset('storage/'.$user->photo_path).'?v='.optional($user->updated_at)->timestamp
    : ($user->profile_photo_url ?? asset('portal/assets/img/avatar-default.png'));
@endphp

<div class="preview-circle" id="previewCircle">
  <img src="{{ $avatarSrc }}" alt="Foto Profil" style="width:100%; height:100%; object-fit:cover;">
</div>

                        <div class="divider"></div>

                        <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
                            <a href="{{ route('portal.account') }}" class="btn-soft">
                                <i class="fa fa-arrow-left"></i>&nbsp; Kembali
                            </a>

                            <button type="button" class="btn-soft" id="btnPick">
                                <i class="fa fa-image"></i>&nbsp; Pilih Foto
                            </button>
                        </div>

                        <input type="file" id="fileInput" accept="image/png,image/jpeg" style="display:none;">
                        <div class="help-text">Format: JPG/PNG, rekomendasi foto wajah.</div>
                    </div>

                    {{-- KANAN: CROPPER + KONTROL --}}
                    <div class="col-md-8">
                        <div class="cropper-wrap">

                            <div class="crop-area">
                                <img id="imageToCrop" alt="image">
                                <div id="emptyHint" style="padding:26px; color:#64748b; text-align:center;">
                                    Klik <strong>Pilih Foto</strong> untuk mulai mengatur crop.
                                </div>
                            </div>

                            <div class="toolbar">
                                <button type="button" class="btn-soft" id="zoomOut" disabled>
                                    <i class="fa fa-search-minus"></i>
                                </button>

                                <input type="range" class="range" id="zoomRange" min="0" max="100" value="50" disabled>

                                <button type="button" class="btn-soft" id="zoomIn" disabled>
                                    <i class="fa fa-search-plus"></i>
                                </button>

                                <button type="button" class="btn-soft" id="reset" disabled>
                                    <i class="fa fa-undo"></i>&nbsp; Reset
                                </button>
                            </div>

                            <div class="divider"></div>

                            <form method="POST" action="{{ route('portal.avatar.update') }}" id="cropForm">
                                @csrf
                                @method('PUT')

                                <input type="hidden" name="cropped_image" id="croppedImage">

                                <div style="display:flex; justify-content:flex-end; gap:10px; flex-wrap:wrap;">
                                    <button type="submit" class="btn-primary-solid" id="btnSave" disabled>
                                        <i class="fa fa-save"></i>&nbsp; Simpan Foto
                                    </button>
                                </div>

                                <div class="help-text">
                                    Tips: gunakan zoom slider, lalu geser gambar untuk mengatur posisi.
                                </div>
                            </form>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.js"></script>

    <script>
        (function () {
            const btnPick = document.getElementById('btnPick');
            const fileInput = document.getElementById('fileInput');
            const img = document.getElementById('imageToCrop');
            const emptyHint = document.getElementById('emptyHint');
            const previewCircle = document.getElementById('previewCircle');

            const zoomOut = document.getElementById('zoomOut');
            const zoomIn = document.getElementById('zoomIn');
            const zoomRange = document.getElementById('zoomRange');
            const reset = document.getElementById('reset');

            const btnSave = document.getElementById('btnSave');
            const croppedImage = document.getElementById('croppedImage');
            const cropForm = document.getElementById('cropForm');

            let cropper = null;
            let zoomMin = -0.5;
            let zoomMax = 0.5;

            function setControls(enabled) {
                zoomOut.disabled = !enabled;
                zoomIn.disabled = !enabled;
                zoomRange.disabled = !enabled;
                reset.disabled = !enabled;
                btnSave.disabled = !enabled;
            }

            function rangeToZoom(v) {
                // 0..100 -> zoomMin..zoomMax
                const t = v / 100;
                return zoomMin + (zoomMax - zoomMin) * t;
            }

            function clearPreview() {
                previewCircle.innerHTML = '';
            }

            btnPick.addEventListener('click', function () {
                fileInput.click();
            });

            fileInput.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) return;

                if (!/^image\/(png|jpeg)$/.test(file.type)) {
                    alert('Format harus JPG/PNG.');
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran maksimal 2MB.');
                    return;
                }

                const url = URL.createObjectURL(file);

                img.src = url;
                img.style.display = 'block';
                emptyHint.style.display = 'none';

                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }

                clearPreview();

                cropper = new Cropper(img, {
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 1,
                    aspectRatio: 1,
                    background: false,
                    responsive: true,
                    movable: true,
                    zoomable: true,
                    scalable: false,
                    rotatable: false,
                    cropBoxMovable: false,
                    cropBoxResizable: false,
                    guides: false,
                    center: true,
                    highlight: false,

                    // ✅ INI YANG PENTING
                    preview: '#previewCircle',
                    ready() {
                        // enable controls
                        setControls(true);
                        zoomRange.value = 50;
                    },
                    crop() {
                        // Cropper preview default bukan bulat, kita mask via CSS previewCircle overflow radius
                    }
                });
            });

            zoomOut.addEventListener('click', function () {
                if (!cropper) return;
                cropper.zoom(-0.1);
            });

            zoomIn.addEventListener('click', function () {
                if (!cropper) return;
                cropper.zoom(0.1);
            });

            zoomRange.addEventListener('input', function () {
                if (!cropper) return;
                // Cara aman: reset zoom lalu apply target zoom relatif
                cropper.zoomTo(1); // base
                const z = rangeToZoom(parseInt(this.value || '50', 10));
                // zoomTo pakai scale absolut, jadi kita pakai 1 + z
                cropper.zoomTo(1 + z);
            });

            reset.addEventListener('click', function () {
                if (!cropper) return;
                cropper.reset();
                zoomRange.value = 50;
            });

            cropForm.addEventListener('submit', function (e) {
                if (!cropper) {
                    e.preventDefault();
                    alert('Pilih foto dulu.');
                    return;
                }

                // hasil crop jadi 512x512 biar ringan & rapi
                const canvas = cropper.getCroppedCanvas({
                    width: 512,
                    height: 512,
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: 'high'
                });

                // simpan sebagai PNG biar transparan aman, atau jpeg kalau mau lebih kecil
                const dataUrl = canvas.toDataURL('image/png', 0.92);
                croppedImage.value = dataUrl;
            });
        })();
    </script>
@endpush