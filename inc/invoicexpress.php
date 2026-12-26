<?php
/**
 * InvoiceXpress (plugin "Invoicing with InvoiceXpress for WooCommerce").
 *
 * O plugin manda pra fatura o NOME da taxa do WooCommerce ("IVA"), e o
 * InvoiceXpress só aceita o nome de uma taxa que exista na conta. Aqui o nome
 * vira "IVA" + percentual (IVA6, IVA23...), o padrão das contas portuguesas.
 * Cada taxa usada precisa existir na conta do InvoiceXpress (Configurações >
 * Impostos e AT): hoje IVA6 (Portugal) e IVA4 (Espanha).
 */

if (!defined('ABSPATH')) exit;

function neblina_ix_nome_taxa($item_data, $item) {
    if (!is_array($item_data) || empty($item_data['tax']['name']) || !is_object($item)) return $item_data;
    $taxas = $item->get_taxes();
    foreach (['subtotal', 'total'] as $tipo) {
        foreach ((array) ($taxas[$tipo] ?? []) as $rate_id => $valor) {
            if ($valor === '') continue;
            $pct = WC_Tax::get_rate_percent_value($rate_id);
            if ($pct > 0) {
                $item_data['tax']['name'] = 'IVA' . rtrim(rtrim(number_format($pct, 2, '.', ''), '0'), '.');
            }
            return $item_data;
        }
    }
    return $item_data;
}
add_filter('invoicexpress_woocommerce_document_item', 'neblina_ix_nome_taxa', 10, 2);
add_filter('invoicexpress_woocommerce_document_shipping', 'neblina_ix_nome_taxa', 10, 2);
add_filter('invoicexpress_woocommerce_document_fee', 'neblina_ix_nome_taxa', 10, 2);

/**
 * E-mail da fatura no idioma do pedido. O plugin deixa assunto e texto vazios
 * até alguém salvar a tela de opções, e não sabe do idioma do pedido.
 * O idioma entra no assunto (antes do cabeçalho do e-mail) e sai no wp_mail
 * (depois do rodapé), pra logo e rodapé também saírem certos.
 */
function neblina_ix_textos($order) {
    $n = $order->get_order_number();
    $nome = $order->get_billing_first_name();
    if (neblina_order_lang($order) === 'pt') {
        return [
            'subject' => "Fatura do pedido nº {$n} · Neblina Editorial",
            'heading' => 'Sua fatura',
            'body'    => ($nome ? "Olá, {$nome}." : 'Olá.') . "\n\nSegue em anexo a fatura do seu pedido nº {$n}.\n\nSe tiver alguma dúvida, escreva para hola@editorialneblina.com com o número do pedido.\n\nAgradecemos a sua compra.",
        ];
    }
    return [
        'subject' => "Factura del pedido n.º {$n} · Neblina Editorial",
        'heading' => 'Tu factura',
        'body'    => ($nome ? "Hola, {$nome}." : 'Hola.') . "\n\nTe enviamos adjunta la factura de tu pedido n.º {$n}.\n\nSi tienes alguna duda, escríbenos a hola@editorialneblina.com indicando el número de pedido.\n\nGracias por tu compra.",
    ];
}

add_filter('invoicexpress_woocommerce_invoice_email_subject', function ($subject, $order) {
    if (!$order instanceof WC_Order) return $subject;
    neblina_order_locale_push($order);
    $sair = function ($args) use (&$sair) {
        remove_filter('wp_mail', $sair, 1);
        neblina_order_locale_pop();
        return $args;
    };
    add_filter('wp_mail', $sair, 1);
    return neblina_ix_textos($order)['subject'];
}, 10, 2);

add_filter('invoicexpress_woocommerce_invoice_email_heading', fn($h, $order) => $order instanceof WC_Order ? neblina_ix_textos($order)['heading'] : $h, 10, 2);
add_filter('invoicexpress_woocommerce_invoice_email_body', fn($b, $order) => $order instanceof WC_Order ? esc_html(neblina_ix_textos($order)['body']) : $b, 10, 2);

// Campo de NIF do plugin no checkout: rótulo no idioma da página (o plugin só traz em inglês).
add_filter('woocommerce_checkout_fields', function ($fields) {
    if (defined('INVOICEXPRESS_WOOCOMMERCE_VAT_CHECKOUT_FIELD') && isset($fields['billing'][INVOICEXPRESS_WOOCOMMERCE_VAT_CHECKOUT_FIELD])) {
        $fields['billing'][INVOICEXPRESS_WOOCOMMERCE_VAT_CHECKOUT_FIELD]['label'] = neblina_lang() === 'pt' ? 'NIF para a fatura' : 'NIF para la factura';
    }
    return $fields;
}, 99);
