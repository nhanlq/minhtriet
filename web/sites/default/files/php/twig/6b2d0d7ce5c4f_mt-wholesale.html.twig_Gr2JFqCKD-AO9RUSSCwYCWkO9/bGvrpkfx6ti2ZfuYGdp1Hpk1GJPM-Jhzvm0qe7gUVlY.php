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

/* modules/custom/minhtriet/templates/mt-wholesale.html.twig */
class __TwigTemplate_be62cfdfb72fb4b64b6658a52efc36f3 extends Template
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
        yield "<div data-mt-page=\"wholesale\">
<nav aria-label=\"Đường dẫn\"><ol class=\"breadcrumb\"><li class=\"breadcrumb-item\"><a href=\"";
        // line 2
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
        yield "\">Trang chủ</a></li><li class=\"breadcrumb-item active\" aria-current=\"page\">Giá sỉ</li></ol></nav><div class=\"border rounded-4 overflow-hidden\"><div class=\"row g-0\"><section class=\"col-lg-5 contact-card p-4 p-xl-5 d-flex flex-column gap-4\"><div><h1 class=\"h2\">Nhận báo giá sỉ</h1><p class=\"mb-0\">Dành cho công ty, trường học, cửa hàng và khách mua số lượng lớn.</p></div><dl class=\"mb-0 fs-6\"><dt>Cửa hàng</dt><dd class=\"mb-3\">Văn Phòng Phẩm Minh Triết<br>";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "address", [], "any", false, false, true, 2), "html", null, true);
        yield "</dd><dt>Điện thoại, Zalo</dt><dd class=\"mb-3\"><a href=\"tel:";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "phone", [], "any", false, false, true, 2), "html", null, true);
        yield "\">";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "phone_show", [], "any", false, false, true, 2), "html", null, true);
        yield "</a></dd><dt>Email</dt><dd class=\"mb-3\"><a href=\"mailto:";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "email", [], "any", false, false, true, 2), "html", null, true);
        yield "\">";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "email", [], "any", false, false, true, 2), "html", null, true);
        yield "</a></dd><dt>Giờ mở cửa</dt><dd class=\"mb-0\">";
        yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "hours", [], "any", false, false, true, 2)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "hours", [], "any", false, false, true, 2), "html", null, true)) : ("Vui lòng gọi trước khi đến"));
        yield "</dd></dl><div class=\"bg-white text-body rounded-3 p-3 d-flex gap-3 align-items-center mt-auto\"><span class=\"qr\" data-qr=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "zalo_url", [], "any", false, false, true, 2), "html", null, true);
        yield "\" style=\"width:140px;height:140px\" role=\"img\" aria-label=\"Mã QR mở Zalo cửa hàng\"></span><div><strong>Hỏi giá sỉ qua Zalo</strong><p class=\"mb-2\">Quét mã hoặc bấm nút để nhắn Zalo.</p><a class=\"btn btn-zalo px-4\" href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "zalo_url", [], "any", false, false, true, 2), "html", null, true);
        yield "\" target=\"_blank\" rel=\"noopener\">Mở Zalo</a></div></div></section>
<section class=\"col-lg-7 p-4 p-xl-5\"><form id=\"form-lh\" novalidate><input type=\"hidden\" name=\"loai\" value=\"gia-si\"><div class=\"d-none\" aria-hidden=\"true\"><label>Để trống <input name=\"website\" tabindex=\"-1\" autocomplete=\"off\"></label></div><h2 class=\"h4 mb-3\">Thông tin nhận báo giá</h2><div class=\"row g-3\"><div class=\"col-md-6\"><label class=\"form-label\" for=\"i-ten\">Họ và tên *</label><input class=\"form-control\" id=\"i-ten\" name=\"ten\" type=\"text\" placeholder=\"Nguyễn Văn A\" autocomplete=name required><div class=\"invalid-feedback\">Vui lòng nhập họ và tên.</div></div><div class=\"col-md-6\"><label class=\"form-label\" for=\"i-sdt\">Số điện thoại *</label><input class=\"form-control\" id=\"i-sdt\" name=\"sdt\" type=\"tel\" placeholder=\"09xx xxx xxx\" autocomplete=tel required><div class=\"invalid-feedback\">Số điện thoại gồm 10 chữ số, bắt đầu bằng 0.</div></div><div class=\"col-md-6\"><label class=\"form-label\" for=\"i-email\">Email</label><input class=\"form-control\" id=\"i-email\" name=\"email\" type=\"email\" placeholder=\"ban@email.com\" autocomplete=email><div class=\"invalid-feedback\">Email chưa đúng.</div></div><div class=\"col-md-6\"><label class=\"form-label\" for=\"dv\">Công ty, trường học, cửa hàng</label><input class=\"form-control\" id=\"dv\" name=\"dv\" autocomplete=\"organization\" maxlength=\"190\"></div><div class=\"col-12\"><label class=\"form-label\" for=\"sp\">Sản phẩm cần báo giá *</label><textarea class=\"form-control\" id=\"sp\" name=\"sp\" rows=\"3\" required maxlength=\"2000\" placeholder=\"Tên hoặc mã sản phẩm, mỗi dòng một sản phẩm\"></textarea><div class=\"invalid-feedback\">Vui lòng nhập sản phẩm cần báo giá.</div></div><div class=\"col-12\"><label class=\"form-label\" for=\"sl\">Số lượng dự kiến</label><input class=\"form-control\" id=\"sl\" name=\"sl\" maxlength=\"120\" placeholder=\"Ví dụ: 100 ram, 50 hộp\"></div><div class=\"col-12\"><label class=\"form-label\" for=\"nd\">Ghi chú</label><textarea class=\"form-control\" id=\"nd\" name=\"nd\" rows=\"3\" maxlength=\"1500\" placeholder=\"Thời gian cần hàng, nơi giao, xuất hóa đơn...\"></textarea></div></div><button class=\"btn btn-primary btn-lg mt-3 px-5\">Gửi yêu cầu báo giá</button><div class=\"alert alert-danger mt-3 mb-0\" id=\"gui-loi\" role=\"alert\" hidden></div><p class=\"text-secondary mt-3 mb-0\">Thông tin của bạn chỉ dùng để báo giá và trả lời yêu cầu này.</p></form>
<div id=\"lh-xong\" class=\"text-center py-5\" role=\"status\" hidden><i class=\"bi bi-check-circle-fill text-primary\" style=\"font-size:64px;line-height:1\"></i><h2 class=\"h3 mt-3\" id=\"lh-tieude\"></h2><p id=\"lh-loi\"></p><div id=\"lh-nut\" class=\"d-flex flex-wrap justify-content-center gap-2 mb-3\"><a class=\"btn btn-zalo px-4\" href=\"";
        // line 4
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "zalo_url", [], "any", false, false, true, 4), "html", null, true);
        yield "\" target=\"_blank\" rel=\"noopener\" id=\"lh-zalo\" data-zalo=\"\">Chép và mở Zalo</a><a class=\"btn btn-outline-primary px-4\" id=\"lh-mail\" href=\"#\">Gửi bằng email</a></div><button type=\"button\" class=\"btn btn-link\" id=\"lh-lai\">Gửi yêu cầu khác</button></div></section></div></div>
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
        return "modules/custom/minhtriet/templates/mt-wholesale.html.twig";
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
        return array (  69 => 4,  48 => 2,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "modules/custom/minhtriet/templates/mt-wholesale.html.twig", $this->getSourcePath(...));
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
