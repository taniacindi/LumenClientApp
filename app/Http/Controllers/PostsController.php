<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostsController extends Controller
{
    /**
     * Make request to the Web Service XML.
     *
     * @return view(HTML)
     */
    public function getRequestXml(Request $request)
    {
        $url = 'http://localhost:8000/client/posts';
        $headers = ['Accept: application/xml'];

        // Initiate curl
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        // Execute
        $result = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        // Closing
        curl_close($ch);

        if ($result === false || $status >= 400) {
            return response("Request gagal ($status): " . $result, 500);
        }

        // Parse XML response
        $parsedXml = new \SimpleXMLElement($result);

        $response = [];

        // Restructure response
        foreach ($parsedXml->post as $item) {
            array_push($response, array(
                'id' => (string) $item->id,
                'user_id' => (string) $item->user_id,
                'title' => (string) $item->title,
                'content' => (string) $item->content,
                'status' => (string) $item->status,
                'created_at' => (string) $item->created_at,
                'updated_at' => (string) $item->updated_at,
            ));
        }

        return view('posts/getRequestXml', ['results' => $response]);
    }

    public function postRequestXml(Request $request)
    {
        $url = 'http://localhost:8000/posts';

        $headers = [
            'Accept: application/xml',
            'Content-Type: application/xml'
        ];

        $data = '<post>
            <title>Ini adalah Title</title>
            <content>Ini adalah Content</content>
            <status>published</status>
            <user_id>1</user_id>
        </post>';

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        $result = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($result === false || $status >= 400) {
            return response("Request gagal ($status): " . $result, 500);
        }

        $parsedXml = new \SimpleXMLElement($result);

        $response = array(
            'id' => (string) $parsedXml->id,
            'user_id' => (string) $parsedXml->user_id,
            'title' => (string) $parsedXml->title,
            'content' => (string) $parsedXml->content,
            'status' => (string) $parsedXml->status,
            'created_at' => (string) $parsedXml->created_at,
            'updated_at' => (string) $parsedXml->updated_at
        );

        return view('posts/postRequestXml', ['result' => $response]);
    }
}