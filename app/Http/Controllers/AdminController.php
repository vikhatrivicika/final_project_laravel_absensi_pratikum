<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use App\Models\Log;
use App\Models\Mata_Kuliah;
use App\Models\Absensi;
use App\Helpers\Helpers;
use App\Models\User;
use App\Models\Location;
use App\Models\Jadwal;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Response;

use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use League\Csv\Writer;
use League\Csv\Exporter;
use League\Csv\CannotInsertRecord;

class AdminController extends Controller
{

    public function home()
    {
        try {
            return view('halaman/index');
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }

    }

    public function ganti_password(Request $request)
    {
        try {
            $id = $request->session()->get('id_tmu');
            $user = User::find($id);
            if ($user) {
                DB::table('tbl_m_user')->where('id_tmu', $user['id_tmu'])->update([
                    'password_tmu' => bcrypt($request->password),
                    'updated_by_tmu' => $user['id_tmu'],
                    'updated_date_tmu' => Carbon::now(),
                ]);
                Log::insert([
                    'module_tll' => 'ganti_password',
                    'action_tll' => 'Ganti Password',
                    'useraccess_tll' => $user['email_tmu'],
                ]);
                return $this->logout($request);
            }

            return redirect()->back()->with([
                'failed' => 'Akun tidak dapat di Reset Password'
            ]);
        } catch (QueryException $e) {
            dd($e);
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    /**
     * FUNCTIONN UNTUK MENU ABSENSI
     */
    public function absensi()
    {
        try {
            $absen = DB::table('view_attendance');

            if (request('search')) {
                $absen = $absen->where('number', 'LIKE', '%' . request('search') . '%');
            }

            return view('halaman.absen', [
                'absen' => $absen->paginate(10)
            ]);
        } catch (QueryException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    /**
     * FUNCTIONN UNTUK MENU USER
     */
    public function user()
    {
        try {
            $users = DB::table('view_user')->whereNotIn('role', ['ADMIN']);
            if (request('search')) {
                $users = $users->where('number', 'like', '%' . request('search') . '%')->whereNotIn('role', ['ADMIN']);
            }


            return view('halaman/user', [
                'users' => $users->paginate(10)

            ]);
        } catch (QueryException $e) {
            dd($e);
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function tambah_user(Request $request)
    {
        try {


            $cek = User::where('number_id_tmu', $request->number)->orwhere('email_tmu', $request->email)->count();
            if ($cek <= 0) {
                $id = $request->session()->get('id_tmu');

                User::insert([
                    'number_id_tmu' => $request->number,
                    'email_tmu' => $request->email,
                    'role_tmu' => $request->role,
                    'password_tmu' => bcrypt($request->password),
                    'created_by_tmu' => $id,
                    'created_date_tmu' => Carbon::now()
                ]);

                $email = $request->session()->get('email_tmu');
                Log::insert([
                    'module_tll' => 'tambah_user',
                    'action_tll' => 'Menambahkan Akun ' . $request->email,
                    'useraccess_tll' => $email,
                ]);

                return redirect()->back()->with([
                    'success' => 'Data di Tambahkan'
                ]);
            }
            return redirect()->back()->with([
                'failed' => 'Anda Memasukan Nomor Induk / Email yang sudah di gunakan sebelumnya'
            ]);
        } catch (QueryException $e) {
            var_dump($e);
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function delete_user(Request $request, $id)
    {
        try {
            $user = User::find($id);

            if ($user) {
                $id = $request->session()->get('id_tmu');
                DB::table('tbl_m_user')
                    ->where('id_tmu', $user['id_tmu'])
                    ->update([
                        'status_deleted_tmu' => 1,
                        'updated_by_tmu' => $id,
                        'updated_date_tmu' => Carbon::now(),
                    ]);

                $email = $request->session()->get('email_tmu');
                Log::insert([
                    'module_tll' => 'delete_user',
                    'action_tll' => 'Delete Akun ' . $request->email,
                    'useraccess_tll' => $email,
                ]);

                return redirect()->back()->with([
                    'success' => 'Akun di Hapus'
                ]);
            }

            return redirect()->back()->with([
                'failed' => 'Akun tidak dapat di Hapus'
            ]);
        } catch (QueryException $e) {
            var_dump($e);
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function reset_password(Request $request, $id)
    {
        try {
            $user = User::find($id);
            if ($user) {
                $id = $request->session()->get('id_tmu');

                DB::table('tbl_m_user')->where('id_tmu', $user['id_tmu'])->update([
                    'password_tmu' => bcrypt(123123),
                    'updated_by_tmu' => $id,
                    'updated_date_tmu' => Carbon::now(),
                ]);

                $email = $request->session()->get('email_tmu');
                Log::insert([
                    'module_tll' => 'reset_password',
                    'action_tll' => 'Reset Password Akun ' . $user['email_tmu'],
                    'useraccess_tll' => $email,
                ]);

                return redirect()->back()->with([
                    'success' => 'Akun berhasil di Reset Password'
                ]);
            }

            return redirect()->back()->with([
                'failed' => 'Akun tidak dapat di Reset Password'
            ]);
        } catch (QueryException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function AktifivasiUser(Request $request, $id)
    {
        try {
            $id_tmu = $request->session()->get('id_tmu');

            $cek = User::find($id);
            if ($cek) {
                User::where('id_tmu', $id)->update([
                    'status_deactive_tmu' => 0,
                    'updated_by_tmu' => $id_tmu,
                    'updated_date_tmu' => Carbon::now(),
                ]);
                return redirect()->back()->with([
                    'success' => 'Akun Berhasil di Aktifkan Kembali'
                ]);
            }

            return redirect()->back()->with([
                'failed' => 'Akun tidak ada'
            ]);
        } catch (QueryException $e) {
            var_dump($e);
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function NonAktifivasiUser(Request $request, $id)
    {
        try {
            $id_tmu = $request->session()->get('id_tmu');

            $cek = User::find($id);
            if ($cek) {
                User::where('id_tmu', $id)->update([
                    'status_deactive_tmu' => 1,
                    'updated_by_tmu' => $id_tmu,
                    'updated_date_tmu' => Carbon::now(),
                ]);
                return redirect()->back()->with([
                    'success' => 'Akun Berhasil di Non Aktifkan'
                ]);
            }

            return redirect()->back()->with([
                'failed' => 'Akun tidak ada'
            ]);
        } catch (QueryException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    /**
     * FUNCTIONN UNTUK MENU LAB
     */
    public function lab()
    {
        try {
            $labs = DB::table('view_labs');
            if (request('search')) {
                $labs = $labs->where('room', 'like', '%' . request('search') . '%');
            }

            return view('halaman/lab', [
                'labs' => $labs->paginate(5),
            ]);
        } catch (QueryException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function tambah_lab(Request $request)
    {
        try {
            $id_tmu = $request->session()->get('id_tmu');
            $email = $request->session()->get('email_tmu');

            $cek = Lab::where('no_room_tml', $request->room)->where('status_deleted_tml', 0)->first();
            if (is_null($cek)) {
                Lab::insert([
                    'no_room_tml' => $request->room,
                    'created_by_tml' => $id_tmu,
                    'created_date_tml' => Carbon::now()
                ]);

                Log::insert([
                    'module_tll' => 'tambah_lab',
                    'action_tll' => 'Menambahkan Lab ' . $request->room,
                    'useraccess_tll' => $email,
                ]);

                return redirect()->back()->with([
                    'success' => 'Data di Tambahkan'
                ]);
            }

            return redirect()->back()->with([
                'failed' => 'Anda Memasukankan No Ruangan yang sama'
            ]);
        } catch (QueryException $e) {
            var_dump($e);
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function hapus_lab(Request $request, $id)
    {
        try {
            $lab = Lab::find($id);
            $id_tmu = $request->session()->get('id_tmu');
            $email = $request->session()->get('email_tmu');

            if ($lab) {
                $jadwal = Jadwal::where('id_tml', $id)->where('status_deactive_tms', 0)->get();

                if ($jadwal) {
                    foreach ($jadwal as $data) {
                        DB::table('tbl_m_schedule')->where('id_tms', $data->id_tms)->update([
                            'status_deactive_tms' => 1,
                            'updated_by_tms' => $id_tmu,
                            'updated_date_tms' => Carbon::now()
                        ]);
                    }


                    DB::table('tbl_m_lab')->where('id_tml', $id)->update([
                        'status_deleted_tml' => 1,
                        'updated_by_tml' => $id_tmu,
                        'updated_date_tml' => Carbon::now()
                    ]);

                    Log::insert([
                        'module_tll' => 'hapus_lab',
                        'action_tll' => 'Menghapus Lab ' . $request->room,
                        'useraccess_tll' => $email,
                    ]);

                    return redirect()->back()->with([
                        'success' => 'Lab di Hapus'
                    ]);
                }

                DB::table('tbl_m_lab')->where('id_tml', $id)->update([
                    'status_deleted_tml' => 1,
                    'updated_by_tml' => $id_tmu,
                    'updated_date_tml' => Carbon::now()
                ]);

                Log::insert([
                    'module_tll' => 'hapus_lab',
                    'action_tll' => 'Menghapus Lab ' . $request->room,
                    'useraccess_tll' => $email,
                ]);

                return redirect()->back()->with([
                    'success' => 'Lab di Hapus'
                ]);
            }

            return redirect()->back()->with([
                'failed' => 'Lab tidak dapat di Hapus'
            ]);
        } catch (QueryException $e) {
            var_dump($e);
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function edit_lab(Request $request, $lab)
    {
        try {
            $id_tmu = $request->session()->get('id_tmu');
            $email = $request->session()->get('email_tmu');


            $cek = Lab::find($lab);
            if ($cek) {

                $cek = Lab::where('no_room_tml', $request->room)->where('status_deleted_tml', 0)->first();

                if (is_null($cek)) {
                    DB::table('tbl_m_lab')
                        ->where('id_tml', $lab)
                        ->update([
                            'no_room_tml' => $request->room,
                            'updated_by_tml' => $id_tmu,
                            'updated_date_tml' => Carbon::now(),
                        ]);

                    Log::insert([
                        'module_tll' => 'edit_lab',
                        'action_tll' => 'Edit Lab ' . $lab,
                        'useraccess_tll' => $email,
                    ]);

                    return redirect()->back()->with([
                        'success' => 'Data di Edit'
                    ]);
                }

                return redirect()->back()->with([
                    'failed' => 'Lab Sudah Ada'
                ]);
            }
            return redirect()->back()->with([
                'failed' => 'Data tidak di Temukan'
            ]);
        } catch (QueryException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function download_qr($id)
    {
        try {
            // Simpan QR Code sebagai file gambar
            $path = public_path('qrcode/' . $id . '.png');
            QrCode::format('png')->size(500)->generate(strval($id), $path);

            // Mendownload file QR Code
            return response()->download($path, 'lab-' . $id . '.png', ['Content-Type' => 'image/png'])->deleteFileAfterSend(true);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }
    /**
     * FUNCTIONN UNTUK MENU MATA KULIAH
     */
    public function matkul()
    {
        try {
            $matkuls = DB::table('view_courses');
            if (request('search')) {
                $matkuls = $matkuls->where('course', 'like', '%' . request('search') . '%');
            }

            return view('halaman/matkul', [
                'matkuls' => $matkuls->paginate(10),
                'prodi' => (new Helpers)->opsiProdi(),
                'fakultas' => (new Helpers)->opsiFakultas()
            ]);

        } catch (QueryException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function tambah_matkul(Request $request)
    {
        try {
            $id_tmu = $request->session()->get('id_tmu');
            $email = $request->session()->get('email_tmu');

            $cek = Mata_Kuliah::where('name_tmc', $request->nama)
                ->where('status_deleted_tmc', 0)
                ->where('sks_tmc', $request->sks)
                ->where('semester_tmc', $request->semester)
                ->where('faculty_tmc', $request->fakultas)
                ->where('study_program_tmc', $request->prodi)->first();

            if (is_null($cek)) {
                Mata_Kuliah::insert([
                    'name_tmc' => $request->nama,
                    'sks_tmc' => $request->sks,
                    'semester_tmc' => $request->semester,
                    'faculty_tmc' => $request->fakultas,
                    'study_program_tmc' => $request->prodi,
                    'created_by_tmc' => $id_tmu,
                    'created_date_tmc' => Carbon::now()
                ]);

                Log::insert([
                    'module_tll' => 'tambah_lab',
                    'action_tll' => 'Menambahkan Lab ' . $request->room,
                    'useraccess_tll' => $email,
                ]);

                return redirect()->back()->with([
                    'success' => 'Data di Tambahkan'
                ]);
            }

            return redirect()->back()->with([
                'failed' => 'Anda Memasukan No Ruangan yang sama'
            ]);
        } catch (QueryException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function edit_matkul(Request $request, $id)
    {
        try {

            $id_tmu = $request->session()->get('id_tmu');
            $email = $request->session()->get('email_tmu');
            $cek = Mata_Kuliah::find($id);
            if ($cek) {

                $cek2 = Mata_Kuliah::where('name_tmc', $request->nama)
                    ->where('status_deleted_tmc', 0)
                    ->where('sks_tmc', $request->sks)
                    ->where('semester_tmc', $request->semester)
                    ->where('faculty_tmc', $request->fakultas)
                    ->where('study_program_tmc', $request->prodi)->first();

                if (is_null($cek2)) {
                    DB::table('tbl_m_course')
                        ->where('id_tmc', $id)->update([
                            'name_tmc' => $request->nama,
                            'sks_tmc' => $request->sks,
                            'semester_tmc' => $request->semester,
                            'faculty_tmc' => $request->fakultas,
                            'study_program_tmc' => $request->prodi,
                            'created_by_tmc' => $id_tmu,
                            'created_date_tmc' => Carbon::now()
                        ]);

                    Log::insert([
                        'module_tll' => 'edit_matkul',
                        'action_tll' => 'Mengedit Matakuliah id = ' . $id,
                        'useraccess_tll' => $email,
                    ]);

                    return redirect()->back()->with([
                        'success' => 'Data di Edit'
                    ]);
                }

                return redirect()->back()->with([
                    'failed' => 'Mata Kuliah Sudah Ada'
                ]);
            }
            return redirect()->back()->with([
                'failed' => 'Data tidak di Temukan'
            ]);
        } catch (QueryException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function hapus_matkul(Request $request, $id)
    {
        try {
            $id_tmu = $request->session()->get('id_tmu');
            $email = $request->session()->get('email_tmu');

            $matkul = Mata_Kuliah::find($id);
            if ($matkul) {
                $jadwal = Jadwal::where('id_tmc', $id)->where('status_deactive_tms', 0)->get();

                if ($jadwal) {
                    foreach ($jadwal as $data) {
                        DB::table('tbl_m_schedule')->where('id_tms', $data->id_tms)->update([
                            'status_deactive_tms' => 1,
                            'updated_by_tms' => $id_tmu,
                            'updated_date_tms' => Carbon::now()
                        ]);
                    }

                    DB::table('tbl_m_course')->where('id_tmc', $id)->update([
                        'status_deleted_tmc' => 1,
                        'updated_by_tmc' => $id_tmu,
                        'updated_date_tmc' => Carbon::now()
                    ]);

                    Log::insert([
                        'module_tll' => 'hapus_matkul',
                        'action_tll' => 'Menghapus Matakuliah id = ' . $id,
                        'useraccess_tll' => $email,
                    ]);

                    return redirect()->back()->with([
                        'success' => 'Matakuliah di Hapus'
                    ]);
                }

                DB::table('tbl_m_course')->where('id_tmc', $id)->update([
                    'status_deleted_tmc' => 1,
                    'updated_by_tmc' => $id_tmu,
                    'updated_date_tmc' => Carbon::now()
                ]);

                Log::insert([
                    'module_tll' => 'hapus_matkul',
                    'action_tll' => 'Menghapus Matakuliah id = ' . $id,
                    'useraccess_tll' => $email,
                ]);

                return redirect()->back()->with([
                    'success' => 'Matakuliah di Hapus'
                ]);
            }

            return redirect()->back()->with([
                'failed' => 'Data tidak dapat di Temukan'
            ]);
        } catch (QueryException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    /**
     * FUNCTIONN UNTUK MENU JADWAL
     */
    public function jadwal()
    {
        try {
            $dosen = User::whereNotIn('role_tmu', ['ADMIN', 'MAHASISWA'])->get();

            $matkuls = DB::table('view_courses')->get();
            $labs = DB::table('view_labs', 0)->get();

            $jadwals = DB::table('view_schedule');
            if (request('search')) {
                $jadwals = $jadwals::where('course', 'like', '%' . request('search') . '%');
            }

            return view('halaman/jadwal', [
                'jadwals' => $jadwals->paginate(10),
                'matkuls' => $matkuls,
                'labs' => $labs,
                'dosen' => $dosen
            ]);
        } catch (QueryException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function tambah_jadwal(Request $request)
    {
        try {
            $id_tmu = $request->session()->get('id_tmu');
            $email = $request->session()->get('email_tmu');
            $cek = $this->CheckJadwalJam($request->id_tml, $request->day_tms, $request->early_hours_tms, $request->final_hour_tms);
            if (empty($cek)) {
                $cek_jadwal = Jadwal::where('id_tmc', $request->id_tmc)
                    ->where('id_tml', $request->id_tml)
                    ->whereIn('id_tms', $cek)->get();

                $cek_lab = Lab::where('id_tml', $request->id_tml)->where('status_deleted_tml', 0)->count();

                $cek_matkul = Mata_Kuliah::where('id_tmc', $request->id_tmc)->where('status_deleted_tmc', 0)->count();

                if ($cek_jadwal->count() == 0 && ($cek_lab == 1) && ($cek_matkul == 1)) {
                    Jadwal::create($request->all() + ['created_by_tms' => $id_tmu]);

                    return redirect()->back()->with([
                        'success' => 'Data di Tambahkan'
                    ]);
                }
                return redirect()->back()->with([
                    'failed' => 'Lab atau Matakuliah sudah di Hapus'
                ]);

            }


            return redirect()->back()->with([
                'failed' => 'Sudah ada Jadwal di Lab dan Hari tersebut'
            ]);
        } catch (QueryException $e) {
            var_dump($e);
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }

    }

    public function edit_jadwal(Request $request, $id)
    {
        try {

            $id_tmu = $request->session()->get('id_tmu');
            $email = $request->session()->get('email_tmu');

            $cek_lab = Lab::where('id_tml', $request->id_tml)->where('status_deleted_tml', 0)->count();

            $cek_matkul = Mata_Kuliah::where('id_tmc', $request->id_tmc)->where('status_deleted_tmc', 0)->count();

            $cek = Jadwal::where('id_tms', $id)
                ->where('id_tmc', $request->id_tmc)
                ->where('id_tml', $request->id_tml)
                ->where('day_tms', $request->day_tms)
                ->where('early_hours_tms', $request->early_hours_tms)
                ->where('final_hour_tms', $request->final_hour_tms)->count();

            if (($cek_lab == 1) && ($cek_matkul == 1)) {
                if ($cek == 1) {

                    $data = $request->except(['_token']);
                    Jadwal::where('id_tms', $id)->update($data);
                    return redirect()->back()->with([
                        'success' => 'Data di Update'
                    ]);
                } else {
                    $cek2 = $this->CheckJadwalJam($request->id_tml, $request->day_tms, $request->early_hours_tms, $request->final_hour_tms);

                    var_dump($cek2);

                    if (empty($cek2) or $cek2 == $id) {

                        $data = $request->except(['_token']);

                        Jadwal::where('id_tms', $id)->update(array_merge($data, [
                            'updated_by_tms' => $id_tmu,
                            'updated_date_tms' => Carbon::now(),
                        ]));

                        return redirect()->back()->with([
                            'success' => 'Data di Update'
                        ]);
                    }
                    return redirect()->back()->with([
                        'failed' => 'Sudah ada Jadwal di Lab dan Hari tersebut'
                    ]);
                }
            }

            return redirect()->back()->with([
                'failed' => 'Lab atau Matakuliah sudah di Hapus'
            ]);



        } catch (QueryException $e) {
            var_dump($e);
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function hapus_jadwal(Request $request, $id)
    {
        try {
            $matkul = Jadwal::find($id);
            if ($matkul) {

                $matkul->update(['status_deactive_tms' => 1]);
                return redirect()->back()->with([
                    'success' => 'Mata Kuliah di Hapus'
                ]);
            }

            return redirect()->back()->with([
                'failed' => 'Akun tidak dapat di Hapus'
            ]);
        } catch (QueryException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function AktifivasiJadwal(Request $request, $id)
    {
        try {
            $id_tmu = $request->session()->get('id_tmu');


            $cek_lab = Lab::where('id_tml', $request->tml)->where('status_deleted_tml', 0)->count();

            $cek_matkul = Mata_Kuliah::where('id_tmc', $request->tmc)->where('status_deleted_tmc', 0)->count();

            $cek = Jadwal::find($id);
            if ($cek) {
                if ($cek_lab == 1 && $cek_matkul == 1) {
                    Jadwal::where('id_tms', $id)->update([
                        'status_deactive_tms' => 0,
                        'updated_by_tms' => $id_tmu,
                        'updated_date_tms' => Carbon::now(),
                    ]);
                    return redirect()->back()->with([
                        'success' => 'Jadwal Berhasil di Aktifkan Kembali'
                    ]);
                }
                return redirect()->back()->with([
                    'failed' => 'Lab atau Matakuliah Tidak Aktif'
                ]);
            }

            return redirect()->back()->with([
                'failed' => 'Jadwal tidak ada'
            ]);
        } catch (QueryException $e) {
            var_dump($e);
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function NonAktifivasiJadwal(Request $request, $id)
    {
        try {
            $id_tmu = $request->session()->get('id_tmu');

            $cek = Jadwal::find($id);
            if ($cek) {
                Jadwal::where('id_tms', $id)->update([
                    'status_deactive_tms' => 1,
                    'updated_by_tms' => $id_tmu,
                    'updated_date_tms' => Carbon::now(),
                ]);
                return redirect()->back()->with([
                    'success' => 'Jadwal Berhasil di Non Aktifkan'
                ]);


            }

            return redirect()->back()->with([
                'failed' => 'Jadwal tidak ada'
            ]);
        } catch (QueryException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function csv_mahasiswa($id)
    {
        try {
            $absen = DB::select('CALL csvDate(?)', [$id]);

            // Prepare CSV data
            $csvData = [];
            $csvData[] = ['Kelas', 'NIM', 'Nama', 'Mata Kuliah', 'Lab', 'Hari', 'Tanggal', 'Jam']; // Header row
            $nomor_induk = 0;
            $no = 0;
            foreach ($absen as $row) {
                if ($no == 0 && $nomor_induk == 0) {
                    $csvData[] = [$row->class, $row->nim, $row->name, $row->course, $row->lab, $row->dayIndo, $row->dateIndo, $row->hoursIndo]; // Data rows
                    $nomor_induk = $row->nim;
                } elseif ($nomor_induk == $row->nim) {
                    $csvData[] = [' ', ' ', ' ', ' ', $row->lab, $row->dayIndo, $row->dateIndo, $row->hoursIndo]; // Data rows
                } else {
                    $csvData[] = [$row->class, $row->nim, $row->name, $row->course, $row->lab, $row->dayIndo, $row->dateIndo, $row->hoursIndo]; // Data rows
                    $nomor_induk = $row->nim;
                }
            }

            // Create a file pointer
            $output = fopen('php://output', 'w');

            // Set CSV headers
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="absen_mahasiswa.csv"');

            // Output CSV data
            foreach ($csvData as $csvRow) {
                fputcsv($output, $csvRow);
            }

            // Close the file pointer
            fclose($output);

            // Terminate the script to prevent Laravel from processing further
            exit;
        } catch (QueryException $e) {
            var_dump($e);
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function csv_mahasiswa_custom(Request $request, $id)
    {
        try {
            $absen = DB::select('CALL csvUsersDate(?,?,?)', [$id, $request->start_date_tms, $request->final_date_tms]);

            // Prepare CSV data
            $csvData = [];
            $csvData[] = ['Kelas', 'NIM', 'Nama', 'Mata Kuliah', 'Lab', 'Hari', 'Tanggal', 'Jam']; // Header row
            $nomor_induk = 0;
            $no = 0;
            foreach ($absen as $row) {
                if ($no == 0 && $nomor_induk == 0) {
                    $csvData[] = [$row->class, $row->nim, $row->name, $row->course, $row->lab, $row->dayIndo, $row->dateIndo, $row->hoursIndo]; // Data rows
                    $nomor_induk = $row->nim;
                } elseif ($nomor_induk == $row->nim) {
                    $csvData[] = [' ', ' ', ' ', ' ', $row->lab, $row->dayIndo, $row->dateIndo, $row->hoursIndo]; // Data rows
                } else {
                    $csvData[] = [$row->class, $row->nim, $row->name, $row->course, $row->lab, $row->dayIndo, $row->dateIndo, $row->hoursIndo]; // Data rows
                    $nomor_induk = $row->nim;
                }
            }

            // Create a file pointer
            $output = fopen('php://output', 'w');

            // Set CSV headers
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="absen_mahasiswa.csv"');

            // Output CSV data
            foreach ($csvData as $csvRow) {
                fputcsv($output, $csvRow);
            }

            // Close the file pointer
            fclose($output);

            // Terminate the script to prevent Laravel from processing further
            exit;
        } catch (QueryException $e) {
            var_dump($e);
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    // public function csv_mahasiswa_tanggal($id, $awal, $akhir)
    // {
    //     try {
    //         $absen = DB::select('CALL csvUsersDate(?, ?, ?)', [$id, $awal, $akhir]);

    //         // Prepare CSV data
    //         $csvData = [];
    //         $csvData[] = ['Kelas', 'Nomor Induk', 'Nama', 'Mata Kuliah', 'Lab', 'Hari', 'Tanggal', 'Jam']; // Header row
    //         $nomor_induk = 0;
    //         $no = 0;
    //         foreach ($absen as $row) {
    //             if ($no == 0 && $nomor_induk == 0) {
    //                 $csvData[] = [$row->class, $row->nim, $row->name, $row->course, $row->lab, $row->dayIndo, $row->dateIndo, $row->hoursIndo]; // Data rows
    //                 $nomor_induk = $row->nim;
    //             } elseif ($nomor_induk == $row->nim) {
    //                 $csvData[] = [' ', ' ', ' ', ' ', $row->lab, $row->dayIndo, $row->dateIndo, $row->hoursIndo]; // Data rows
    //             } else {
    //                 $csvData[] = [$row->class, $row->nim, $row->name, $row->course, $row->lab, $row->dayIndo, $row->dateIndo, $row->hoursIndo]; // Data rows
    //                 $nomor_induk = $row->nim;
    //             }
    //         }

    //         // Create a file pointer
    //         $output = fopen('php://output', 'w');

    //         // Set CSV headers
    //         header('Content-Type: text/csv');
    //         header('Content-Disposition: attachment; filename="absen_mahasiswa.csv"');

    //         // Output CSV data
    //         foreach ($csvData as $csvRow) {
    //             fputcsv($output, $csvRow);
    //         }

    //         // Close the file pointer
    //         fclose($output);

    //         // Terminate the script to prevent Laravel from processing further
    //         exit;
    //     } catch (QueryException $e) {
    //         throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
    //     } catch (NotFoundHttpException $e) {
    //         throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
    //     }
    // }

    public function csv_dosen($id, $user)
    {
        try {
            $absen = DB::select('CALL csvUserLecturer(?,?)', [$id, $user]);

            // Prepare CSV data
            $csvData = [];
            $csvData[] = ['NID', 'Nama', 'Mata Kuliah', 'Lab', 'Hari', 'Tanggal', 'Jam']; // Header row
            $nomor_induk = 0;
            $no = 0;
            foreach ($absen as $row) {
                if ($no == 0 && $nomor_induk == 0) {
                    $csvData[] = [$row->nid, $row->name, $row->course, $row->lab, $row->dayIndo, $row->dateIndo, $row->hoursIndo]; // Data rows
                    $nomor_induk = $row->nid;
                } elseif ($nomor_induk == $row->nid) {
                    $csvData[] = [' ', ' ', ' ', $row->lab, $row->dayIndo, $row->dateIndo, $row->hoursIndo]; // Data rows
                }
            }

            // Create a file pointer
            $output = fopen('php://output', 'w');

            // Set CSV headers
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="absen_dosen.csv"');

            // Output CSV data
            foreach ($csvData as $csvRow) {
                fputcsv($output, $csvRow);
            }

            // Close the file pointer
            fclose($output);

            // Terminate the script to prevent Laravel from processing further
            exit;
        } catch (QueryException $e) {
            var_dump($e);
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    private function CheckJadwalJam($id_lab, $hari, $jam_awal, $jam_akhir)
    {
        $Help = (new Helpers);

        //CONVERT TIME
        $jam_awal = $Help->convert_Jam($jam_awal);
        $jam_akhir = $Help->convert_Jam($jam_akhir);

        //CHECK JADWAL ALL READY OR NOT BY HARI AND LAB
        $data = [];
        $cek_jadwal = Jadwal::where('day_tms', $hari)->where('id_tml', $id_lab)->where('status_deactive_tms', 0)->get();
        foreach ($cek_jadwal as $value) {
            $jam_awal_mysql = $Help->convert_Jam($value['early_hours_tms']);
            $jam_akhir_mysql = $Help->convert_Jam($value['final_hour_tms']);

            if (($jam_awal <= $jam_awal_mysql) and ($jam_akhir >= $jam_awal_mysql) or ($jam_awal <= $jam_akhir_mysql) and ($jam_akhir >= $jam_akhir_mysql)) {
                $data = $value['id_tms'];
            }
        }

        return $data;

    }

    /**
     * FUNCTIONN UNTUK MENU LOKASI
     */
    public function lokasi()
    {
        try {
            $locations = DB::table('view_location')->paginate(10);
            return view('halaman/lokasi', [
                'locations' => $locations,
            ]);
        } catch (QueryException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function tambah_lokasi(Request $request)
    {

        try {

            $id_tmu = $request->session()->get('id_tmu');
            $email = $request->session()->get('email_tmu');

            $cek = DB::table('view_location')->first();

            if (is_null($cek)) {
                DB::table('tbl_m_location')->insert([
                    'first_longitude_tmlo' => $request->longitude_pertama,
                    'first_latitude_tmlo' => $request->latitude_pertama,
                    'second_longitude_tmlo' => $request->longitude_kedua,
                    'second_latitude_tmlo' => $request->latitude_kedua,
                    'created_by_tmlo' => $id_tmu
                ]);

                return redirect()->back()->with([
                    'success' => 'Lokasi di Tambahkan'
                ]);
            } elseif ($cek->deactive == 1) {
                if ($cek->second_longitude == $request->longitude_pertama and $cek->second_latitude == $request->latitude_pertama) {
                    DB::table('tbl_m_location')->insert([
                        'first_longitude_tmlo' => $request->longitude_pertama,
                        'first_latitude_tmlo' => $request->latitude_pertama,
                        'second_longitude_tmlo' => $request->longitude_kedua,
                        'second_latitude_tmlo' => $request->latitude_kedua,
                        'created_by_tmlo' => $id_tmu
                    ]);

                    return redirect()->back()->with([
                        'success' => 'Lokasi di Tambahkan'
                    ]);
                }
                return redirect()->back()->with([
                    'failed' => 'Titik Lokasi Tidak Terhubung dengan Titik Lokasi Sebelumnya'
                ]);
            }
            return redirect()->back()->with([
                'failed' => 'Lokasi Aktif'
            ]);
        } catch (QueryException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function hapus_lokasi(Request $request)
    {
        try {
            $id_tmu = $request->session()->get('id_tmu');
            $email = $request->session()->get('email_tmu');
            DB::table('tbl_m_location')->update([
                'status_deleted_tmlo' => 1,
                'updated_by_tmlo' => $id_tmu,
                'updated_date_tmlo' => Carbon::now()
            ]);

            Log::insert([
                'module_tll' => 'hapus_lokasi',
                'action_tll' => 'Menghapus Lokasi',
                'useraccess_tll' => $email,
            ]);


            return redirect()->back()->with([
                'success' => 'Lokasi di Hapus'
            ]);
        } catch (QueryException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function terapkan_lokasi(Request $request)
    {
        try {
            $id_tmu = $request->session()->get('id_tmu');
            $email = $request->session()->get('email_tmu');
            DB::table('tbl_m_location')->update([
                'status_deactive_tmlo' => 0,
                'updated_by_tmlo' => $id_tmu,
                'updated_date_tmlo' => Carbon::now()
            ]);

            Log::insert([
                'module_tll' => 'terapkan_lokasi',
                'action_tll' => 'Menerapkan Lokasi',
                'useraccess_tll' => $email,
            ]);
            return redirect()->back()->with([
                'success' => 'Lokasi di Aktifkan'
            ]);
        } catch (QueryException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }

    public function logout(Request $request)
    {
        try {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
            return redirect('/');
        } catch (QueryException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }
    }
}