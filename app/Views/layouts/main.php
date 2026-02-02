<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= esc($title ?? 'Residencial Villa Verde') ?></title>
    <link rel="stylesheet" href="<?= base_url('/assets/css/app.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body class="bg-white text-villa-dark">
<header class="sticky top-0 z-50 border-b border-slate-200 bg-white/85 backdrop-blur">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
        <a class="flex items-center gap-3" href="<?= base_url('/') ?>">
            <img
                    src="<?= base_url('/assets/img/logo-villaverde.png') ?>"
                    alt="Residencial Villa Verde"
                    class="h-10 w-auto"
                    loading="eager"
            >
            <div class="hidden sm:block leading-tight">
                <div class="font-extrabold tracking-tight text-base">Residencial Villa Verde</div>
                <div class="text-xs text-slate-500">Viviendas • Seguridad • Comunidad</div>
            </div>
        </a>

        <nav class="hidden md:flex items-center gap-6 text-sm text-slate-700">
            <a class="hover:text-villa-green transition" href="<?= base_url('/#modelos') ?>">Modelos</a>
            <a class="hover:text-villa-green transition" href="<?= base_url('/#amenidades') ?>">Amenidades</a>
            <a class="hover:text-villa-green transition" href="<?= base_url('/#requisitos') ?>">Requisitos</a>
            <a class="hover:text-villa-green transition" href="<?= base_url('/#contacto') ?>">Contacto</a>

            <a class="btn-primary" target="_blank" href="https://wa.me/50376836070">
                WhatsApp
            </a>
        </nav>

        <a class="md:hidden btn-primary" target="_blank" href="https://wa.me/50376836070">
            WhatsApp
        </a>
    </div>
</header>

<main>
    <?= $this->renderSection('content') ?>
</main>

<!-- Floating WhatsApp -->
<a target="_blank" href="https://wa.me/50376836070" class="fixed bottom-5 right-5 z-50 btn-primary shadow-lg flex items-center gap-2">
    <i class="fa-brands fa-whatsapp text-lg"></i>
    <span class="hidden sm:inline">WhatsApp</span>
</a>



<footer class="border-t border-slate-200 mt-16 bg-slate-50">
    <div class="max-w-6xl mx-auto px-4 py-10 text-sm text-slate-600">
        <div class="grid sm:grid-cols-3 gap-6">
            <div>
                <div class="font-bold text-villa-dark">Residencial Villa Verde</div>
                <p class="mt-2 text-slate-600 text-sm">
                    Información clara y asesoría para ayudarte a elegir tu nuevo hogar.
                </p>
            </div>
            <div>
                <div class="font-bold text-villa-dark">Navegación</div>
                <ul class="mt-2 space-y-1">
                    <li><a class="link" href="<?= base_url('/#modelos') ?>">Modelos</a></li>
                    <li><a class="link" href="<?= base_url('/#amenidades') ?>">Amenidades</a></li>
                    <li><a class="link" href="<?= base_url('/#requisitos') ?>">Requisitos</a></li>
                    <li><a class="link" href="<?= base_url('/#contacto') ?>">Contacto</a></li>
                </ul>
            </div>
            <div>
                <div class="font-bold text-villa-dark">Contacto</div>
                <p class="mt-2 text-sm">
                    WhatsApp:
                    <a class="link" target="_blank" href="https://wa.me/50376836070">+503 7683-6070</a>
                </p>
                <p class="mt-3 text-xs text-slate-500">
                    © <?= date('Y') ?> Residencial Villa Verde. Todos los derechos reservados.
                </p>
            </div>
        </div>
    </div>
</footer>
</body>
</html>
