<?php

namespace App\Controllers\Api;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class BooksController extends ResourceController
{

    protected $modelName = 'App\Models\BookModel';
    protected $format    = 'json'; 

    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    /**
     * Return the properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function show($id = null)
    {
        $book = $this->model->find($id);
        if ($book === null) {
            return $this->failNotFound('Buku tidak ditemukan');
        }
        return $this->respond($book);
    }

    /**
     * Return a new resource object, with default properties.
     *
     * @return ResponseInterface
     */
    public function new()
    {
        //
    }

    /**
     * Create a new resource object, from "posted" parameters.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        $data = $this->request->getJSON(true);

        if (empty($data['title']) || empty($data['author'])) {
            return $this->fail('Judul dan Penulis harus diisi', 400);
        }

        $id = $this->model->insert($data);
        if ($id === false) {
            return $this->fail($this->model->errors());
        }

        $response = [
            'status' => 201,
            'error' => null,
            'messages' => [
                'success' => 'Buku berhasil dibuat'
            ],
            'data' => $this->model->find($id)
        ];

        return $this->respondCreated($response);
    }

    /**
     * Return the editable properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function edit($id = null)
    {
        //
    }

    /**
     * Add or update a model resource, from "posted" properties.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        $book = $this->model->find($id);

        if ($book === null) {
            return $this->failNotFound('Buku tidak ditemukan');
        }

        $updated = $this->model->update($id, $data);
        if ($updated === false) {
            return $this->fail($this->model->errors());
        }

        $response = [
            'status' => 200,
            'error' => null,
            'messages' => [
                'success' => 'Buku berhasil diperbarui'
            ],
            'data' => $this->model->find($id)
        ];

        return $this->respond($response);
    }

    /**
     * Delete the designated resource object from the model.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function delete($id = null)
    {
        $book = $this->model->find($id);
        if ($book === null) {
            return $this->failNotFound('Buku tidak ditemukan');
        }

        $this->model->delete($id);

        $response = [
            'status' => 200,
            'error' => null,
            'messages' => [
                'success' => 'Buku berhasil dihapus'
            ]
        ];

        return $this->respondDeleted($response);
    }
}
