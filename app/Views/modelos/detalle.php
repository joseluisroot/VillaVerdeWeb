<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="max-w-5xl mx-auto px-4 py-12">
    <div class="flex items-center justify-between gap-4">
        <a href="<?= base_url('modelos') ?>" class="text-sm text-slate-600 hover:text-villa-green hover:underline">
            ← Volver a modelos
        </a>
        <a href="<?= base_url('/') ?>" class="text-sm font-semibold underline hover:text-villa-green">Inicio</a>
    </div>

    <div class="mt-6 grid lg:grid-cols-2 gap-10">
        <div class="rounded-3xl border border-slate-200 bg-gradient-to-b from-slate-50 to-white overflow-hidden">
            <div class="h-80 flex items-center justify-center">
                <span class="text-slate-400">Imagen / Render del modelo</span>
            </div>

            <div class="p-6 border-t border-slate-200 bg-white">
                <div class="text-xs text-slate-500">Precio desde</div>
                <div class="text-3xl font-extrabold text-villa-green"><?= esc($modelo['precio']) ?></div>
            </div>
        </div>

        <div>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h1 class="text-4xl font-extrabold tracking-tight"><?= esc($modelo['nombre']) ?></h1>
                    <p class="mt-2 text-slate-600"><?= esc($modelo['descripcion']) ?></p>
                </div>
                <span class="badge"><?= esc($modelo['tag']) ?></span>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-4 text-sm">
                <div class="rounded-2xl border border-slate-200 p-4">
                    <div class="text-slate-500">Habitaciones</div>
                    <div class="font-extrabold text-lg"><?= esc($modelo['habitaciones']) ?></div>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <div class="text-slate-500">Baños</div>
                    <div class="font-extrabold text-lg"><?= esc($modelo['banos']) ?></div>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <div class="text-slate-500">Parqueos</div>
                    <div class="font-extrabold text-lg"><?= esc($modelo['parqueos']) ?></div>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <div class="text-slate-500">Construcción</div>
                    <div class="font-extrabold text-lg"><?= esc($modelo['area_construccion']) ?></div>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4 col-span-2">
                    <div class="text-slate-500">Terreno</div>
                    <div class="font-extrabold text-lg"><?= esc($modelo['terreno']) ?></div>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <a target="_blank"
                   href="https://wa.me/50376836070?text=<?= rawurlencode($modelo['cta_whatsapp_text']) ?>"
                   class="btn-primary">
                    Cotizar por WhatsApp
                </a>

                <a href="<?= base_url('/#contacto') ?>" class="btn-secondary">
                    Solicitar info
                </a>

                <?php if (!empty($modelo['brochure'])): ?>
                    <a target="_blank" href="<?= base_url($modelo['brochure']) ?>" class="btn-secondary">
                        Ver brochure (PDF)
                    </a>
                <?php endif; ?>
            </div>

            <div class="mt-10 rounded-3xl border border-slate-200 p-6 bg-white">
                <h2 class="text-lg font-bold">¿Qué sigue?</h2>
                <p class="text-slate-600 mt-2 text-sm">
                    Escríbenos y te guiamos con requisitos, financiamiento y disponibilidad.
                </p>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
