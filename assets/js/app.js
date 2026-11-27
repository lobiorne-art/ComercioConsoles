// 1) Pede confirmação antes de enviar formulários com data-confirm="mensagem"
document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (evento) {
        if (!confirm(form.dataset.confirm)) {
            evento.preventDefault();
        }
    });
});

// 2) Checkout: mostra uma explicação diferente para cada forma de pagamento
var dicas = {
    PIX: 'Você receberá um QR Code PIX. (Simulação: o pagamento é confirmado na hora.)',
    Boleto: 'Será gerado um boleto com vencimento em 3 dias. (Simulação: confirmado na hora.)',
    Cartao: 'Pagamento no cartão de crédito em 1x. (Simulação: nenhum dado de cartão é pedido.)'
};
var caixaDica = document.getElementById('dica-pagamento');
document.querySelectorAll('input[name="pagamento"]').forEach(function (radio) {
    radio.addEventListener('change', function () {
        caixaDica.textContent = dicas[radio.value];
    });
});
