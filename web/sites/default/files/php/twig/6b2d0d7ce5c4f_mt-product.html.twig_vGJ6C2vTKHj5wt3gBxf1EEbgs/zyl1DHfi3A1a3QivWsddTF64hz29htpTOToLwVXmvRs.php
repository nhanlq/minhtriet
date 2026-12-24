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

/* @minhtriet/mt-product.html.twig */
class __TwigTemplate_271959a7b192245304b371cf52541387 extends Template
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
        yield "<div data-mt-page=\"product\" data-id=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "id", [], "any", false, false, true, 1), "html", null, true);
        yield "\">
<nav aria-label=\"Đường dẫn\"><ol class=\"breadcrumb\"><li class=\"breadcrumb-item\"><a href=\"";
        // line 2
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
        yield "\">Trang chủ</a></li><li class=\"breadcrumb-item\"><a href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
        yield "?cat=";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "cat", [], "any", false, false, true, 2), "html", null, true);
        yield "\">";
        yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "catName", [], "any", false, false, true, 2)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "catName", [], "any", false, false, true, 2), "html", null, true)) : ("Sản phẩm"));
        yield "</a></li><li class=\"breadcrumb-item active\" aria-current=\"page\" id=\"crumb\">";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "name", [], "any", false, false, true, 2), "html", null, true);
        yield "</li></ol></nav><div id=\"sp\" class=\"d-flex flex-column gap-5\"><div class=\"row g-4 g-xl-5\"><div class=\"col-lg-6\"><div id=\"anh\" class=\"carousel slide\" data-bs-interval=\"false\"><div class=\"carousel-inner\" id=\"slides\">";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "large", [], "any", false, false, true, 2));
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
            yield "<div class=\"carousel-item";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, true, 2)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (" active") : ("")));
            yield "\"><img src=\"";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $context["i"], "html", null, true);
            yield "\" alt=\"";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "name", [], "any", false, false, true, 2), "html", null, true);
            yield ", ảnh ";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, true, 2), "html", null, true);
            yield "\"></div>";
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['i'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        yield "</div>";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "large", [], "any", false, false, true, 2)) > 1)) {
            yield "<button class=\"carousel-control-prev\" type=\"button\" data-bs-target=\"#anh\" data-bs-slide=\"prev\"><span class=\"carousel-control-prev-icon\" aria-hidden=\"true\"></span><span class=\"visually-hidden\">Ảnh trước</span></button><button class=\"carousel-control-next\" type=\"button\" data-bs-target=\"#anh\" data-bs-slide=\"next\"><span class=\"carousel-control-next-icon\" aria-hidden=\"true\"></span><span class=\"visually-hidden\">Ảnh sau</span></button><span id=\"dem-anh\">1 / ";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "large", [], "any", false, false, true, 2)), "html", null, true);
            yield "</span>";
        }
        yield "</div>";
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "images", [], "any", false, false, true, 2)) > 1)) {
            yield "<div class=\"d-flex flex-wrap gap-2 mt-3\" id=\"thumbs\">";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "images", [], "any", false, false, true, 2));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                yield "<button type=\"button\" class=\"thumb";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, true, 2)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (" active") : ("")));
                yield "\" data-bs-target=\"#anh\" data-bs-slide-to=\"";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index0", [], "any", false, false, true, 2), "html", null, true);
                yield "\" aria-label=\"Ảnh ";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, true, 2), "html", null, true);
                yield "\"><img src=\"";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $context["i"], "html", null, true);
                yield "\" alt=\"\"></button>";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['i'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            yield "</div>";
        }
        yield "</div>
<div class=\"col-lg-6 d-flex flex-column gap-3\"><div><h1 id=\"ten-sp\" class=\"h2 mb-1\">";
        // line 3
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "name", [], "any", false, false, true, 3), "html", null, true);
        yield "</h1>";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "reviews", [], "any", false, false, true, 3)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<div class=\"stars fs-6\"><i class=\"bi bi-star-fill\"></i> <i class=\"bi bi-star-fill\"></i> <i class=\"bi bi-star-fill\"></i> <i class=\"bi bi-star-fill\"></i> <i class=\"bi bi-star-fill\"></i> <span id=\"danh-gia\">";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "reviews", [], "any", false, false, true, 3), "html", null, true);
            yield " đánh giá</span></div>";
        }
        yield "</div>
