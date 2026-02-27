<?php

namespace App\Services;

use Exception;

class getOAuthAccessToken
{
    private $keyFilePath;

    public function __construct()
    {
        $this->keyFilePath = public_path("bams-nepra-cfm-key.json");
    }

    public function getAccessToken(): string
    {
        try {
            // Load the service account credentials
            $jsonContent = file_get_contents($this->keyFilePath);
            if ($jsonContent === false) {
                throw new Exception("Failed to read the key file.");
            }

            $credentials = json_decode($jsonContent, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception("JSON Decode Error: " . json_last_error_msg());
            }

            // Create the JWT header and payload
            $header = [
                'alg' => 'RS256',
                'typ' => 'JWT'
            ];

            $now = time();
            $payload = [
                'iss' => $credentials['client_email'],
                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                'aud' => 'https://oauth2.googleapis.com/token',
                'iat' => $now,
                'exp' => $now + 3600 // Token expiration time (1 hour)
            ];

            // Encode the JWT
            $jwtHeader = $this->base64UrlEncode(json_encode($header));
            $jwtPayload = $this->base64UrlEncode(json_encode($payload));
            $signature = $this->sign($jwtHeader, $jwtPayload, $credentials['private_key']);
            $jwt = $jwtHeader . '.' . $jwtPayload . '.' . $signature;

            // Exchange the JWT for an access token
            $response = $this->httpPost('https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $jwt,
            ]);

            if (isset($response['access_token'])) {
                return $response['access_token'];
            }

            throw new Exception('Unable to retrieve access token: ' . json_encode($response));
        } catch (Exception $e) {
            // Log the error or handle it as needed
            throw new Exception('Error in getAccessToken: ' . $e->getMessage());
        }
    }

    private function sign($header, $payload, $privateKey)
    {
        // Clean the private key by removing any extra whitespace and newlines
        $privateKey = trim($privateKey);
        
        // Remove existing PEM headers and footer if present
        $privateKey = str_replace('-----BEGIN PRIVATE KEY-----', '', $privateKey);
        $privateKey = str_replace('-----END PRIVATE KEY-----', '', $privateKey);
        $privateKey = str_replace(["\n", "\r", " "], '', $privateKey);
    
        // Reconstruct the PEM formatted private key
        $privateKey = "-----BEGIN PRIVATE KEY-----\n" . 
                     chunk_split($privateKey, 64, "\n") .
                     "-----END PRIVATE KEY-----";
    
        // Create the signature
        $data = $header . '.' . $payload;
        $signature = '';
    
        // Debug output (remove in production)
        // echo "Private Key Format:\n" . $privateKey . "\n";
        
        if (!openssl_sign($data, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
            throw new Exception('Unable to sign data: ' . openssl_error_string());
        }
    
        return $this->base64UrlEncode($signature);
    }
    private function base64UrlEncode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function httpPost($url, $data)
    {
        $options = [
            'http' => [
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'method' => 'POST',
                'content' => http_build_query($data),
                'timeout' => 60,
            ],
        ];

        $context = stream_context_create($options);
        $result = file_get_contents($url, false, $context);

        if ($result === FALSE) {
            throw new Exception('HTTP request failed');
        }

        $decodedResult = json_decode($result, true);
        if ($decodedResult === null && json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('Failed to decode JSON response: ' . json_last_error_msg());
        }

        return $decodedResult;
    }
}