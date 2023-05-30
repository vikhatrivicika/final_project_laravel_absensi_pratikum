@extends('../layouts/main')
@section('main')
    <div class="pagetitle mb-3">
        <h1>Lokasi</h1>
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
                            <div class="col-md-4 mt-4 mb-4 text-center">
                                <a href="#" class="btn btn-outline-success" data-bs-toggle="modal"
                                    data-bs-target="#ModalTambah">Tambah Garis</a>
                            </div>
                            <div class="col-md-4 mt-4 mb-4 text-center">
                                <a href="#" class="btn btn-outline-danger" data-bs-toggle="modal"
                                    data-bs-target="#ModalHapus">Hapus Garis</a>
                            </div>
                            <div class="col-md-4 mt-4 mb-4 text-center">
                                <a href="terapkan_lokasi" type="button" class="btn btn-outline-primary">Terapkan Lokasi</a>
                            </div>
                        </div>


                        <!-- End Search -->
                        <div class="table-responsive">
                            <table class="table table-hover text-center align-middle" id="tabel_search">
                                <thead>
                                    <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">Longitude Pertama</th>
                                        <th scope="col">Latitude Pertama</th>
                                        <th scope="col">Longitude Kedua</th>
                                        <th scope="col">Latitude Kedua</th>
                                        <th scope="col">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($locations as $data)
                                        <tr>
                                            <td>{{ ($locations->currentPage() - 1) * $locations->perPage() + $loop->iteration }}
                                            </td>
                                            <td>{{ $data->first_longitude }}</td>
                                            <td>{{ $data->first_latitude }}</td>
                                            <td>{{ $data->second_longitude }}</td>
                                            <td>{{ $data->second_latitude }}</td>
                                            <td>
                                                @if ($data->deactive == 0)
                                                    AKTIF
                                                @else
                                                    TIDAK AKTIF
                                                @endif

                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="text-center" colspan="8">Lokasi Tidak ada</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <!-- End Table with hoverable rows -->
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $locations->links() }}
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </section>

    <!--MODAL START-->
    <div class="modal fade modal-lg" id="ModalTambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form class="g-3  needs-validation" novalidate method="post" action="/tambah_lokasi">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Tambah Garis</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">Longitude Pertama</label>
                            <div class="col-sm-9">
                                <input type="number" step="any" class="form-control" required name="longitude_pertama"
                                    maxlength="15" placeholder="Masukan Longitude Pertama">
                                <div class="invalid-feedback">Masukan Longitude Pertama</div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">Latitude Pertama</label>
                            <div class="col-sm-9">
                                <input type="number" step="any" class="form-control" required name="latitude_pertama"
                                    maxlength="15" placeholder="Masukan Latitude Pertama">
                                <div class="invalid-feedback">Masukan Latitude Pertama</div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">Longitude Kedua</label>
                            <div class="col-sm-9">
                                <input type="number" step="any" class="form-control" required name="longitude_kedua"
                                    maxlength="15" placeholder="Masukan Longitude Kedua">
                                <div class="invalid-feedback">Masukan Longitude Kedua</div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">Latitude Kedua</label>
                            <div class="col-sm-9">
                                <input type="number" step="any" class="form-control" required name="latitude_kedua"
                                    maxlength="15" placeholder="Masukan Latitude Kedua">
                                <div class="invalid-feedback">Masukan Latitude Kedua</div>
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
    <div class="modal fade modal-lg" id="ModalHapus" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Semua data akan di hapus
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <a href="/hapus_lokasi" type="button" class="btn btn-danger">Hapus</a>
                </div>
            </div>
        </div>
    </div>
    <!--MODAL END-->
@endsection
