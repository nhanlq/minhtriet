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

/* themes/custom/minhtriet_theme/templates/page.html.twig */
class __TwigTemplate_be8bd123042ebc0ce0c5e696214d333d extends Template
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
        yield "<div class=\"topbar\"><div class=\"container-xxl d-flex flex-wrap justify-content-between column-gap-4 py-1\">
  <span class=\"d-none d-md-inline\"><i class=\"bi bi-book me-2\"></i>Chào mừng bạn đến với Nhà Sách Minh Triết</span>
  <span class=\"d-flex flex-wrap column-gap-4\"><span class=\"d-none d-lg-inline\"><i class=\"bi bi-geo-alt-fill me-1\"></i>Văn Phòng Phẩm Minh Triết</span><span><i class=\"bi bi-telephone-fill me-1\"></i><a href=\"tel:";
        // line 3
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "phone", [], "any", false, false, true, 3), "html", null, true);
        yield "\">";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "phone_show", [], "any", false, false, true, 3), "html", null, true);
        yield "</a></span><span><i class=\"bi bi-envelope-fill me-1\"></i><a href=\"mailto:";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "email", [], "any", false, false, true, 3), "html", null, true);
        yield "\">";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "email", [], "any", false, false, true, 3), "html", null, true);
        yield "</a></span></span>
