<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @minhtriet/mt-card.html.twig */
class __TwigTemplate_48866ac5c2722183d0f4025b3697f15b extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        $this->sandbox = $env->getExtension(SandboxExtension::class)->getChecker();
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<article class=\"card product h-100\">
  ";
        // line 2
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "off", [], "any", false, false, true, 2)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<span class=\"sale\">-";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "off", [], "any", false, false, true, 2), "html", null, true);
            yield "%</span>";
        }
        // line 3
        yield "  <button type=\"button\" class=\"btn heart\" data-wish=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "id", [], "any", false, false, true, 3), "html", null, true);
        yield "\" aria-label=\"Thêm vào yêu thích\"><i class=\"bi bi-heart\"></i></button>
  <a href=\"";
        // line 4
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "url", [], "any", false, false, true, 4), "html", null, true);
        yield "\" tabindex=\"-1\" aria-hidden=\"true\">";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "images", [], "any", false, false, true, 4)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<img src=\"";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, Twig\Extension\CoreExtension::first($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "images", [], "any", false, false, true, 4)), "html", null, true);
            yield "\" alt=\"\" loading=\"lazy\">";
        }
        yield "</a>
  <div class=\"card-body d-flex flex-column\">
    <h3 class=\"name\"><a href=\"";
        // line 6
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "url", [], "any", false, false, true, 6), "html", null, true);
        yield "\">";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "name", [], "any", false, false, true, 6), "html", null, true);
        yield "</a></h3>
    <div class=\"d-flex justify-content-between align-items-end mt-auto gap-1\">
      <div><span class=\"price\">";
        // line 8
        yield (string) (((null === CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "price", [], "any", false, false, true, 8))) ? ("Liên hệ") : ($this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "price", [], "any", false, false, true, 8), 0, ",", ".") . "đ"), "html", null, true)));
        yield "</span>";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "off", [], "any", false, false, true, 8)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " <s class=\"old\">";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "old", [], "any", false, false, true, 8), 0, ",", "."), "html", null, true);
            yield "đ</s>";
        }
        yield "</div>
      ";
        // line 9
        if ( !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "price", [], "any", false, false, true, 9))) {
            yield "<button type=\"button\" class=\"btn btn-primary cart\" data-add=\"";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "id", [], "any", false, false, true, 9), "html", null, true);
            yield "\" aria-label=\"Thêm ";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "name", [], "any", false, false, true, 9), "html", null, true);
            yield " vào giỏ\"><i class=\"bi bi-cart3\"></i></button>
      ";
        } else {
            // line 10
            yield "<a class=\"btn btn-primary cart\" href=\"";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "url", [], "any", false, false, true, 10), "html", null, true);
            yield "\" aria-label=\"Xem ";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "name", [], "any", false, false, true, 10), "html", null, true);
            yield "\"><i class=\"bi bi-chat-dots\"></i></a>";
        }
        // line 11
        yield "    </div>
    <div class=\"si\"><span>Giá sỉ: <strong>Liên hệ</strong></span><a class=\"zl\" href=\"";
        // line 12
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "zalo_url", [], "any", false, false, true, 12), "html", null, true);
        yield "\" target=\"_blank\" rel=\"noopener\" data-zalo=\"Chào ";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "name", [], "any", false, false, true, 12), "html", null, true);
        yield ", tôi muốn hỏi giá sỉ: ";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "ma", [], "any", false, false, true, 12), "html", null, true);
        yield " ";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "name", [], "any", false, false, true, 12), "html", null, true);
        yield "\" aria-label=\"Hỏi giá sỉ ";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "name", [], "any", false, false, true, 12), "html", null, true);
        yield " qua Zalo\">Zalo</a></div>
  </div>
</article>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["p", "shop"]);        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@minhtriet/mt-card.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  106 => 12,  103 => 11,  96 => 10,  87 => 9,  77 => 8,  70 => 6,  59 => 4,  54 => 3,  48 => 2,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "@minhtriet/mt-card.html.twig", $this->getSourcePath(...));
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["if" => 2];
        static $filters = ["escape" => 2, "first" => 4, "number_format" => 8];
        static $functions = [];
        static $tests = [];

        try {
            $this->sandbox->checkSecurity(
                [0 => "if"],
                [0 => "escape", 1 => "first", 2 => "number_format"],
                [],
                [],
                $this->source
            );
        } catch (SecurityError $e) {
            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            } elseif ($e instanceof SecurityNotAllowedTestError && isset($tests[$e->getTestName()])) {
                $e->setTemplateLine($tests[$e->getTestName()]);
            }

            throw $e;
        }

    }
}
