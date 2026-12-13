<?php
/**
 * Opções do InvoiceXpress na loja. Idempotente.
 *
 * Antes: plugin "Invoicing with InvoiceXpress for WooCommerce" ativo, e em
 * WooCommerce > InvoiceXpress > API o subdomínio e a chave da conta
 * (a chave quem cola é o dono da conta). Rodar de novo ao trocar de conta.
 *
 * Uso (só linha de comando):
 *   php wp-content/themes/neblina/tools/setup-invoicexpress.php
 */

if (PHP_SAPI !== 'cli') exit;

require dirname(__DIR__, 4) . '/wp-load.php';

use Webdados\InvoiceXpressWooCommerce\JsonRequest;

if (!class_exists(JsonRequest::class) || !get_option('hd_wc_ie_plus_subdomain') || !get_option('hd_wc_ie_plus_api_token')) {
    exit("Plugin do InvoiceXpress inativo ou sem subdomínio/chave.\n");
}

// Taxa de 6% (livros) na conta: as contas novas só trazem 23%, 16%, 22% e Isento.
// inc/invoicexpress.php manda "IVA" + percentual em cada linha da fatura.
$r = (new JsonRequest(['request' => 'taxes.json', 'args' => []]))->getRequest();
if (!$r['success']) exit('Erro ao ler as taxas: ' . $r['error_message'] . "\n");
$iva6 = null;
foreach ($r['object']->taxes as $t) {
    if ($t->name === 'IVA6') $iva6 = $t;
}
if (!$iva6) {
    $r = (new JsonRequest(['request' => 'taxes.json', 'args' => ['tax' => ['name' => 'IVA6', 'value' => '6.0', 'region' => 'PT', 'default_tax' => 1]]]))->postRequest();
    if (!$r['success']) exit('Erro ao criar IVA6: ' . $r['error_message'] . "\n");
    $iva6 = $r['object']->tax;
    echo "IVA6 criado na conta\n";
}
(new JsonRequest(['request' => "taxes/{$iva6->id}.json", 'args' => ['tax' => ['default_tax' => '1']]]))->putRequest();

foreach ([
    'hd_wc_ie_plus_tax_country'               => 1,                          // empresa portuguesa
    'hd_wc_ie_plus_default_tax'               => "{$iva6->id}|IVA6|6|PT",
    'hd_wc_ie_plus_vat_field'                 => 1,                          // campo NIF no checkout, opcional
    'hd_wc_ie_plus_vat_field_mandatory'       => 0,
    'hd_wc_ie_plus_create_invoice'            => 1,                          // botão "Fatura" no pedido
    'hd_wc_ie_plus_send_invoice'              => 1,                          // manda a fatura por e-mail ao cliente
    'hd_wc_ie_plus_create_simplified_invoice' => 0,
    'hd_wc_ie_plus_product_code'              => 'sku',
    'hd_wc_ie_plus_document_entity'           => 'company',
] as $k => $v) {
    update_option($k, $v);
}
echo "opções ok (IVA6 = {$iva6->id})\n";
