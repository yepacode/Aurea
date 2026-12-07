<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * SEO de captación: arregla el hub de la marca MIRACLE (367 productos, el grueso
 * del catálogo) y rellena metas de las CATEGORÍAS top con intención de compra.
 *
 * Contexto (auditoría GSC dic-2026): la demanda real de búsqueda vive en los
 * tipos de producto ("pestañas", "decoración de uñas", "brocas"…), no en la
 * marca "Miracle" (término genérico, sin demanda de marca). Las categorías son
 * las páginas-hub que concentran ese tráfico, pero no tenían meta propia (no hay
 * comando que las rellene, a diferencia de los productos con seo:autofill /
 * products:seo-rewrite). Esta migración las dota de meta_title/description/
 * focus_keyword orientados a Colombia y a la compra.
 *
 * Conservador e idempotente: SOLO rellena campos vacíos (no pisa SEO ya curado,
 * p. ej. la categoría "esmaltes" que ya es hub). Para Miracle corrige además la
 * descripción placeholder equivocada ("ingredientes amazónicos…").
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── 1) Hub de marca MIRACLE ──────────────────────────────────────────
        $miracle = DB::table('brands')->where('slug', 'miracle')->first();
        if ($miracle) {
            $upd = [];
            if (empty($miracle->meta_title)) {
                $upd['meta_title'] = 'Productos Miracle — insumos de uñas y belleza | Belleza Áurea';
            }
            if (empty($miracle->meta_description)) {
                $upd['meta_description'] = 'Catálogo Miracle en Colombia: esmaltes semipermanentes, insumos de uñas, pestañas y herramientas profesionales. Precios al por mayor y al detal, envío a todo el país.';
            }
            // La short_description traía un placeholder equivocado
            // ("ingredientes amazónicos de comercio justo") que no corresponde a
            // una marca de insumos de uñas. Se corrige si está vacía o es ese texto.
            if (empty($miracle->short_description) || stripos((string) $miracle->short_description, 'amaz') !== false) {
                $upd['short_description'] = 'Insumos profesionales de uñas, pestañas y belleza. El catálogo más amplio de Belleza Áurea, con envío a toda Colombia.';
            }
            if (! empty($upd)) {
                $upd['updated_at'] = now();
                DB::table('brands')->where('id', $miracle->id)->update($upd);
            }
        }

        // ── 2) Categorías top (buyer-intent, Colombia) ───────────────────────
        // [slug => [meta_title, meta_description, focus_keyword]]
        $cats = [
            'pestanas' => [
                'Pestañas postizas y extensiones — insumos | Belleza Áurea',
                'Pestañas postizas, de fibra, extensiones, pegantes y cinta micropore. Insumos profesionales para lashistas con envío a toda Colombia.',
                'pestañas postizas',
            ],
            'decoracion' => [
                'Decoración de uñas: pedrería, stickers y más | Belleza Áurea',
                'Todo para decorar uñas: pedrería, stickers, foil, glitter, moños 3D y apliques. Insumos profesionales con envío a toda Colombia.',
                'decoración de uñas',
            ],
            'peluqueria' => [
                'Insumos de peluquería profesional | Belleza Áurea',
                'Insumos y accesorios de peluquería: capas, pinzas, clips y más. Calidad profesional con envío a toda Colombia.',
                'insumos de peluquería',
            ],
            'unas' => [
                'Insumos para uñas profesionales | Belleza Áurea',
                'Tips, moldes, gel, polygel y todo para uñas acrílicas y semipermanentes. Insumos profesionales con envío a toda Colombia.',
                'insumos para uñas',
            ],
            'herramientas-manuales' => [
                'Herramientas de manicura y pedicura | Belleza Áurea',
                'Alicates, cortaúñas, empujadores y herramientas de manicura y pedicura profesional. Envío a toda Colombia.',
                'herramientas de manicura',
            ],
            'pinceleria' => [
                'Pinceles para uñas y maquillaje | Belleza Áurea',
                'Pinceles profesionales para decoración de uñas, acrílico, gel y maquillaje. Insumos de calidad con envío a toda Colombia.',
                'pinceles para uñas',
            ],
            'equipos-electricos' => [
                'Equipos eléctricos de manicura y belleza | Belleza Áurea',
                'Tornos, lámparas UV/LED, pulidores y equipos eléctricos profesionales para uñas y belleza. Envío a toda Colombia.',
                'equipos de manicura',
            ],
            'brocas' => [
                'Brocas para torno de uñas | Belleza Áurea',
                'Brocas de tungsteno, cerámica y lija para torno de manicura y pedicura. Insumos profesionales con envío a toda Colombia.',
                'brocas para uñas',
            ],
            'rostro-y-piel' => [
                'Cuidado de rostro y piel | Belleza Áurea',
                'Productos para el cuidado facial y de la piel: limpieza, hidratación y más. Cosmética profesional con envío a toda Colombia.',
                'cuidado de la piel',
            ],
            'cepillos' => [
                'Cepillos de belleza y peluquería | Belleza Áurea',
                'Cepillos para cabello, limpieza facial y manicura. Insumos profesionales de belleza con envío a toda Colombia.',
                'cepillos de belleza',
            ],
            'construccion-y-esculpido' => [
                'Construcción y esculpido de uñas | Belleza Áurea',
                'Acrílicos, gel de construcción, polygel y moldes para esculpir uñas. Insumos profesionales con envío a toda Colombia.',
                'esculpido de uñas',
            ],
            'preparadores-y-finalizadores' => [
                'Preparadores y finalizadores de uñas | Belleza Áurea',
                'Primers, deshidratadores, base y top coat y brillos finalizadores para uñas. Insumos profesionales con envío a toda Colombia.',
                'preparadores de uñas',
            ],
            'limas' => [
                'Limas y pulidores para uñas | Belleza Áurea',
                'Limas, bloques pulidores y buffers para manicura profesional. Insumos de calidad con envío a toda Colombia.',
                'limas para uñas',
            ],
            'remocion-y-mantenimiento' => [
                'Removedores y mantenimiento de uñas | Belleza Áurea',
                'Removedores, acetona, papel aluminio y productos para retirar esmalte semipermanente. Envío a toda Colombia.',
                'removedor de esmalte',
            ],
            'tijeras' => [
                'Tijeras profesionales de belleza | Belleza Áurea',
                'Tijeras de peluquería, manicura y cutícula de corte preciso. Herramientas profesionales con envío a toda Colombia.',
                'tijeras profesionales',
            ],
            'gorros' => [
                'Gorros y accesorios de belleza | Belleza Áurea',
                'Gorros de satín, térmicos y accesorios para el cuidado del cabello. Insumos de belleza con envío a toda Colombia.',
                'gorros de satín',
            ],
        ];

        foreach ($cats as $slug => [$title, $desc, $fk]) {
            $cat = DB::table('categories')->where('slug', $slug)->first();
            if (! $cat) {
                continue;
            }
            $upd = [];
            if (empty($cat->meta_title)) {
                $upd['meta_title'] = $title;
            }
            if (empty($cat->meta_description)) {
                $upd['meta_description'] = $desc;
            }
            if (empty($cat->focus_keyword)) {
                $upd['focus_keyword'] = $fk;
            }
            if (! empty($upd)) {
                $upd['updated_at'] = now();
                DB::table('categories')->where('id', $cat->id)->update($upd);
            }
        }
    }

    public function down(): void
    {
        // Contenido/SEO: no se revierte automáticamente (no se guardan previos).
    }
};
