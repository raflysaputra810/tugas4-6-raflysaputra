<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    // Tampilkan semua data
   public function index() {
    $data = Student::orderBy('nim', 'asc')->paginate(10);
    return response()->json([
        'status' => true,
        'message' => 'Data ditemukan',
        'data' => $data
    ], 200);
}

    // Simpan data baru
    public function store(Request $request)
    {
        $dataStudent = new Student;

        $rules = [
            'nim' => 'required',
            'nama' => 'required',
            'prodi' => 'required',
            'tanggal_lahir' => 'date',
            'email' => 'email|nullable',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal simpan data',
                'data' => $validator->errors(),
            ]);
        }

        $dataStudent->nim = $request->nim;
        $dataStudent->nama = $request->nama;
        $dataStudent->prodi = $request->prodi;
        $dataStudent->tanggal_lahir = $request->tanggal_lahir;
        $dataStudent->email = $request->email;
        $dataStudent->alamat = $request->alamat;
        $dataStudent->save();

        return response()->json([
            'status' => true,
            'message' => 'Sukses menyimpan data'
        ]);
    }

    // Tampilkan detail 1 data
    public function show(string $id)
    {
        $data = Student::find($id);
        if ($data) {
            return response()->json([
                'status' => true,
                'message' => 'Data ditemukan',
                'data' => $data
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }
    }

    // Update data
    public function update(Request $request, string $id)
    {
        $dataStudent = Student::find($id);

        if (empty($dataStudent)) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $rules = [
            'nim' => 'required',
            'nama' => 'required',
            'prodi' => 'required',
            'tanggal_lahir' => 'date',
            'email' => 'email|nullable',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal update data',
                'data' => $validator->errors(),
            ]);
        }

        $dataStudent->nim = $request->nim;
        $dataStudent->nama = $request->nama;
        $dataStudent->prodi = $request->prodi;
        $dataStudent->tanggal_lahir = $request->tanggal_lahir;
        if($request->email) $dataStudent->email = $request->email;
        if($request->alamat) $dataStudent->alamat = $request->alamat;
        $dataStudent->save();

        return response()->json([
            'status' => true,
            'message' => 'Sukses update data'
        ]);
    }

    // Hapus data
    public function destroy(string $id)
    {
        $dataStudent = Student::find($id);

        if (empty($dataStudent)) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $dataStudent->delete();

        return response()->json([
            'status' => true,
            'message' => 'Sukses hapus data'
        ]);
    }
}