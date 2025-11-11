<?php
// app/Controllers/Books.php

namespace App\Controllers;

use CodeIgniter\Controller;

class Books extends Controller
{
    private $apiBaseUrl = 'http://localhost:8000/api';

    public function index()
    {
        helper(['form', 'url']);
        $client = \Config\Services::curlrequest();
        
        try {
            $response = $client->get($this->apiBaseUrl . '/books', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
                'timeout' => 30,
                'http_errors' => false
            ]);

            $statusCode = $response->getStatusCode();
            $responseBody = $response->getBody();
            $responseData = json_decode($responseBody, true);

            if ($statusCode === 200) {
                $books = $responseData['data'] ?? [];
                
                return view('books/index', [
                    'books' => $books
                ]);
            } else {
                $errorMessage = $responseData['message'] ?? "Error $statusCode: Gagal mengambil data buku";
                
                return view('books/index', [
                    'books' => [],
                    'error' => $errorMessage
                ]);
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Connection Error: ' . $e->getMessage());
            
            return view('books/index', [
                'books' => [],
                'error' => 'Gagal mengambil data buku: ' . $e->getMessage()
            ]);
        }
    }

    public function create()
    {
        helper(['form', 'url']);
        return view('books/create');
    }

    public function store()
    {
        helper(['form', 'url']);
        $client = \Config\Services::curlrequest();
        
        $data = [
            'judul' => $this->request->getPost('judul'),
            'pengarang' => $this->request->getPost('pengarang'),
            'penerbit' => $this->request->getPost('penerbit'),
            'tahun_terbit' => (int) $this->request->getPost('tahun_terbit'),
            'jumlah_halaman' => (int) $this->request->getPost('jumlah_halaman'),
            'kategori' => $this->request->getPost('kategori'),
            'isbn' => $this->request->getPost('isbn'),
            'status' => $this->request->getPost('status') ?? 'Tersedia'
        ];

        try {
            $response = $client->request('POST', $this->apiBaseUrl . '/books', [
                'json' => $data,
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
                'timeout' => 30,
                'http_errors' => false
            ]);

            $statusCode = $response->getStatusCode();
            $responseData = json_decode($response->getBody(), true);

            if ($statusCode === 201) {
                return redirect()->to('/books')->with('success', 'Buku berhasil ditambahkan');
            } else {
                $errorMessage = $responseData['message'] ?? "Error $statusCode: Gagal menambahkan buku";
                return redirect()->back()->withInput()->with('error', $errorMessage);
            }
            
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Koneksi gagal: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        helper(['form', 'url']);
        $client = \Config\Services::curlrequest();
        
        try {
            $response = $client->get($this->apiBaseUrl . '/books/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
                'timeout' => 30,
                'http_errors' => false
            ]);

            $statusCode = $response->getStatusCode();
            $responseBody = $response->getBody();
            $responseData = json_decode($responseBody, true);

            // Debug: Tampilkan response untuk troubleshooting
            // echo "<pre>Edit Response:"; print_r($responseData); echo "</pre>";

            if ($statusCode === 200) {
                $book = $responseData['data'] ?? null;
                
                if ($book) {
                    return view('books/edit', ['book' => $book]);
                } else {
                    return redirect()->to('/books')->with('error', 'Data buku tidak ditemukan di response');
                }
            } else {
                $errorMessage = $responseData['message'] ?? "Error $statusCode: Gagal mengambil data buku";
                return redirect()->to('/books')->with('error', $errorMessage);
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Edit Error: ' . $e->getMessage());
            return redirect()->to('/books')->with('error', 'Gagal mengambil data buku: ' . $e->getMessage());
        }
    }

    public function update($id)
    {
        helper(['form', 'url']);
        $client = \Config\Services::curlrequest();
        
        $data = [
            'judul' => $this->request->getPost('judul'),
            'pengarang' => $this->request->getPost('pengarang'),
            'penerbit' => $this->request->getPost('penerbit'),
            'tahun_terbit' => (int) $this->request->getPost('tahun_terbit'),
            'jumlah_halaman' => (int) $this->request->getPost('jumlah_halaman'),
            'kategori' => $this->request->getPost('kategori'),
            'isbn' => $this->request->getPost('isbn'),
            'status' => $this->request->getPost('status')
        ];

        // Debug data yang dikirim
        // echo "<pre>Data to update:"; print_r($data); echo "</pre>";

        try {
            $response = $client->request('PUT', $this->apiBaseUrl . '/books/' . $id, [
                'json' => $data,
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
                'timeout' => 30,
                'http_errors' => false
            ]);

            $statusCode = $response->getStatusCode();
            $responseBody = $response->getBody();
            $responseData = json_decode($responseBody, true);

            // Debug response update
            // echo "<pre>Update Response:"; print_r($responseData); echo "</pre>";

            if ($statusCode === 200) {
                return redirect()->to('/books')->with('success', 'Buku berhasil diupdate');
            } else {
                $errorMessage = $responseData['message'] ?? "Error $statusCode: Gagal mengupdate buku";
                
                // Jika ada error validasi, tampilkan detailnya
                if (isset($responseData['errors'])) {
                    $errorMessage .= "<br>" . implode('<br>', array_map(function($error) {
                        return is_array($error) ? implode(', ', $error) : $error;
                    }, $responseData['errors']));
                }
                
                return redirect()->back()->withInput()->with('error', $errorMessage);
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Update Error: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate buku: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        helper(['form', 'url']);
        $client = \Config\Services::curlrequest();
        
        try {
            $response = $client->request('DELETE', $this->apiBaseUrl . '/books/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
                'timeout' => 30,
                'http_errors' => false
            ]);

            $statusCode = $response->getStatusCode();
            $responseData = json_decode($response->getBody(), true);

            if ($statusCode === 200) {
                return redirect()->to('/books')->with('success', 'Buku berhasil dihapus');
            } else {
                $errorMessage = $responseData['message'] ?? "Error $statusCode: Gagal menghapus buku";
                return redirect()->to('/books')->with('error', $errorMessage);
            }
            
        } catch (\Exception $e) {
            return redirect()->to('/books')->with('error', 'Gagal menghapus buku: ' . $e->getMessage());
        }
    }

    /**
     * Method untuk debug edit
     */
    public function debugEdit($id)
    {
        helper(['form', 'url']);
        $client = \Config\Services::curlrequest();
        
        echo "<h2>Debug Edit - Book ID: $id</h2>";
        
        try {
            $response = $client->get($this->apiBaseUrl . '/books/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
                'timeout' => 30,
                'http_errors' => false
            ]);

            $statusCode = $response->getStatusCode();
            $responseBody = $response->getBody();
            
            echo "<h3>Status Code: $statusCode</h3>";
            echo "<h3>Raw Response:</h3>";
            echo "<pre>" . htmlspecialchars($responseBody) . "</pre>";
            
            $responseData = json_decode($responseBody, true);
            echo "<h3>Parsed JSON:</h3>";
            echo "<pre>";
            print_r($responseData);
            echo "</pre>";
            
            if ($statusCode === 200 && isset($responseData['data'])) {
                echo "<h3 style='color: green;'>Data ditemukan!</h3>";
                echo "<a href='" . base_url('/books/edit/' . $id) . "' class='btn btn-primary'>Kembali ke Edit</a>";
            } else {
                echo "<h3 style='color: red;'>Data tidak ditemukan atau error</h3>";
            }
            
        } catch (\Exception $e) {
            echo "<div style='color: red;'><h3>Error:</h3>";
            echo $e->getMessage() . "</div>";
        }
    }
}