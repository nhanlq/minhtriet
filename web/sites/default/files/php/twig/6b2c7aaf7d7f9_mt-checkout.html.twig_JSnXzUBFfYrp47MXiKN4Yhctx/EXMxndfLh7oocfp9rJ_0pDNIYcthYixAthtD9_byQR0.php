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

/* modules/custom/minhtriet/templates/mt-checkout.html.twig */
class __TwigTemplate_c1a038c4940ecb7990bed1751f3d850b extends Template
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
        yield "<div data-mt-page=\"checkout\">
<nav aria-label=\"Đường dẫn\"><ol class=\"breadcrumb\"><li class=\"breadcrumb-item\"><a href=\"";
        // line 2
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
        yield "\">Trang chủ</a></li><li class=\"breadcrumb-item active\" aria-current=\"page\">Đặt hàng online</li></ol></nav><div id=\"dat-hang\"><div class=\"d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4\"><div><h1 class=\"h2 mb-1\">Đặt hàng online</h1><p class=\"mb-0\">Kiểm tra giỏ hàng và điền thông tin, nhân viên sẽ gọi hoặc nhắn Zalo để xác nhận.</p></div><a class=\"btn btn-zalo \" href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "zalo_url", [], "any", false, false, true, 2), "html", null, true);
        yield "\" target=\"_blank\" rel=\"noopener\">Đặt nhanh qua Zalo</a></div>
<form id=\"form-dat\" class=\"row g-4\" novalidate><div class=\"d-none\" aria-hidden=\"true\"><label>Để trống <input name=\"website\" tabindex=\"-1\" autocomplete=\"off\"></label></div><div class=\"col-lg-7 col-xl-8\"><div class=\"box d-flex flex-column gap-4\">
<section><h2 class=\"h5 mb-3\">Thông tin người nhận</h2><div class=\"row g-3\"><div class=\"col-md-6\"><label class=\"form-label\" for=\"i-ten\">Họ và tên *</label><input class=\"form-control\" id=\"i-ten\" name=\"ten\" type=\"text\" placeholder=\"Nguyễn Văn A\" autocomplete=name required><div class=\"invalid-feedback\">Vui lòng nhập họ và tên.</div></div><div class=\"col-md-6\"><label class=\"form-label\" for=\"i-sdt\">Số điện thoại *</label><input class=\"form-control\" id=\"i-sdt\" name=\"sdt\" type=\"tel\" placeholder=\"09xx xxx xxx\" autocomplete=tel required><div class=\"invalid-feedback\">Số điện thoại gồm 10 chữ số, bắt đầu bằng 0.</div></div><div class=\"col-12\"><label class=\"form-label\" for=\"i-email\">Email (không bắt buộc)</label><input class=\"form-control\" id=\"i-email\" name=\"email\" type=\"email\" placeholder=\"ban@email.com\" value=\"";
        // line 4
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["data"] ?? null), "email", [], "any", false, false, true, 4), "html", null, true);
        yield "\" autocomplete=email><div class=\"invalid-feedback\">Email chưa đúng.</div></div></div></section>
<section><h2 class=\"h5 mb-3\">Cách nhận hàng</h2><div class=\"row g-3 mb-3\"><div class=\"col-md-6\"><label class=\"pick\"><input class=\"form-check-input\" type=\"radio\" name=\"nhan\" value=\"ship\" checked><span><strong>Giao tận nơi</strong><br>Giao hàng toàn quốc</span></label></div><div class=\"col-md-6\"><label class=\"pick\"><input class=\"form-check-input\" type=\"radio\" name=\"nhan\" value=\"store\"><span><strong>Nhận tại cửa hàng</strong><br>";
        // line 5
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "address", [], "any", false, false, true, 5), "html", null, true);
        yield "</span></label></div></div><div class=\"row g-3\" id=\"kv-diachi\"><div class=\"col-md-6\"><label class=\"form-label\" for=\"tinh\">Tỉnh / Thành phố *</label><select class=\"form-select\" id=\"tinh\" name=\"tinh\"></select></div><div class=\"col-md-6\"><label class=\"form-label\" for=\"i-xa\">Phường / Xã *</label><input class=\"form-control\" id=\"i-xa\" name=\"xa\" type=\"text\" placeholder=\"Tên phường, xã\" required><div class=\"invalid-feedback\">Vui lòng nhập phường, xã.</div></div><div class=\"col-12\"><label class=\"form-label\" for=\"i-diachi\">Địa chỉ cụ thể *</label><input class=\"form-control\" id=\"i-diachi\" name=\"diachi\" type=\"text\" placeholder=\"Số nhà, tên đường, toà nhà\" autocomplete=street-address required><div class=\"invalid-feedback\">Vui lòng nhập địa chỉ giao hàng.</div></div></div></section>
