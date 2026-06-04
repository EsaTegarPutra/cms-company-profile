@extends('admin.main-admin')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Data Kategori</h4>
            <button class="btn btn-primary btn-add-category" data-bs-toggle="modal" data-bs-target="#categoryModal">
                + Tambah Kategori
            </button>
        </div>

        {{-- MODAL TAMBAH / EDIT --}}
        <div class="modal fade" id="categoryModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content rounded-4">
                    <form id="categoryForm" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="_method" id="formMethod">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="categoryModalTitle">Tambah Kategori</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="category_id">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Kategori</label>
                                        <input type="text" name="category_name" id="category_name" class="form-control">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Deskripsi</label>
                                        <input type="text" name="category_description" id="category_description"
                                            class="form-control">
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
                <table id="categoryTable" class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $i => $category)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $category->category_name }}</td>
                                <td>{{ $category->category_description }}</td>
                                <td class="text-center d-flex gap-1">
                                    <button type="button" class="btn btn-outline-warning btn-edit-category btn-edit"
                                         data-bs-toggle="modal" data-bs-target="#categoryModal"
                                        data-id="{{ $category->id }}" data-category_name="{{ $category->category_name }}"
                                        data-category_description="{{ $category->category_description }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <form action="{{ route('admin.category.destroy', $category->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin hapus Kategori ini?')">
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

            const form = document.getElementById('categoryForm');
            const methodInput = document.getElementById('formMethod');

            /* TAMBAH */
            document.querySelector('.btn-add-category').addEventListener('click', () => {
                methodInput.removeAttribute('name');
                methodInput.value = '';

                form.reset();

                form.action = "{{ route('admin.category.store') }}";

                document.getElementById('categoryModalTitle').innerText = 'Tambah Kategori';
                document.getElementById('submitBtn').innerText = 'Simpan';
            });

            /* EDIT */
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('.btn-edit-category');
                if (!btn) return;

                const methodInput = document.getElementById('formMethod');

                document.getElementById('category_name').value = btn.dataset.category_name;
                document.getElementById('category_description').value = btn.dataset.category_description;

                form.action = `/admin/category/update/${btn.dataset.id}`;
                methodInput.setAttribute('name', '_method');
                methodInput.value = 'PUT';

                document.getElementById('categoryModalTitle').innerText = 'Edit Kategori';
                document.getElementById('submitBtn').innerText = 'Update';
            });

            // /* SUBMIT AJAX */
            // form.addEventListener('submit', function(e) {
            //     e.preventDefault();

            //     let formData = new FormData(form);

            //     // default POST
            //     let method = 'POST';

            //     // kalau update, spoof method ke PUT
            //     if (form.action.includes('update')) {
            //         formData.append('_method', 'PUT');
            //     }

            //     fetch(form.action, {
            //             method: 'POST',
            //             headers: {
            //                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            //                 'Accept': 'application/json'
            //             },
            //             body: formData
            //         })
            //         .then(res => {
            //             if (!res.ok) throw res;
            //             return res.json();
            //         })
            //         .then(data => {

            //             const name = document.getElementById('category_name').value;
            //             const desc = document.getElementById('category_description').value;

            //             const table = $('#categoryTable').DataTable();

            //             // TAMBAH
            //             if (!form.action.includes('update')) {

            //                 table.row.add([
            //                     '', // nomor nanti kita generate ulang
            //                     name,
            //                     desc,
            //                     `<button type="button" class="btn btn-outline-warning btn-edit-category"
        //                         data-bs-toggle="modal"
        //                         data-bs-target="#categoryModal"
        //                         data-id="${data.id ?? ''}"
        //                         data-category_name="${name}"
        //                         data-category_description="${desc}">
        //                         <i class="bi bi-pencil"></i>
        //                     </button>
        //                     <button class="btn btn-outline-danger btn-delete-category"
        //                         data-id="${data.id ?? ''}">
        //                         <i class="bi bi-trash"></i>
        //                     </button>`
            //                 ]).draw(false);

            //             }
            //             // EDIT
            //             else {

            //                 const id = form.action.split('/').pop();

            //                 const row = document.querySelector(`.btn-edit-category[data-id="${id}"]`)
            //                     ?.closest('tr');

            //                 if (row) {
            //                     table.row(row).data([
            //                         '',
            //                         name,
            //                         desc,
            //                         `<button type="button" class="btn btn-outline-warning btn-edit-category"
        //                             data-bs-toggle="modal"
        //                             data-bs-target="#categoryModal"
        //                             data-id="${id}"
        //                             data-category_name="${name}"
        //                             data-category_description="${desc}">
        //                             <i class="bi bi-pencil"></i>
        //                         </button>
        //                         <button class="btn btn-outline-danger btn-delete-category"
        //                             data-id="${id}">
        //                             <i class="bi bi-trash"></i>
        //                         </button>`
            //                     ]).draw(false);
            //                 }
            //             }

            //             Swal.fire({
            //                 icon: 'success',
            //                 title: 'Berhasil!',
            //                 text: data.message
            //             });

            //             form.reset();
            //             bootstrap.Modal.getInstance(document.getElementById('categoryModal')).hide();

            //         })
            //         .catch(async err => {

            //             let message = 'Terjadi kesalahan';

            //             if (err.json) {
            //                 // kalau memang response dari server
            //                 try {
            //                     const error = await err.json();
            //                     message = Object.values(error.errors ?? {}).flat().join('<br>') ||
            //                         error.message;
            //                 } catch {
            //                     message = 'Gagal parsing error';
            //                 }
            //             } else {
            //                 // kalau error JS / network
            //                 message = err.message;
            //             }

            //             Swal.fire({
            //                 icon: 'error',
            //                 title: 'Error!',
            //                 html: message
            //             });
            //         });
            // });

            /* DATATABLE */
            let table = $('#categoryTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                responsive: true,
                scrollY: '50vh',
                scrollX: true,
                scrollCollapse: true,
                autoWidth: false,
                columnDefs: [{
                    targets: 0,
                    searchable: false,
                    orderable: false
                }],
                order: [
                    [1, 'asc']
                ],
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

            table.on('order.dt search.dt draw.dt', function() {
                table.column(0, {
                        search: 'applied',
                        order: 'applied'
                    })
                    .nodes()
                    .each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
            }).draw();



            // /* DELETE */
            // document.addEventListener('click', function(e) {
            //     const btn = e.target.closest('.btn-delete-category');
            //     if (!btn) return;

            //     const id = btn.dataset.id;

            //     Swal.fire({
            //         title: 'Yakin mau hapus?',
            //         text: 'Data asset yang terkait kategori ini juga akan terhapus',
            //         icon: 'warning',
            //         showCancelButton: true
            //     }).then(result => {

            //         if (!result.isConfirmed) return;

            //         fetch(`/admin/category/destroy/${id}`, {
            //                 method: 'POST',
            //                 headers: {
            //                     'X-CSRF-TOKEN': document.querySelector(
            //                         'meta[name="csrf-token"]').content,
            //                     'Accept': 'application/json'
            //                 },
            //                 body: new URLSearchParams({
            //                     _method: 'DELETE'
            //                 })
            //             })
            //             .then(res => {
            //                 if (!res.ok) throw res;
            //                 return res.json();
            //             })
            //             .then(data => {

            //                 Swal.fire({
            //                     icon: 'success',
            //                     title: 'Berhasil!',
            //                     text: data.message
            //                 });

            //                 // 🔥 hapus row dari DataTable (bukan DOM biasa)
            //                 table.row(btn.closest('tr')).remove().draw();

            //             })
            //             .catch(async err => {

            //                 let message = 'Gagal hapus data';

            //                 try {
            //                     const error = await err.json();
            //                     message = error.message || message;
            //                 } catch {}

            //                 Swal.fire('Error', message, 'error');
            //             });

            //     });
            // });
        });
    </script>
@endsection
