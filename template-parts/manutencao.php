<?php
/**
 * Tela de manutenção (inc/manutencao.php). Página única nos dois idiomas, sem menu,
 * sem links internos e sem wp_head(), pra não revelar nada do site em construção.
 */
if (!defined('ABSPATH')) exit;
$img = NEBLINA_URI . '/assets/images';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Neblina Editorial</title>
    <link rel="icon" href="<?php echo esc_url($img . '/favicon/favicon.ico'); ?>" sizes="any">
    <link rel="apple-touch-icon" href="<?php echo esc_url($img . '/favicon/apple-touch-icon.png'); ?>">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@500&family=DM+Sans:wght@400;500&display=swap">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            position: relative; display: flex; flex-direction: column; justify-content: space-between; gap: 56px;
            min-height: 100vh; min-height: 100svh; margin: 0; padding: clamp(24px, 5vw, 64px); overflow-x: hidden;
            background: #f9f1ea; color: #222221; font: 400 17px/1.6 'DM Sans', Arial, sans-serif;
        }
        .logo { display: block; width: clamp(150px, 16vw, 210px); height: auto; }
        h1, h2 { margin: 0; color: #020201; font-family: 'Manrope', Arial, sans-serif; font-weight: 500; letter-spacing: -.045em; line-height: 1.05; }
        h1 { font-size: clamp(40px, 8vw, 104px); }
        h2 { font-size: clamp(24px, 3.4vw, 44px); letter-spacing: -.035em; }
        p { margin: 14px 0 0; color: #645b55; }
        .pt { margin-top: clamp(32px, 5vw, 56px); padding-top: clamp(24px, 3vw, 36px); border-top: 1px solid #cec2b8; }
        footer { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px 32px; color: #645b55; font-size: 14px; }
        a { display: inline-block; padding: 10px 0; margin: -10px 0; color: #020201; text-underline-offset: 5px; }
        a:focus-visible { outline: 3px solid #020201; outline-offset: 4px; }
    </style>
</head>
<body>
    <header><img class="logo" src="<?php echo esc_url($img . '/brand/logo-dark.png'); ?>" alt="Neblina Editorial"></header>
    <main>
        <h1>Sitio en mantenimiento.</h1>
        <p>Estamos preparando novedades. Volvemos pronto.</p>
        <div class="pt" lang="pt-BR">
            <h2>Site em manutenção.</h2>
            <p>Estamos preparando novidades. Voltamos em breve.</p>
        </div>
    </main>
    <footer>
        <span>© <?php echo esc_html(wp_date('Y')); ?> Neblina Editorial</span>
        <a href="https://www.instagram.com/neblinaeditorial/" target="_blank" rel="noopener noreferrer">Instagram</a>
    </footer>
</body>
</html>
