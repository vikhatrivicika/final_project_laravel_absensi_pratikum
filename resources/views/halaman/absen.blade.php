@extends('../layouts/main')
@section('main')
    <div class="pagetitle mb-3">
        <h1>History</h1>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">

                        <div class="form-outline mt-4">
                            <form action="/absensi">
                                <input type="search" id="search" name='search' class="form-control mb-4"
                                    placeholder="Masukan NIM/NID yang di Cari" aria-label="Search" />
                            </form>

                        </div>
                        <!-- End Search -->
                        <div class="table-responsive">
                            <table class="table table-hover text-center align-middle" id="tabel_search">
                                <thead>
                                    <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">NID/NIM</th>
                                        <th scope="col">Nama</th>
                                        <th scope="col">Lab</th>
                                        <th scope="col">Mata Kuliah</th>
                                        <th scope="col">Hari</th>
                                        <th scope="col">Tanggal</th>
                                        <th scope="col">Waktu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($absen as $data)
                                        @if ($data->role == 'MAHASISWA')
                                            <tr>
                                                <td>{{ ($absen->currentPage() - 1) * $absen->perPage() + $loop->iteration }}
                                                </td>
                                                <td>{{ $data->number }}</td>
                                                <td>{{ $data->name }}</td>
                                                <td>{{ $data->room }}</td>
                                                <td>{{ $data->course }}</td>
                                                <td>{{ $data->dayIndo }}</td>
                                                <td>{{ $data->dateIndo }}</td>
                                                <td>{{ $data->hoursIndo }}</td>
                                            </tr>
                                        @else 
                                            <tr class="table-secondary">
                                                <td>{{ ($absen->currentPage() - 1) * $absen->perPage() + $loop->iteration }}
                                                </td>
                                                <td>{{ $data->number }}</td>
                                                <td>{{ $data->name }}</td>
                                                <td>{{ $data->room }}</td>
                                                <td>{{ $data->course }}</td>
                                                <td>{{ $data->dayIndo }}</td>
                                                <td>{{ $data->dateIndo }}</td>
                                                <td>{{ $data->hoursIndo }}</td>
                                            </tr>
                                        @endif
                                    @empty
                                        <tr>
                                            <td class="text-center" colspan="8">Data Absen Tidak di Temukan</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <!-- End Table with hoverable rows -->
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $absen->links() }}
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>
@endsection
