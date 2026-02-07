<?php
// Captura todos os parâmetros da URL
$amount = isset($_GET['amount']) ? $_GET['amount'] : '0';
$utm_source = isset($_GET['utm_source']) ? $_GET['utm_source'] : '';
$utm_medium = isset($_GET['utm_medium']) ? $_GET['utm_medium'] : '';
$utm_campaign = isset($_GET['utm_campaign']) ? $_GET['utm_campaign'] : '';
$utm_content = isset($_GET['utm_content']) ? $_GET['utm_content'] : '';
$utm_term = isset($_GET['utm_term']) ? $_GET['utm_term'] : '';

// Monta a URL do webhook com os parâmetros
$webhook_url = 'https://fluxos.kodexpert.com.br/webhook/allowpay/gerar-pix';
$webhook_url .= '?amount=' . urlencode($amount);
$webhook_url .= '&utm_source=' . urlencode($utm_source);
$webhook_url .= '&utm_medium=' . urlencode($utm_medium);
$webhook_url .= '&utm_campaign=' . urlencode($utm_campaign);
$webhook_url .= '&utm_content=' . urlencode($utm_content);
$webhook_url .= '&utm_term=' . urlencode($utm_term);

// Faz a requisição para o webhook
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $webhook_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Processa a resposta
$pix_data = null;
$error_message = '';

if ($http_code == 200 && $response) {
    $json_response = json_decode($response, true);
    
    if ($json_response && is_array($json_response) && count($json_response) > 0) {
        $pix_data = $json_response[0];
    } else {
        $error_message = 'Erro ao processar resposta do webhook';
    }
} else {
    $error_message = 'Erro ao conectar com o webhook';
}

// Extrai os dados do PIX
$pix_code = isset($pix_data['pixCode']) ? $pix_data['pixCode'] : '';
$pix_value = isset($pix_data['value']) ? $pix_data['value'] : $amount;
$formatted_amount = number_format((float)$pix_value, 2, ',', '.');
$pix_qr_code_base64 = isset($pix_data['_rawResponse']['pix_qr_code']) ? $pix_data['_rawResponse']['pix_qr_code'] : '';
$nome = isset($pix_data['nome']) ? $pix_data['nome'] : '';
$cpf = isset($pix_data['cpf']) ? $pix_data['cpf'] : '';

// Calcula tempo restante (5 minutos = 300 segundos)
$timeLeft = 300;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento PIX - Doação para Juvilda</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            background-color: #f5f5f5;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .pix-payment-page {
            background-color: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        
        .pix-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .vakinha-logo {
            display: flex;
            align-items: center;
            font-size: 24px;
            font-weight: 700;
            color: #333;
        }
        
        .secure-badge {
            display: flex;
            align-items: center;
            color: #4CAF50;
            font-size: 14px;
            background-color: #f0f9f0;
            padding: 5px 10px;
            border-radius: 20px;
        }
        
        .secure-badge i {
            margin-right: 5px;
        }
        
        .quase-la {
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            margin-top: 0;
            margin-bottom: 16px;
            color: #333;
        }
        
        .pix-message {
            background-color: #f0f8ff;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 20px;
            text-align: center;
            color: #0066cc;
            border: 1px solid #d1e9ff;
        }
        
        .pix-message p {
            margin: 0;
        }
        
        .error-message {
            background-color: #fff3f3;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 20px;
            text-align: center;
            color: #cc0000;
            border: 1px solid #ffd1d1;
        }
        
        .pix-value {
            text-align: center;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 24px;
            color: #333;
        }
        
        .qr-code-container {
            background-color: #f9f9f9;
            border-radius: 8px;
            padding: 16px;
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
            border: 1px solid #eee;
        }
        
        #qrcode {
            width: 200px;
            height: 200px;
            background-color: white;
            padding: 10px;
            border-radius: 4px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        #qrcode img {
            max-width: 100%;
            max-height: 100%;
        }
        
        .pix-code-container {
            margin-bottom: 16px;
            position: relative;
        }
        
        .pix-code {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: monospace;
            font-size: 14px;
            box-sizing: border-box;
            background-color: #f9f9f9;
            color: #333;
            resize: none;
            height: 80px;
            padding-right: 100px;
        }
        
        .copy-button-large {
            width: 100%;
            background-color: #00a859;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 16px;
            font-size: 16px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            margin-bottom: 20px;
            transition: background-color 0.3s;
        }
        
        .copy-button-large:hover {
            background-color: #008a4b;
        }

        .copy-button-large i {
            margin-right: 8px;
        }
        
        .timer {
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            color: #ff3b30;
            margin-bottom: 24px;
        }
        
        .timer-warning {
            animation: pulse 1s infinite;
        }
        
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
        
        .pix-steps {
            margin-bottom: 24px;
        }
        
        .pix-step {
            display: flex;
            align-items: flex-start;
            margin-bottom: 16px;
        }
        
        .step-icon {
            margin-right: 12px;
            flex-shrink: 0;
            width: 32px;
            height: 32px;
            background-color: #f0f9f0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #4CAF50;
        }
        
        .step-text {
            font-size: 14px;
            color: #555;
            flex: 1;
        }
        
        .payment-status {
            background-color: #e8f5e9;
            border-radius: 8px;
            padding: 16px;
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            border: 1px solid #c8e6c9;
        }
        
        .success-icon {
            width: 40px;
            height: 40px;
            background-color: #4CAF50;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            margin-right: 16px;
            flex-shrink: 0;
        }
        
        .success-content h3 {
            margin: 0 0 8px 0;
            color: #4CAF50;
        }
        
        .success-content p {
            margin: 0;
            color: #555;
        }
    </style>
    <!-- Facebook Pixel Code -->
    <script>
      !function(f,b,e,v,n,t,s)
      {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
      n.callMethod.apply(n,arguments):n.queue.push(arguments)};
      if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
      n.queue=[];t=b.createElement(e);t.async=!0;
      t.src=v;s=b.getElementsByTagName(e)[0];
      s.parentNode.insertBefore(t,s)}(window, document,'script',
      'https://connect.facebook.net/en_US/fbevents.js');
      fbq('init', '1262720525545955');
      fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
      src="https://www.facebook.com/tr?id=1262720525545955&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Facebook Pixel Code -->
