<?php

namespace App\Http\Controllers\Api;

use App\Models\Aktor;
use App\Http\controllers\Controller;
use Illuminate\Http\Request;
use Exception;

class AktorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try{
            $aktor = Aktor::latest()->get();
            return response()->json([
                'status' => true,
                'message' => 'Data Aktor berhasil diambil',
                'data' => $aktor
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
       
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         try {
        
            $aktor           = new Aktor();
            $aktor->nama_aktor = $request->nama_aktor;
            $aktor->gender = $request->gender;
            $aktor->umur = $request->umur;
            $aktor->foto = $request->foto;
            $aktor->save();
             
            return response()->json([
                'status' => true,
                'message' => 'Data aktor berhasil ditambahkan',
                'data' => $aktor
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
    public function show(Aktor $aktor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Aktor $aktor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $aktor = aktor::find($id);
            if (! $aktor) {
                return response()->json([
                    'status' => false,
                    'message' => 'Data aktor tidak ditemukan'
                ], 404);
            }
            $aktor->nama_aktor = $request->nama_aktor;
            $aktor->gender = $request->gender;
            $aktor->umur = $request->umur;
            $aktor->foto = $request->foto;
            $aktor->save();
             
            return response()->json([
                'status' => true,
                'message' => 'Data aktor berhasil diperbarui',
                'data' => $aktor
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
            $aktor = aktor::find($id);
            if (! $aktor) {
                return response()->json([
                    'status' => false,
                    'message' => 'Data aktor tidak ditemukan'
                ], 404);
            }
            $aktor->delete();
             
            return response()->json([
                'status' => true,
                'message' => 'Data aktor berhasil dihapus',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
