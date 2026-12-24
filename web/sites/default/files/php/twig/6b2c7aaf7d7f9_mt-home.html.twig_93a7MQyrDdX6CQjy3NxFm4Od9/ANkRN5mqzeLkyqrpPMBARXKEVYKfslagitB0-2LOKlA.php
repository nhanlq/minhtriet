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

/* modules/custom/minhtriet/templates/mt-home.html.twig */
class __TwigTemplate_96d03673c55dd636db277e43b3076a02 extends Template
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
        yield "<div data-mt-page=\"home\">
<div class=\"d-flex flex-column gap-3 pt-3\">
<div id=\"banner\" class=\"carousel slide hero\" data-bs-ride=\"false\" aria-label=\"Banner\">
  <div class=\"carousel-indicators\"><button type=\"button\" data-bs-target=\"#banner\" data-bs-slide-to=\"0\" class=\"active\" aria-current=\"true\" aria-label=\"Banner 1\"></button><button type=\"button\" data-bs-target=\"#banner\" data-bs-slide-to=\"1\" aria-label=\"Banner 2\"></button><button type=\"button\" data-bs-target=\"#banner\" data-bs-slide-to=\"2\" aria-label=\"Banner 3\"></button></div>
  <div class=\"carousel-inner\">
    <div class=\"carousel-item active\"><div class=\"slide\"><svg class=\"bg wide\" viewBox=\"0 0 1376 440\" preserveAspectRatio=\"none\" aria-hidden=\"true\"><path d=\"M0 0h210C120 40 44 120 0 220z\" fill=\"#0b7a4b\"/><path d=\"M0 0h150C84 34 32 92 0 160z\" fill=\"#fdce01\"/><path d=\"M1376 0v440H700c70-150 200-330 676-440z\" fill=\"#fdce01\"/><path d=\"M1376 40v400H770C850 300 990 140 1376 40z\" fill=\"#ffe27a\"/><path d=\"M640 440h736v-52c-250-30-520-20-736 52z\" fill=\"#e9a93c\"/></svg><svg class=\"bg d-md-none\" viewBox=\"0 0 360 430\" preserveAspectRatio=\"none\" aria-hidden=\"true\"><path d=\"M360 200v230H0V330C90 300 210 250 360 200z\" fill=\"#fdce01\"/><path d=\"M360 232v198H0v-70c100-30 220-80 360-128z\" fill=\"#ffe27a\"/><path d=\"M0 430h360v-34c-120-18-250-10-360 34z\" fill=\"#e9a93c\"/></svg><div class=\"text\"><h1 class=\"brand-big\"><span>Nhà Sách</span><b>MINH TRIẾT</b></h1><p class=\"fs-5 mb-3\">Sách, văn phòng phẩm, thiết bị văn phòng và dịch vụ in ấn cho học tập và công việc.</p><div class=\"d-flex flex-wrap gap-2\"><a class=\"btn btn-gold px-4\" href=\"";
        // line 6
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
        yield "\">Mua sắm ngay</a><a class=\"btn btn-outline-light px-4\" href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "zalo_url", [], "any", false, false, true, 6), "html", null, true);
        yield "\" target=\"_blank\" rel=\"noopener\">Nhắn Zalo tư vấn</a></div></div><div class=\"pics\"><img src=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["assets"] ?? null), "html", null, true);
        yield "/cut-vpp.png\" alt=\"\" style=\"left:6%;bottom:32px;width:27%\"><img src=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["assets"] ?? null), "html", null, true);
        yield "/cut-balo.png\" alt=\"\" style=\"left:55%;bottom:40px;width:41%\"><img src=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["assets"] ?? null), "html", null, true);
        yield "/cut-sach.png\" alt=\"Sách, balo và bút chì màu\" style=\"left:26%;bottom:14px;width:41%\"></div></div></div>
    <div class=\"carousel-item\"><div class=\"slide\" style=\"background:#fdce01;color:#3a2c00\"><div class=\"text\"><h2 class=\"promo-type\" style=\"color:#c40f0f\">Khuyến Mãi Hấp Dẫn</h2><p class=\"fs-5\">Đang giảm đến 15% cho tập, giấy in, balo và máy in.</p><a class=\"btn btn-danger px-4\" style=\"background:#c40f0f\" href=\"";
        // line 7
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
        yield "?sale=1\">Xem ngay</a></div><div class=\"pics\"><img src=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["assets"] ?? null), "html", null, true);
        yield "/cut-qua.png\" alt=\"\" style=\"left:26%;bottom:18px;width:min(56%,390px)\"></div></div></div>
    <div class=\"carousel-item\"><div class=\"slide\" style=\"background:#d2ebd6;color:#0b2b1f\"><div class=\"text\"><h2 class=\"promo-type\" style=\"color:#04583c\">In ấn - Photocopy - Scan</h2><p class=\"fs-5\">In màu, in trắng đen, ép plastic, đóng gáy. Số lượng nhiều có giá riêng.</p><a class=\"btn btn-primary px-4\" href=\"";
        // line 8
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "printing", [], "any", false, false, true, 8), "html", null, true);
        yield "\">Xem dịch vụ</a></div><div class=\"pics\"><img class=\"fade-img\" src=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["assets"] ?? null), "html", null, true);
        yield "/copier.jpg\" alt=\"Máy photocopy\" style=\"left:26%;bottom:14px;width:min(50%,350px)\"></div></div></div>
  </div>
  <button class=\"carousel-control-prev\" type=\"button\" data-bs-target=\"#banner\" data-bs-slide=\"prev\"><span class=\"carousel-control-prev-icon\" aria-hidden=\"true\"></span><span class=\"visually-hidden\">Trước</span></button>
  <button class=\"carousel-control-next\" type=\"button\" data-bs-target=\"#banner\" data-bs-slide=\"next\"><span class=\"carousel-control-next-icon\" aria-hidden=\"true\"></span><span class=\"visually-hidden\">Sau</span></button>
