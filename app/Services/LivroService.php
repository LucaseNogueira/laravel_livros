<?php

use App\Models\Indice;
use App\Models\Livro;

class LivroService
{

    public function getAll(array $data)
    {
        $titulos = $data['titulo'];
        $titulos_indices = $data['titulos_indices'];

        $livros = Livro::with('indices')
            ->where('titulo', $titulos)
            ->whereHas('indices', function ($query) use ($titulos_indices) {
                $query->where('titulo', $titulos_indices);
            })
            ->get();

        return $livros;
    }

    public function store(array $data)
    {
        $titulo = $data['titulo'];
        $id_usuario = $data['id_usuario'];
        $indices = $data['indices'];

        $livro = Livro::create([
            'titulo' => $titulo,
            'usuario_publicador_id' => $id_usuario
        ]);

        if (!empty($indices)) {
            foreach ($indices as $indice) {
                $this->salvarIndice($indice, $livro->id, null);
            }
        }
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
}