<div class=\"price-box d-flex flex-wrap align-items-center gap-3\"><strong class=\"price\" id=\"gia\">";
        // line 4
        yield (string) (((null === CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "price", [], "any", false, false, true, 4))) ? ("Liên hệ") : ($this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "price", [], "any", false, false, true, 4), 0, ",", ".") . "đ"), "html", null, true)));
        yield "</strong><s class=\"fs-5 text-secondary\" id=\"gia-cu\"></s><span class=\"badge text-bg-danger fs-6\" id=\"giam\"></span><span class=\"badge text-bg-success fs-6\" id=\"nhan-si\" hidden>Giá sỉ</span></div><div class=\"si si-lon\" id=\"si-dong\"><span>Giá sỉ: <strong>Liên hệ</strong></span><a class=\"zl\" id=\"si-zalo\" href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "zalo_url", [], "any", false, false, true, 4), "html", null, true);
        yield "\" target=\"_blank\" rel=\"noopener\" data-zalo=\"\" aria-label=\"Hỏi giá sỉ qua Zalo\">Zalo</a><a class=\"ms-auto\" href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.wholesale"));
        yield "?sp=";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "id", [], "any", false, false, true, 4), "html", null, true);
        yield "\" rel=\"nofollow\">Nhận báo giá sỉ</a></div>
<dl class=\"row mb-0 g-1\">";
        // line 5
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "ma", [], "any", false, false, true, 5)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<dt class=\"col-4 col-sm-3 fw-normal text-secondary\">Mã sản phẩm</dt><dd class=\"col-8 col-sm-9 fw-bold mb-0\">";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "ma", [], "any", false, false, true, 5), "html", null, true);
            yield "</dd>";
        }
        yield "<dt class=\"col-4 col-sm-3 fw-normal text-secondary\">Thương hiệu</dt><dd class=\"col-8 col-sm-9 fw-bold mb-0\" id=\"thuong-hieu\">";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "brand", [], "any", false, false, true, 5), "html", null, true);
        yield "</dd><dt class=\"col-4 col-sm-3 fw-normal text-secondary\">Xuất xứ</dt><dd class=\"col-8 col-sm-9 fw-bold mb-0\" id=\"xuat-xu\">";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "origin", [], "any", false, false, true, 5), "html", null, true);
        yield "</dd></dl>
<div id=\"hang-size\"><div class=\"mb-2 text-secondary\" id=\"size-t\">Size</div><div class=\"d-flex flex-wrap gap-2\" id=\"sizes\" role=\"group\" aria-labelledby=\"size-t\"></div></div>
<div class=\"d-flex flex-wrap align-items-center gap-3\" data-mua><label class=\"text-secondary\" for=\"so-luong\">Số lượng</label><div class=\"input-group qty big\"><button type=\"button\" class=\"btn btn-light border\" id=\"giam-sl\" aria-label=\"Giảm số lượng\">−</button><input class=\"form-control text-center\" id=\"so-luong\" inputmode=\"numeric\" value=\"1\"><button type=\"button\" class=\"btn btn-light border\" id=\"tang-sl\" aria-label=\"Tăng số lượng\">+</button></div><span>Tạm tính: <strong class=\"price\" id=\"tam-tinh\"></strong></span></div>
<div id=\"gia-si\" data-mua hidden><div class=\"mb-2 text-secondary\" id=\"gia-si-t\">Mua nhiều giá tốt hơn</div><div class=\"tiers\" id=\"muc-si\" role=\"group\" aria-labelledby=\"gia-si-t\"></div><p class=\"mb-0 mt-2 small\" id=\"goi-y-si\" aria-live=\"polite\"></p></div>
<a class=\"btn btn-zalo py-2\" href=\"";
        // line 9
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "zalo_url", [], "any", false, false, true, 9), "html", null, true);
        yield "\" target=\"_blank\" rel=\"noopener\" id=\"dat-zalo\" data-zalo=\"\"><span class=\"bg-white rounded-3 px-2 py-1 fw-bold\" style=\"color:#0062e6;font-size:15px\" aria-hidden=\"true\">Zalo</span><span class=\"text-start lh-sm\"><span class=\"fs-5\">Đặt hàng online qua Zalo</span><br><span class=\"fw-normal\">Zalo ";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "phone_show", [], "any", false, false, true, 9), "html", null, true);
        yield "</span></span></a>
