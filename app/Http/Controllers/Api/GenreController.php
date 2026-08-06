<?php

namespace App\Http\Controllers\Api;

use App\Http\controllers\Controller;
use App\Models\genre;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Str;
class GenreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try{
            $genre = Genre::latest()->get();
            return response()->json([
                'status' => true,
                'message' => 'Data genre berhasil diambil',
                'data' => $genre
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    public function create()
    {
//
    }
    public function store(Request $request)
    {
        try {
            
            $genre           = new Genre();
            $genre->nama_genre = $request->nama_genre;
            $genre->slug      = Str::slug($request->nama_genre) . Str::random(10);
            $genre->save();
             
            return response()->json([
                'status' => true,
                'message' => 'Data genre berhasil ditambahkan',
                'data' => $genre
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
         try {
            $genre = Genre::find($id);
            if (! $genre) {
                return response()->json([
                    'status' => false,
                    'message' => 'Data genre tidak ditemukan'
                ], 404);
            }
            $genre->nama_genre = $request->nama_genre;
            $genre->slug      = Str::slug($request->nama_genre) . Str::random(10);
            $genre->save();
             
            return response()->json([
                'status' => true,
                'message' => 'Data genre berhasil diperbarui',
                'data' => $genre
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try{
            $genre = Genre::find($id);
            if (! $genre) {
                return response()->json([
                    'status' => false,
                    'message' => 'Data genre tidak ditemukan'
                ], 404);
            }
            $genre->delete();
             
            return response()->json([
                'status' => true,
                'message' => 'Data genre berhasil dihapus',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
