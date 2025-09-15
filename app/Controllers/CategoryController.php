<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Models\Category;
use App\Requests\Category\StoreCategoryRequest;
use App\Traits\ApiResponse;

class CategoryController
{
    use ApiResponse;

    private $category;

    public function __construct()
    {
        $this->category = new Category();
    }

    public function index()
    {
        $categories = $this->category->all();

        return $this->successResponse($categories, 'Liste de toutes les catégories');
    }

    public function show(int $id)
    {
        $category = $this->category->find($id);

        if (!$category) {
            return $this->errorResponse('Catégorie introuvable');
        }

        return $this->successResponse($category, 'La catégorie demandé');
    }

    public function store(Request $req)
    {
        $request = new StoreCategoryRequest();

        if (!$request->validate()) {
            return Response::json([
                'status' => 0,
                'errors' => $request->errors(),
            ], 422);
        }

        $data = $request->all();
        $data['created_by'] = $req->userId;

        $category = $this->category->create($data);

        return Response::json([
            'status' => 1,
            'message' => 'Catégorie créée avec succès.',
            'category' => $category,
        ]);
    }

    public function update(Request $req, int $id)
    {
        $request = new StoreCategoryRequest($id);

        if (!$request->validate()) {
            return $this->errorResponse('Erreur de validation des données.', $request->errors(), 422);
        }

        $data = $request->all();
        $data['updated_by'] = $req->userId;
        $category = $this->category->update($id, $data);

        if (!$category) {
            return $this->errorResponse('La catégorie est introuvable.');
        }

        return $this->successResponse($category, 'Catégorie modifié avec succès.');
    }

    public function destroy(int $id)
    {
        $category = $this->category->delete($id);

        if (!$category) {
            return $this->errorResponse('Erreur de suppresion de la catégorie');
        }

        return Response::json([
            'status' => 1,
            'message' => 'Catégorie supprimé avec succès',
        ]);
    }
}
