<?php
/**
 * Opções do Stripe na loja: só cartão, sem botões extras. Idempotente.
 *
 * Antes: plugin "WooCommerce Stripe Gateway" ativo e conta conectada em
 * WooCommerce > Configurações > Pagamentos > Stripe (botão, sem copiar chaves).
 * Rodar de novo sempre que trocar a conta conectada.
 *
 * Uso (só linha de comando):
 *   php wp-content/themes/neblina/tools/setup-stripe.php
 */

if (PHP_SAPI !== 'cli') exit;

require dirname(__DIR__, 4) . '/wp-load.php';

if (!class_exists('WC_Stripe_Helper') || !WC_Stripe_Helper::is_connected()) {
    exit("Stripe não está ativo ou não tem conta conectada.\n");
}

WC_Stripe_Helper::update_main_stripe_settings(array_merge(WC_Stripe_Helper::get_stripe_settings(), [
    'enabled'                    => 'yes',
    'capture'                    => 'yes', // cobra na hora da compra
    'saved_cards'                => 'no',  // compra como convidado, nada fica salvo
    'express_checkout'           => 'no',  // sem botões Apple Pay / Google Pay
    'optimized_checkout_element' => 'no',  // campo de cartão simples
    'upe_checkout_experience_accepted_payments' => ['card'],
]));

// As formas de pagamento ficam guardadas na conta do Stripe, não no banco do WordPress.
$r = WC_Stripe_Payment_Method_Configurations::update_payment_method_configuration(
    ['card'],
    array_unique(array_merge(
        WC_Stripe_Payment_Method_Configurations::get_upe_available_payment_method_ids(),
        ['apple_pay', 'google_pay'] // não vêm na lista, mas a conta nova já nasce com eles ligados
    ))
);
if (is_wp_error($r)) exit('Erro: ' . $r->get_error_message() . "\n");

// Transferência bancária (usada nos testes antes do Stripe) sai.
$bacs = (array) get_option('woocommerce_bacs_settings', []);
update_option('woocommerce_bacs_settings', array_merge($bacs, ['enabled' => 'no']));

echo 'modo: ' . (WC_Stripe_Mode::is_test() ? 'teste' : 'REAL') . "\n";
echo 'ativos: ' . implode(', ', WC_Stripe_Payment_Method_Configurations::get_upe_enabled_payment_method_ids(true)) . "\n";
