<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php helper('modelos'); $modelos = villaverde_modelos(); ?>

<!-- HERO -->
<section class="relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-villa-greenSoft via-white to-white"></div>

    <!-- decorative shapes -->
    <div class="absolute -top-24 -right-24 h-64 w-64 rounded-full bg-villa-green/10 blur-2xl"></div>
    <div class="absolute top-28 -left-24 h-64 w-64 rounded-full bg-villa-green/10 blur-2xl"></div>

    <div class="relative max-w-6xl mx-auto px-4 py-14">
        <div class="grid lg:grid-cols-2 gap-10 items-center">

            <div>
        <span class="inline-flex items-center gap-2 text-xs font-semibold text-villa-green bg-white border border-villa-green/25 px-3 py-1 rounded-full">
          • Proyecto residencial • Atención inmediata
        </span>

                <h1 class="mt-4 text-4xl md:text-5xl font-extrabold tracking-tight text-villa-dark">
                    Un hogar que se siente bien desde el primer día.
                </h1>

                <p class="mt-4 text-slate-700 leading-relaxed">
                    Modelos con distribución inteligente, entorno tranquilo y asesoría clara para que tomes una decisión segura.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="#modelos" class="btn-primary">Ver modelos</a>
                    <a target="_blank" href="https://wa.me/50376836070" class="btn-secondary">Cotizar por WhatsApp</a>
                </div>

                <div class="mt-8 grid grid-cols-2 sm:grid-cols-3 gap-3 text-sm">
                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                        <div class="text-xs text-slate-500">Beneficio</div>
                        <div class="font-bold text-villa-dark">Acceso controlado</div>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                        <div class="text-xs text-slate-500">Ambiente</div>
                        <div class="font-bold text-villa-dark">Áreas verdes</div>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                        <div class="text-xs text-slate-500">Soporte</div>
                        <div class="font-bold text-villa-dark">Asesoría</div>
                    </div>
                </div>
            </div>

            <!-- FORM CARD -->
            <div id="contacto" class="card card-accent p-8">
                <h2 class="text-xl font-bold text-villa-dark">Solicita información</h2>
                <p class="text-slate-600 text-sm mt-2">Te orientamos con disponibilidad, requisitos y proceso.</p>

                <form class="mt-6 grid gap-3">
                    <input class="input" placeholder="Nombre completo">
                    <input class="input" placeholder="Teléfono / WhatsApp">
                    <input class="input" placeholder="Correo (opcional)">
                    <textarea class="textarea" rows="4" placeholder="Mensaje"></textarea>

                    <button type="button" class="btn-primary w-full">Enviar</button>

                    <p class="text-xs text-slate-500">
                        También puedes escribirnos directo:
                        <a class="link" target="_blank" href="https://wa.me/50376836070">WhatsApp</a>
                    </p>
                </form>
            </div>

        </div>
    </div>
</section>

<!-- MODELOS -->
<section id="modelos" class="max-w-6xl mx-auto px-4 py-12">
    <div class="flex items-end justify-between gap-4">
        <div>
            <h2 class="text-3xl font-extrabold tracking-tight text-villa-dark">Modelos</h2>
            <p class="text-slate-600 mt-2">Elige el modelo ideal y revisa su brochure en PDF.</p>
        </div>
        <a href="<?= base_url('modelos') ?>" class="hidden sm:inline-flex text-sm font-semibold underline hover:text-villa-green">
            Ver todos
        </a>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mt-8">
        <?php foreach ($modelos as $m): ?>
            <article class="card card-accent p-5">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-lg font-bold text-villa-dark"><?= esc($m['nombre']) ?></h3>
                    <span class="badge"><?= esc($m['tag']) ?></span>
                </div>

                <p class="text-sm text-slate-600 mt-2"><?= esc($m['descripcion']) ?></p>

                <div class="mt-4 grid grid-cols-3 gap-2 text-xs text-slate-600">
                    <div class="rounded-xl border border-slate-200 p-2 text-center">
                        <div class="font-bold text-slate-900"><?= esc($m['habitaciones']) ?></div>Hab.
                    </div>
                    <div class="rounded-xl border border-slate-200 p-2 text-center">
                        <div class="font-bold text-slate-900"><?= esc($m['banos']) ?></div>Baños
                    </div>
                    <div class="rounded-xl border border-slate-200 p-2 text-center">
                        <div class="font-bold text-slate-900"><?= esc($m['parqueos']) ?></div>Parq.
                    </div>
                </div>

                <div class="mt-4">
                    <div class="text-xs text-slate-500">Precio</div>
                    <div class="text-lg font-extrabold text-villa-green"><?= esc($m['precio']) ?></div>
                </div>

                <div class="mt-4 flex gap-2">
                    <a class="btn-primary flex-1" href="<?= base_url('modelo/' . $m['slug']) ?>">Ver detalle</a>
                    <?php if (!empty($m['brochure'])): ?>
                        <a class="btn-secondary" target="_blank" href="<?= base_url($m['brochure']) ?>">PDF</a>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<!-- AMENIDADES -->
