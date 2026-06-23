<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class WhatsAppPdfSender
{
    private string $apiUrl;
    private string $apiKey;
    private string $instanceName;

    public function __construct()
    {
        $this->apiUrl = rtrim(env('EVOLUTION_API_URL'), '/');
        $this->apiKey = env('EVOLUTION_GLOBAL_API_KEY');
        $this->instanceName = env('EVOLUTION_INSTANCE_NAME', 'atendimento');
    }

    /**
     * Gera um PDF a partir de uma view e envia para o WhatsApp do cliente.
     */
    public function sendVoucher(string $phone, array $data, string $fileName = 'documento.pdf')
    {
        try {
            // 1. Renderiza a View HTML e transforma em PDF
            $pdf = Pdf::loadView('pdf.voucher_template', $data);
            
            // 2. Transforma o PDF gerado em Base64
            $base64Data = base64_encode($pdf->output());

            // 3. Monta a string no padrão Data URI esperado pela API
            $mediaUri = "data:application/pdf;base64," . $base64Data;

            $number = preg_replace('/\D/', '', $phone);

            // 4. Envia para a Evolution API
            $response = Http::withHeaders([
                'apikey' => $this->apiKey,
                'Content-Type' => 'application/json'
            ])->post("{$this->apiUrl}/message/sendMedia/{$this->instanceName}", [
                'number' => $number,
                'mediatype' => 'document',
                'media' => $mediaUri,
                'fileName' => $fileName,
                'caption' => "Olá! Aqui está o seu PDF anexo. 📄"
            ]);

            if ($response->failed()) {
                Log::error("Erro ao enviar PDF: " . $response->body());
                return false;
            }

            return true;

        } catch (\Exception $e) {
            Log::error("Falha fatal ao processar e enviar PDF: " . $e->getMessage());
            return false;
        }
    }
}
