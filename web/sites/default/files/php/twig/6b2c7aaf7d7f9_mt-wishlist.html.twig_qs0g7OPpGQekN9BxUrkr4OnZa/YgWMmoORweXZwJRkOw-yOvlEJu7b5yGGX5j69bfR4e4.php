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

/* modules/custom/minhtriet/templates/mt-wishlist.html.twig */
class __TwigTemplate_d77c19e4d1171cc144ecfb5f697e35c4 extends Template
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
        yield "<div data-mt-page=\"wishlist\">
<nav aria-label=\"Đường dẫn\"><ol class=\"breadcrumb\"><li class=\"breadcrumb-item\"><a href=\"";
        // line 2
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
        yield "\">Trang chủ</a></li><li class=\"breadcrumb-item active\" aria-current=\"page\">Sản phẩm yêu thích</li></ol></nav><h1 class=\"h2 mb-3\">Sản phẩm yêu thích (<span data-wish-count>0</span>)</h1><div id=\"yt-co\" class=\"row g-4\"><section class=\"col-lg-8 col-xl-9\"><div class=\"border rounded-4 overflow-hidden\"><div class=\"d-flex flex-wrap justify-content-between align-items-center px-3 py-2\" style=\"background:#eef6f1\"><div class=\"form-check mb-0\"><input class=\"form-check-input\" type=\"checkbox\" id=\"yt-tatca\"><label class=\"form-check-label\" for=\"yt-tatca\">Chọn tất cả</label></div><button type=\"button\" class=\"btn btn-link text-danger\" id=\"yt-bo\">Bỏ mục đã chọn</button></div><div id=\"yt-ds\"></div></div></section><aside class=\"col-lg-4 col-xl-3\"><div class=\"price-box p-4\"><h2 class=\"h5\">Mua các mục đã chọn</h2><div class=\"d-flex justify-content-between\"><span>Số sản phẩm</span><strong id=\"yt-sl\"></strong></div><div class=\"d-flex justify-content-between\"><span>Tiết kiệm</span><strong id=\"yt-tk\"></strong></div><div class=\"d-flex justify-content-between align-items-baseline mb-3\"><span>Tổng cộng</span><strong class=\"price fs-4\" id=\"yt-tong\"></strong></div><button type=\"button\" class=\"btn btn-primary btn-lg w-100 mb-2\" id=\"yt-dat\">Đặt hàng</button><a class=\"btn btn-zalo btn-lg w-100\" href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "zalo_url", [], "any", false, false, true, 2), "html", null, true);
        yield "\" target=\"_blank\" rel=\"noopener\" id=\"yt-zalo\" data-zalo=\"\">Hỏi giá qua Zalo</a></div></aside></div>
<div id=\"yt-trong\" class=\"text-center border rounded-4 p-5\" hidden><i class=\"bi bi-heart text-primary\" style=\"font-size:56px;line-height:1\"></i><h2 class=\"h4 mt-3\">Bạn chưa lưu sản phẩm nào</h2><p>Bấm hình trái tim trên sản phẩm để lưu lại và mua sau.</p><a class=\"btn btn-primary px-4\" href=\"";
        // line 3
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
        yield "\">Xem sản phẩm</a></div>
<section class=\"mt-5\"><h2 class=\"title mb-3\">Có thể bạn cũng thích</h2><div class=\"row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3\" id=\"goi-y-them\"></div></section>
</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["shop"]);        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "modules/custom/minhtriet/templates/mt-wishlist.html.twig";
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
        return array (  54 => 3,  48 => 2,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "modules/custom/minhtriet/templates/mt-wishlist.html.twig", $this->getSourcePath(...));
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = [];
        static $filters = ["escape" => 2];
        static $functions = ["path" => 2];
        static $tests = [];

        try {
            $this->sandbox->checkSecurity(
                [],
                [0 => "escape"],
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