<section id="amenidades" class="bg-villa-greenSoft/60 border-y border-villa-green/10">
    <div class="max-w-6xl mx-auto px-4 py-12">
        <h2 class="text-3xl font-extrabold tracking-tight text-villa-dark">Amenidades</h2>
        <p class="text-slate-700 mt-2">Un entorno pensado para vivir con tranquilidad.</p>

        <?php
        $amenidades = [
            ['title' => 'Acceso controlado', 'desc' => 'Ingreso seguro para residentes y visitas.'],
            ['title' => 'Áreas verdes', 'desc' => 'Espacios para caminar y disfrutar en familia.'],
            ['title' => 'Parqueo', 'desc' => 'Comodidad para tu día a día.'],
            ['title' => 'Asesoría', 'desc' => 'Te acompañamos en todo el proceso de compra.'],
        ];
        ?>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-8 text-sm">
            <?php foreach ($amenidades as $a): ?>
                <div class="card card-accent p-5">
                    <span class="badge">Villa Verde</span>
                    <h3 class="mt-3 font-bold text-villa-dark"><?= esc($a['title']) ?></h3>
                    <p class="mt-2 text-slate-600"><?= esc($a['desc']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- REQUISITOS -->
<section id="requisitos" class="max-w-6xl mx-auto px-4 py-12">
    <h2 class="text-3xl font-extrabold tracking-tight text-villa-dark">Requisitos</h2>
    <p class="text-slate-600 mt-2">Te guiamos según tu perfil. Lista general (se ajusta con el banco).</p>

    <div class="grid md:grid-cols-3 gap-6 mt-8">
        <div class="card card-accent p-6">
            <h3 class="font-bold text-villa-dark">Empleados</h3>
            <ul class="mt-3 text-sm text-slate-600 space-y-2 list-disc pl-5">
                <li>DUI / NIT</li>
                <li>Constancia salarial</li>
                <li>AFP (según banco)</li>
                <li>Estado de cuenta</li>
            </ul>
        </div>
        <div class="card card-accent p-6">
            <h3 class="font-bold text-villa-dark">Independientes</h3>
            <ul class="mt-3 text-sm text-slate-600 space-y-2 list-disc pl-5">
                <li>DUI / NIT</li>
                <li>Declaraciones</li>
                <li>Estados de cuenta</li>
                <li>Registro IVA (si aplica)</li>
            </ul>
        </div>
        <div class="card card-accent p-6">
            <h3 class="font-bold text-villa-dark">Exterior</h3>
            <ul class="mt-3 text-sm text-slate-600 space-y-2 list-disc pl-5">
                <li>Pasaporte/DUI</li>
                <li>Comprobantes de ingreso</li>
                <li>Estados de cuenta</li>
                <li>Referencia laboral</li>
            </ul>
        </div>
    </div>

    <div class="mt-8 flex flex-wrap gap-3">
        <a target="_blank" href="https://wa.me/50376836070" class="btn-primary">Consultar requisitos</a>
        <a href="#contacto" class="btn-secondary">Solicitar asesoría</a>
    </div>
</section>

<?= $this->endSection() ?>
