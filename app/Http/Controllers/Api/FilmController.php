<?php

namespace App\Http\Controllers\Api;

use App\Models\film;
use Illuminate\Http\Request;
use App\Http\controllers\Controller;
use Exception;

class FilmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         try{
            $film = film::latest()->get();
            return response()->json([
                'status' => true,
                'message' => 'Data film berhasil diambil',
                'data' => $film
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          try {
        
            $film           = new film();
            $film->judul = $request->judul;
            $film->durasi = $request->durasi;
            $film->rating = $request->rating;
            $film->deskripsi = $request->deskripsi;
            $film->tahun_rilis = $request->tahun_rilis;
            $film->poster = $request->poster;
            $film->id_genre = $request->id_genre;
            $film->sutradara = $request->sutradara;
            $film->save();
             
            return response()->json([
                'status' => true,
                'message' => 'Data film berhasil ditambahkan',
                'data' => $film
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
    public function show(film $film)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(film $film)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
         try {
            $film = film::find($id);
            if (! $film) {
                return response()->json([
                    'status' => false,
                    'message' => 'Data film tidak ditemukan'
                ], 404);
            }
            $film->judul = $request->judul;
            $film->durasi = $request->durasi;
            $film->rating = $request->rating;
            $film->deskripsi = $request->deskripsi;
            $film->tahun_rilis = $request->tahun_rilis;
            $film->poster = $request->poster;
            $film->id_genre = $request->id_genre;
            $film->sutradara = $request->sutradara;
            $film->save();
             
            return response()->json([
                'status' => true,
                'message' => 'Data film berhasil diperbarui',
                'data' => $film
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
            $film = film::find($id);
            if (! $film) {
                return response()->json([
                    'status' => false,
                    'message' => 'Data film tidak ditemukan'
                ], 404);
            }
            $film->delete();
             
            return response()->json([
                'status' => true,
                'message' => 'Data film berhasil dihapus',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
