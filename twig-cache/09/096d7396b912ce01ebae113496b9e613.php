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

/* _global/index.html */
class __TwigTemplate_39c8d4d4d89dfdb30065081cc0b37972 extends Template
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
    <title>Online Knjižara</title> 
    <meta charset=\"utf-8\">
</head>

<body> 
    <header>
        <div class=\"banner\"> 
            <a href=\"/\" class=\"banner\"> 
                <h1>Online Knjižara</h1>
            </a>
        </div> 

        <nav id=\"main-menu\">
            <ul>
                <li><a href=\"/\">Početna</a></li>  
                <li><a href=\"/genres\">Žanrovi</a></li>  
                <li><a href=\"/profile\">Profil</a></li> 
                <li><a href=\"/contact\">Kontakt</a></li>  
                <li><a href=\"/log-out\">Odjava</a></li> 
            </ul>
        </nav>
    </header> 

    <main> 
        ";
        // line 29
        yield from $this->unwrap()->yieldBlock('main', $context, $blocks);
        // line 31
        yield "    </main>
</body>

</html>
";
        yield from [];
    }

    // line 29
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
        return "_global/index.html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  84 => 29,  75 => 31,  73 => 29,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "_global/index.html", "C:\\xamppp\\htdocs\\Projekat\\Views\\_global\\index.html");
    }
}
