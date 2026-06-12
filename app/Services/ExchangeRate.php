<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class ExchangeRate {
    public function consultarTaxa($origem, $destino) {
        // API pública gratuita que não exige chave (API Key)
        $url = "https://open.er-api.com/v6/latest/{$origem}";
        $response = Http::get($url);
        
        if ($response->successful()) {
            $dados = $response->json();
            // Retorna a taxa específica da moeda de destino
            return $dados['rates'][$destino] ?? null;
        }
        
        return null;
    }
}