</div>
<div class=\"service\"><div class=\"row row-cols-2 row-cols-lg-4 g-3\"><div class=\"col\"><i class=\"bi bi-truck\"></i><span><strong>Giao hàng toàn quốc</strong><br>Nhanh chóng - An toàn</span></div><div class=\"col\"><i class=\"bi bi-shield-check\"></i><span><strong>Sản phẩm chính hãng</strong><br>Đảm bảo chất lượng</span></div><div class=\"col\"><i class=\"bi bi-arrow-repeat\"></i><span><strong>Đổi trả dễ dàng</strong><br>Trong 7 ngày</span></div><div class=\"col\"><i class=\"bi bi-headset\"></i><span><strong>Hỗ trợ khách hàng</strong><br>Hotline: ";
        // line 13
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "phone_show", [], "any", false, false, true, 13), "html", null, true);
        yield "</span></div></div></div>
<div class=\"row g-4 mt-0\">
  <div class=\"col-12 col-xl-9 d-flex flex-column gap-3\">
    <h2 class=\"title\">Danh mục nổi bật</h2>
    <div class=\"row row-cols-3 row-cols-md-5 row-cols-xxl-9 g-2\" id=\"danh-muc\">";
        // line 17
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "cats", [], "any", false, false, true, 17));
        foreach ($context['_seq'] as $context["_key"] => $context["c"]) {
            yield "<div class=\"col\"><a class=\"cat-card\" href=\"";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
            yield "?cat=";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["c"], "slug", [], "any", false, false, true, 17), "html", null, true);
            yield "\">";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["c"], "img", [], "any", false, false, true, 17)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<img src=\"";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["c"], "img", [], "any", false, false, true, 17), "html", null, true);
                yield "\" alt=\"\" loading=\"lazy\">";
            }
            yield "<span>";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["c"], "short", [], "any", false, false, true, 17), "html", null, true);
            yield "</span></a></div>";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['c'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        yield "</div>
    <div class=\"d-flex justify-content-between align-items-center mt-3\"><h2 class=\"title\">Sản phẩm bán chạy</h2><a class=\"text-decoration-none\" href=\"";
        // line 18
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
        yield "\">Xem tất cả <i class=\"bi bi-chevron-right small\"></i></a></div>
    <div class=\"row row-cols-2 row-cols-md-3 g-3\" id=\"ban-chay\">";
        // line 19
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "hot", [], "any", false, false, true, 19));
        foreach ($context['_seq'] as $context["_key"] => $context["p"]) {
            yield "<div class=\"col\">";
            yield from $this->load("@minhtriet/mt-card.html.twig", 19)->unwrap()->yield(CoreExtension::toArray(["p" => $context["p"]]));
            yield "</div>";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['p'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        yield "</div>
  </div>
  <div class=\"col-12 col-xl-3\"><div class=\"row g-3\">
    <div class=\"col-md-6 col-xl-12\"><div class=\"promo mint h-100\"><h2 style=\"color:#04583c\">In ấn - Photocopy - Scan</h2><ul class=\"list-unstyled my-3\"><li><i class=\"bi bi-check-circle-fill text-primary me-2\"></i>In màu, in trắng đen</li><li><i class=\"bi bi-check-circle-fill text-primary me-2\"></i>Ép plastic - Đóng gáy</li><li><i class=\"bi bi-check-circle-fill text-primary me-2\"></i>Photocopy tài liệu</li><li><i class=\"bi bi-check-circle-fill text-primary me-2\"></i>Scan tài liệu</li></ul><div class=\"d-flex justify-content-between align-items-end\"><a class=\"btn btn-primary\" href=\"";
        // line 22
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "printing", [], "any", false, false, true, 22), "html", null, true);
        yield "\">Xem dịch vụ</a><img class=\"fade-img\" src=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["assets"] ?? null), "html", null, true);
        yield "/copier.jpg\" alt=\"\" width=\"124\"></div></div></div>
    <div class=\"col-md-6 col-xl-12\"><div class=\"promo gold h-100 d-flex flex-column justify-content-between\"><h2 style=\"color:#c40f0f;font-size:38px\">Khuyến Mãi Hấp Dẫn</h2><div class=\"d-flex justify-content-between align-items-end\"><a class=\"btn btn-danger\" style=\"background:#c40f0f\" href=\"";
        // line 23
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
        yield "?sale=1\">Xem ngay</a><img src=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["assets"] ?? null), "html", null, true);
        yield "/cut-qua.png\" alt=\"\" width=\"160\" style=\"margin:0 -8px -20px 0\"></div></div></div>
    <div class=\"col-12\"><div class=\"promo dark\"><h2 style=\"color:#fdce01\">Báo giá sỉ cho trường học, công ty</h2><p>Gửi danh sách cần mua qua Zalo, nhân viên lập báo giá và hóa đơn.</p><a class=\"btn btn-zalo \" href=\"";
        // line 24
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "zalo_url", [], "any", false, false, true, 24), "html", null, true);
        yield "\" target=\"_blank\" rel=\"noopener\">Gửi danh sách qua Zalo</a></div></div>
  </div></div>
</div></div>
</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["shop", "assets", "data"]);        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "modules/custom/minhtriet/templates/mt-home.html.twig";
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
        return array (  143 => 24,  137 => 23,  131 => 22,  115 => 19,  111 => 18,  87 => 17,  80 => 13,  70 => 8,  64 => 7,  52 => 6,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "modules/custom/minhtriet/templates/mt-home.html.twig", $this->getSourcePath(...));
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["for" => 17, "if" => 17, "include" => 19];
        static $filters = ["escape" => 6];
        static $functions = ["path" => 6];
        static $tests = [];

        try {
            $this->sandbox->checkSecurity(
                [0 => "for", 1 => "if", 2 => "include"],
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
