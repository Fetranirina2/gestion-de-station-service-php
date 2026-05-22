<?php

// Appelle l'API Groq (compatible OpenAI) pour obtenir des
// réponses de l'assistant IA. Gère l'authentification, les
// tentatives avec backoff et les différents codes d'erreur.

class GroqProvider {
    private string $apiKey;
    private string $apiUrl;
    private string $model;
    private int $maxTokens;
    private float $temperature;
    private int $timeout;
    private int $maxRetries;

    public function __construct() {
        $this->apiKey = AI_API_KEY;
        $this->apiUrl = AI_API_URL;
        $this->model = AI_MODEL;
        $this->maxTokens = AI_MAX_TOKENS;
        $this->temperature = AI_TEMPERATURE;
        $this->timeout = AI_TIMEOUT;
        $this->maxRetries = AI_RETRY_MAX;
    }

    public function chat(array $messages): array {
        if (empty($this->apiKey)) {
            return ['success' => false, 'error' => 'CLÉ_MANQUANTE', 'message' => 'Aucune clé API Groq configurée.'];
        }

        $payload = json_encode([
            'model' => $this->model,
            'messages' => $messages,
            'max_tokens' => $this->maxTokens,
            'temperature' => $this->temperature,
        ]);

        $lastError = null;

        for ($attempt = 0; $attempt <= $this->maxRetries; $attempt++) {
            if ($attempt > 0) {
                usleep(500000 * $attempt);
            }

            $result = $this->doRequest($payload);

            if ($result['success']) {
                return $result;
            }

            $lastError = $result;

            if (isset($result['httpCode']) && $result['httpCode'] >= 400 && $result['httpCode'] !== 429 && $result['httpCode'] !== 408) {
                break;
            }
        }

        return $lastError;
    }

    private function doRequest(string $payload): array {
        $ch = curl_init($this->apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->apiKey,
            ],
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $response = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            error_log("[GroqProvider] cURL error: {$curlError}");
            return [
                'success' => false,
                'httpCode' => 0,
                'error' => 'CURL_ERROR',
                'message' => "Erreur réseau : {$curlError}",
            ];
        }

        if ($httpCode === 401) {
            return [
                'success' => false,
                'httpCode' => 401,
                'error' => 'AUTH_ERROR',
                'message' => 'Clé API Groq invalide ou expirée.',
            ];
        }

        if ($httpCode === 429) {
            return [
                'success' => false,
                'httpCode' => 429,
                'error' => 'RATE_LIMIT',
                'message' => 'Limite de requêtes Groq atteinte. Veuillez réessayer.',
            ];
        }

        if ($httpCode !== 200) {
            $body = json_decode($response, true);
            $errMsg = $body['error']['message'] ?? "Erreur HTTP {$httpCode}";
            error_log("[GroqProvider] HTTP {$httpCode}: {$errMsg}");
            return [
                'success' => false,
                'httpCode' => $httpCode,
                'error' => 'API_ERROR',
                'message' => $errMsg,
            ];
        }

        $data = json_decode($response, true);

        if (!isset($data['choices'][0]['message']['content'])) {
            return [
                'success' => false,
                'httpCode' => 200,
                'error' => 'PARSE_ERROR',
                'message' => 'Réponse Groq invalide.',
            ];
        }

        $usage = $data['usage'] ?? [];
        error_log("[GroqProvider] OK — Tokens: " . ($usage['total_tokens'] ?? '?'));

        return [
            'success' => true,
            'httpCode' => 200,
            'content' => $data['choices'][0]['message']['content'],
            'usage' => $usage,
        ];
    }
}