</div></div>
<header class=\"container-xxl py-3\"><div class=\"row align-items-center g-3\">
  <div class=\"col-12 col-md-auto text-center\"><a href=\"";
        // line 6
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
        yield "\"><img class=\"logo\" src=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["assets"] ?? null), "html", null, true);
        yield "/logo.png\" width=\"900\" height=\"175\" alt=\"Minh Triết, Công ty TNHH Giáo dục và Văn phòng phẩm\"></a></div>
  <div class=\"col-12 col-md order-last order-md-0\"><form class=\"search mx-md-auto\" style=\"max-width:600px\" action=\"";
        // line 7
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
        yield "\" role=\"search\"><div class=\"input-group\"><input class=\"form-control\" id=\"q\" name=\"q\" type=\"search\" autocomplete=\"off\" placeholder=\"Tìm sản phẩm: tập, bút, giấy, đồ dùng học tập...\" aria-label=\"Tìm sản phẩm\" required><button class=\"btn btn-primary px-3\" aria-label=\"Tìm kiếm\"><i class=\"bi bi-search\"></i></button></div><div class=\"dropdown-menu shadow\" id=\"goi-y\"></div></form></div>
  <div class=\"col-12 col-md-auto d-flex justify-content-center gap-4\">";
        // line 8
        if ((($tmp = ($context["logged_in"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<a class=\"quick\" href=\"";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.orders"));
            yield "\"><i class=\"bi bi-person-check\"></i><span>Đơn hàng<br>của tôi</span></a>";
        } else {
            yield "<a class=\"quick\" href=\"";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("user.login"));
            yield "\"><i class=\"bi bi-person\"></i><span>";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($tmp = ($context["mt_register"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("Đăng nhập") : ("Tài khoản")));
            yield "<br>";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($tmp = ($context["mt_register"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("Đăng ký") : ("Đăng nhập")));
            yield "</span></a>";
        }
        yield "<a class=\"quick\" href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.wishlist"));
        yield "\"><i class=\"bi bi-heart\"></i><span>Yêu thích<br>(<span data-wish-count>0</span>)</span></a><a class=\"quick\" href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.checkout"));
        yield "\"><i class=\"bi bi-cart3\"></i><span class=\"badge rounded-pill\" data-cart-count aria-hidden=\"true\">0</span><span>Giỏ hàng<br>(<span data-cart-count>0</span>)</span></a></div>
</div></header>
<nav class=\"navbar navbar-expand-xl navbar-dark mainnav sticky-top\" aria-label=\"Menu chính\"><div class=\"container-xxl position-relative\">
  <button class=\"navbar-toggler my-1 border-0 text-white fw-bold\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#menu\" aria-controls=\"menu\" aria-expanded=\"false\"><span class=\"navbar-toggler-icon me-2\"></span>Danh mục</button>
  <div class=\"collapse navbar-collapse\" id=\"menu\"><ul class=\"navbar-nav\"><li class=\"nav-item\"><a class=\"nav-link";
        // line 12
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["mt_active"] ?? null) == "home")) ? (" active") : ("")));
        yield "\" href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
        yield "\">Trang chủ</a></li>";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["mt_menu"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["m"]) {
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["m"], "cols", [], "any", false, false, true, 12)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "<li class=\"nav-item dropdown\"><a class=\"nav-link dropdown-toggle";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["mt_active"] ?? null) == CoreExtension::getAttribute($this->env, $this->source, $context["m"], "slug", [], "any", false, false, true, 12))) ? (" active") : ("")));
                yield "\" href=\"";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
                yield "?cat=";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "slug", [], "any", false, false, true, 12), "html", null, true);
                yield "\" role=\"button\" data-bs-toggle=\"dropdown\" data-bs-display=\"static\" data-bs-auto-close=\"outside\" aria-expanded=\"false\">";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "name", [], "any", false, false, true, 12), "html", null, true);
                yield "</a><div class=\"dropdown-menu mega\"><div class=\"row row-cols-2 row-cols-md-3 row-cols-xl-5 g-4\">";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["m"], "cols", [], "any", false, false, true, 12));
                foreach ($context['_seq'] as $context["_key"] => $context["col"]) {
                    yield "<div class=\"col\">";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable($context["col"]);
                    foreach ($context['_seq'] as $context["_key"] => $context["g"]) {
                        yield "<strong>";
                        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["g"], "name", [], "any", false, false, true, 12), "html", null, true);
                        yield "</strong>";
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["g"], "items", [], "any", false, false, true, 12));
                        $context['_iterated'] = false;
                        foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                            yield "<a href=\"";
                            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
                            yield "?cat=";
                            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "slug", [], "any", false, false, true, 12), "html", null, true);
                            yield "&amp;type=";
                            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, Twig\Extension\CoreExtension::urlencode(CoreExtension::getAttribute($this->env, $this->source, $context["g"], "name", [], "any", false, false, true, 12)), "html", null, true);
                            yield "&amp;con=";
                            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, Twig\Extension\CoreExtension::urlencode($context["i"]), "html", null, true);
                            yield "\">";
                            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $context["i"], "html", null, true);
                            yield "</a>";
                            $context['_iterated'] = true;
                        }
                        if (!$context['_iterated']) {
                            yield "<a href=\"";
                            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
                            yield "?cat=";
                            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "slug", [], "any", false, false, true, 12), "html", null, true);
                            yield "&amp;type=";
                            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, Twig\Extension\CoreExtension::urlencode(CoreExtension::getAttribute($this->env, $this->source, $context["g"], "name", [], "any", false, false, true, 12)), "html", null, true);
                            yield "\">Xem ";
                            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["g"], "name", [], "any", false, false, true, 12), "html", null, true);
                            yield "</a>";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['i'], $context['_parent'], $context['_iterated']);
                        $context = array_intersect_key($context, $_parent);
                        $context += $_parent;
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['g'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                    yield "</div>";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['col'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                yield "</div><a class=\"btn btn-gold d-inline-flex mt-4\" href=\"";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
                yield "?cat=";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "slug", [], "any", false, false, true, 12), "html", null, true);
                yield "\">Xem tất cả ";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "name", [], "any", false, false, true, 12), "html", null, true);
                yield "</a></div></li>";
            } else {
                yield "<li class=\"nav-item\"><a class=\"nav-link";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["mt_active"] ?? null) == CoreExtension::getAttribute($this->env, $this->source, $context["m"], "slug", [], "any", false, false, true, 12))) ? (" active") : ("")));
                yield "\" href=\"";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
                yield "?cat=";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "slug", [], "any", false, false, true, 12), "html", null, true);
                yield "\">";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["m"], "name", [], "any", false, false, true, 12), "html", null, true);
                yield "</a></li>";
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['m'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        yield "<li class=\"nav-item\"><a class=\"nav-link";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["mt_active"] ?? null) == "about")) ? (" active") : ("")));
        yield "\" href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.about"));
        yield "#khuyen-mai\">Khuyến mãi</a></li></ul></div>
</div></nav>
<main id=\"noi-dung\" class=\"container-xxl pb-5\">
";
        // line 15
        if ((($tmp = ($context["mt_title"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<h1 class=\"h2 mt-4\">";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["mt_title"] ?? null), "html", null, true);
            yield "</h1>";
        }
        // line 16
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 16), "html", null, true);
        yield "
