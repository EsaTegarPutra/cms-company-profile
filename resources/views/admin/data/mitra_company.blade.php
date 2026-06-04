@extends('admin.main-admin')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Data Mitra</h4>
            <button class="btn btn-primary btn-add-mitra" data-bs-toggle="modal" data-bs-target="#mitraModal">
                + Tambah Mitra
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

        {{-- MODAL TAMBAH / EDIT --}}
        <div class="modal fade" id="mitraModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content rounded-4">
                    <form id="mitraForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="_method" id="formMethod">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="mitraModalTitle">Tambah Mitra</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="mitra_id">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Mitra</label>
                                        <input type="text" name="mitra_name" id="mitra_name" class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Mitra Deskripsi</label>
                                        <input type="text" name="mitra_description" id="mitra_description"
                                            class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    {{-- FOTO --}}
                                    <div class="mb-3 text-center">
                                        <img src="{{ asset('img/no-image.png') }}" id="previewMitraLogo"
                                            class="img-fluid rounded-3 mb-2" style="max-height:180px">

                                        <input type="file" name="mitra_logo" id="mitra_logo"
                                            class="form-control form-control-sm photo-input" accept="image/*">
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary" id="submitBtn">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <table id="mitraTable" class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama Mitra</th>
                            <th>Mitra Deskripsi</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mitras as $i => $mitra)
                            <tr>
                                <td>{{ $i + 1 }}</td>

                                <td class="text-center align-middle">
                                    @if ($mitra->mitra_logo)
                                        <img src="{{ asset('storage/' . $mitra->mitra_logo) }}"
                                            style=" width:80px; height:60px; object-fit:contain; display:block; margin:auto;">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $mitra->mitra_name }}</td>
                                <td>{{ $mitra->mitra_description }}</td>
                                <td class="text-center d-flex gap-1">
                                    <button type="button" class="btn btn-outline-warning btn-edit-mitra"
                                        data-bs-toggle="modal" data-bs-target="#mitraModal" data-id="{{ $mitra->id }}"
                                        data-mitra_name="{{ $mitra->mitra_name }}"
                                        data-mitra_description="{{ $mitra->mitra_description }}"
                                        data-mitra_logo="{{ $mitra->mitra_logo ? asset('storage/' . $mitra->mitra_logo) : asset('img/no-image.png') }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <form action="{{ route('admin.mitra.destroy', $mitra->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin hapus Mitra?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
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

            /* PREVIEW FOTO */
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('photo-input')) {
                    const file = e.target.files[0];
                    if (!file) return;

                    const reader = new FileReader();
                    reader.onload = ev => {
                        document.getElementById('previewMitraLogo').src = ev.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });

            /* MODE TAMBAH */
            document.querySelector('.btn-add-mitra')?.addEventListener('click', function() {
                const form = document.getElementById('mitraForm');
                const methodInput = document.getElementById('formMethod');

                form.action = "{{ route('admin.mitra.store') }}";
                methodInput.removeAttribute('name');
                methodInput.value = '';

                form.reset();

                document.getElementById('mitraModalTitle').innerText = 'Tambah Mitra';
                document.getElementById('submitBtn').innerText = 'Simpan';
                document.getElementById('previewMitraLogo').src = "{{ asset('img/no-image.png') }}";
            });

            /* MODE EDIT */
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('.btn-edit-mitra');
                if (!btn) return;

                const form = document.getElementById('mitraForm');
                const methodInput = document.getElementById('formMethod');

                document.getElementById('mitra_name').value = btn.dataset.mitra_name || '';
                document.getElementById('mitra_description').value = btn.dataset.mitra_description || '';
                document.getElementById('previewMitraLogo').src = btn.dataset.mitra_logo ||
                    "{{ asset('img/no-image.png') }}";

                form.action = `/admin/mitra/update/${btn.dataset.id}`;
                methodInput.setAttribute('name', '_method');
                methodInput.value = 'PUT';

                document.getElementById('mitraModalTitle').innerText = 'Edit Mitra';
                document.getElementById('submitBtn').innerText = 'Update';
            });

            /* DATATABLE */
            $('#mitraTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                responsive: true,
                scrollY: '50vh',
                scrollX: true,
                scrollCollapse: true,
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
    </script>
@endsection
