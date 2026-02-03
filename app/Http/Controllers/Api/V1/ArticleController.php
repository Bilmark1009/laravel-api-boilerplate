<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\BaseController;
use App\Http\Requests\Article\StoreArticleRequest;
use App\Http\Requests\Article\UpdateArticleRequest;
use App\Services\ArticleService;
use Illuminate\Http\JsonResponse;

class ArticleController extends BaseController
{
    protected ArticleService $service;

    public function __construct(ArticleService $service)
    {
        $this->service = $service;
    }

    public function index(): JsonResponse
    {
        return $this->successResponse($this->service->all());
    }

    public function show($id): JsonResponse
    {
        $article = $this->service->find($id);

        if (!$article) {
            abort(404, 'Article not found');
        }

        return $this->successResponse($article);
    }

    public function store(StoreArticleRequest $request): JsonResponse
    {
        $article = $this->service->create($request->validated());

        return $this->successResponse($article, 'Article created successfully', 201);
    }

    public function update(UpdateArticleRequest $request, $id): JsonResponse
    {
        $article = $this->service->find($id);

        if (!$article) {
            abort(404, 'Article not found');
        }

        $this->service->update($id, $request->validated());

        return $this->successResponse($this->service->find($id), 'Article updated successfully');
    }

    public function destroy($id): JsonResponse
    {
        $deleted = $this->service->delete($id);

        if (!$deleted) {
            abort(404, 'Article not found');
        }

        return $this->successResponse(null, 'Article deleted successfully');
    }
}
