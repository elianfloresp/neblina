<?php
/**
 * Tela de manutenção — esconde o site inteiro de quem não é da equipe.
 *
 * Ligar:    no wp-config.php, define('NEBLINA_MANUTENCAO', 'uma-chave-longa-e-aleatória');
 * Desligar: apagar a linha.
 *
 * Vê o site normal quem está logado no WordPress ou abriu o link de acesso uma vez:
 *   https://dominio/?acesso=CHAVE   (vale 30 dias no navegador; trocar a chave derruba todos)
 *
 * O painel (/wp-admin/) e os avisos de pagamento (wc-api) continuam funcionando.
 */

if (!defined('ABSPATH')) exit;

const NEBLINA_COOKIE_ACESSO = 'neblina_acesso';

function neblina_manutencao_ligada() {
    return defined('NEBLINA_MANUTENCAO') && is_string(NEBLINA_MANUTENCAO) && NEBLINA_MANUTENCAO !== '';
}

function neblina_pode_ver_site() {
    if (!neblina_manutencao_ligada() || is_user_logged_in()) return true;
    $cookie = $_COOKIE[NEBLINA_COOKIE_ACESSO] ?? '';
    return is_string($cookie) && hash_equals(wp_hash(NEBLINA_MANUTENCAO), $cookie);
}

// Roda antes de tudo no site público: páginas, 404, feeds, sitemap e AJAX da loja.
add_action('template_redirect', function () {
    if (!neblina_manutencao_ligada()) return;
    nocache_headers();

    $chave = $_GET['acesso'] ?? '';
    if (is_string($chave) && $chave !== '' && hash_equals(NEBLINA_MANUTENCAO, $chave)) {
        setcookie(NEBLINA_COOKIE_ACESSO, wp_hash(NEBLINA_MANUTENCAO), [
            'expires'  => time() + 30 * DAY_IN_SECONDS,
            'path'     => COOKIEPATH ?: '/',
            'secure'   => is_ssl(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        wp_safe_redirect(remove_query_arg('acesso'));
        exit;
    }
    if (neblina_pode_ver_site()) return;

    status_header(503);
    header('Retry-After: 86400');
    header('X-Robots-Tag: noindex, nofollow');
    header('Content-Type: text/html; charset=UTF-8');
    require NEBLINA_DIR . '/template-parts/manutencao.php';
    exit;
}, PHP_INT_MIN);

// A API também mostraria livros, autores e produtos.
add_filter('rest_authentication_errors', function ($erro) {
    // $erro pode vir true: a API da loja do Woo se libera sozinha pra visitantes.
    if (is_wp_error($erro) || neblina_pode_ver_site()) return $erro;
    return new WP_Error('neblina_manutencao', 'Sitio en mantenimiento.', ['status' => 503]);
}, 20);
