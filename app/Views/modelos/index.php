<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="bg-villa-greenSoft/50 border-b border-villa-green/10">
    <div class="max-w-6xl mx-auto px-4 py-10">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <span class="badge">Modelos disponibles</span>
                <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-villa-dark">Modelos de vivienda</h1>
                <p class="text-slate-700 mt-2">Explora cada modelo y descarga su brochure.</p>
            </div>
            <a href="<?= base_url('/') ?>" class="btn-secondary">Volver al inicio</a>
        </div>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 py-12">
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($modelos as $m): ?>
            <article class="card card-accent p-5">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-lg font-bold text-villa-dark"><?= esc($m['nombre']) ?></h2>
                    <span class="badge"><?= esc($m['tag']) ?></span>
                </div>

                <p class="text-sm text-slate-600 mt-2"><?= esc($m['descripcion']) ?></p>

                <div class="mt-4 grid grid-cols-2 gap-2 text-sm text-slate-700">
                    <div class="rounded-xl border border-slate-200 p-3">
                        <div class="text-xs text-slate-500">Construcción</div>
                        <div class="font-bold"><?= esc($m['area_construccion']) ?></div>
                    </div>
                    <div class="rounded-xl border border-slate-200 p-3">
                        <div class="text-xs text-slate-500">Terreno</div>
                        <div class="font-bold"><?= esc($m['terreno']) ?></div>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="text-xs text-slate-500">Precio</div>
                    <div class="text-xl font-extrabold text-villa-green"><?= esc($m['precio']) ?></div>
                </div>

                <div class="mt-4 flex gap-2">
                    <a href="<?= base_url('modelo/' . $m['slug']) ?>" class="btn-primary flex-1">Detalle</a>
                    <a target="_blank"
                       href="https://wa.me/50376836070?text=<?= rawurlencode($m['cta_whatsapp_text']) ?>"
                       class="btn-secondary">
                        WhatsApp
                    </a>
                </div>

                <?php if (!empty($m['brochure'])): ?>
                    <a target="_blank"
                       href="<?= base_url($m['brochure']) ?>"
                       class="mt-3 inline-flex text-sm font-semibold text-villa-green hover:underline">
                        Descargar brochure (PDF)
                    </a>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?= $this->endSection() ?>
