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

/* modules/custom/minhtriet/templates/mt-about.html.twig */
class __TwigTemplate_4307fbcf120cef3cfc5e0c99b67b471f extends Template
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
        yield "<div data-mt-page=\"about\">
<div class=\"d-flex flex-column gap-5 pt-3\">
<div class=\"d-flex flex-column gap-3\"><div class=\"hero\"><div class=\"slide\"><svg class=\"bg wide\" viewBox=\"0 0 1376 440\" preserveAspectRatio=\"none\" aria-hidden=\"true\"><path d=\"M0 0h210C120 40 44 120 0 220z\" fill=\"#0b7a4b\"/><path d=\"M0 0h150C84 34 32 92 0 160z\" fill=\"#fdce01\"/><path d=\"M1376 0v440H700c70-150 200-330 676-440z\" fill=\"#fdce01\"/><path d=\"M1376 40v400H770C850 300 990 140 1376 40z\" fill=\"#ffe27a\"/><path d=\"M640 440h736v-52c-250-30-520-20-736 52z\" fill=\"#e9a93c\"/></svg><svg class=\"bg d-md-none\" viewBox=\"0 0 360 430\" preserveAspectRatio=\"none\" aria-hidden=\"true\"><path d=\"M360 200v230H0V330C90 300 210 250 360 200z\" fill=\"#fdce01\"/><path d=\"M360 232v198H0v-70c100-30 220-80 360-128z\" fill=\"#ffe27a\"/><path d=\"M0 430h360v-34c-120-18-250-10-360 34z\" fill=\"#e9a93c\"/></svg><div class=\"text\"><h1 class=\"brand-big\"><span>Nhà Sách</span><b>MINH TRIẾT</b></h1><p class=\"fs-5 mb-3\">Sách, văn phòng phẩm, thiết bị văn phòng và dịch vụ in ấn cho học tập và công việc.</p><div class=\"d-flex flex-wrap gap-2\"><a class=\"btn btn-gold px-4\" href=\"";
        // line 3
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
        yield "\">Mua sắm ngay</a><a class=\"btn btn-outline-light px-4\" href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "zalo_url", [], "any", false, false, true, 3), "html", null, true);
        yield "\" target=\"_blank\" rel=\"noopener\">Nhắn Zalo tư vấn</a></div></div><div class=\"pics\"><img src=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["assets"] ?? null), "html", null, true);
        yield "/cut-vpp.png\" alt=\"\" style=\"left:6%;bottom:32px;width:27%\"><img src=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["assets"] ?? null), "html", null, true);
        yield "/cut-balo.png\" alt=\"\" style=\"left:55%;bottom:40px;width:41%\"><img src=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["assets"] ?? null), "html", null, true);
        yield "/cut-sach.png\" alt=\"Sách, balo và bút chì màu\" style=\"left:26%;bottom:14px;width:41%\"></div></div></div><div class=\"service\"><div class=\"row row-cols-2 row-cols-lg-4 g-3\"><div class=\"col\"><i class=\"bi bi-truck\"></i><span><strong>Giao hàng toàn quốc</strong><br>Nhanh chóng - An toàn</span></div><div class=\"col\"><i class=\"bi bi-shield-check\"></i><span><strong>Sản phẩm chính hãng</strong><br>Đảm bảo chất lượng</span></div><div class=\"col\"><i class=\"bi bi-arrow-repeat\"></i><span><strong>Đổi trả dễ dàng</strong><br>Trong 7 ngày</span></div><div class=\"col\"><i class=\"bi bi-headset\"></i><span><strong>Hỗ trợ khách hàng</strong><br>Hotline: ";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "phone_show", [], "any", false, false, true, 3), "html", null, true);
        yield "</span></div></div></div></div>
<section class=\"row g-4 g-xl-5\"><div class=\"col-lg-4\">";
        // line 4
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "intro", [], "any", false, false, true, 4));
        foreach ($context['_seq'] as $context["_key"] => $context["x"]) {
            yield "<h2 class=\"title mb-3\">";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["x"], "name", [], "any", false, false, true, 4), "html", null, true);
            yield "</h2>";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["x"], "body", [], "any", false, false, true, 4), "html", null, true);
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['x'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        yield "<a class=\"btn btn-primary px-4\" href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.contact"));
        yield "\">Xem địa chỉ và liên hệ</a></div>
