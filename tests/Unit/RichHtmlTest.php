<?php

namespace Tests\Unit;

use App\Support\RichHtml;
use PHPUnit\Framework\TestCase;

class RichHtmlTest extends TestCase
{
    public function test_it_keeps_semantic_formatting_tables_and_images(): void
    {
        $html = <<<'HTML'
<article>
    <h2>Cartagena</h2>
    <p>Texto <strong>destacado</strong> y <em>énfasis</em>.</p>
    <ul><li>Primero</li></ul>
    <blockquote>Una cita</blockquote>
    <figure>
        <img src="https://cdn.example/playa.jpg" alt="Playa">
        <figcaption>La playa</figcaption>
    </figure>
    <table>
        <caption>Horario</caption>
        <thead><tr><th scope="col">Día</th></tr></thead>
        <tbody><tr><td colspan="1">Lunes</td></tr></tbody>
    </table>
    <p><a href="https://example.com/guia" title="Guía">enlace</a></p>
    <p><a href="/contacto">consulta</a></p>
    <p><img src="/images/tours/saona.jpg" alt="Saona" width="320" height="180"></p>
</article>
HTML;

        $clean = RichHtml::clean($html);

        $this->assertStringContainsString('<article>', $clean);
        $this->assertStringContainsString('<h2>Cartagena</h2>', $clean);
        $this->assertStringContainsString('<strong>destacado</strong>', $clean);
        $this->assertStringContainsString('<em>énfasis</em>', $clean);
        $this->assertStringContainsString('<ul><li>Primero</li></ul>', $clean);
        $this->assertStringContainsString('<blockquote>Una cita</blockquote>', $clean);
        $this->assertStringContainsString('<table>', $clean);
        $this->assertStringContainsString('<caption>Horario</caption>', $clean);
        $this->assertStringContainsString('scope="col"', $clean);
        $this->assertStringContainsString('colspan="1"', $clean);
        $this->assertStringContainsString('src="https://cdn.example/playa.jpg"', $clean);
        $this->assertStringContainsString('alt="Playa"', $clean);
        $this->assertStringContainsString('<figcaption>La playa</figcaption>', $clean);
        $this->assertStringContainsString('href="https://example.com/guia"', $clean);
        $this->assertStringContainsString('href="/contacto"', $clean);
        $this->assertStringContainsString('src="/images/tours/saona.jpg"', $clean);
    }

    public function test_it_drops_script_iframe_and_event_handlers(): void
    {
        $clean = RichHtml::clean(
            '<p onclick="alert(1)" onmouseover="alert(2)">Hola</p>'
            .'<script>alert(1)</script>'
            .'<iframe src="https://evil.test/embed"></iframe>'
            .'<img src="https://cdn.example/foto.jpg" onerror="alert(1)" alt="Foto">'
            .'<a href="javascript:alert(1)">pulsa</a>'
            .'<svg><script>alert(2)</script></svg>'
            .'<object data="https://evil.test/x"></object>'
        );

        $this->assertStringContainsString('<p>Hola</p>', $clean);
        $this->assertStringContainsString('src="https://cdn.example/foto.jpg"', $clean);
        $this->assertStringContainsString('>pulsa</a>', $clean);
        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('<iframe', $clean);
        $this->assertStringNotContainsString('<svg', $clean);
        $this->assertStringNotContainsString('<object', $clean);
        $this->assertStringNotContainsString('onerror', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('onmouseover', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringNotContainsString('alert(1)', $clean);
        $this->assertStringNotContainsString('alert(2)', $clean);
    }

    public function test_it_drops_data_and_id_attributes(): void
    {
        $clean = RichHtml::clean(
            '<p id="contenido">Texto</p>'
            .'<img src="data:text/html,<script>alert(1)</script>" alt="trampa">'
        );

        $this->assertStringContainsString('<p>Texto</p>', $clean);
        $this->assertStringNotContainsString('id=', $clean);
        $this->assertStringNotContainsString('data:', $clean);
        $this->assertStringNotContainsString('<script', $clean);
    }
}
