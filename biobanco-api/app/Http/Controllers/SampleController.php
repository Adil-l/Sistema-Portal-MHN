<?php

namespace App\Http\Controllers;

use App\Models\Sample;
use App\Models\Container;
use App\Support\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SampleController extends Controller
{
    // 1. Listar todas as amostras (com relações para a tabela principal)
    public function index(Request $request)
    {
        // 1. Iniciamos a query com os relacionamentos necessários
        $query = Sample::with(['container.parent', 'container.freezer', 'collector']);

        // 2. Filtro de Pesquisa Geral (Código Lab, Código Campo ou Espécie)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('lab_code', 'like', "%{$search}%")
                    ->orWhere('field_code', 'like', "%{$search}%")
                    ->orWhere('species', 'like', "%{$search}%");
            });
        }

        // 3. Filtro por Estado (Processada / Não Processada)
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // 4. Filtro por Tipo de Amostra (Tecido, Sangue, etc.)
        if ($request->has('sample_type') && $request->sample_type != '') {
            $query->where('sample_type', $request->sample_type);
        }

        // 5. Filtro por Origem (Província/Local)
        if ($request->has('origin') && $request->origin != '') {
            $query->where('origin', $request->origin);
        }

        // FILTRO POR GELEIRA (FREEZER)
        if ($request->has('freezer_id') && $request->freezer_id != '') {
            $query->whereHas('container.freezer', function ($q) use ($request) {
                $q->where('id', $request->freezer_id);
            });
        }

        // FILTRO POR CONTAINER / CACIFO (PARENT CONTAINER)
        if ($request->has('container_id') && $request->container_id != '') {
            $query->whereHas('container', function ($q) use ($request) {
                // Filtra pelo container direto ou pelo pai dele
                $q->where('id', $request->container_id)
                    ->orWhere('parent_id', $request->container_id);
            });
        }

        // 6. Paginação (Fundamental para o Front-end)
        // O paginate() já devolve o total de páginas e links necessários
        $samples = $query->latest()->paginate(10);

        return response()->json($samples);
    }

    // 2. Criar nova amostra (conforme a ficha de registo)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'field_code' => 'required|string',
            'lab_code' => 'required|string|unique:samples',
            'unidade_tipo' => 'nullable|string|in:CV,MHN',
            'sample_type' => 'required|in:Sangue,Tecido,Fezes,Pelo,Ecto,Outro',
            'sample_type_other' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(fn () => $request->input('sample_type') === 'Outro'),
            ],
            'species' => 'required|string',
            'sex' => 'nullable|string',
            'age' => 'nullable|string',
            'origin' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'provider' => 'required|string',
            'collected_at' => 'required|date',
            'container_id' => 'nullable|exists:containers,id',
            'location_detail' => 'nullable|string|max:500',
            'status' => 'required|in:processada,nao_processada,emprestada,descartada'
        ]);

        $validated['sample_type_other'] = $validated['sample_type'] === 'Outro'
            ? trim((string) ($validated['sample_type_other'] ?? ''))
            : null;
        $validated['location_detail'] = trim((string) ($validated['location_detail'] ?? '')) ?: null;
        $validated['user_id'] = Auth::id();

        $this->ensureExclusiveSlotIsFree($validated['container_id'] ?? null);

        $sample = Sample::create($validated);

        // IMPORTANTE: Carrega as relações antes de devolver ao front-end
        // Isso garante que o atributo 'full_location' no seu Model tenha dados para trabalhar
        $sample->load(['container.parent', 'container.freezer', 'collector']);

        AuditLogger::log(
            $request->user(),
            'created',
            "Amostra registada: {$sample->lab_code}",
            $sample,
            [
                'sample_type' => $sample->sample_type_label,
                'origin' => $sample->origin,
                'status' => $sample->status,
            ]
        );

        return response()->json([
            'message' => 'Amostra registada com sucesso!',
            'sample' => $sample,
            'full_location' => $sample->full_location // Opcional, mas ajuda o front
        ], 201);
    }

    // 3. Mostrar detalhes de uma amostra (útil para etiquetas ou ver localização)
    public function show(Sample $sample)
    {
        // O container.parent carrega o cacifo, e o container.freezer a geleira.
        return response()->json($sample->load(['container.parent', 'container.freezer', 'collector']));
    }

    // 4. Atualizar dados da amostra (Editar)
    public function update(Request $request, Sample $sample)
    {
        $validated = $request->validate([
            'field_code' => 'required|string',
            // Garante que o lab_code seja único, ignorando o ID da amostra atual
            'lab_code' => "required|string|unique:samples,lab_code,{$sample->id}",
            'unidade_tipo' => 'nullable|string|in:CV,MHN',
            'sample_type' => 'required|in:Sangue,Tecido,Fezes,Pelo,Ecto,Outro',
            'sample_type_other' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(fn () => $request->input('sample_type') === 'Outro'),
            ],
            'species' => 'required|string',
            'sex' => 'nullable|string',
            'age' => 'nullable|string',
            'origin' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'provider' => 'required|string',
            'collected_at' => 'required|date',
            'container_id' => 'nullable|exists:containers,id',
            'location_detail' => 'nullable|string|max:500',
            'status' => 'required|in:processada,nao_processada,emprestada,descartada'
        ]);

        $validated['sample_type_other'] = $validated['sample_type'] === 'Outro'
            ? trim((string) ($validated['sample_type_other'] ?? ''))
            : null;
        $validated['location_detail'] = trim((string) ($validated['location_detail'] ?? '')) ?: null;

        $this->ensureExclusiveSlotIsFree($validated['container_id'] ?? null, $sample->id);

        // Atualiza os dados
        $sample->update($validated);

        // O PULO DO GATO:
        // Carregamos as relações novamente para que o front-end receba 
        // os nomes da nova Geleira/Cacifo/Gaveta imediatamente.
        $sample->load(['container.parent', 'container.freezer', 'collector']);

        AuditLogger::log(
            $request->user(),
            'updated',
            "Amostra atualizada: {$sample->lab_code}",
            $sample,
            [
                'sample_type' => $sample->sample_type_label,
                'origin' => $sample->origin,
                'status' => $sample->status,
            ]
        );

        return response()->json([
            'message' => 'Dados da amostra atualizados com sucesso!',
            'sample' => $sample,
            // Opcional: enviar a localização formatada explicitamente se não estiver usando $appends
            'full_location' => $sample->full_location
        ]);
    }

    // 5. Eliminar (ou mudar status para descartada)
    // No Biobanco, raramente apagamos. Geralmente mudamos o status.
    public function destroy(Sample $sample)
    {
        // Se preferires apagar mesmo:
        // $sample->delete();

        // Sugestão para auditoria:
        $sample->update(['status' => 'descartada', 'container_id' => null]);

        AuditLogger::log(
            request()->user(),
            'deleted',
            "Amostra descartada: {$sample->lab_code}",
            $sample,
            ['status' => 'descartada']
        );

        return response()->json(['message' => 'Amostra marcada como descartada e removida do slot.']);
    }

    /**
     * Garante que posições do tipo "slot" e "rack" só armazenam uma amostra.
     * Cacifos, gavetas e caixas continuam a poder agrupar várias amostras.
     * Amostras descartadas libertam a posição (container_id fica null).
     */
    private function ensureExclusiveSlotIsFree(?int $containerId, ?int $ignoreSampleId = null): void
    {
        if (!$containerId) {
            return;
        }

        $container = Container::find($containerId);

        if (!$container || !in_array(strtolower((string) $container->category), ['slot', 'rack'], true)) {
            return;
        }

        $occupied = Sample::where('container_id', $containerId)
            ->where('status', '!=', 'descartada')
            ->when($ignoreSampleId, fn ($query) => $query->where('id', '!=', $ignoreSampleId))
            ->exists();

        if ($occupied) {
            throw ValidationException::withMessages([
                'container_id' => 'Esta posição já contém uma amostra. Cada slot/rack só pode armazenar uma amostra.',
            ]);
        }
    }
}