<div class=\"d-flex flex-wrap gap-2\"><button type=\"button\" class=\"btn btn-outline-primary btn-lg flex-fill\" id=\"them-gio\" data-mua>Thêm vào giỏ</button><button type=\"button\" class=\"btn btn-primary btn-lg flex-fill\" id=\"mua-ngay\" data-mua>Điền form đặt hàng</button><button type=\"button\" class=\"btn btn-outline-secondary btn-lg\" id=\"yeu-thich\"><i class=\"bi bi-heart\"></i></button></div><p class=\"mb-0 text-secondary\">Giao hàng toàn quốc. Đổi trả trong 7 ngày.</p></div></div>
<div class=\"row g-4 g-xl-5\"><section class=\"col-lg-7\"><h2 class=\"title mb-3\">Mô tả sản phẩm</h2>";
        // line 11
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "desc", [], "any", false, false, true, 11), "html", null, true);
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "points", [], "any", false, false, true, 11)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<ul>";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "points", [], "any", false, false, true, 11));
            foreach ($context['_seq'] as $context["_key"] => $context["x"]) {
                yield "<li>";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $context["x"], "html", null, true);
                yield "</li>";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['x'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            yield "</ul>";
        }
        yield "</section><section class=\"col-lg-5\"><h2 class=\"title mb-3\">Thông số</h2><div class=\"border rounded-3 overflow-hidden\"><table class=\"table table-striped mb-0\"><thead class=\"visually-hidden\"><tr><th scope=\"col\">Thuộc tính</th><th scope=\"col\">Chi tiết</th></tr></thead><tbody>";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "specs", [], "any", false, false, true, 11));
        foreach ($context['_seq'] as $context["k"] => $context["v"]) {
            yield "<tr><th scope=\"row\">";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $context["k"], "html", null, true);
            yield "</th><td>";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $context["v"], "html", null, true);
            yield "</td></tr>";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['k'], $context['v'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        yield "</tbody></table></div></section></div>
";
        // line 12
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "related", [], "any", false, false, true, 12)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<section id=\"kv-lien-quan\"><div class=\"d-flex justify-content-between align-items-center mb-3\"><h2 class=\"title\">Sản phẩm liên quan</h2><a href=\"";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
            yield "?cat=";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "cat", [], "any", false, false, true, 12), "html", null, true);
            yield "\">Xem tất cả</a></div><div class=\"row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3\" id=\"lien-quan\">";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["p"] ?? null), "related", [], "any", false, false, true, 12));
            foreach ($context['_seq'] as $context["_key"] => $context["x"]) {
                yield "<div class=\"col\">";
                yield from $this->load("@minhtriet/mt-card.html.twig", 12)->unwrap()->yield(CoreExtension::toArray(["p" => $context["x"]]));
                yield "</div>";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['x'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            yield "</div></section>";
        }
        yield "</div>
</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["p", "loop", "shop"]);        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@minhtriet/mt-product.html.twig";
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
        return array (  225 => 12,  192 => 11,  185 => 9,  170 => 5,  160 => 4,  150 => 3,  50 => 2,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "@minhtriet/mt-product.html.twig", $this->getSourcePath(...));
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["for" => 2, "if" => 2, "include" => 12];
        static $filters = ["escape" => 1, "length" => 2, "number_format" => 4];
        static $functions = ["path" => 2];
        static $tests = [];

        try {
            $this->sandbox->checkSecurity(
                [0 => "for", 1 => "if", 2 => "include"],
                [0 => "escape", 1 => "length", 2 => "number_format"],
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