</main>
<footer><div class=\"container-xxl py-5\"><div class=\"row g-4 justify-content-between\">
  <div class=\"col-12 col-lg-3 align-self-center\"><img src=\"";
        // line 19
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["assets"] ?? null), "html", null, true);
        yield "/logo-trang.png\" width=\"900\" height=\"191\" style=\"width:300px;height:auto\" alt=\"Minh Triết\"></div>
  <div class=\"col-12 col-sm-6 col-lg-auto\"><h2 class=\"h6\">Thông tin liên hệ</h2><ul class=\"list-unstyled mb-0\"><li>Văn Phòng Phẩm Minh Triết</li><li>";
        // line 20
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "address", [], "any", false, false, true, 20), "html", null, true);
        yield "</li><li><a href=\"tel:";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "phone", [], "any", false, false, true, 20), "html", null, true);
        yield "\">";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "phone_show", [], "any", false, false, true, 20), "html", null, true);
        yield "</a></li><li><a href=\"mailto:";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "email", [], "any", false, false, true, 20), "html", null, true);
        yield "\">";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "email", [], "any", false, false, true, 20), "html", null, true);
        yield "</a></li></ul></div>
  <div class=\"col-6 col-lg-auto\"><h2 class=\"h6\">Về chúng tôi</h2><ul class=\"list-unstyled mb-0\"><li><a href=\"";
        // line 21
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.about"));
        yield "\">Giới thiệu</a></li><li><a href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.contact"));
        yield "\">Liên hệ</a></li><li><a href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.about"));
        yield "#cs-bao-mat\">Chính sách bảo mật</a></li><li><a href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.about"));
        yield "#cs-dieu-khoan\">Điều khoản sử dụng</a></li></ul></div>
  <div class=\"col-6 col-lg-auto\"><h2 class=\"h6\">Hỗ trợ khách hàng</h2><ul class=\"list-unstyled mb-0\"><li><a href=\"";
        // line 22
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.wholesale"));
        yield "\">Giá sỉ</a></li><li><a href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.about"));
        yield "#cs-thanh-toan\">Hình thức thanh toán</a></li><li><a href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.orders"));
        yield "\">Đơn hàng đã đặt</a></li><li><a href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.about"));
        yield "#cs-giao-hang\">Chính sách giao hàng</a></li><li><a href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.about"));
        yield "#cs-doi-tra\">Chính sách đổi trả</a></li><li><a href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.about"));
        yield "#hoi-dap\">Hỏi đáp (FAQ)</a></li></ul></div>
  <div class=\"col-12 col-sm-6 col-lg-auto\"><h2 class=\"h6\">Kết nối với chúng tôi</h2><div class=\"d-flex gap-2 align-items-start\">";
        // line 23
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "facebook", [], "any", false, false, true, 23)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<a class=\"social\" style=\"background:#1877f2\" href=\"";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "facebook", [], "any", false, false, true, 23), "html", null, true);
            yield "\" aria-label=\"Facebook\"><i class=\"bi bi-facebook\"></i></a>";
        }
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "youtube", [], "any", false, false, true, 23)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "<a class=\"social\" style=\"background:#e00000\" href=\"";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "youtube", [], "any", false, false, true, 23), "html", null, true);
            yield "\" aria-label=\"YouTube\"><i class=\"bi bi-youtube\"></i></a>";
        }
        yield "<a class=\"social bg-white fw-bold\" style=\"color:#0062e6;font-size:14px\" href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "zalo_url", [], "any", false, false, true, 23), "html", null, true);
        yield "\" target=\"_blank\" rel=\"noopener\" aria-label=\"Zalo\">Zalo</a><span class=\"qr ms-2\" data-qr=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "zalo_url", [], "any", false, false, true, 23), "html", null, true);
        yield "\" style=\"width:92px;height:92px\" role=\"img\" aria-label=\"Mã QR mở Zalo cửa hàng\"></span></div></div>
</div></div></footer>
<div class=\"toast-container position-fixed bottom-0 end-0 p-3\" id=\"toasts\"></div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["shop", "assets", "logged_in", "mt_register", "mt_active", "mt_menu", "mt_title", "page"]);        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/custom/minhtriet_theme/templates/page.html.twig";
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
        return array (  248 => 23,  234 => 22,  224 => 21,  212 => 20,  208 => 19,  202 => 16,  196 => 15,  94 => 12,  71 => 8,  67 => 7,  61 => 6,  49 => 3,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "themes/custom/minhtriet_theme/templates/page.html.twig", $this->getSourcePath(...));
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["if" => 8, "for" => 12];
        static $filters = ["escape" => 3, "url_encode" => 12];
        static $functions = ["path" => 6];
        static $tests = [];

        try {
            $this->sandbox->checkSecurity(
                [0 => "if", 1 => "for"],
                [0 => "escape", 1 => "url_encode"],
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
