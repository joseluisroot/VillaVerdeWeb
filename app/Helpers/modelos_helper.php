<?php

function villaverde_modelos(): array
{
    return [
        [
            'slug' => 'magnolia',
            'nombre' => 'Magnolia',
            'tag' => '1 planta',
            'descripcion' => 'Comodidad y funcionalidad para tu familia.',
            'habitaciones' => 3,
            'banos' => 2,
            'parqueos' => 2,
            'area_construccion' => '114 m²',
            'terreno' => '10 x 25 m',
            'precio' => '$249,900',
            'cta_whatsapp_text' => 'Hola, quiero información del modelo Magnolia',
            'brochure' => '/assets/docs/modelos/magnolia.pdf',
        ],
        [
            'slug' => 'magnolia-delux',
            'nombre' => 'Magnolia Delux',
            'tag' => 'Amplia',
            'descripcion' => 'Más amplitud y espacios pensados para crecer.',
            'habitaciones' => 4,
            'banos' => 3,
            'parqueos' => 2,
            'area_construccion' => '184 m²',
            'terreno' => '10 x 25 m',
            'precio' => '$289,900',
            'cta_whatsapp_text' => 'Hola, quiero información del modelo Magnolia Delux',
            'brochure' => '/assets/docs/modelos/magnolia-delux.pdf',
        ],
        [
            'slug' => 'azalea',
            'nombre' => 'Azalea',
            'tag' => 'Eficiente',
            'descripcion' => 'Diseño práctico y eficiente para el día a día.',
            'habitaciones' => 3,
            'banos' => 2,
            'parqueos' => 2,
            'area_construccion' => '98 m²',
            'terreno' => '10 x 25 m',
            'precio' => '$189,900',
            'cta_whatsapp_text' => 'Hola, quiero información del modelo Azalea',
            'brochure' => '/assets/docs/modelos/azalea.pdf',
        ],
        [
            'slug' => 'abelia',
            'nombre' => 'Abelia',
            'tag' => 'Accesible',
            'descripcion' => 'Una opción funcional y accesible.',
            'habitaciones' => 2,
            'banos' => 1,
            'parqueos' => 1,
            'area_construccion' => '87 m²',
            'terreno' => '10 x 20 m',
            'precio' => '$149,900',
            'cta_whatsapp_text' => 'Hola, quiero información del modelo Abelia',
            'brochure' => '/assets/docs/modelos/abelia.pdf',
        ],
    ];
}

function villaverde_modelo_por_slug(string $slug): ?array
{
    foreach (villaverde_modelos() as $m) {
        if ($m['slug'] === $slug) {
            return $m;
        }
    }
    return null;
}
