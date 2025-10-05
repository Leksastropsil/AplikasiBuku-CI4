<?php

namespace App\Controllers\Api;

use App\Models\RegisterModel;
use CodeIgniter\RESTful\ResourceController;

class RegistrasiController extends ResourceController
{
    protected $format = 'json';

    public function registrasi()
    {
        $data = $this->request->getJSON(true); 

        if(!isset($data['nama'], $data['email'], $data['password'])){
            return $this->respond([
                'status' => false,
                'data' => 'Data registrasi tidak lengkap'
            ], 400);
        }

        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);

        $model = new RegisterModel();

        if($model->save($data)){
            return $this->respondCreated([
                'status' => true,
                'data' => [
                    'message' => 'Registrasi berhasil'
                ]
            ]);
        } else {
            return $this->respond([
                'status' => false,
                'data' => $model->errors()
            ], 400);
        }
    }
}
