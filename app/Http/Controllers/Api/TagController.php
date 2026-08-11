<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use App\Http\Resources\TagResource;
use App\Models\Tag;

class TagController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/tags",
     *     tags={"Tags"},
     *     summary="Listar etiquetas",
     *     @OA\Response(response=200, description="Lista de etiquetas")
     * )
     */
    public function index()
    {
        return TagResource::collection(Tag::paginate(10));
    }

    /**
     * @OA\Post(
     *     path="/api/tags",
     *     tags={"Tags"},
     *     summary="Crear etiqueta",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", example="Urgente")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Etiqueta creada"),
     *     @OA\Response(response=422, description="Error de validación")
     * )
     */
    public function store(StoreTagRequest $request)
    {
        $tag = Tag::create($request->validated());
        return (new TagResource($tag))->response()->setStatusCode(201);
    }

    /**
     * @OA\Get(
     *     path="/api/tags/{id}",
     *     tags={"Tags"},
     *     summary="Ver etiqueta",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Detalle de etiqueta"),
     *     @OA\Response(response=404, description="No encontrada")
     * )
     */
    public function show(Tag $tag)
    {
        return new TagResource($tag);
    }

    /**
     * @OA\Put(
     *     path="/api/tags/{id}",
     *     tags={"Tags"},
     *     summary="Actualizar etiqueta",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", example="Importante")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Etiqueta actualizada"),
     *     @OA\Response(response=422, description="Error de validación")
     * )
     */
    public function update(UpdateTagRequest $request, Tag $tag)
    {
        $tag->update($request->validated());
        return new TagResource($tag);
    }

    /**
     * @OA\Delete(
     *     path="/api/tags/{id}",
     *     tags={"Tags"},
     *     summary="Eliminar etiqueta",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Etiqueta eliminada")
     * )
     */
    public function destroy(Tag $tag)
    {
        $tag->delete();
        return response()->json(['message' => 'Etiqueta eliminada'], 200);
    }
}