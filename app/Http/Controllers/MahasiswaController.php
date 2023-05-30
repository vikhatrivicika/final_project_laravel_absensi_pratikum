<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Absensi;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Log;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\AbsensiController;
use App\Helpers\Helpers;

use Illuminate\Support\Facades\DB;

use Carbon\Carbon;

//Exception
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Symfony\Component\HttpKernel\Exception\ServerException;
use Illuminate\Database\QueryException;


class MahasiswaController extends Controller
{

    public function __construct(Request $request)
    {
        try {
            $decode = JWT::decode($request->bearerToken(), new Key(env('JWT_SECRET_KEY'), 'HS256'));
        } catch (\Throwable $th) {

        }

    }

    protected function id(Request $request)
    {
        return JWT::decode($request->bearerToken(), new Key(env('JWT_SECRET_KEY'), 'HS256'));
    }

    public function profile(Request $request)
    {
        try {
            $decode = $this->id($request);

            $user = User::find($decode->id_tmu);
            if ($user) {
                return response()->json($user, 200);
            }
            return response()->json([
                'msg' => 'failed',
                'ket' => 'User tidak di Temukan'
            ], 400);
        } catch (HttpException $e) {
            return response()->json([
                'failed' => 'Halaman tidak ditemukan.'
            ], 404);
        } catch (QueryException $e) {
            return response()->json([
                'failed' => 'Kesalahan Kueri Basis Data'
            ], 500);
        } catch (AuthenticationException $e) {
            return response()->json([
                'failed' => 'Akun tidak Terverifikasi'
            ], 401);
        } catch (ServerException $e) {
            return response()->json([
                'failed' => 'Internal Server Error'
            ], 500);
        }

    }

    public function set_profile(Request $request)
    {
        try {
            $decode = $this->id($request);

            $user = User::find($decode->id_tmu);
            $filename = "";


            if ($user) {
                $validator = Validator::make($request->all(), [
                    'name' => 'required|min:2',
                    'class' => 'required|min:5',
                    'faculty' => 'required|in:"Fakultas Ekonomi dan Bisnis", "Fakultas Keguruan & Ilmu Pendidikan", "Fakultas Hukum", "Fakultas Ilmu Komputer", "Fakultas Tehnik", "Fakultas Psikologi", "Fakultas Farmasi"',
                    'study_program' => 'required|in:"Manajemen", "Akutansi", "Pendidikan Guru Sekolah Dasar", "Pendidikan Pancasila dan Kewarganegaraan", "Pendidikan Agama Islam", "Ilmu Hukum", "Tehnik Informatika", "Sistem Informasi", "Tehnik Industri", "Tehnik Mesin", "Psikologi", "Farmasi"',
                    'place_of_birth' => 'required',
                    'date_of_birth' => 'required|date',
                    'handphone' => 'required|min:10',
                    // 'photo' => 'mimes:png,jpg,jpeg|max:2048'
                ]);

                if ($validator->fails()) {
                    return messageError($validator->messages()->toArray());
                }


                $data = $validator->validated();

                if ($request->hasFile('photo')) {
                    $thumbnail = $request->file('photo');
                    if ($thumbnail->isValid()) {
                        $filename = now()->timestamp . "_" . $thumbnail->getClientOriginalName();
                        $thumbnail->move('uploads', $filename);
                    } else {
                        // Penanganan kesalahan jika file tidak valid
                    }
                }



                $hasil = DB::table('tbl_m_user')
                    ->where('id_tmu', $user['id_tmu'])
                    ->update([
                        'name_tmu' => $data['name'],
                        'class_tmu' => strtoupper($data['class']),
                        'study_program_tmu' => $data['study_program'],
                        'faculty_tmu' => $data['faculty'],
                        'place_of_birth_tmu' => $data['place_of_birth'],
                        'date_of_birth_tmu' => $data['date_of_birth'],
                        'handphone_tmu' => $data['handphone'],
                        'photo_tmu' => null,
                        'updated_by_tmu' => $user['id_tmu'],
                        'updated_date_tmu' => Carbon::now(),
                    ]);


                if ($hasil) {

                    Log::insert([
                        'module_tll' => 'login',
                        'action_tll' => 'login akun',
                        'useraccess_tll' => $user['email_tmu'],
                    ]);

                    return response()->json([
                        'data' => [
                            'msg' => 'success',
                            'ket' => 'Berhasil Mengganti Profile',
                            'email' => $user['email_tmu']
                        ]
                    ], 200);
                }
            }


            return response()->json([
                'data' => [
                    'msg' => 'failed',
                    'ket' => "Gagal Mengganti Profile"
                ]
            ], 400);
        } catch (HttpException $e) {
            return response()->json([
                'failed' => 'Halaman tidak ditemukan.'
            ], 404);
        } catch (QueryException $e) {
            return response()->json([
                'failed' => 'Kesalahan Kueri Basis Data'
            ], 500);
        } catch (AuthenticationException $e) {
            return response()->json([
                'failed' => 'Akun tidak Terverifikasi'
            ], 401);
        } catch (ServerException $e) {
            return response()->json([
                'failed' => 'Internal Server Error'
            ], 500);
        }

    }

