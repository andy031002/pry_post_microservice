<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{

    public function index()
    {
        $posts = Post::all();
        return response()->json($posts);
    }


    public function create(Request $request) {}


    public function store(Request $request)
    {
        # Validacion del Titulo y Contenido
        $validate = $request->validate(
            [
                'title' => 'required|string',
                'content' => 'required|string'
            ]
        );

        # Usuario al cual se asocia
        $user_id = $request->get('auth_user')['id'];

        # Metodo Create
        $post = Post::create([
            'title' => $validate['title'],
            'content' => $validate['content'],
            'user_id' => $user_id
        ]);

        return response()->json($post, 201);
    }

    /**
     * Retorno
     */
    public function show($id)
    {

        $post = Post::find($id);
        if (!$post) {
            return response()->json(['message' => "No se encuentra el Id {$id}, porfavor intente de nuevo"], 404);
        }
        return response()->json($post);
    }




    public function update(Request $request, $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(['message' => "No se encuentra el Post con ID {$id}"], 404);
        }

        // Validación de los campos que vienen
        $validate = $request->validate([
            'title' => 'sometimes|string',
            'content'  => 'sometimes|string',
        ]);

        // Actualización de campos validados
        $post->update($validate);

        return response()->json($post);
    }


    public function destroy($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(['message' => "No se encuentra el Post con ID {$id}"], 404);
        }

        $post->delete(); 

        return response()->json(['message' => "Eliminación correcta de Post con id {$id} "]);
    }
}
