<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostsController extends Controller
{
    private function getApiToken()
    {
        return 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0OjgwMDAvYXV0aC9sb2dpbiIsImlhdCI6MTc5NzQwOTI3NywiZXhwIjoxNzk3NDEyODc3LCJuYmYiOjE3OTc0MDkyNzcsImp0aSI6ImFneTRqWHZuTzZrVDUxNXgiLCJzdWIiOiIzIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.k3LI1UKGCCq5EgMtiLQitY5ZFt9Zhq4ZNAjMB9FEVis';
    }

    public function getRequestJson(Request $request)
    {
        $url = 'http://localhost:8000/client/posts';

        $headers = [
            'Accept: application/json'
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $result = curl_exec($ch);

        curl_close($ch);

        $response = json_decode($result, true);

        return view('posts/getRequestJson', [
            'results' => $response
        ]);
    }

    public function postRequestJson(Request $request)
    {
        $url = 'http://localhost:8000/posts';

        $headers = [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->getApiToken()
        ];

        $data = [
            'title' => 'Ini adalah Title',
            'content' => 'Ini adalah Content',
            'status' => 'published',
            'user_id' => '1'
        ];

        $dataJSON = json_encode($data);

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJSON);

        $result = curl_exec($ch);

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);

        curl_close($ch);

        if ($result === false) {
            return response()->json([
                'http_code' => $httpCode,
                'curl_error' => $curlError
            ]);
        }

        $response = json_decode($result, true);

        if (!is_array($response) || !isset($response['id'])) {
            return response()->json([
                'http_code' => $httpCode,
                'response' => $result
            ]);
        }

        return view('posts/postRequestJson', [
            'result' => $response
        ]);
    }

    public function createPost()
    {
        return view('posts/createPost');
    }

    public function storePost(Request $request)
    {
        $validationRules = [
            'title' => 'required|min:5',
            'content' => 'required|min:10',
            'status' => 'required|in:draft,published',
            'user_id' => 'required|integer'
        ];

        $this->validate($request, $validationRules);

        $url = 'http://localhost:8000/posts';

        $headers = [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->getApiToken()
        ];

        $data = [
            'title' => $request->input('title'),
            'content' => $request->input('content'),
            'status' => $request->input('status'),
            'user_id' => $request->input('user_id')
        ];

        $dataJSON = json_encode($data);

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataJSON);

        $result = curl_exec($ch);

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);

        curl_close($ch);

        if ($result === false) {
            return response()->json([
                'http_code' => $httpCode,
                'curl_error' => $curlError
            ]);
        }

        $response = json_decode($result, true);

        if ($httpCode < 200 || $httpCode >= 300 || !isset($response['id'])) {
            return response()->json([
                'http_code' => $httpCode,
                'response' => $response ?? $result
            ], $httpCode >= 400 ? $httpCode : 500);
        }

        return view('posts/postRequestJson', [
            'result' => $response
        ]);
    }
}
