<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Models\Post;
use App\Requests\Post\StorePostRequest;
use App\Traits\ApiResponse;
use App\Traits\FileUpload;

class PostController
{
    use ApiResponse;
    use FileUpload;

    private $post;

    public function __construct()
    {
        $this->post = new Post();
    }

    public function index()
    {
        $posts = $this->post->all();

        return $this->successResponse($posts, 'La liste de tous les articles.');
    }

    public function show(int $id)
    {
        $post = $this->post->find($id);

        if (!$post) {
            return $this->errorResponse('Article introuvable.');
        }

        return $this->successResponse($post, "L'article demandé est bien chargé.");
    }

    public function store(Request $req)
    {
        $request = new StorePostRequest();

        if (!$request->validate()) {
            return $this->errorResponse('Erreur de validation des données', $request->errors(), 422);
        }

        $data = $request->all();

        if (isset($data['image'])) {
            $data['image'] = $this->storeFilePath($data['image'], 'posts');
        }

        $data['created_by'] = $req->userId;

        $post = $this->post->create($data);

        return $this->successResponse($post, 'Article créé avec succès.', 201);
    }

    public function update(Request $req, int $id)
    {
        $request = new StorePostRequest($id);

        if (!$request->validate()) {
            return $this->errorResponse('Erreur de validation des données.', $request->errors(), 422);
        }

        $data = $request->all();

        if (isset($data['image'])) {
            $post = $this->post->find($id);

            $this->deleteFile($post['image']);
            $data['image'] = $this->storeFilePath($data['image'], 'posts');
        }

        $data['updated_by'] = $req->userId;

        $post = $this->post->update($id, $data);

        return $this->successResponse($post, 'Article mis a jour avec succès.');
    }

    public function destroy(int $id)
    {
        $post = $this->post->find($id);

        if ($post['image'] !== null) {
            $this->deleteFile($post['image']);
        }

        $post = $this->post->delete($post['id']);

        if (!$post) {
            return $this->errorResponse('Erreur de suppresion de l\'article.');
        }

        return Response::json([
            'status' => 1,
            'message' => 'Article supprimé avec succès.',
        ]);
    }
}
