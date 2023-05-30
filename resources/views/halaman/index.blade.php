@extends('../layouts/main')
@section('main')
    <div class="pagetitle mb-3">
        <h1>Home</h1>
    </div><!-- End Page Title -->
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">

                        @if (session('failed'))
                            <div class="alert alert-danger alert-dismissible fade show text-center mt-3">
                                {{ session('failed') }}
                            </div>
                        @endif
                        <div class="container mt-3 text-end">
                            <a href="#" class="btn btn-sm btn-outline-primary me-2 rounded-3 fw-semibold "
                                type="button" data-bs-toggle="modal" data-bs-target="#ModelUbahPassword">UBAH PASSWORD</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade modal-lg" id="ModelUbahPassword" tabindex="-1" aria-labelledby="UbahPassword"
        aria-hidden="true">
        <div class="modal-dialog">
            <form class="row g-3 needs-validation" novalidate method="post" action="/password">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="UbahPassword">Ubah Password</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row mt-3">
                            <label class="col-sm-3 col-form-label">Password Baru</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="password"
                                    placeholder="Masukan Password Baru" required>
                                <div class="invalid-feedback">Masukan Password Baru</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="container text-center mt-3">
                            <button class="btn btn-secondary" type="submit" data-bs-dismiss="modal">Batal</button>
                            <button class="btn btn-primary" type="submit" name="ubahPassword">Ubah Password</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!--END MODAL-->
@endsection