    public function set_password(Request $request)
    {
        try {
            $decode = $this->id($request);

            $user = User::find($decode->id_tmu);

            if ($user) {
                $validator = Validator::make($request->all(), [
                    'password' => 'required|min:8'
                ]);

                if ($validator->fails()) {
                    return messageError($validator->messages()->toArray());
                }
                $data = $validator->validated();

                $hasil = DB::table('tbl_m_user')->where('id_tmu', $user['id_tmu'])->update([
                    'password_tmu' => bcrypt($data['password']),
                    'updated_by_tmu' => $user['id_tmu'],
                    'updated_date_tmu' => Carbon::now(),
                ]);

                if ($hasil) {
                    Log::insert([
                        'module_tll' => 'login',
                        'action_tll' => 'login akun',
                        'useraccess_tll' => $user['email_tmu'],
                    ]);

                    return response()->json([
                        'data' => [
                            'msg' => 'success',
                            'ket' => 'Berhasil Mengganti Password',
                            'email' => $user['email_tmu']
                        ]
                    ], 200);
                }
            }


            return response()->json([
                'data' => [
                    'msg' => 'failed',
                    'ket' => "Gagal Mengganti Password, Akun Tidak Sesuai"
                ]
            ], 400);
        } catch (HttpException $e) {
            return response()->json([
                'failed' => 'Halaman tidak ditemukan.'
            ], 404);
        } catch (QueryException $e) {
            return response()->json([
                'failed' => 'Kesalahan Kueri Basis Data'
            ], 500);
        } catch (AuthenticationException $e) {
            return response()->json([
                'failed' => 'Akun tidak Terverifikasi'
            ], 401);
        } catch (ServerException $e) {
            return response()->json([
                'failed' => 'Internal Server Error'
            ], 500);
        }

    }

    public function history_absen(Request $request)
    {
        try {
            $decode = $this->id($request);


            $absen = DB::select('CALL AttedanceStudent(?)', [$decode->id_tmu]);


            return response()->json([
                "data" => [
                    'msg' => "success",
                    'email' => $decode->email_tmu,
                    'history' => $absen,
                ]
            ], 200);
        } catch (HttpException $e) {
            return response()->json([
                'failed' => 'Halaman tidak ditemukan.'
            ], 404);
        } catch (QueryException $e) {
            return response()->json([
                'failed' => 'Kesalahan Kueri Basis Data'
            ], 500);
        } catch (AuthenticationException $e) {
            return response()->json([
                'failed' => 'Akun tidak Terverifikasi'
            ], 401);
        } catch (ServerException $e) {
            return response()->json([
                'failed' => 'Internal Server Error'
            ], 500);
        }

    }

    public function before_absen(Request $request, $id)
    {
        try {
            $Jadwal = (new JadwalController);
            $Help = (new Helpers);

            $data['time_tta'] = Carbon::now();
            $date = $data['time_tta']->toDateString();
            $jadwal = $Jadwal->getIdJadwalJam($id, $date, $data['time_tta']->format('H:i'));

            // var_dump($jadwal);

            if ($jadwal) {
                $data = DB::select('CALL SelectScheduleAbsen(?)', [$jadwal->id_tms]);
                if ($data) {
                    $result = $data[0]; // Ambil data pertama dari hasil query
                    return response()->json([
                        'data' => [
                            'msg' => 'success',
                            'ket' => $data
                        ],
                    ], 200);
                } else {
                    return response()->json([
                        'data' => [
                            'msg' => 'Data not found',
                        ],
                    ], 404);
                }
            }

            return response()->json([
                'data' => [
                    'msg' => 'failed',
                    'ket' => 'Jadwal tidak ada'
                ],
            ], 500);
        } catch (HttpException $e) {
            return response()->json([
                'failed' => 'Halaman tidak ditemukan.'
            ], 404);
        } catch (QueryException $e) {
            return response()->json([
                'failed' => 'Kesalahan Kueri Basis Data'
            ], 500);
        } catch (AuthenticationException $e) {
            return response()->json([
                'failed' => 'Akun tidak Terverifikasi'
            ], 401);
        } catch (ServerException $e) {
            return response()->json([
                'failed' => 'Internal Server Error'
            ], 500);
        }
    }

