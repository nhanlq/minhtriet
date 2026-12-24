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

/* modules/custom/minhtriet/templates/mt-orders.html.twig */
class __TwigTemplate_cfc187fca7b251cfbec3ecc262664a70 extends Template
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
        yield "<div data-mt-page=\"orders\">
<nav aria-label=\"Đường dẫn\"><ol class=\"breadcrumb\"><li class=\"breadcrumb-item\"><a href=\"";
        // line 2
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
        yield "\">Trang chủ</a></li><li class=\"breadcrumb-item active\" aria-current=\"page\">Đơn hàng đã đặt</li></ol></nav><div class=\"mx-auto\" style=\"max-width:900px\"><h1 class=\"h2\">Đơn hàng đã đặt</h1>";
        if ( !(($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "user", [], "any", false, false, true, 2)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<p class=\"text-secondary\">Danh sách này được lưu trên trình duyệt đang dùng. <a href=\"";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("user.login"));
            yield "\">Đăng nhập</a> trước khi đặt để theo dõi trạng thái đơn.</p>";
        }
        yield "<div id=\"ds-don\">";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "rows", [], "any", false, false, true, 2));
        foreach ($context['_seq'] as $context["_key"] => $context["o"]) {
            yield "<article class=\"card mb-3\"><div class=\"card-body p-4\"><div class=\"d-flex flex-wrap justify-content-between gap-2 mb-2\"><h2 class=\"h5 mb-0\">Đơn ";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["o"], "code", [], "any", false, false, true, 2), "html", null, true);
            yield " <span class=\"badge text-bg-success ms-1\">";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["o"], "status", [], "any", false, false, true, 2), "html", null, true);
            yield "</span></h2><span class=\"text-secondary\">";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["o"], "date", [], "any", false, false, true, 2), "html", null, true);
            yield "</span></div><ul class=\"mb-3\">";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["o"], "items", [], "any", false, false, true, 2));
            foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                yield "<li>";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["i"], "name", [], "any", false, false, true, 2), "html", null, true);
                yield " x ";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["i"], "q", [], "any", false, false, true, 2), "html", null, true);
                yield ": ";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["i"], "sum", [], "any", false, false, true, 2), 0, ",", "."), "html", null, true);
                yield "đ";
                if (CoreExtension::getAttribute($this->env, $this->source, $context["i"], "retail", [], "any", true, true, true, 2)) {
                    yield " (giá sỉ ";
                    yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["i"], "unit", [], "any", false, false, true, 2), 0, ",", "."), "html", null, true);
                    yield "đ)";
                }
                yield "</li>";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['i'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            yield "</ul><div class=\"d-flex flex-wrap justify-content-between align-items-center gap-3\"><span>";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["o"], "address", [], "any", false, false, true, 2), "html", null, true);
            yield "<br>Tổng tiền hàng: <strong class=\"price\">";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["o"], "total", [], "any", false, false, true, 2), 0, ",", "."), "html", null, true);
            yield "đ</strong></span><a class=\"btn btn-zalo\" href=\"";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "zalo_url", [], "any", false, false, true, 2), "html", null, true);
            yield "\" target=\"_blank\" rel=\"noopener\" data-zalo=\"Tôi muốn hỏi về đơn hàng ";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["o"], "code", [], "any", false, false, true, 2), "html", null, true);
            yield "\">Hỏi đơn này qua Zalo</a></div></div></article>";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['o'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        yield "</div><div id=\"chua-co\" class=\"text-center border rounded-4 p-5\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "user", [], "any", false, false, true, 2)) && $tmp instanceof Markup ? (string) $tmp : $tmp) && Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "rows", [], "any", false, false, true, 2)))) ? ("") : (" hidden")));
        yield "><h2 class=\"h4\">Chưa có đơn hàng nào</h2><a class=\"btn btn-primary mt-2\" href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
        yield "\">Xem sản phẩm</a></div></div>
</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["data", "shop"]);        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "modules/custom/minhtriet/templates/mt-orders.html.twig";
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
        return array (  48 => 2,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "modules/custom/minhtriet/templates/mt-orders.html.twig", $this->getSourcePath(...));
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["if" => 2, "for" => 2];
        static $filters = ["escape" => 2, "number_format" => 2];
        static $functions = ["path" => 2];
        static $tests = [];

        try {
            $this->sandbox->checkSecurity(
                [0 => "if", 1 => "for"],
                [0 => "escape", 1 => "number_format"],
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
