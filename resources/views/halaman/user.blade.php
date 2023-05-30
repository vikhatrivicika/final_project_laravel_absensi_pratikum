@extends('../layouts/main')
@section('main')
    <div class="pagetitle mb-3">
        <h1>User</h1>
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
                                    data-bs-target="#ModalTambah">Tambah User</a>
                            </div>
                            <div class="col-md-10">
                                <div class="form-outline mt-4">
                                    <form action="/user">
                                        <input type="search" id="search" name="search" class="form-control mb-4"
                                            placeholder="Masukan NID/NIM yang di Cari" aria-label="Search" />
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
                                        <th scope="col">NID/NIM</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Level</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($users as $data)
                                        <tr @if ($data->deactive == 1) class="table-secondary" @endif>
                                            <td>{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                                            </td>
                                            <td>{{ $data->number }}</td>
                                            <td>{{ $data->email }}</td>
                                            <td>{{ $data->role }}</td>
                                            <td>
                                                @if ($data->deactive == 0)
                                                    <a href="deactive/{{ $data->id_tmu }}"
                                                        class="btn btn-outline-danger btn-sm m-1">Non-Aktifkan</a>
                                                @else
                                                    <a href="active/{{ $data->id_tmu }}"
                                                        class="btn btn-outline-success btn-sm m-1">Aktifkan</a>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="#" class="btn btn-outline-primary btn-sm m-1"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#ModalResetPassUser{{ $data->number }}">Reset
                                                    Password</a>
                                                <a href="#" class="btn btn-outline-danger btn-sm m-1"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#ModalHapusUser{{ $data->number }}">Hapus</a>

                                                <div class="modal fade modal-lg" id="ModalHapusUser{{ $data->number }}"
                                                    tabindex="-1" aria-labelledby="HapusUser" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="HapusUser">Konfirmasi Hapus</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body text-start">
                                                                <p class="">Apakah yakin ingin Menghapus ?</p>
                                                                <p>{{ $data->email }}</p>

                                                            </div>
                                                            <div class="modal-footer justify-content-center">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Batal
                                                                </button>


                                                                <a href="/delete_user/{{ $data->id_tmu }}" type="button"
                                                                    class="btn btn-primary">Hapus</a>
                                                                @csrf
                                                                @method('DELETE')
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--AKHIR MODAL Hapus-->
                                                <div class="modal fade modal-lg" id="ModalResetPassUser{{ $data->number }}"
                                                    tabindex="-1" aria-labelledby="ResetPass" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="ResetPass">Konfirmasi Reset</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body text-start">
                                                                <p class="">Apakah yakin ingin Reset Password Akun :
                                                                </p>
                                                                <p class="fw-bold">{{ $data->email }}</p>

                                                            </div>
                                                            <div class="modal-footer justify-content-center">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Batal
                                                                </button>
                                                                <a href="/reset_password/{{ $data->id_tmu }}"
                                                                    type="button" class="btn btn-primary">Reset</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--AKHIR MODAL Hapus-->
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="text-center" colspan="8">Data User Tidak di Temukan</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <!-- End Table with hoverable rows -->
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $users->links() }}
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
                <form class="g-3  needs-validation" novalidate method="post" action="/tambah_user">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Tambah User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">NIM/NID</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" required name="number" maxlength="15"
                                    placeholder="Masukan NIM/NID">
                                <div class="invalid-feedback">Masukan NIM/NID</div>

                            </div>
                        </div>
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">Email</label>
                            <div class="col-sm-9">
                                <div class="input-group has-validation">
                                    <span class="input-group-text" id="inputGroupPrepend">@</span>
                                    <input type="text" name="email" class="form-control" id="yourEmail" required
                                        placeholder="Masukan Email" maxlength="50" pattern="[^\s]+">
                                    <div class="invalid-feedback">Masukan Email atau Tidak Boleh Space</div>
                                </div>

                            </div>
                        </div>
                        <div class="row mt-3">
                            <label class="col-sm-3" for="yourPassword" class="form-label">Password</label>
                            <div class="col-sm-9">
                                <input type="password" name="password" class="form-control" id="yourPassword" required
                                    placeholder="Masukan Password">
                                <div class="invalid-feedback">Please enter your password!</div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">Level</label>
                            <div class="col-sm-9">
                                <select class="form-select" aria-label="Default select example" required name="role">
                                    <option selected value="" disabled>Pilih Level</option>
                                    <option value="MAHASISWA">Mahasiswa</option>
                                    <option value="DOSEN">Dosen</option>
                                </select>
                                <div class="invalid-feedback">Masukan Pilihan Level</div>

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

    <!--MODAL END-->
@endsection
