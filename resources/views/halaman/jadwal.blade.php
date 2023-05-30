@extends('../layouts/main')
@section('main')
    <div class="pagetitle mb-3">
        <h1>Jadwal</h1>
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
                                    data-bs-target="#ModalTambahJadwal">Tambah Jadwal</a>
                            </div>
                            <div class="col-md-10">
                                <div class="form-outline mt-4">
                                    <form action="/jadwal">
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
                                        <th scope="col">Lab</th>
                                        <th scope="col">Dosen</th>
                                        <th scope="col">Hari</th>
                                        <th scope="col">Jam Awal</th>
                                        <th scope="col">Jam Akhir</th>
                                        <th scope="col">Tanggal Perkulihaan</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($jadwals as $data)
                                        <tr @if ($data->deactive == 1) class="table-secondary" @endif>
                                            <td>{{ ($jadwals->currentPage() - 1) * $jadwals->perPage() + $loop->iteration }}
                                            <td>{{ $data->course }}</td>
                                            <td>{{ $data->room }}</td>
                                            <td>{{ $data->name }}</td>
                                            <td>{{ $data->day }}</td>
                                            <td>{{ $data->early_hours }}</td>
                                            <td>{{ $data->final_hours }}</td>
                                            <td>{{ $data->dateIn }}</td>
                                            <td>
                                                @if ($data->deactive == 0)
                                                    <a href="deactive-jadwal/{{ $data->id_tms }}?tml={{ $data->id_tml }}&tmc={{ $data->id_tmc }}"
                                                        class="btn btn-outline-danger btn-sm m-1">Non-Aktifkan</a>
                                                @else
                                                    <a href="active-jadwal/{{ $data->id_tms }}?tml={{ $data->id_tml }}&tmc={{ $data->id_tmc }}"
                                                        class="btn btn-outline-success btn-sm m-1">Aktifkan</a>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($data->deactive == 0)
                                                    <a href="#" class="btn btn-outline-warning btn-sm m-1"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#ModalEditJadwal{{ $data->id_tms }}">Edit</a>
                                                    <a href="#" class="btn btn-outline-danger btn-sm m-1"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#ModalHapusJadwal{{ $data->id_tms }}">Hapus</a>
                                                    <a href="#" class="btn btn-outline-primary btn-sm m-1"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#ModalLaporan{{ $data->id_tms }}">Cetak</a>
                                                @else
                                                    <span class=" btn m-1">TERHAPUS</span>
                                                    <a href="#" class="btn btn-outline-primary btn-sm m-1"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#ModalLaporan{{ $data->id_tms }}">Cetak</a>
                                                    <a href="#" class="btn btn-warning btn-sm m-1"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#ModalEditJadwal{{ $data->id_tms }}">Edit</a>
                                                @endif

                                                <div class="modal fade modal-lg" id="ModalEditJadwal{{ $data->id_tms }}"
                                                    tabindex="-1" aria-labelledby="EditJadwal" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <form class="needs-validation" novalidate method="post"
                                                                action="/edit_jadwal/{{ $data->id_tms }}">
                                                                @csrf

                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="EditJadwal">Edit Jadwal</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body text-start">
                                                                    <div class="row mt-3">
                                                                        <label class="col-sm-3 col-form-label">Dosen</label>
                                                                        <div class="col-sm-9">
                                                                            <select class="form-select"
                                                                                aria-label="Default select example"
                                                                                name="id_tmu">
                                                                                <option disabled value="">
                                                                                    Pilih Dosen
                                                                                </option>
                                                                                <option value="{{ $data->id_tmu }}">
                                                                                    {{ $data->number_id_tmu }} |
                                                                                    {{ $data->name }}
                                                                                </option>
                                                                                @foreach ($dosen as $data_d)
                                                                                    <option value="{{ $data_d->id_tmu }}">
                                                                                        {{ $data_d->nama }}</option>
                                                                                @endforeach
                                                                            </select>
                                                                            <div class="invalid-feedback">Masukan Dosen
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mt-3">
                                                                        <label class="col-sm-3 col-form-label">Mata
                                                                            Kuliah</label>
                                                                        <div class="col-sm-9">
                                                                            <select class="form-select"
                                                                                aria-label="Default select example" required
                                                                                name="id_tmc">

                                                                                <option disabled value="">
                                                                                    Pilih Mata
                                                                                    Kuliah
                                                                                </option>
                                                                                @foreach ($matkuls as $data_m)
                                                                                    <option value="{{ $data_m->id_tmc }}"
                                                                                        @if ($data->id_tmc == $data_m->id_tmc) selected @endif>
                                                                                        {{ $data_m->course }}</option>
                                                                                @endforeach
                                                                            </select>
                                                                            <div class="invalid-feedback">Masukan Mata
                                                                                Kuliah</div>

                                                                        </div>
                                                                    </div>
                                                                    <div class="row mt-3">
                                                                        <label class="col-sm-3 col-form-label">Lab</label>
                                                                        <div class="col-sm-9">
                                                                            <select class="form-select"
                                                                                aria-label="Default select example"
                                                                                required name="id_tml">
                                                                                <option disabled value="">
                                                                                    Pilih Lab
                                                                                </option>
                                                                                @foreach ($labs as $data_d)
                                                                                    <option value="{{ $data_d->id_tml }}"
                                                                                        @if ($data->id_tml == $data_d->id_tml) selected @endif>
                                                                                        {{ $data_d->room }}</option>
                                                                                @endforeach
                                                                            </select>
                                                                            <div class="invalid-feedback">Masukan Lab</div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mt-3">
                                                                        <label class="col-sm-3 col-form-label">Hari</label>
                                                                        <div class="col-sm-9">
                                                                            <select class="form-select"
                                                                                aria-label="Default select example"
                                                                                required name="day_tms">
                                                                                <option disabled value="">Pilih Hari
                                                                                </option>
                                                                                <option
                                                                                    @if ($data->day == 'SENIN') selected @endif
                                                                                    value="SENIN">Senin</option>
                                                                                <option
                                                                                    @if ($data->day == 'SELASA') selected @endif
                                                                                    value="SELASA">Selasa</option>
                                                                                <option
                                                                                    @if ($data->day == 'RABU') selected @endif
                                                                                    value="RABU">Rabu</option>
                                                                                <option
                                                                                    @if ($data->day == 'KAMIS') selected @endif
                                                                                    value="KAMIS">Kamis</option>
                                                                                <option
                                                                                    @if ($data->day == 'JUMAT') selected @endif
                                                                                    value="JUMAT">Jumat</option>
                                                                                <option
                                                                                    @if ($data->day == 'SABTU') selected @endif
                                                                                    value="SABTU">Sabtu</option>
                                                                                <option
                                                                                    @if ($data->day == 'MINGGU') selected @endif
                                                                                    value="MINGGU">Minggu</option>
                                                                            </select>
                                                                            <div class="invalid-feedback">Masukan Hari
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mt-3">
                                                                        <label class="col-sm-3 col-form-label">Jam
                                                                            Awal</label>
                                                                        <div class="col-sm-9">
                                                                            <input type="time" class="form-control"
                                                                                required name="early_hours_tms"
                                                                                value="{{ $data->early_hours }}">
                                                                            <div class="invalid-feedback">Masukan Jam Awal
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                    <div class="row mt-3">
                                                                        <label class="col-sm-3 col-form-label">Jam
                                                                            Akhir</label>
                                                                        <div class="col-sm-9">
                                                                            <input type="time" class="form-control"
                                                                                required name="final_hour_tms"
                                                                                value="{{ $data->final_hours }}">
                                                                            <div class="invalid-feedback">Masukan Jam Akhir
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                    <div class="row mt-3">
                                                                        <label class="col-sm-3 col-form-label">Tanggal
                                                                            Awal</label>
                                                                        <div class="col-sm-9">
                                                                            <input type="date" class="form-control"
                                                                                required name="start_date_tms"
                                                                                value="{{ $data->dateSql }}">
                                                                            <div class="invalid-feedback">Masukan Tanggal
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                                <div class="modal-footer justify-content-center">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-bs-dismiss="modal">Batal
                                                                    </button>
                                                                    <button type="submit" class="btn btn-primary">Edit
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--AKHIR MODAL Edit -->
                                                <div class="modal fade modal-lg" id="ModalHapusJadwal{{ $data->id_tms }}"
                                                    tabindex="-1" aria-labelledby="HapusJadwal" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="JadwalMatkul">Konfirmasi Hapus
                                                                </h5>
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
                                                                <a href="/hapus_jadwal/{{ $data->id_tms }}"
                                                                    type="button" class="btn btn-primary">Hapus</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--AKHIR MODAL Hapus-->
                                                <div class="modal fade modal-lg" id="ModalLaporan{{ $data->id_tms }}"
                                                    tabindex="-1" aria-labelledby="Laporan" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <form class="needs-validation" novalidate method="post"
                                                                action="csv_mahasiswa_custom/{{ $data->id_tms }}">
                                                                @csrf
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="Laporan">Buat Laporan
                                                                    </h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"
                                                                        aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body text-start">
                                                                    <div class="row mt-3">
                                                                        <label
                                                                            class="col-sm-3 col-form-label">Jadwal</label>
                                                                        <div class="col-sm-9">
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $data->name . ' | ' . $data->room . ' | ' . $data->day }}"
                                                                                readonly>
                                                                            <div class="invalid-feedback">Masukan Dosen
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row mt-3">
                                                                        <label class="col-sm-3 col-form-label">Tanggal
                                                                            Awal</label>
                                                                        <div class="col-sm-9">
                                                                            <input type="date" class="form-control"
                                                                                required name="start_date_tms">
                                                                            <div class="invalid-feedback">Masukan Tanggal
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mt-3">
                                                                        <label class="col-sm-3 col-form-label">Tanggal
                                                                            Akhir</label>
                                                                        <div class="col-sm-9">
                                                                            <input type="date" class="form-control"
                                                                                required name="final_date_tms">
                                                                            <div class="invalid-feedback">Masukan Tanggal
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                                <div class="modal-footer justify-content-center">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-bs-dismiss="modal">Batal
                                                                    </button>
                                                                    <button type="submit" class="btn btn-primary">Cetak
                                                                        Mahasiswa Custom
                                                                    </button>
                                                                    <a href="/csv_mahasiswa/{{ $data->id_tms }}"
                                                                        type="button" class="btn btn-primary">Cetak
                                                                        Mahasiswa</a>
                                                                    <a href="/csv_dosen/{{ $data->id_tms }}/{{ $data->id_tmu }}"
                                                                        type="button" class="btn btn-primary">Cetak
                                                                        Dosen</a>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--AKHIR MODAL Laporan -->
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="text-center" colspan="8">Data Jadwal Tidak di Temukan</td>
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
    <div class="modal fade modal-lg" id="ModalTambahJadwal" tabindex="-1" aria-labelledby="TambahJadwal"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form class="needs-validation" novalidate method="post" action="/tambah_jadwal">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="TambahJadwal">Tambah Jadwal</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">Dosen</label>
                            <div class="col-sm-9">
                                <select class="form-select" aria-label="Default select example" required name="id_tmu">
                                    <option selected disabled value="">Pilih Dosen</option>
                                    @foreach ($dosen as $data)
                                        <option value="{{ $data->id_tmu }}">{{ $data->number_id_tmu }} |
                                            {{ $data->name_tmu }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Masukan Dosen</div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">Mata Kuliah</label>
                            <div class="col-sm-9">
                                <select class="form-select" aria-label="Default select example" required name="id_tmc">
                                    <option selected disabled value="">Pilih Mata Kuliah</option>
                                    @foreach ($matkuls as $data)
                                        <option value="{{ $data->id_tmc }}">{{ $data->course }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Masukan Mata Kuliah</div>

                            </div>
                        </div>
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">Lab</label>
                            <div class="col-sm-9">
                                <select class="form-select" aria-label="Default select example" required name="id_tml">
                                    <option selected disabled value="">Pilih Lab</option>
                                    @foreach ($labs as $data)
                                        <option value="{{ $data->id_tml }}">{{ $data->room }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Masukan Lab</div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">Hari</label>
                            <div class="col-sm-9">
                                <select class="form-select" aria-label="Default select example" required name="day_tms">
                                    <option selected disabled value="">Pilih Hari</option>
                                    <option value="SENIN">Senin</option>
                                    <option value="SELASA">Selasa</option>
                                    <option value="RABU">Rabu</option>
                                    <option value="KAMIS">Kamis</option>
                                    <option value="JUMAT">Jumat</option>
                                    <option value="SABTU">Sabtu</option>
                                    <option value="MINGGU">Minggu</option>
                                </select>
                                <div class="invalid-feedback">Masukan Hari</div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">Jam Awal</label>
                            <div class="col-sm-9">
                                <input type="time" class="form-control" required name="early_hours_tms">
                                <div class="invalid-feedback">Masukan Jam Awal</div>

                            </div>
                        </div>
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">Jam Akhir</label>
                            <div class="col-sm-9">
                                <input type="time" class="form-control" required name="final_hour_tms">
                                <div class="invalid-feedback">Masukan Jam Akhir</div>

                            </div>
                        </div>
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">Tanggal Awal</label>
                            <div class="col-sm-9">
                                <input type="date" class="form-control" required name="start_date_tms">
                                <div class="invalid-feedback">Masukan Tanggal</div>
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
