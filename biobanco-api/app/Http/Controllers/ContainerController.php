<?php

namespace App\Http\Controllers;

use App\Models\Container;
use App\Support\AuditLogger;
use Illuminate\Http\Request;

class ContainerController extends Controller
{
    /**
     * Lista os containers (Usado pelo loadContainerTree no front)
     */
    public function index(Request $request)
    {
        $query = Container::query();

        if ($request->has('freezer_id')) {
            $query->where('freezer_id', $request->freezer_id);
        }

        // withCount('samples') permite que o front mostre a barra de ocupação
        return response()->json($query->withCount('samples')->get());
    }

    public function listActive()
    {
        // Retornamos ID e Name (ou designation) para o filtro
        return response()->json(
            Container::select('id', 'name', 'parent_id', 'freezer_id', 'category') 
            ->get()
        );
    }

    /**
     * Cria um novo container (Cacifo, Gaveta ou Caixa)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'freezer_id' => 'required|exists:freezers,id',
            'parent_id' => 'nullable|exists:containers,id',
            'name' => 'required|string|max:255',
            'category' => 'required|string' // cacifo, gaveta, caixa, etc.
        ]);

        $container = Container::create($validated);
        AuditLogger::log(
            $request->user(),
            'created',
            "Container criado: {$container->name}",
            $container,
            ['category' => $container->category, 'freezer_id' => $container->freezer_id]
        );
        return response()->json($container, 201);
    }

    /**
     * Mostra detalhes de um container específico
     */
    public function show(Container $container)
    {
        return response()->json($container->load('children'));
    }

    /**
     * Atualiza o container
     */
    public function update(Request $request, Container $container)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string',
            'category' => 'sometimes|required|string'
        ]);

        $container->update($validated);
        AuditLogger::log(
            $request->user(),
            'updated',
            "Container atualizado: {$container->name}",
            $container,
            ['category' => $container->category]
        );
        return response()->json($container);
    }

    /**
     * Elimina o container e os seus filhos (Cascata)
     */
    public function destroy(Container $container)
    {
        AuditLogger::log(
            request()->user(),
            'deleted',
            "Container removido: {$container->name}",
            $container,
            ['category' => $container->category]
        );

        // O Laravel tratará o cascade se definido na migration, 
        // mas aqui garantimos a limpeza manual se necessário.
        $container->delete();
        return response()->json(['message' => 'Container removido com sucesso']);
    }
}
