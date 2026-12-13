<?php
/**
 * Stripe — mensagens ao comprador que o plugin ainda não traz em português do Brasil
 * (em espanhol a tradução está completa). Só entram se a tradução oficial faltar.
 */

if (!defined('ABSPATH')) exit;

add_filter('gettext_woocommerce-gateway-stripe', function ($traducao, $texto) {
    if ($traducao !== $texto || determine_locale() !== 'pt_BR') return $traducao;

    static $pt = [
        'There was an error processing the payment: %s' => 'Não foi possível concluir o pagamento: %s',
        'Your payment details were not submitted. Please review the checkout form and try again.' => 'Os dados do cartão não foram enviados. Confira o formulário e tente novamente.',
        'Your payment is already being processed. Please wait.' => 'Seu pagamento já está sendo processado. Aguarde.',
        'We already received a payment for this cart. Please check your email for the order confirmation.' => 'Já recebemos o pagamento deste carrinho. Veja a confirmação do pedido no seu e-mail.',
        'We already received your payment for this cart, so you were not charged again. Here are your order details.' => 'Já recebemos o seu pagamento, e você não foi cobrado de novo. Estes são os dados do seu pedido.',
        'A payment for this order is already being processed, so we did not charge you again. You will get a confirmation email once it completes. If you do not, please contact the store.' => 'O pagamento deste pedido já está sendo processado, e você não foi cobrado de novo. Você receberá um e-mail de confirmação. Se ele não chegar, entre em contato com a loja.',
        'Your payment was cancelled. Please try again or use a different payment method.' => 'O pagamento foi cancelado. Tente novamente ou use outro cartão.',
        'Payment processing failed. Please retry.' => 'O pagamento não foi concluído. Tente novamente.',
        'Your card has insufficient funds.' => 'O cartão não tem saldo suficiente.',
        'We are unable to authenticate your payment method. Please choose a different payment method and try again.' => 'Não foi possível confirmar o pagamento com o seu banco. Tente novamente ou use outro cartão.',
        "Sorry, we're not accepting prepaid cards at this time. Your credit card has not been charged. Please try with alternative payment method." => 'No momento não aceitamos cartões pré-pagos. Nada foi cobrado. Tente com outro cartão.',
        "We couldn't initiate the payment. Please try again." => 'Não foi possível iniciar o pagamento. Tente novamente.',
        'There was a problem processing the payment. Please check your email inbox and refresh the page to try again.' => 'Houve um problema no pagamento. Veja o seu e-mail e recarregue a página para tentar novamente.',
        'There was a problem processing the payment.' => 'Houve um problema no pagamento.',
        'Please reach out to us if the problem persists.' => 'Se o problema continuar, fale com a gente.',
        'An error was encountered when preparing the payment form. Please try again later.' => 'Não foi possível carregar o formulário de pagamento. Tente mais tarde.',
        'The Stripe API is temporarily unavailable. Please try again in a few minutes.' => 'O serviço de pagamento está indisponível no momento. Tente novamente em alguns minutos.',
        'There was a problem sending a request to the Stripe API endpoint.' => 'Não foi possível falar com o serviço de pagamento. Tente novamente.',
        'Unable to verify your request. Please reload the page and try again.' => 'Não foi possível validar o envio. Recarregue a página e tente novamente.',
        'Unable to process your request. Please reload the page and try again.' => 'Não foi possível processar o envio. Recarregue a página e tente novamente.',
        'Unable to find a matching order.' => 'Pedido não encontrado.',
        'Payment verification error: %s' => 'Erro ao confirmar o pagamento: %s',
        'Invalid zip code, please correct and try again' => 'Código postal inválido. Corrija e tente novamente.',
        'Copy to clipboard' => 'Copiar',
        '%1$sTest mode:%2$s use card %3$s4242 4242 4242 4242%4$s with any expiry and CVC. %5$sMore test cards%6$s.' => '%1$sModo de teste:%2$s use o cartão %3$s4242 4242 4242 4242%4$s com qualquer validade e código. %5$sMais cartões de teste%6$s.',
    ];
    return $pt[$texto] ?? $traducao;
}, 10, 2);