<div class=\"col-lg-8\"><div class=\"row row-cols-1 row-cols-sm-3 g-3\"><div class=\"col\"><a class=\"card h-100 text-decoration-none overflow-hidden\" href=\"";
        // line 5
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
        yield "?cat=van-phong-pham\"><img src=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["assets"] ?? null), "html", null, true);
        yield "/notebook.jpg\" alt=\"\" style=\"height:190px;object-fit:contain;padding:18px\"><div class=\"card-body\" style=\"background:#eef6f1\"><h3 class=\"h6 fs-5\">Học sinh và phụ huynh</h3>Tập vở, bút, balo, dụng cụ vẽ, sách giáo trình</div></a></div><div class=\"col\"><a class=\"card h-100 text-decoration-none overflow-hidden\" href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
        yield "?cat=thiet-bi-van-phong\"><img src=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["assets"] ?? null), "html", null, true);
        yield "/mayin.jpg\" alt=\"\" style=\"height:190px;object-fit:contain;padding:18px\"><div class=\"card-body\" style=\"background:#eef6f1\"><h3 class=\"h6 fs-5\">Văn phòng, doanh nghiệp</h3>Giấy in, máy in, bấm kim, kẹp, khay hồ sơ</div></a></div><div class=\"col\"><a class=\"card h-100 text-decoration-none overflow-hidden\" href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
        yield "?cat=in-an-photocopy\"><img src=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["assets"] ?? null), "html", null, true);
        yield "/copy-dm.jpg\" alt=\"\" style=\"height:190px;object-fit:contain;padding:18px\"><div class=\"card-body\" style=\"background:#eef6f1\"><h3 class=\"h6 fs-5\">Trường học, cơ quan</h3>Photocopy đề thi, giáo trình, đóng gáy tài liệu</div></a></div></div></div></section>
<section id=\"khuyen-mai\" class=\"d-flex flex-column gap-3\"><div class=\"promo gold d-flex flex-wrap justify-content-between align-items-center px-4 px-md-5 py-3\"><div><h2 class=\"promo-type\" style=\"color:#c40f0f\">Khuyến Mãi Hấp Dẫn</h2><p class=\"fs-5 mb-2\" style=\"color:#3a2c00\">";
        // line 6
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "max", [], "any", false, false, true, 6)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "Đang giảm đến ";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "max", [], "any", false, false, true, 6), "html", null, true);
            yield "% cho nhiều sản phẩm.";
        } else {
            yield "Theo dõi trang này để nhận chương trình mới.";
        }
        yield "</p></div><img src=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["assets"] ?? null), "html", null, true);
        yield "/cut-qua.png\" alt=\"\" width=\"190\" style=\"margin-bottom:-26px\"></div>
<div class=\"row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3\" id=\"giam-gia\">";
        // line 7
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "sale", [], "any", false, false, true, 7));
        foreach ($context['_seq'] as $context["_key"] => $context["p"]) {
            yield "<div class=\"col\">";
            yield from $this->load("@minhtriet/mt-card.html.twig", 7)->unwrap()->yield(CoreExtension::toArray(["p" => $context["p"]]));
            yield "</div>";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['p'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        yield "</div>
<div class=\"row g-3\"><div class=\"col-lg-6\"><div class=\"promo mint h-100 d-flex justify-content-between align-items-center gap-3\"><div><h3 style=\"color:#04583c\">In ấn - Photocopy - Scan</h3><p>In màu, in trắng đen, ép plastic, đóng gáy. Số lượng nhiều có giá riêng.</p><a class=\"btn btn-primary\" href=\"";
        // line 8
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "printing", [], "any", false, false, true, 8), "html", null, true);
        yield "\">Hỏi giá in ấn</a></div><img class=\"fade-img d-none d-sm-block\" src=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["assets"] ?? null), "html", null, true);
        yield "/copier.jpg\" alt=\"\" width=\"165\"></div></div><div class=\"col-lg-6\"><div class=\"promo dark h-100 d-flex justify-content-between align-items-center gap-3\"><div><h3 style=\"color:#fdce01\">Báo giá sỉ cho trường học, công ty</h3><p>Gửi danh sách cần mua qua Zalo, nhân viên lập báo giá và hóa đơn theo yêu cầu.</p><a class=\"btn btn-zalo \" href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "zalo_url", [], "any", false, false, true, 8), "html", null, true);
        yield "\" target=\"_blank\" rel=\"noopener\">Gửi danh sách qua Zalo</a></div><img class=\"d-none d-sm-block\" src=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["assets"] ?? null), "html", null, true);
        yield "/cut-vpp.png\" alt=\"\" width=\"150\"></div></div></div></section>
