<?php
/**
 * Ajuda com o pedido.
 *
 * A compra é sem conta, então o caminho de suporte é o e-mail da editora com o
 * número do pedido. Aparece no checkout, na página de pedido recebido e nos
 * e-mails ao cliente (o e-mail da fatura está em inc/invoicexpress.php).
 */

if (!defined('ABSPATH')) exit;

const NEBLINA_EMAIL_SUPORTE = 'hola@editorialneblina.com';

/**
 * Link mailto pro suporte; com pedido, o assunto já vem com o número.
 */
function neblina_suporte_mailto($order = null) {
    $url = 'mailto:' . NEBLINA_EMAIL_SUPORTE;
    if ($order instanceof WC_Order) {
        $url .= '?subject=' . rawurlencode(sprintf(neblina_i('help_subject'), $order->get_order_number()));
    }
    return $url;
}

/**
 * Frase de ajuda de um pedido: "Escreva para hola@… com o número do pedido 123."
 */
function neblina_suporte_frase($order, $html = true) {
    $n = $order->get_order_number();
    if (!$html) {
        return sprintf(neblina_i('help_order'), NEBLINA_EMAIL_SUPORTE, $n);
    }
    $link = '<a href="' . esc_url(neblina_suporte_mailto($order)) . '">' . esc_html(NEBLINA_EMAIL_SUPORTE) . '</a>';
    return sprintf(esc_html(neblina_i('help_order')), $link, '<strong>' . esc_html($n) . '</strong>');
}

// Checkout: uma linha discreta embaixo do botão de pagar.
add_action('woocommerce_review_order_after_submit', function () {
    $link = '<a href="' . esc_url(neblina_suporte_mailto()) . '">' . esc_html(NEBLINA_EMAIL_SUPORTE) . '</a>';
    echo '<p class="neblina-ajuda-checkout">' . sprintf(esc_html(neblina_i('help_checkout')), $link) . '</p>';
});

// Pedido recebido: logo abaixo do resumo (número, data, total), antes dos detalhes.
add_action('woocommerce_thankyou', function ($order_id) {
    $order = wc_get_order($order_id);
    if (!$order) return;
    ?>
    <div class="neblina-ajuda">
        <p class="neblina-ajuda-title"><?php echo esc_html(neblina_i('help_title')); ?></p>
        <p><?php echo neblina_suporte_frase($order); ?></p>
    </div>
    <?php
}, 5);

// E-mails ao cliente: depois dos endereços, antes do rodapé.
add_action('woocommerce_email_customer_details', function ($order, $sent_to_admin, $plain_text) {
    if ($sent_to_admin || !$order instanceof WC_Order) return;

    if ($plain_text) {
        echo "\n" . neblina_i('help_title') . "\n" . neblina_suporte_frase($order, false) . "\n\n";
        return;
    }
    ?>
    <div style="margin:0 0 24px;padding:16px 18px;border-left:3px solid #324483;background:#f9f1ea;">
        <p style="margin:0 0 6px;font-weight:600;"><?php echo esc_html(neblina_i('help_title')); ?></p>
        <p style="margin:0;"><?php echo str_replace('<a ', '<a style="color:#324483;" ', neblina_suporte_frase($order)); ?></p>
    </div>
    <?php
}, 30, 3);
