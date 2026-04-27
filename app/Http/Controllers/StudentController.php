<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;

class StudentController extends Controller
{
    /**
     * Menampilkan daftar mahasiswa dari API
     */
    public function index()
    {
        $client = new Client();
        // Gunakan 127.0.0.1 untuk menghindari delay DNS di Windows/Laragon
        $url = "http://127.0.0.1:8000/api/student";
        $response = $client->request('GET', $url);
        $content = $response->getBody()->getContents();
        $contentArray = json_decode($content, true);
        $students = $contentArray['data'];
        
        return view('student.index', ['students' => $students]);
    }

    public function create()
    {
        //
    }

    /**
     * Menyimpan data mahasiswa baru melalui API
     */
    public function store(Request $request)
    {
        $parameter = [
            'nim' => $request->nim,
            'nama' => $request->nama,
            'prodi' => $request->prodi,
            'tanggal_lahir' => $request->tanggal_lahir,
            'email' => $request->email,
            'alamat' => $request->alamat
        ];

        $client = new Client();
        $url = "http://127.0.0.1:8000/api/student";
        $response = $client->request('POST', $url, [
            'headers' => ['Content-type' => 'application/json'],
            'body' => json_encode($parameter)
        ]);

        $content = $response->getBody()->getContents();
        $contentArray = json_decode($content, true);

        if ($contentArray['status'] != true) {
            $error = $contentArray['data'];
            return redirect()->to('student')->withErrors($error)->withInput();
        } else {
            return redirect()->to('student')->with('success', $contentArray['message']);
        }
    }

    /**
     * Mengambil data spesifik untuk diedit
     */
    public function edit(string $id)
    {
        $client = new Client();
        $url = "http://127.0.0.1:8000/api/student/$id";
        $response = $client->request('GET', $url);
        $content = $response->getBody()->getContents();
        $contentArray = json_decode($content, true);

        if ($contentArray['status'] != true) {
            return redirect()->to('student')->withErrors($contentArray['message']);
        } else {
            // Perhatikan: variabel dikirim sebagai 'students' agar konsisten dengan view index
            return view('student.index', ['students' => $contentArray['data']]);
        }
    }

    /**
     * Update data mahasiswa melalui API
     */
    public function update(Request $request, string $id)
    {
        $parameter = [
            'nim' => $request->nim,
            'nama' => $request->nama,
            'prodi' => $request->prodi,
            'tanggal_lahir' => $request->tanggal_lahir,
            'email' => $request->email,
            'alamat' => $request->alamat
        ];

        $client = new Client();
        $url = "http://127.0.0.1:8000/api/student/$id";
        $response = $client->request('PUT', $url, [
            'headers' => ['Content-type' => 'application/json'],
            'body' => json_encode($parameter)
        ]);

        $content = $response->getBody()->getContents();
        $contentArray = json_decode($content, true);

        if ($contentArray['status'] != true) {
            $error = $contentArray['data'];
            return redirect()->to('student')->withErrors($error)->withInput();
        } else {
            return redirect()->to('student')->with('success', 'Data Berhasil Diupdate');
        }
    }

    /**
     * Menghapus data mahasiswa melalui API
     */
    public function destroy(string $id)
    {
        $client = new Client();
        $url = "http://127.0.0.1:8000/api/student/$id";
        $response = $client->request('DELETE', $url);
        $content = $response->getBody()->getContents();
        $contentArray = json_decode($content, true);

        if ($contentArray['status'] != true) {
            return redirect()->to('student')->withErrors($contentArray['message']);
        } else {
            return redirect()->to('student')->with('success', 'Data Berhasil Dihapus');
        }
    }
}