    public function absen(Request $request)
    {
        try {
            $Jadwal = (new JadwalController);
            $Help = (new Helpers);
            $Location = (new LokasiController);
            $Absensi = (new AbsensiController);

            $decode = $this->id($request);

            $validator = Validator::make($request->all(), [
                'longitude' => 'required',
                'latitude' => 'required',
                'serial_number' => 'required',
                'id_tml' => 'required'
            ]);

            if ($validator->fails()) {
                return messageError($validator->messages()->toArray());
            }
            $data = $validator->validated();

            $data['id_tmu'] = $decode->id_tmu;
            $data['time_tta'] = Carbon::now();
            $date = $data['time_tta']->toDateString();
            $location = $Location->Hasil($data['longitude'], $data['latitude']);
            // $hari = $Help->hari($data['time_tta']->format('D'));
            $jadwal = $Jadwal->getIdJadwalJam($data['id_tml'], $date, $data['time_tta']->format('H:i'));

            if ($jadwal) {
                $id_jadwal = $jadwal->id_tms;
                $nomor_induk = $jadwal->id_tmu;

                $serial = $Absensi->cekSerial($data['serial_number'], $id_jadwal, $data['time_tta'], $decode->id_tmu);

                $dosen = $Absensi->cekAbsen($id_jadwal, $data['time_tta'], $nomor_induk);
                $mahasiswa = $Absensi->cekAbsen($id_jadwal, $data['time_tta'], $decode->id_tmu);
                if ($mahasiswa) {
                    if ($location) {
                        if ($serial) {
                            if (!$dosen) {
                                $data['id_tms'] = $id_jadwal;
                                unset($data['id_tml']);
                                $absen = Absensi::insert([
                                    'longitude_tta' => $data['longitude'],
                                    'latitude_tta' => $data['latitude'],
                                    'serial_number_tta' => $data['serial_number'],
                                    'id_tms' => $data['id_tms'],
                                    'id_tmu' => $data['id_tmu']
                                ]);

                                Log::insert([
                                    'module_tll' => 'login',
                                    'action_tll' => 'login akun',
                                    'useraccess_tll' => $decode->id_tmu,
                                ]);

                                return response()->json([
                                    'data' => [
                                        'msg' => 'success',
                                        'ket' => 'Berhasil Absen',
                                    ],
                                ], 200);

                            } else {
                                return response()->json([
                                    'data' => [
                                        'msg' => 'failed',
                                        'ket' => 'Dosen belum Absen'
                                    ],
                                ], 500);
                            }

                        } else {
                            return response()->json([
                                'data' => [
                                    'msg' => 'failed',
                                    'ket' => 'Satu Device untuk Satu Akun'
                                ],
                            ], 500);
                        }

                    } else {
                        return response()->json([
                            'data' => [
                                'msg' => 'failed',
                                'ket' => 'Absensi di Luar Lokasi Absensi'
                            ],
                        ], 300);
                    }
                } else {
                    return response()->json([
                        'data' => [
                            'msg' => 'failed',
                            'ket' => 'Sudah Absen'
                        ],
                    ], 500);
                }
            } else {
                return response()->json([
                    'data' => [
                        'msg' => 'failed',
                        'ket' => 'Jadwal Tidak Di Temukan'
                    ],
                ], 500);
            }


        } catch (HttpException $e) {
            return response()->json([
                'failed' => 'Halaman tidak ditemukan.'
            ], 404);
        } catch (QueryException $e) {
            return response()->json([
                'failed' => 'Kesalahan Kueri Basis Data'
            ], 500);
        } catch (AuthenticationException $e) {
            return response()->json([
                'failed' => 'Akun tidak Terverifikasi'
            ], 401);
        } catch (ServerException $e) {
            return response()->json([
                'failed' => 'Internal Server Error'
            ], 500);
        }
    }
}