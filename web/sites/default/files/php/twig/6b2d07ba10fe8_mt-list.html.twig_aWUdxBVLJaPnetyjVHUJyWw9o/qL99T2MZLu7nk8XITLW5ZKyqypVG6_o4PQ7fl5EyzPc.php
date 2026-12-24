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

/* modules/custom/minhtriet/templates/mt-list.html.twig */
class __TwigTemplate_04e1de5d2f41cf971c635b39e4f3c07c extends Template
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
        yield "<div data-mt-page=\"category\">
<nav aria-label=\"Đường dẫn\"><ol class=\"breadcrumb\"><li class=\"breadcrumb-item\"><a href=\"";
        // line 2
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
        yield "\">Trang chủ</a></li><li class=\"breadcrumb-item active\" aria-current=\"page\"><span id=\"crumb\">";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "title", [], "any", false, false, true, 2), "html", null, true);
        yield "</span></li></ol></nav><div class=\"cat-banner mb-4\"><svg viewBox=\"0 0 1376 170\" preserveAspectRatio=\"none\" aria-hidden=\"true\"><path d=\"M1376 0v170H930c30-70 130-140 446-170z\" fill=\"#fdce01\"/><path d=\"M1376 24v146H985c40-62 150-118 391-146z\" fill=\"#ffe27a\"/></svg><div><h1 id=\"ten-dm\" class=\"fw-black mb-1\">";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "title", [], "any", false, false, true, 2), "html", null, true);
        yield "</h1><p class=\"mb-0\" id=\"mo-ta-dm\">";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "cat", [], "any", false, false, true, 2), "desc", [], "any", false, false, true, 2), "html", null, true);
        yield "</p></div><img src=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["assets"] ?? null), "html", null, true);
        yield "/cut-vpp.png\" alt=\"\"></div>
<div class=\"row g-4\"><aside class=\"col-lg-3 col-xxl-2\" style=\"min-width:min(100%,262px)\"><div class=\"offcanvas-lg offcanvas-start\" tabindex=\"-1\" id=\"loc\" aria-labelledby=\"loc-t\"><div class=\"offcanvas-header\"><h2 class=\"offcanvas-title h5\" id=\"loc-t\">Bộ lọc</h2><button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"offcanvas\" data-bs-target=\"#loc\" aria-label=\"Đóng\"></button></div><div class=\"offcanvas-body d-block box-lg\"><div class=\"d-flex justify-content-between align-items-center mb-1\"><strong class=\"fs-5 d-none d-lg-inline\">Bộ lọc</strong><button type=\"button\" class=\"btn btn-link px-0\" data-clear>Xoá lọc</button></div><form id=\"bo-loc\"></form></div></div></aside>
<section class=\"col\" id=\"ket-qua\" style=\"scroll-margin-top:60px;min-width:0\"><div class=\"d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3\"><span class=\"fs-5\" aria-live=\"polite\"><strong id=\"tong\">";
        // line 4
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "products", [], "any", false, false, true, 4)), "html", null, true);
        yield "</strong> sản phẩm</span><div class=\"d-flex gap-2\"><button class=\"btn btn-outline-primary d-lg-none\" type=\"button\" data-bs-toggle=\"offcanvas\" data-bs-target=\"#loc\" aria-controls=\"loc\"><i class=\"bi bi-sliders\"></i>Bộ lọc</button><select class=\"form-select w-auto\" id=\"sap-xep\" aria-label=\"Sắp xếp\"><option value=\"hot\">Bán chạy nhất</option><option value=\"asc\">Giá thấp đến cao</option><option value=\"desc\">Giá cao đến thấp</option><option value=\"off\">Giảm giá nhiều</option></select></div></div>
<div class=\"d-flex flex-wrap gap-2 mb-3\" id=\"chips\"></div><div class=\"row row-cols-2 row-cols-md-3 row-cols-xxl-4 g-3\" id=\"ds\">";
        // line 5
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::slice($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "products", [], "any", false, false, true, 5), 0, 12));
        foreach ($context['_seq'] as $context["_key"] => $context["p"]) {
            yield "<div class=\"col\">";
            yield from $this->load("@minhtriet/mt-card.html.twig", 5)->unwrap()->yield(CoreExtension::toArray(["p" => $context["p"]]));
            yield "</div>";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['p'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        yield "</div>
<div class=\"text-center border rounded-4 p-5\" id=\"trong\" hidden><h2 class=\"h4\">Không có sản phẩm phù hợp</h2><p>Bỏ bớt điều kiện lọc, hoặc nhắn Zalo để cửa hàng tìm giúp.</p><button type=\"button\" class=\"btn btn-primary\" data-clear>Xoá bộ lọc</button> <a class=\"btn btn-outline-primary\" href=\"";
        // line 6
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
        yield "\">Xem tất cả sản phẩm</a></div>
<nav class=\"mt-4\" aria-label=\"Phân trang\"><ul class=\"pagination justify-content-center\" id=\"phan-trang\"></ul></nav>
<div class=\"soft p-4 mt-4 d-flex flex-wrap justify-content-between align-items-center gap-3\"><span><strong>Chưa thấy món cần mua?</strong> Gửi tên hoặc hình sản phẩm, cửa hàng báo giá qua Zalo.</span><a class=\"btn btn-zalo \" href=\"";
        // line 8
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "zalo_url", [], "any", false, false, true, 8), "html", null, true);
        yield "\" target=\"_blank\" rel=\"noopener\">Hỏi hàng qua Zalo</a></div></section></div>
</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["data", "assets", "shop"]);        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "modules/custom/minhtriet/templates/mt-list.html.twig";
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
        return array (  84 => 8,  79 => 6,  65 => 5,  61 => 4,  48 => 2,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "modules/custom/minhtriet/templates/mt-list.html.twig", $this->getSourcePath(...));
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["for" => 5, "include" => 5];
        static $filters = ["escape" => 2, "length" => 4, "slice" => 5];
        static $functions = ["path" => 2];
        static $tests = [];

        try {
            $this->sandbox->checkSecurity(
                [0 => "for", 1 => "include"],
                [0 => "escape", 1 => "length", 2 => "slice"],
                [0 => "path"],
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
