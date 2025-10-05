<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\UserModel as MMember;
use App\Models\LoginModel as MLogin; 

class LoginController extends ResourceController
{
    protected $format = 'json';

    public function login()
    {
        $requestData = $this->request->getJSON();

        if ($requestData === null || !isset($requestData->email) || !isset($requestData->password)) {
            return $this->respond([
                'code'   => 400,
                'status' => false,
                'data'   => 'Email dan password harus diisi.'
            ], 400);
        }

        $email    = $requestData->email;
        $password = $requestData->password;

        $model = new MMember();
        $member = $model->where('email', $email)->first();

        if (!$member) {
            return $this->respond([
                'code'   => 401,
                'status' => false,
                'data'   => 'Email atau password salah.'
            ], 401);
        }

        if (!password_verify($password, $member['password'])) {
            return $this->respond([
                'code'   => 401,
                'status' => false,
                'data'   => 'Email atau password salah.'
            ], 401);
        }


        $login = new MLogin(); 
        $auth_key = bin2hex(random_bytes(32)); 

        $login->save([
            'user_id'  => $member['id'], 
            'auth_key' => $auth_key
        ]);

        $data = [
            'token' => $auth_key,
            'user'  => [
                'id'    => $member['id'],
                'email' => $member['email'],
            ]
        ];

        return $this->respond([
            'code'   => 200,
            'status' => true,
            'data'   => $data
        ]);
    }
}