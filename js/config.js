// Configuração centralizada dos Pixels do Facebook
window.FACEBOOK_PIXEL_CONFIG = {
    // Pixel ID principal
    pixelId: "1262720525545955",
    // Token da API de Conversões
    accessToken: "EAAQx6nZAZClq4BPKVDyKZAzZByZA3mqZA9cFw7i7NWWHZAJaVaM7fpF60Qn8OjujfOmLLZBk4mYZAF89b5Vjm5lvmwyrTeBPYRcnyb4DiduGSEXJWgavybSZAPyGoEFEZA6FFLHP818NFdIquruqyviiJGQFrfnsqM1qTLZAHcFn8q6EcuJp0ehBhyQlmfiF09rBJYmphAZDZD",
    
    // Array de pixels adicionais (opcional)
    additionalPixels: [
        1262720525545955 // Adicione aqui os IDs dos pixels adicionais
        // "123456789012345",
        // "987654321098765"
    ],
    
    // Configurações de eventos
    events: {
        pageView: {
            name: "PageView",
            required: false
        },
        initiateCheckout: {
            name: "InitiateCheckout",
            required: false
        },
        purchase: {
            name: "Purchase",
            required: true,
            requiredParams: ["value", "currency"]
        }
    },
    
    // Configurações de moeda
    currency: "BRL",
    
    // Configurações de debug
    debug: false
};

// Função para verificar se o Facebook Pixel está carregado
window.isFacebookPixelLoaded = function() {
    return typeof fbq !== 'undefined';
};

// Função para aguardar o carregamento do pixel
window.waitForFacebookPixel = function(callback) {
    if (window.isFacebookPixelLoaded()) {
        callback();
    } else {
        setTimeout(function() {
            window.waitForFacebookPixel(callback);
        }, 100);
    }
};

// Função para adicionar novos pixels dinamicamente
window.addFacebookPixel = function(pixelId) {
    if (window.FACEBOOK_PIXEL_CONFIG.additionalPixels.indexOf(pixelId) === -1) {
        window.FACEBOOK_PIXEL_CONFIG.additionalPixels.push(pixelId);
        console.log('Novo pixel adicionado:', pixelId);
    }
};

// Função para remover pixels
window.removeFacebookPixel = function(pixelId) {
    const index = window.FACEBOOK_PIXEL_CONFIG.additionalPixels.indexOf(pixelId);
    if (index > -1) {
        window.FACEBOOK_PIXEL_CONFIG.additionalPixels.splice(index, 1);
        console.log('Pixel removido:', pixelId);
    }
}; 