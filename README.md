# Laravel WhatsApp PDF Sender 📄✈️

Um boilerplate limpo e eficiente para gerar e enviar PDFs automaticamente pelo WhatsApp utilizando o Laravel e a **Evolution API**.

Ideal para o envio automático de **Vouchers de Viagem, Ingressos, Boletos ou Recibos**.

## 🛠️ Como usar

Copie o arquivo `WhatsAppPdfSender.php` para a sua pasta `app/Services/`.
Você precisará do pacote `barryvdh/laravel-dompdf` para gerar os PDFs a partir de views Blade.

```php
use App\Services\WhatsAppPdfSender;

$sender = new WhatsAppPdfSender();
$sender->sendVoucher('5511999999999', $dadosDoCliente, 'voucher-viagem.pdf');
```

## 🚀 Como funciona internamente
1. O Laravel usa o `DomPDF` para transformar uma view HTML (sua passagem/recibo) em um arquivo `.pdf` codificado em base64.
2. O sistema envia a string Base64 direto para a rota `/message/sendMedia` da Evolution API.
3. O cliente recebe o PDF pronto no WhatsApp sem necessidade de você hospedar o arquivo num AWS S3!
