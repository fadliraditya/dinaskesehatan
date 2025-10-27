<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class PegawaiApiController extends Controller
{
    /**
     * Display a listing of all employees.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 15);
            $pegawai = Pegawai::paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Data pegawai berhasil diambil',
                'data' => $pegawai->items(),
                'meta' => [
                    'current_page' => $pegawai->currentPage(),
                    'total' => $pegawai->total(),
                    'per_page' => $pegawai->perPage(),
                    'last_page' => $pegawai->lastPage()
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data pegawai',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created employee in storage.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validatedData = $request->validate([
                'nik' => 'required|string|max:16|unique:pegawai',
                'nama' => 'required|string|max:100',
                'jabatan' => 'nullable|string|max:50',
                'divisi' => 'nullable|string|max:50',
                'alamat' => 'nullable|string',
                'telepon' => 'nullable|string|max:15',
                'email' => 'nullable|email|unique:pegawai',
                'tanggal_lahir' => 'nullable|date',
                'jenis_kelamin' => 'nullable|in:L,P'
            ]);

            $pegawai = Pegawai::create($validatedData);

            return response()->json([
                'success' => true,
                'message' => 'Data pegawai berhasil ditambahkan',
                'data' => $pegawai
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data pegawai',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified employee.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        try {
            $pegawai = Pegawai::findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Data pegawai berhasil diambil',
                'data' => $pegawai
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data pegawai tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data pegawai',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified employee in storage.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $pegawai = Pegawai::findOrFail($id);

            $validatedData = $request->validate([
                'nik' => 'required|string|max:16|unique:pegawai,nik,' . $id,
                'nama' => 'required|string|max:100',
                'jabatan' => 'nullable|string|max:50',
                'divisi' => 'nullable|string|max:50',
                'alamat' => 'nullable|string',
                'telepon' => 'nullable|string|max:15',
                'email' => 'nullable|email|unique:pegawai,email,' . $id,
                'tanggal_lahir' => 'nullable|date',
                'jenis_kelamin' => 'nullable|in:L,P'
            ]);

            $pegawai->update($validatedData);

            return response()->json([
                'success' => true,
                'message' => 'Data pegawai berhasil diperbarui',
                'data' => $pegawai->fresh()
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid',
                'errors' => $e->errors()
            ], 422);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data pegawai tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data pegawai',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified employee from storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        try {
            $pegawai = Pegawai::findOrFail($id);
            $pegawai->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data pegawai berhasil dihapus'
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data pegawai tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data pegawai',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search employees by name or NIK.
     *
     * @param Request $request
     * @param string $query
     * @return JsonResponse
     */
    public function search(Request $request, $query): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 15);
            
            $pegawai = Pegawai::where('nama', 'LIKE', '%' . $query . '%')
                             ->orWhere('nik', 'LIKE', '%' . $query . '%')
                             ->paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Hasil pencarian pegawai',
                'query' => $query,
                'data' => $pegawai->items(),
                'meta' => [
                    'current_page' => $pegawai->currentPage(),
                    'total' => $pegawai->total(),
                    'per_page' => $pegawai->perPage(),
                    'last_page' => $pegawai->lastPage()
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mencari data pegawai',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get employees by division.
     *
     * @param Request $request
     * @param string $divisi
     * @return JsonResponse
     */
    public function getByDivisi(Request $request, $divisi): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 15);
            
            $pegawai = Pegawai::where('divisi', $divisi)->paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Data pegawai berdasarkan divisi',
                'divisi' => $divisi,
                'data' => $pegawai->items(),
                'meta' => [
                    'current_page' => $pegawai->currentPage(),
                    'total' => $pegawai->total(),
                    'per_page' => $pegawai->perPage(),
                    'last_page' => $pegawai->lastPage()
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data pegawai berdasarkan divisi',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get employees by position.
     *
     * @param Request $request
     * @param string $jabatan
     * @return JsonResponse
     */
    public function getByJabatan(Request $request, $jabatan): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 15);
            
            $pegawai = Pegawai::where('jabatan', $jabatan)->paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Data pegawai berdasarkan jabatan',
                'jabatan' => $jabatan,
                'data' => $pegawai->items(),
                'meta' => [
                    'current_page' => $pegawai->currentPage(),
                    'total' => $pegawai->total(),
                    'per_page' => $pegawai->perPage(),
                    'last_page' => $pegawai->lastPage()
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data pegawai berdasarkan jabatan',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
