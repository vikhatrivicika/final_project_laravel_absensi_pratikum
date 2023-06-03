<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Log;
use App\Observers\UserObserver;
use Firebase\JWT\JWT;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

//Exception
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Symfony\Component\HttpKernel\Exception\ServerException;

use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;


use Illuminate\Database\ConnectionException;

class AuthController extends Controller
{
    //API
    public function register(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nim' => 'required|min:12|unique:tbl_m_user,number_id_tmu',
                'email' => 'required|email|unique:tbl_m_user,email_tmu',
                'password' => 'required|min:8',
            ]);

            if ($validator->fails()) {
                return messageError($validator->messages()->toArray());
            }
            $users = $validator->validated();


            if ($users) {
                $users['password'] = bcrypt($users['password']);
                DB::insert("INSERT INTO `tbl_m_user` (`id_tmu`, `number_id_tmu`, `email_tmu`, `password_tmu`, `created_by_tmu`)
        SELECT MAX(`id_tmu`) + 1, ?, ?, ?, MAX(`id_tmu`) + 1
        FROM `tbl_m_user`
    ", [$users['nim'], $users['email'], $users['password']]);


                Log::insert([
                    'module_tll' => 'register',
                    'action_tll' => 'register akun',
                    'useraccess_tll' => $users['email'],
                ]);

                return response()->json([
                    'data' => [
                        'msg' => 'berhasil register',
                        'email' => $users['email'],
                        'level' => 'MAHASISWA'
                    ],
                ], 200);
            }

            return response()->json('gagal register', 422);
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
        }
    }

    public function login(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required',
                'password' => 'required'
            ]);

            if ($validator->fails()) {
                return messageError($validator->messages()->toArray());
            }

            $data = $validator->validated();
            $user = User::where('email_tmu', $data['email'])->first();
            if($user){
                if ($user->status_deleted_tmu == 1) {
                    return response()->json('Akun ada Sudah di Hapus', 422);
                }elseif($user->status_deactive_tmu == 1){
                    return response()->json('Akun ada di Nonaktifkan', 422);
                }elseif ($user && password_verify($data['password'], $user->password_tmu)) {
    
                    $payload = [
                        'id_tmu' => $user->id_tmu,
                        'email_tmu' => $user->email_tmu,
                        'role_tmu' => $user->role_tmu,
                        'iat' => now()->timestamp,
                        'exp' => now()->timestamp + 7200
                    ];
    
                    $token = JWT::encode($payload, env('JWT_SECRET_KEY'), 'HS256');
    
                    Log::insert([
                        'module_tll' => 'login',
                        'action_tll' => 'login akun',
                        'useraccess_tll' => $user->email_tmu,
                    ]);
    
                    return response()->json([
                        'data' => [
                            'msg' => 'berhasil login',
                            'email' => $user->email_tmu,
                            'level' => $user->role_tmu,
                            'iat' => now()->timestamp,
                            'exp' => now()->timestamp + 7200
                        ],
                        'token' => "Bearer {$token}"
                    ], 200);
                }
                return response()->json('email atau password salah', 422);
            }
            return response()->json('Akun tidak di Temukan', 422);
            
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
        }

    }


    // WEB

    public function actionLogin(Request $request)
    {
        try {
            $user = User::where('email_tmu', $request->email)->first();

            if ($user && password_verify($request->password, $user->password_tmu)) {

                Log::insert([
                    'module_tll' => 'login',
                    'action_tll' => 'login akun',
                    'useraccess_tll' => $user->email_tmu,
                ]);

                $request->session()->put('id_tmu', $user->id_tmu);
                $request->session()->put('email_tmu', $user->email_tmu);
                return redirect('home');
            }

            return redirect('/')->with([
                'failed' => 'Email dan Password Salah'
            ]);
        } catch (QueryException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(500);
        } catch (NotFoundHttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(404);
        }

    }
}