";
        // line 9
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "policies", [], "any", false, false, true, 9)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<section id=\"chinh-sach\"><h2 class=\"title mb-3\">Chính sách mua hàng</h2><div class=\"border rounded-4 overflow-hidden\"><div class=\"row g-0 policy\"><div class=\"col-md-3 p-3\" style=\"background:#eef6f1\"><div class=\"nav nav-pills flex-column\" role=\"tablist\" aria-orientation=\"vertical\">";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "policies", [], "any", false, false, true, 9));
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
            foreach ($context['_seq'] as $context["_key"] => $context["x"]) {
                yield "<button class=\"nav-link";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, true, 9)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (" active") : ("")));
                yield "\" id=\"t-";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["x"], "id", [], "any", false, false, true, 9), "html", null, true);
                yield "\" data-bs-toggle=\"pill\" data-bs-target=\"#";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["x"], "id", [], "any", false, false, true, 9), "html", null, true);
                yield "\" type=\"button\" role=\"tab\" aria-controls=\"";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["x"], "id", [], "any", false, false, true, 9), "html", null, true);
                yield "\" aria-selected=\"";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, true, 9)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("true") : ("false")));
                yield "\">";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["x"], "name", [], "any", false, false, true, 9), "html", null, true);
                yield "</button>";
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
            unset($context['_seq'], $context['_key'], $context['x'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            yield "</div></div><div class=\"col-md-9 tab-content p-4 p-md-5 fs-6\">";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "policies", [], "any", false, false, true, 9));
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
            foreach ($context['_seq'] as $context["_key"] => $context["x"]) {
                yield "<div class=\"tab-pane fade";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, true, 9)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (" show active") : ("")));
                yield "\" id=\"";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["x"], "id", [], "any", false, false, true, 9), "html", null, true);
                yield "\" role=\"tabpanel\" aria-labelledby=\"t-";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["x"], "id", [], "any", false, false, true, 9), "html", null, true);
                yield "\" tabindex=\"0\"><h3 class=\"h4 mb-3\">";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["x"], "title", [], "any", false, false, true, 9), "html", null, true);
                yield "</h3>";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["x"], "body", [], "any", false, false, true, 9), "html", null, true);
                yield "</div>";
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
            unset($context['_seq'], $context['_key'], $context['x'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            yield "</div></div></div></section>";
        }
        // line 10
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "faqs", [], "any", false, false, true, 10)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<section id=\"hoi-dap\"><h2 class=\"title mb-3\">Hỏi đáp</h2><div class=\"accordion\" id=\"faq\">";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "faqs", [], "any", false, false, true, 10));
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
            foreach ($context['_seq'] as $context["_key"] => $context["x"]) {
                yield "<div class=\"accordion-item\"><h3 class=\"accordion-header\"><button class=\"accordion-button fw-bold";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, true, 10)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("") : (" collapsed")));
                yield "\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#hd";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, true, 10), "html", null, true);
                yield "\" aria-expanded=\"";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, true, 10)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("true") : ("false")));
                yield "\" aria-controls=\"hd";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, true, 10), "html", null, true);
                yield "\">";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["x"], "name", [], "any", false, false, true, 10), "html", null, true);
                yield "</button></h3><div id=\"hd";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, true, 10), "html", null, true);
                yield "\" class=\"accordion-collapse collapse";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, true, 10)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (" show") : ("")));
                yield "\" data-bs-parent=\"#faq\"><div class=\"accordion-body\">";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["x"], "body", [], "any", false, false, true, 10), "html", null, true);
                yield "</div></div></div>";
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
            unset($context['_seq'], $context['_key'], $context['x'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            yield "</div></section>";
        }
        // line 11
        yield "</div>
</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["shop", "assets", "data", "loop"]);        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "modules/custom/minhtriet/templates/mt-about.html.twig";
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
        return array (  269 => 11,  218 => 10,  130 => 9,  120 => 8,  106 => 7,  94 => 6,  80 => 5,  63 => 4,  49 => 3,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "modules/custom/minhtriet/templates/mt-about.html.twig", $this->getSourcePath(...));
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["for" => 4, "if" => 6, "include" => 7];
        static $filters = ["escape" => 3];
        static $functions = ["path" => 3];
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
