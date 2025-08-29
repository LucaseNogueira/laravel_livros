<?php

namespace App\Http\Controllers;

use App\Http\Requests\Livro\IndexLivroRequest;
use App\Http\Requests\Livro\StoreLivroRequest;
use App\Models\Indice;
use App\Models\Livro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use LivroService;

class LivroController extends Controller
{
    protected $livroService;

    public function __construct(LivroService $livroService)
    {
        $this->livroService = $livroService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(IndexLivroRequest $request)
    {
        $data = [
            'titulo' => $request->get('titulo'),
            'titulos_indices' => $request->get('titulo_do_indice')
        ];

        $livros = $this->livroService->getAll($data);

        return response()->json($livros, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLivroRequest $request)
    {
        $titulo = $request->get('titulo');
        $id_usuario = Auth::user()->id;
        $indices = $request->get('indices');

        $data = [
            'titulo' => $request->get('titulo'),
            'id_usuario' => $id_usuario,
            'indices' => $indices
        ];

        $livro = $this->livroService->store($data);

        return response()->json($livro->load('indices.subindices'), 201);
    }

    private function salvarIndice($indices, $livro_id, $indice_pai_id = null)
    {
        $indice = Indice::create([
            'titulo' => $indices['titulo'],
            'pagina' => $indices['pagina'],
            'livro_id' => $livro_id,
            'indice_pai_id' => $indice_pai_id
        ]);

        if (!empty($indices['subindices'])) {
            foreach ($indices['subindices'] as $subIndice) {
                $this->salvarIndice($subIndice, $livro_id, $indice->id);
            }
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