<section><h2 class=\"h5 mb-3\">Thanh toán</h2><div class=\"d-flex flex-column gap-2\"><label class=\"pick\"><input class=\"form-check-input\" type=\"radio\" name=\"tt\" value=\"Khi nhận hàng\" checked><span><strong>Khi nhận hàng</strong><br>Tiền mặt (COD) hoặc tại quầy</span></label><label class=\"pick\"><input class=\"form-check-input\" type=\"radio\" name=\"tt\" value=\"Chuyển khoản ngân hàng\"><span><strong>Chuyển khoản ngân hàng</strong><br>Cửa hàng gửi số tài khoản khi xác nhận đơn</span></label></div></section>
<section><label class=\"form-label\" for=\"ghichu\">Ghi chú đơn hàng</label><textarea class=\"form-control mb-3\" id=\"ghichu\" name=\"ghichu\" rows=\"3\" placeholder=\"Giờ nhận hàng, màu sắc, yêu cầu gói quà...\"></textarea><div class=\"form-check mb-3\"><input class=\"form-check-input\" type=\"checkbox\" id=\"vat\"><label class=\"form-check-label\" for=\"vat\">Xuất hóa đơn cho công ty, trường học</label></div><div class=\"row g-3\" id=\"kv-vat\" hidden><div class=\"col-md-6\"><label class=\"form-label\" for=\"i-donvi\">Tên đơn vị *</label><input class=\"form-control\" id=\"i-donvi\" name=\"donvi\" type=\"text\" placeholder=\"\" required><div class=\"invalid-feedback\">Vui lòng nhập tên đơn vị.</div></div><div class=\"col-md-6\"><label class=\"form-label\" for=\"i-mst\">Mã số thuế *</label><input class=\"form-control\" id=\"i-mst\" name=\"mst\" type=\"text\" placeholder=\"\" required><div class=\"invalid-feedback\">Vui lòng nhập mã số thuế.</div></div><div class=\"col-md-6\"><label class=\"form-label\" for=\"i-dchd\">Địa chỉ xuất hóa đơn *</label><input class=\"form-control\" id=\"i-dchd\" name=\"dchd\" type=\"text\" placeholder=\"\" required><div class=\"invalid-feedback\">Vui lòng nhập địa chỉ.</div></div><div class=\"col-md-6\"><label class=\"form-label\" for=\"i-emailhd\">Email nhận hóa đơn</label><input class=\"form-control\" id=\"i-emailhd\" name=\"emailhd\" type=\"email\" placeholder=\"\"><div class=\"invalid-feedback\">Email chưa đúng.</div></div></div></section></div></div>
<aside class=\"col-lg-5 col-xl-4\"><div class=\"soft p-4\"><h2 class=\"h5 mb-3\">Giỏ hàng (<span id=\"so-mon\">0</span> sản phẩm)</h2><div id=\"gio-trong\" hidden><p>Giỏ hàng đang trống.</p><a class=\"btn btn-outline-primary mb-3\" href=\"";
        // line 8
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
        yield "\">Chọn sản phẩm</a></div><div id=\"dong\"></div><div class=\"border-top pt-3\"><div class=\"d-flex justify-content-between\"><span>Tạm tính</span><span data-tong></span></div><div class=\"d-flex justify-content-between\"><span>Phí giao hàng</span><span id=\"phi\"></span></div><div class=\"d-flex justify-content-between align-items-baseline fw-bold mt-1\"><span>Tổng tiền hàng</span><span class=\"price fs-3\" data-tong></span></div></div><button class=\"btn btn-primary btn-lg w-100 mt-3\" id=\"gui-don\">Gửi đơn hàng</button><div class=\"alert alert-danger mt-3 mb-0\" id=\"gui-loi\" role=\"alert\" hidden></div><p class=\"small mb-0 mt-3\">Đổi trả trong 7 ngày. Bạn chưa phải trả tiền ở bước này.</p></div></aside></form></div>
<section id=\"xong\" class=\"mx-auto text-center py-4\" style=\"max-width:640px\" role=\"status\" hidden><i class=\"bi bi-check-circle-fill text-primary\" style=\"font-size:72px;line-height:1\"></i><h1 class=\"h2 mt-3\" id=\"xong-tieude\"></h1><p class=\"fs-5\" id=\"xong-loi\"></p><pre class=\"soft text-start p-4 fs-6\" style=\"white-space:pre-wrap;font-family:inherit\" id=\"xong-text\"></pre><div class=\"d-flex flex-wrap justify-content-center gap-2\"><a class=\"btn btn-zalo btn-lg\" href=\"";
        // line 9
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["shop"] ?? null), "zalo_url", [], "any", false, false, true, 9), "html", null, true);
        yield "\" target=\"_blank\" rel=\"noopener\" id=\"xong-zalo\" data-zalo=\"\">Mở Zalo</a><a class=\"btn btn-outline-primary btn-lg\" href=\"";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("minhtriet.list"));
        yield "\">Mua thêm</a></div></section>
</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["shop", "data"]);        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "modules/custom/minhtriet/templates/mt-checkout.html.twig";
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
        return array (  69 => 9,  65 => 8,  59 => 5,  55 => 4,  48 => 2,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "modules/custom/minhtriet/templates/mt-checkout.html.twig", $this->getSourcePath(...));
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
