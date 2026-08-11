<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;

class TaskController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/tasks",
     *     tags={"Tasks"},
     *     summary="Listar tareas",
     *     @OA\Response(response=200, description="Lista de tareas")
     * )
     */
    public function index()
    {
        $tasks = Task::with(['category', 'tags'])->paginate(10);
        return TaskResource::collection($tasks);
    }

    /**
     * @OA\Post(
     *     path="/api/tasks",
     *     tags={"Tasks"},
     *     summary="Crear tarea",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"title","category_id"},
     *             @OA\Property(property="title", type="string", example="Comprar insumos"),
     *             @OA\Property(property="description", type="string", example="Lista de materiales"),
     *             @OA\Property(property="status", type="boolean", example=false),
     *             @OA\Property(property="category_id", type="integer", example=1),
     *             @OA\Property(property="tags", type="array", @OA\Items(type="integer"), example={1,2})
     *         )
     *     ),
     *     @OA\Response(response=201, description="Tarea creada"),
     *     @OA\Response(response=422, description="Error de validación")
     * )
     */
    public function store(StoreTaskRequest $request)
    {
        $task = Task::create($request->validated());

        if ($request->filled('tags')) {
            $task->tags()->sync($request->tags);
        }

        return (new TaskResource($task->load(['category', 'tags'])))->response()->setStatusCode(201);
    }

    /**
     * @OA\Get(
     *     path="/api/tasks/{id}",
     *     tags={"Tasks"},
     *     summary="Ver tarea",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Detalle de tarea"),
     *     @OA\Response(response=404, description="No encontrada")
     * )
     */
    public function show(Task $task)
    {
        return new TaskResource($task->load(['category', 'tags']));
    }

    /**
     * @OA\Put(
     *     path="/api/tasks/{id}",
     *     tags={"Tasks"},
     *     summary="Actualizar tarea",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="title", type="string", example="Comprar insumos"),
     *             @OA\Property(property="description", type="string", example="Lista actualizada"),
     *             @OA\Property(property="status", type="boolean", example=true),
     *             @OA\Property(property="category_id", type="integer", example=1),
     *             @OA\Property(property="tags", type="array", @OA\Items(type="integer"), example={1,2})
     *         )
     *     ),
     *     @OA\Response(response=200, description="Tarea actualizada"),
     *     @OA\Response(response=422, description="Error de validación")
     * )
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task->update($request->validated());

        if ($request->filled('tags')) {
            $task->tags()->sync($request->tags);
        }

        return new TaskResource($task->load(['category', 'tags']));
    }

    /**
     * @OA\Delete(
     *     path="/api/tasks/{id}",
     *     tags={"Tasks"},
     *     summary="Eliminar tarea",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Tarea eliminada")
     * )
     */
    public function destroy(Task $task)
    {
        $task->delete();
        return response()->json(['message' => 'Tarea eliminada'], 200);
    }
}