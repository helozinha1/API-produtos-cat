<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Exception;

class CategoriaController extends Controller
{
    public function index()
    {
        try {
            $categorias = Categoria::all();
            return response()->json($categorias, 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Erro ao Buscar Categorias',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'nome' => 'required|string|max:255'
            ]);
            
            $categoria = Categoria::create($request->all());
            return response()->json([
                'message' => 'Categoria criada com sucesso',
                'data'    => $categoria
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Erro ao Criar Categoria',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function show(string $id)
    {
        try {
            $categoria = Categoria::find($id);

            if (!$categoria) {
                return response()->json([
                    'message' => 'Categoria não encontrada'
                ], 404);
            }

            return response()->json([
                'message' => 'Categoria buscada com sucesso',
                'data'    => $categoria
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Erro ao Buscar Categoria',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, string $id)
    {
        try {
            $request->validate([
                'nome' => 'required|string|max:255'
            ]);

            $categoria = Categoria::find($id);
            if (!$categoria) {
                return response()->json([
                    'message' => 'Categoria não encontrada',
                ], 404);
            }

            $categoria->update($request->all());
            return response()->json([
                'message' => 'Categoria atualizada com sucesso',
                'data'    => $categoria
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Erro ao atualizar Categoria',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(string $id)
    {
        try {
            $categoria = Categoria::find($id);
            if (!$categoria) {
                return response()->json([
                    'message' => 'Categoria não encontrada'
                ], 404);
            }
            
            $categoria->delete();
            return response()->json([
                'message' => 'Categoria deletada com sucesso',
                'data'    => $categoria
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Erro ao deletar Categoria',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}