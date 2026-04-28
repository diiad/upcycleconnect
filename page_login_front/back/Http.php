<?php
class Http {

    public static function request(string $url, string $method = 'GET', ?array $data = null, array $headers = [], ?string $token = null): array
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $defaultHeaders = ['Content-Type: application/json', 'Accept: application/json'];
        if ($token) $defaultHeaders[] = 'Authorization: Bearer ' . $token;
        curl_setopt($ch, CURLOPT_HTTPHEADER, $defaultHeaders);

        if ($data && ($method === 'POST' || $method === 'PUT')) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return ['status' => 0, 'data' => null, 'error' => $error];
        }

        $decoded = json_decode($response, true);
        return [
            'status' => $httpCode,
            'data'   => $decoded ?? $response,
            'error'  => $httpCode >= 400 ? ($decoded['message'] ?? 'Erreur HTTP') : null,
        ];
    }

    public static function get(string $url, array $headers = [], ?string $token = null): array {
        return self::request($url, 'GET', null, $headers, $token);
    }

    public static function post(string $url, array $data, array $headers = [], ?string $token = null): array {
        return self::request($url, 'POST', $data, $headers, $token);
    }

    public static function put(string $url, array $data, array $headers = [], ?string $token = null): array {
        return self::request($url, 'PUT', $data, $headers, $token);
    }

    public static function delete(string $url, array $headers = [], ?string $token = null): array {
        return self::request($url, 'DELETE', null, $headers, $token);
    }
}