</head>
<body>
    <div class="container">
        <div class="pix-payment-page">
            <div class="pix-header">
                <div class="vakinha-logo">
                    PIX Payment
                </div>
                <div class="secure-badge">
                    <i class="fas fa-lock"></i> Ambiente seguro
                </div>
            </div>
            
            <?php if ($error_message): ?>
                <div class="error-message">
                    <p><?php echo htmlspecialchars($error_message); ?></p>
                </div>
            <?php else: ?>
                <h2 class="quase-la">Doação 100% Segura!</h2>
                
                <div class="pix-message">
                    <p>Sua ajuda significa o mundo para a Jô! Obrigado por fazer parte dessa corrente do bem. ❤️</p>
                </div>
                
                <div class="pix-value">
                    Valor: R$ <?php echo $formatted_amount; ?>
                </div>
                
                <div class="qr-code-container">
                    <div id="qrcode">
                        <?php if ($pix_qr_code_base64): ?>
                            <img src="<?php echo htmlspecialchars($pix_qr_code_base64); ?>" alt="QR Code PIX">
                        <?php else: ?>
                            <p>QR Code não disponível</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="pix-code-container">
                    <textarea class="pix-code" readonly id="pix-code-input"><?php echo htmlspecialchars($pix_code); ?></textarea>
                </div>
                
                <button class="copy-button-large" id="copy-button-large">
                    <i class="fas fa-copy"></i> COPIAR CÓDIGO PIX
                </button>
                
                <div class="timer" id="payment-timer">
                    <span id="timer-display" data-time-left="<?php echo $timeLeft; ?>">5:00</span>
                </div>
                
                <div class="pix-steps">
                    <div class="pix-step">
                        <div class="step-icon">
                            <i class="fas fa-copy"></i>
                        </div>
                        <div class="step-text">Copie o código PIX acima</div>
                    </div>
                    <div class="pix-step">
                        <div class="step-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="step-text">Abra seu aplicativo bancário e selecione a opção PIX Copia e Cola</div>
                    </div>
                    <div class="pix-step">
                        <div class="step-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="step-text">Cole o código e conclua o pagamento</div>
                    </div>
                </div>
                
                <div id="payment-status" class="payment-status" style="display: none;">
                    <div class="success-icon">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="success-content">
                        <h3>Pagamento Aprovado!</h3>
                        <p>Agradecemos sua contribuição. Você será redirecionado em alguns segundos...</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Função para copiar o código PIX
        document.getElementById('copy-button-large').addEventListener('click', function() {
            var pixCode = document.getElementById('pix-code-input');
            pixCode.select();
            pixCode.setSelectionRange(0, 99999); // Para dispositivos móveis
            
            try {
                document.execCommand('copy');
                this.innerHTML = '<i class="fas fa-check"></i> CÓDIGO COPIADO!';
                this.style.backgroundColor = '#4CAF50';
                
                // Volta ao estado original após 2 segundos
                setTimeout(() => {
                    this.innerHTML = '<i class="fas fa-copy"></i> COPIAR CÓDIGO PIX';
                    this.style.backgroundColor = '#00a859';
                }, 2000);
            } catch (err) {
                alert('Erro ao copiar código');
            }
        });

        // Timer de 5 minutos
        var timeLeft = parseInt(document.getElementById('timer-display').getAttribute('data-time-left'));
        
        function updateTimer() {
            var minutes = Math.floor(timeLeft / 60);
            var seconds = timeLeft % 60;
            
            document.getElementById('timer-display').textContent = 
                minutes + ':' + (seconds < 10 ? '0' : '') + seconds;
            
            if (timeLeft <= 60) {
                document.getElementById('payment-timer').classList.add('timer-warning');
            }
            
            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                alert('Tempo expirado! Por favor, gere um novo código PIX.');
            }
            
            timeLeft--;
        }
        
        var timerInterval = setInterval(updateTimer, 1000);
        updateTimer();
    </script>
</body>
</html>
