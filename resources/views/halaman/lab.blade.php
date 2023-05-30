@extends('../layouts/main')
@section('main')
    <div class="pagetitle mb-3">
        <h1>Lab</h1>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show text-center mt-3">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if (session('failed'))
                            <div class="alert alert-danger alert-dismissible fade show text-center mt-3">
                                {{ session('failed') }}
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-2 mt-4 text-center">
                                <a href="#" class="btn btn-outline-success" data-bs-toggle="modal"
                                    data-bs-target="#ModalTambahLab">Tambah Lab</a>
                            </div>
                            <div class="col-md-10">
                                <div class="form-outline mt-4">
                                    <form action="/lab">
                                        <input type="search" id="search" name="search" class="form-control mb-4"
                                            placeholder="Masukan No Ruangan yang di Cari" aria-label="Search" />
                                    </form>

                                </div>
                            </div>
                        </div>


                        <!-- End Search -->
                        <div class="table-responsive">
                            <table class="table table-hover text-center align-middle" id="tabel_search">
                                <thead>
                                    <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">No Ruangan</th>
                                        <th scope="col">Barcode</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($labs as $data)
                                        <tr>
                                            <td>{{ ($labs->currentPage() - 1) * $labs->perPage() + $loop->iteration }}
                                            </td>
                                            <td>{{ $data->room }}</td>
                                            <td class="justify-content-center align-items-center">
                                                <a class="d-flex justify-content-center"data-bs-toggle="modal"
                                                    data-bs-target="#ModalBarcode{{ $data->id_tml }}">
                                                    <div class="img-thumbnail small" style="width: 200px;">
                                                        {!! QrCode::size(100)->generate(strval($data->id_tml)) !!}
                                                    </div>
                                                </a>
                                            </td>
                                            <td>

                                                <a href="#" class="btn btn-outline-warning btn-sm m-1"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#ModalEditLab{{ $data->id_tml }}">Edit</a>
                                                <a href="#" class="btn btn-outline-danger btn-sm m-1"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#ModalHapusLab{{ $data->id_tml }}">Hapus</a>
                                                <div class="modal fade modal-lg" id="ModalEditLab{{ $data->id_tml }}"
                                                    tabindex="-1" aria-labelledby="EditLab" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <form class="row g-3 needs-validation" novalidate
                                                            action="/edit_lab/{{ $data->id_tml }}" method="post">
                                                            @csrf
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="EditLab">Edit Lab</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body  text-start">
                                                                    <div class="row mt-3">
                                                                        <label class="col-sm-3 col-form-label">No
                                                                            Ruangan</label>
                                                                        <div class="col-sm-9">
                                                                            <input type="text" name="room"
                                                                                class="form-control" required
                                                                                placeholder="Masukan No Ruangan"
                                                                                maxlength="10" value="{{ $data->room }}">
                                                                            <div class="invalid-feedback">Masukan No Ruangan
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <div class="container text-center mt-3">
                                                                        <button type="button" class="btn btn-secondary"
                                                                            data-bs-dismiss="modal">Batal
                                                                        </button>
                                                                        <button type="submit" class="btn btn-primary"
                                                                            name="edit">
                                                                            Edit
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                                <!--AKHIR MODAL Edit-->
                                                <div class="modal fade modal-lg" id="ModalHapusLab{{ $data->id_tml }}"
                                                    tabindex="-1" aria-labelledby="HapusLab" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="HapusLab">Konfirmasi Hapus</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body text-start">
                                                                <p class="">Apakah yakin ingin Menghapus ?</p>

                                                            </div>
                                                            <div class="modal-footer justify-content-center">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Batal
                                                                </button>
                                                                <a href="/hapus_lab/{{ $data->id_tml }}" type="button"
                                                                    class="btn btn-primary" name="hapus">Hapus</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--AKHIR MODAL Hapus-->
                                                <div class="modal fade modal-lg" id="ModalBarcode{{ $data->id_tml }}"
                                                    tabindex="-1" aria-labelledby="Barcode" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="Barcode">Preview Barcode
                                                                </h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body text-center">
                                                                <div class="row">
                                                                    <div class="col">
                                                                        <div class="d-flex justify-content-center">
                                                                            <div class="img-thumbnail " width="100px">
                                                                                {!! QrCode::size(100)->generate(strval($data->id_tml)) !!}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                            <div class="modal-footer justify-content-center">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Batal
                                                                </button>
                                                                <a href="/download/{{ $data->id_tml }}"
                                                                    class="btn btn-primary">Download</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--AKHIR MODAL Barcode-->
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="text-center" colspan="8">Data Lab Tidak di Temukan</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <!-- End Table with hoverable rows -->
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $labs->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="modal fade modal-lg" id="ModalTambahLab" tabindex="-1" aria-labelledby="TambahLab" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="post" action="tambah_lab" class="needs-validation" novalidate>
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="TambahLab">Tambah Lab</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">No Ruangan</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" placeholder="Masukan No Ruangan"
                                    name="room" maxlength="10" required>
                                <div class="invalid-feedback">Masukan No Ruangan</div>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" name="tambah">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--AKHIR MODAL Tambah -->
@endsection
