@extends('admin.main-admin')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Data Aset</h4>
            <button class="btn btn-primary btn-add-asset" data-bs-toggle="modal" data-bs-target="#assetModal">
                + Tambah Aset
            </button>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- MODAL TAMBAH / EDIT ASSET --}}
        <div class="modal fade" id="assetModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content rounded-4 border-0 shadow">
                    <form id="assetForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="_method" id="formMethod">
                        <input type="hidden" id="asset_id">

                        <div class="modal-header border-bottom-0 pt-4 px-4">
                            <h5 class="modal-title fw-bold text-dark-blue" id="assetModalTitle">
                                <i class="bi bi-box-seam me-2"></i>Tambah Aset Perusahaan
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body px-4">
                            <div class="row">
                                {{-- SISI KIRI: INFORMASI UTAMA --}}
                                <div class="col-md-7">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Judul / Nama Aset</label>
                                        <input type="text" name="title" id="title" class="form-control"
                                            placeholder="Contoh: Gedung Perkantoran A">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Ringkasan (Summary)</label>
                                        <textarea name="summary" id="summary" class="form-control" rows="2" placeholder="Penjelasan singkat..."></textarea>
                                    </div>

                                    <div class="row">
                                        {{-- <div class="col-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Tipe</label>
                                                <select name="type" id="type" class="form-select">
                                                    <option value="">Pilih Tipe</option>
                                                    <option value="Internal">Internal</option>
                                                    <option value="Eksternal">Eksternal</option>
                                                </select>
                                            </div>
                                        </div> --}}
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Kategori</label>
                                                <select name="category_id" id="category_id" class="form-select">
                                                    <option value="">-- Pilih Kategori --</option>
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category->id }}">
                                                            {{ $category->category_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Harga (Opsional)</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">Rp</span>
                                                    <input type="number" name="price" id="price"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Lokasi</label>
                                                <input type="text" name="location" id="location" class="form-control"
                                                    placeholder="Kota / Alamat">
                                            </div>
                                        </div>
                                        {{-- DESKRIPSI LENGKAP (FULL WIDTH) --}}
                                        <div class="col-12 mt-2">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Deskripsi Lengkap</label>
                                                <textarea name="description" id="description" class="form-control" rows="4"
                                                    placeholder="Jelaskan detail aset di sini..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- SISI KANAN: MEDIA & STATUS --}}
                                <div class="col-md-5">
                                    {{-- THUMBNAIL PREVIEW --}}
                                    <div class="mb-3 text-center">
                                        <label class="form-label d-block text-start fw-semibold">Thumbnail Aset</label>
                                        <div class="position-relative d-inline-block w-100">
                                            <img src="{{ asset('img/no-image.png') }}" id="previewAssetThumbnail"
                                                class="img-fluid rounded-4 mb-2 border w-100"
                                                style="height:180px; object-fit: cover;">
                                        </div>
                                        <input type="file" name="thumbnail" id="thumbnail"
                                            class="form-control form-control-sm shadow-sm mt-1 photo-input"
                                            accept="image/*">
                                    </div>

                                    <div class="card bg-light border-0 rounded-4">
                                        <div class="card-body p-3">
                                            <div class="form-check form-switch mb-2">
                                                <input class="form-check-input" type="checkbox" name="is_featured"
                                                    id="is_featured">
                                                <label class="form-check-label fw-medium" for="is_featured">Tampilkan di
                                                    Beranda (Featured)</label>
                                            </div>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="is_active"
                                                    id="is_active" checked>
                                                <label class="form-check-label fw-medium" for="is_active">Aktif /
                                                    Publikasikan</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <label class="form-label fw-semibold">Galeri Foto (Multiple)</label>
                                        <input type="file" name="photos[]" id="photos"
                                            class="form-control form-control-sm" multiple accept="image/*">
                                        <small class="text-muted" style="font-size: 0.7rem;">Anda bisa memilih lebih dari
                                            1 foto.</small>
                                        <div class="mt-2 d-flex flex-wrap gap-2" id="photosPreview"></div>
                                    </div>
                                </div>
                                <div class="row mt-3 p-3 bg-light rounded-4 border mx-1">
                                    <div class="col-12 mb-2">
                                        <h6 class="fw-bold text-primary"><i class="bi bi-percent me-2"></i>Pengaturan
                                            Diskon</h6>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold small">Tipe Diskon</label>
                                        <select name="discount_type" id="discount_type"
                                            class="form-select form-select-sm">
                                            <option value="">Tidak ada</option>
                                            <option value="percentage">Persen (%)</option>
                                            <option value="fixed">Potongan Harga (Nominal)</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold small">Nilai Diskon</label>
                                        <input type="number" name="discount_value" id="discount_value"
                                            class="form-control form-control-sm" placeholder="0">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">Tanggal Mulai</label>
                                        <input type="date" name="discount_start" id="discount_start"
                                            class="form-control form-control-sm">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">Tanggal Berakhir</label>
                                        <input type="date" name="discount_end" id="discount_end"
                                            class="form-control form-control-sm">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer border-top-0 pb-4 px-4">
                            <button type="button" class="btn btn-light px-4 rounded-pill"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-4 rounded-pill" id="submitBtn">
                                <i class="bi bi-save me-2"></i>Simpan Aset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <table id="assetTable" class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">Thumbnail</th>
                            <th>Judul Aset</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Lokasi</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($assets as $i => $aset)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td class="text-center">
                                    @if ($aset->thumbnail)
                                        <img src="{{ asset('storage/' . $aset->thumbnail) }}" class="rounded-3"
                                            width="50" height="50" style="object-fit: cover;">
                                    @else
                                        <img src="{{ asset('img/no-image.png') }}" class="rounded-3" width="50">
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $aset->title }}</div>
                                    <small class="text-muted">{{ Str::limit($aset->summary, 40) }}</small>
                                </td>
                                <td>
                                    {{-- <span class="badge bg-primary-subtle text-primary">{{ $aset->type }}</span> --}}
                                    <div class="">{{ $aset->category->category_name }}</div>
                                </td>
                                <td>Rp {{ number_format($aset->price, 0, ',', '.') }}</td>
                                <td><small>{{ $aset->location ?? '-' }}</small></td>

                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <button type="button" class="btn btn-outline-warning btn-edit-asset"
                                            data-bs-toggle="modal" data-bs-target="#assetModal"
                                            data-id="{{ $aset->id }}" data-title="{{ $aset->title }}"
                                            data-summary="{{ $aset->summary }}"
                                            data-description="{{ $aset->description }}"
                                            {{-- data-type="{{ $aset->type }}" --}}
                                            data-category_id="{{ $aset->category_id }}" data-price="{{ $aset->price }}"
                                            data-location="{{ $aset->location }}"
                                            data-is_featured="{{ $aset->is_featured }}"
                                            data-is_active="{{ $aset->is_active }}"
                                            data-thumbnail="{{ $aset->thumbnail ? asset('storage/' . $aset->thumbnail) : asset('img/no-image.png') }}"
                                            data-photos='@json($aset->photos)'
                                            data-discount_type="{{ $aset->discount_type }}"
                                            data-discount_value="{{ $aset->discount_value }}"
                                            data-discount_start="{{ optional($aset->discount_start)->format('Y-m-d') }}"
                                            data-discount_end="{{ optional($aset->discount_end)->format('Y-m-d') }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <form action="{{ route('admin.asset.destroy', $aset->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin hapus Aset ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.addEventListener('change', function(e) {
                if (e.target.id !== 'photos') return;

                const files = e.target.files;
                if (!files || files.length === 0) return;

                const preview = document.getElementById('photosPreview');
                preview.innerHTML = '';

                Array.from(files).forEach(file => {
                    if (!file.type.startsWith('image/')) return;

                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        const img = document.createElement('img');
                        img.src = ev.target.result;
                        img.className = 'rounded border';
                        img.style.width = '80px';
                        img.style.height = '80px';
                        img.style.objectFit = 'cover';

                        preview.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                });
            });

            /* PHONE NUMBER: ANGKA ONLY */
            const phoneInput = document.getElementById('phone_number');
            if (phoneInput) {
                phoneInput.addEventListener('input', function() {
                    this.value = this.value.replace(/\D/g, '');
                });
            }

            /* PREVIEW FOTO */
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('photo-input')) {
                    const file = e.target.files[0];
                    if (!file) return;

                    const reader = new FileReader();
                    reader.onload = ev => {
                        document.getElementById('previewAssetThumbnail').src = ev.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });

            /* MODE TAMBAH */
            document.querySelector('.btn-add-asset')?.addEventListener('click', function() {
                const form = document.getElementById('assetForm');
                const methodInput = document.getElementById('formMethod');

                form.action = "{{ route('admin.asset.store') }}";

                methodInput.removeAttribute('name');
                methodInput.value = '';

                form.reset();

                document.getElementById('assetModalTitle').innerText = 'Tambah Aset';
                document.getElementById('submitBtn').innerText = 'Simpan';
                document.getElementById('previewAssetThumbnail').src = "{{ asset('img/no-image.png') }}";
                document.getElementById('photosPreview').innerHTML = '';
                document.getElementById('photos').value = '';
            });

            document.addEventListener('click', function(e) {
                // Mengikuti selector yang kamu minta
                const btn = e.target.closest('.btn-edit-asset');
                if (!btn) return;

                const form = document.getElementById('assetForm');
                const methodInput = document.getElementById('formMethod');

                // Isi field berdasarkan dataset (sesuai migration)
                document.getElementById('asset_id').value = btn.dataset.id;
                document.getElementById('title').value = btn.dataset.title || '';
                document.getElementById('summary').value = btn.dataset.summary || '';
                document.getElementById('description').value = btn.dataset.description || '';
                // document.getElementById('type').value = btn.dataset.type || '';
                document.getElementById('category_id').value = btn.dataset.category_id || '';
                document.getElementById('price').value = btn.dataset.price || '';
                document.getElementById('location').value = btn.dataset.location || '';

                document.getElementById('discount_type').value = btn.dataset.discount_type || '';
                document.getElementById('discount_value').value = btn.dataset.discount_value || '';
                document.getElementById('discount_start').value = btn.dataset.discount_start || '';
                document.getElementById('discount_end').value = btn.dataset.discount_end || '';

                // Handle Switch/Checkbox
                document.getElementById('is_featured').checked = (btn.dataset.is_featured == "1");
                document.getElementById('is_active').checked = (btn.dataset.is_active == "1");

                // Handle Preview Image
                document.getElementById('previewAssetThumbnail').src = btn.dataset.thumbnail;

                // Atur URL Action & Method Update
                form.action = `/admin/aset/update/${btn.dataset.id}`;
                methodInput.setAttribute('name', '_method');
                methodInput.value = 'PUT';

                // Sesuaikan teks tombol dan judul modal
                document.getElementById('assetModalTitle').innerText = 'Edit Aset';
                document.getElementById('submitBtn').innerText = 'Update Aset';

                document.getElementById('photosPreview').innerHTML = '';
                document.getElementById('photos').value = '';

                const preview = document.getElementById('photosPreview');
                preview.innerHTML = '';

                if (btn.dataset.photos) {
                    try {
                        const photos = JSON.parse(btn.dataset.photos || '[]');

                        photos.forEach(path => {
                            const img = document.createElement('img');
                            img.src = '/storage/' + path;
                            img.className = 'rounded border';
                            img.style.width = '80px';
                            img.style.height = '80px';
                            img.style.objectFit = 'cover';

                            preview.appendChild(img);
                        });
                    } catch (e) {
                        console.error('Format photos tidak valid', e);
                    }
                }
            });

            /* DATATABLE */
            $(document).ready(function() {
                $('#assetTable').DataTable({
                    pageLength: 10,
                    ordering: true,
                    searching: true,
                    responsive: true,
                    scrollX: true,
                    autoWidth: false,
                    language: {
                        search: "Cari:",
                        lengthMenu: "Tampilkan _MENU_ data",
                        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                        paginate: {
                            previous: "‹",
                            next: "›"
                        }
                    }
                });
            });
        });
    </script>
@endsection
