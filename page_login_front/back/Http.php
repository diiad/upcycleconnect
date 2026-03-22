<?php

/*
 * Classe pour appeler l'API facilement.
 * La réponse contient toujours : 'status', 'data', 'error'
 *
 * Exemples :
 *
 * $response = Http::get('http://localhost:8080/users');
 * $users = $response['data'];
 *
 * $response = Http::post('http://localhost:8080/users', ['nom' => 'Dupont', 'email' => 'dupont@example.com']);
 *
 * $response = Http::put('http://localhost:8080/users/5', ['nom' => 'Martin'], [], $token);
 *
 * $response = Http::delete('http://localhost:8080/users/5', [], $token);
 */
class Http {

    /**
     * Effectue une requête HTTP
     * @param string $url - L'URL de la requête
     * @param string $method - Méthode HTTP (GET, POST, PUT, DELETE)
     * @param array|null $data - Données à envoyer
     * @param array $headers - Headers personnalisés
     * @param string|null $token - Token d'authentification (Bearer)
     * @return array - Tableau associatif avec 'status', 'data' et 'error'
     */
    public static function request(string $url, string $method = 'GET', ?array $data = null, array $headers = [], ?string $token = null): array
    {
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));


        $defaultHeaders = [
            'Content-Type: application/json',
            'Accept: application/json'
        ];


        if ($token) {
            $defaultHeaders[] = 'Authorization: Bearer ' . $token;
        }

        $allHeaders = array_merge($defaultHeaders, $headers);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $allHeaders);


        if ($data) {
            $jsonData = json_encode($data);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return [
                'status' => 0,
                'data' => null,
                'error' => $error
            ];
        }

        $decodedResponse = json_decode($response, true);

        return [
            'status' => $httpCode,
            'data' => $decodedResponse ?? $response,
            'error' => $httpCode >= 400 ? ($decodedResponse['message'] ?? 'Erreur HTTP') : null
        ];
    }

    /**
     * Requête GET
     */
    public static function get(string $url, array $headers = [], ?string $token = null): array {
        return self::request($url, 'GET', null, $headers, $token);
    }

    /**
     * Requête POST
     */
    public static function post(string $url, array $data, array $headers = [], ?string $token = null): array {
        return self::request($url, 'POST', $data, $headers, $token);
    }

    /**
     * Requête PUT
     */
    public static function put(string $url, array $data, array $headers = [], ?string $token = null): array {
        return self::request($url, 'PUT', $data, $headers, $token);
    }

    /**
     * Requête DELETE
     */
    public static function delete(string $url, array $headers = [], ?string $token = null): array {
        return self::request($url, 'DELETE', null, $headers, $token);
    }
}
