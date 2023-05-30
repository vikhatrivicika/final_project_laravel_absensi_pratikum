@extends('../layouts/main')
@section('main')
    <div class="pagetitle mb-3">
        <h1>Mata Kuliah</h1>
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
                                    data-bs-target="#ModalTambahMatkul">Tambah Mata Kuliah</a>
                            </div>
                            <div class="col-md-10">
                                <div class="form-outline mt-4">
                                    <form action="/matkul">
                                        <input type="search" id="search" name="search" class="form-control mb-4"
                                        placeholder="Masukan Mata Kuliah yang di Cari" aria-label="Search" />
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
                                        <th scope="col">Mata Kuliah</th>
                                        <th scope="col">SKS</th>
                                        <th scope="col">Semester</th>
                                        <th scope="col">Fakultas</th>
                                        <th scope="col">Prodi</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($matkuls as $data)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $data->course }}</td>
                                            <td>{{ $data->sks }}</td>
                                            <td>{{ $data->semester }}</td>
                                            <td>{{ $data->faculty }}</td>
                                            <td>{{ $data->study_program }}</td>
                                            <td><a href="#" class="btn btn-outline-warning btn-sm m-1"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#ModalEditMatkul{{ $data->id_tmc }}">Edit</a>
                                                <a href="#" class="btn btn-outline-danger btn-sm m-1"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#ModalHapusMatkul{{ $data->id_tmc }}">Hapus</a>

                                                <div class="modal fade modal-lg"
                                                    id="ModalEditMatkul{{ $data->id_tmc }}" tabindex="-1"
                                                    aria-labelledby="EditMatkul" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <form class="needs-validation" novalidate method="post"
                                                                action="/edit_matkul/{{ $data->id_tmc }}">
                                                                @csrf
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="EditMatkul">Edit Mata
                                                                        Kuliah</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body text-start">
                                                                    <div class="row mt-3">
                                                                        <label class="col-sm-3 col-form-label">Mata
                                                                            Kuliah</label>
                                                                        <div class="col-sm-9">
                                                                            <input type="text" class="form-control"
                                                                                name="nama"
                                                                                placeholder="Masukan Mata Kuliah"
                                                                                value="{{ $data->course }}" required
                                                                                maxlength="50">
                                                                            <div class="invalid-feedback">Masukan Mata
                                                                                Kuliah
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mt-3">
                                                                        <label class="col-sm-3 col-form-label">SKS</label>
                                                                        <div class="col-sm-9">
                                                                            <input type="text" class="form-control"
                                                                                name="sks" placeholder="Masukan SKS"
                                                                                value="{{ $data->sks }}" required
                                                                                maxlength="10">
                                                                            <div class="invalid-feedback">Masukan SKS</div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mt-3">
                                                                        <label
                                                                            class="col-sm-3 col-form-label">Semester</label>
                                                                        <div class="col-sm-9">
                                                                            <input type="text" class="form-control"
                                                                                name="semester"
                                                                                placeholder="Masukan Semester"
                                                                                value="{{ $data->semester }}" required
                                                                                maxlength="10">
                                                                            <div class="invalid-feedback">Masukan Semester
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mt-3">
                                                                        <label
                                                                            class="col-sm-3 col-form-label">Fakultas</label>
                                                                        <div class="col-sm-9">
                                                                            <select class="form-select"
                                                                                aria-label="Default select example" required
                                                                                name="fakultas">
                                                                                <option disabled value="">
                                                                                    Pilih Fakultas
                                                                                </option>
                                                                                @foreach ($fakultas as $data_f)
                                                                                    <option value="{{ $data_f }}"
                                                                                        @if ($data->faculty == $data_f) selected @endif>
                                                                                        {{ $data_f }}</option>
                                                                                @endforeach
                                                                            </select>
                                                                            <div class="invalid-feedback">Masukan Pilihan
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                    <div class="row mt-3">
                                                                        <label class="col-sm-3 col-form-label">Program
                                                                            Studi</label>
                                                                        <div class="col-sm-9">
                                                                            <select class="form-select"
                                                                                aria-label="Default select example"
                                                                                required name="prodi">
                                                                                <option disabled value="">
                                                                                    Pilih Program Studi
                                                                                    </option>
                                                                                    @foreach ($prodi as $data_p)
                                                                                        <option
                                                                                            value="{{ $data_p }}"
                                                                                            @if ($data->study_program == $data_p) selected @endif>
                                                                                            {{ $data_p }}</option>
                                                                                    @endforeach
                                                                            </select>
                                                                            <div class="invalid-feedback">Masukan Pilihan
                                                                            </div>
                                                                        </div>

                                                                    </div>


                                                                </div>
                                                                <div class="modal-footer justify-content-center">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-bs-dismiss="modal">Batal
                                                                    </button>
                                                                    <button type="submit" class="btn btn-primary"
                                                                        name="edit">Edit
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--AKHIR MODAL Edit -->
                                                <div class="modal fade modal-lg"
                                                    id="ModalHapusMatkul{{ $data->id_tmc }}" tabindex="-1"
                                                    aria-labelledby="HapusMatkul" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="HapusMatkul">Konfirmasi
                                                                    Hapus</h5>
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
                                                                <a href="/hapus_matkul/{{ $data->id_tmc }}" type="button" class="btn btn-primary"
                                                                    name="hapus">Hapus</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--AKHIR MODAL Hapus-->
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td class="text-center" colspan="8">Data Matakuliah Tidak di Temukan</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <!-- End Table with hoverable rows -->
                        </div>


                    </div>
                </div>

            </div>

        </div>
    </section>

    <div class="modal fade modal-lg" id="ModalTambahMatkul" tabindex="-1" aria-labelledby="TambahMatkul"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form class=" needs-validation" novalidate method="post" action="/tambah_matkul">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="TambahMatkul">Tambah Mata Kuliah</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">Mata Kuliah</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" placeholder="Masukan Mata Kuliah"
                                    name="nama" required maxlength="50">
                                <div class="invalid-feedback">Masukan Mata Kuliah</div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">SKS</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" placeholder="SKS" name="sks" required
                                    maxlength="10">
                                <div class="invalid-feedback">Masukan SKS</div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">Semester</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" placeholder="Semester" name="semester"
                                    required maxlength="10">
                                <div class="invalid-feedback">Masukan Semester</div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">Fakultas</label>
                            <div class="col-sm-9">
                                <select class="form-select" aria-label="Default select example" required name="fakultas">
                                    <option selected disabled value="">
                                        Pilih Fakultas
                                    </option>
                                    @foreach ($fakultas as $data)
                                        <option value="{{ $data }}">{{ $data }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Masukan Pilihan</div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">Program Studi</label>
                            <div class="col-sm-9">
                                <select class="form-select" aria-label="Default select example " required name="prodi">
                                    <option selected disabled value="">
                                        Pilih Prodi
                                    </option>
                                    @foreach ($prodi as $data)
                                        <option value="{{ $data }}">{{ $data }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Masukan Pilihan</div>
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
