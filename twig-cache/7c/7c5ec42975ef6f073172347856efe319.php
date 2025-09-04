<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* global/index.html */
class __TwigTemplate_e2c831392d46baee0b6f5184e0f7a967 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'main' => [$this, 'block_main'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<!doctype html>
<html lang=\"en\">

    <head>
        <title>Sajt</title> 
        <meta charset=\"utf-8\">
    </head>

    <body> 
        <header>
            Zagalvlje
        </header> 
        <main> 
            ";
        // line 14
        yield from $this->unwrap()->yieldBlock('main', $context, $blocks);
        // line 16
        yield "        </main>
    </body>

</html>";
        yield from [];
    }

    // line 14
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_main(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "  
            ";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "global/index.html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  68 => 14,  60 => 16,  58 => 14,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "global/index.html", "C:\\xampp\\htdocs\\Views\\global\\index.html");
    }
}
