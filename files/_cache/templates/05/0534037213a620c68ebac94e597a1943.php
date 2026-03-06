<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* pages/admin/inventory/agent.html.twig */
class __TwigTemplate_3707725e33025f3e765a6e4e3f907b68 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'more_fields' => [$this, 'block_more_fields'],
        ];
    }

    protected function doGetParent(array $context)
    {
        // line 34
        return "generic_show_form.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 35
        $macros["fields"] = $this->macros["fields"] = $this->loadTemplate("components/form/fields_macros.html.twig", "pages/admin/inventory/agent.html.twig", 35)->unwrap();
        // line 36
        $context["params"] = (($context["params"]) ?? ([]));
        // line 37
        $context["field_options"] = (($context["field_options"]) ?? ([]));
        // line 34
        $this->parent = $this->loadTemplate("generic_show_form.html.twig", "pages/admin/inventory/agent.html.twig", 34);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 39
    public function block_more_fields($context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 40
        yield "    ";
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["locked", (($__internal_compile_0 = CoreExtension::getAttribute($this->env, $this->source,         // line 42
($context["item"] ?? null), "fields", [], "any", false, false, false, 42)) && is_array($__internal_compile_0) || $__internal_compile_0 instanceof ArrayAccess ? ($__internal_compile_0["locked"] ?? null) : null), __("Locked"),         // line 44
($context["field_options"] ?? null)], 40, $context, $this->getSourceContext());
        // line 45
        yield "

    ";
        // line 47
        yield CoreExtension::callMacro($macros["fields"], "macro_textField", ["deviceid", (($__internal_compile_1 = CoreExtension::getAttribute($this->env, $this->source,         // line 49
($context["item"] ?? null), "fields", [], "any", false, false, false, 49)) && is_array($__internal_compile_1) || $__internal_compile_1 instanceof ArrayAccess ? ($__internal_compile_1["deviceid"] ?? null) : null), __("Device id"),         // line 51
($context["field_options"] ?? null)], 47, $context, $this->getSourceContext());
        // line 52
        yield "

    ";
        // line 54
        yield CoreExtension::callMacro($macros["fields"], "macro_numberField", ["port", (($__internal_compile_2 = CoreExtension::getAttribute($this->env, $this->source,         // line 56
($context["item"] ?? null), "fields", [], "any", false, false, false, 56)) && is_array($__internal_compile_2) || $__internal_compile_2 instanceof ArrayAccess ? ($__internal_compile_2["port"] ?? null) : null), _n("Port", "Ports", 1),         // line 58
($context["field_options"] ?? null)], 54, $context, $this->getSourceContext());
        // line 59
        yield "

    ";
        // line 61
        yield CoreExtension::callMacro($macros["fields"], "macro_htmlField", ["Agent", (($__internal_compile_3 = CoreExtension::getAttribute($this->env, $this->source,         // line 63
($context["item"] ?? null), "fields", [], "any", false, false, false, 63)) && is_array($__internal_compile_3) || $__internal_compile_3 instanceof ArrayAccess ? ($__internal_compile_3["remote_addr"] ?? null) : null), __("Public contact address"),         // line 65
($context["field_options"] ?? null)], 61, $context, $this->getSourceContext());
        // line 66
        yield "

    ";
        // line 68
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownArrayField", ["itemtype", (($__internal_compile_4 = CoreExtension::getAttribute($this->env, $this->source,         // line 70
($context["item"] ?? null), "fields", [], "any", false, false, false, 70)) && is_array($__internal_compile_4) || $__internal_compile_4 instanceof ArrayAccess ? ($__internal_compile_4["itemtype"] ?? null) : null),         // line 71
($context["itemtypes"] ?? null), __("Item type"),         // line 73
($context["field_options"] ?? null)], 68, $context, $this->getSourceContext());
        // line 74
        yield "

    ";
        // line 76
        if ( !CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "isNewItem", [], "method", false, false, false, 76)) {
            // line 77
            yield "        ";
            $context["asset_item"] = $this->extensions['Glpi\Application\View\Extension\ItemtypeExtension']->getItem((($__internal_compile_5 = CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "fields", [], "any", false, false, false, 77)) && is_array($__internal_compile_5) || $__internal_compile_5 instanceof ArrayAccess ? ($__internal_compile_5["itemtype"] ?? null) : null), (($__internal_compile_6 = CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "fields", [], "any", false, false, false, 77)) && is_array($__internal_compile_6) || $__internal_compile_6 instanceof ArrayAccess ? ($__internal_compile_6["items_id"] ?? null) : null));
            // line 78
            yield "        ";
            yield CoreExtension::callMacro($macros["fields"], "macro_htmlField", ["items_id", CoreExtension::getAttribute($this->env, $this->source,             // line 80
($context["asset_item"] ?? null), "getLink", [], "method", false, false, false, 80), __("Item link"),             // line 82
($context["field_options"] ?? null)], 78, $context, $this->getSourceContext());
            // line 83
            yield "
        <input type=\"hidden\" name=\"items_id\" value=\"";
            // line 84
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($__internal_compile_7 = CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "fields", [], "any", false, false, false, 84)) && is_array($__internal_compile_7) || $__internal_compile_7 instanceof ArrayAccess ? ($__internal_compile_7["items_id"] ?? null) : null), "html", null, true);
            yield "\">

        ";
            // line 86
            $context["versions"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 87
                yield "            ";
                $context["versions_array"] = $this->extensions['Glpi\Application\View\Extension\PhpExtension']->call("importArrayFromDB", [($context["versions_field"] ?? null)]);
                // line 88
                yield "            ";
                if (Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["versions_array"] ?? null))) {
                    // line 89
                    yield "                <ul>
                ";
                    // line 90
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(($context["versions_array"] ?? null));
                    foreach ($context['_seq'] as $context["module"] => $context["version"]) {
                        // line 91
                        yield "                    <li><strong>";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["module"], "html", null, true);
                        yield "</strong>: ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["version"], "html", null, true);
                        yield "</li>
                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_iterated'], $context['module'], $context['version'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 93
                    yield "                </ul>
            ";
                } elseif (Twig\Extension\CoreExtension::length($this->env->getCharset(),                 // line 94
($context["versions_field"] ?? null))) {
                    // line 95
                    yield "                ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["versions_field"] ?? null), "html", null, true);
                    yield "
            ";
                }
                // line 97
                yield "        ";
                return; yield '';
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 98
            yield "        ";
            yield CoreExtension::callMacro($macros["fields"], "macro_htmlField", ["versions",             // line 100
($context["versions"] ?? null), _n("Version", "Versions", 1),             // line 102
($context["field_options"] ?? null)], 98, $context, $this->getSourceContext());
            // line 103
            yield "

        ";
            // line 105
            yield CoreExtension::callMacro($macros["fields"], "macro_readOnlyField", ["tag", (($__internal_compile_8 = CoreExtension::getAttribute($this->env, $this->source,             // line 107
($context["item"] ?? null), "fields", [], "any", false, false, false, 107)) && is_array($__internal_compile_8) || $__internal_compile_8 instanceof ArrayAccess ? ($__internal_compile_8["tag"] ?? null) : null), __("Tag"),             // line 109
($context["field_options"] ?? null)], 105, $context, $this->getSourceContext());
            // line 110
            yield "

        ";
            // line 112
            yield CoreExtension::callMacro($macros["fields"], "macro_readOnlyField", ["useragent", (($__internal_compile_9 = CoreExtension::getAttribute($this->env, $this->source,             // line 114
($context["item"] ?? null), "fields", [], "any", false, false, false, 114)) && is_array($__internal_compile_9) || $__internal_compile_9 instanceof ArrayAccess ? ($__internal_compile_9["useragent"] ?? null) : null), __("Useragent"),             // line 116
($context["field_options"] ?? null)], 112, $context, $this->getSourceContext());
            // line 117
            yield "

        ";
            // line 119
            yield CoreExtension::callMacro($macros["fields"], "macro_htmlField", ["last_contact", $this->extensions['Glpi\Application\View\Extension\PhpExtension']->call("Html::convDateTime", [(($__internal_compile_10 = CoreExtension::getAttribute($this->env, $this->source,             // line 121
($context["item"] ?? null), "fields", [], "any", false, false, false, 121)) && is_array($__internal_compile_10) || $__internal_compile_10 instanceof ArrayAccess ? ($__internal_compile_10["last_contact"] ?? null) : null)]), __("Last contact"),             // line 123
($context["field_options"] ?? null)], 119, $context, $this->getSourceContext());
            // line 124
            yield "

        <h2 class=\"header\">";
            // line 126
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Agent configuration"), "html", null, true);
            yield "</h2>

        ";
            // line 128
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(["threads_networkdiscovery" => __("Network discovery threads"), "timeout_networkdiscovery" => __("Network discovery timeout"), "threads_networkinventory" => __("Network inventory threads"), "timeout_networkinventory" => __("Network inventory timeout")]);
            foreach ($context['_seq'] as $context["netfield"] => $context["netlabel"]) {
                // line 134
                yield "            ";
                $context["general"] = __("General setup");
                // line 135
                yield "            ";
                if (($this->extensions['Glpi\Application\View\Extension\ConfigExtension']->config($context["netfield"]) != null)) {
                    // line 136
                    yield "                ";
                    $context["general"] = Twig\Extension\CoreExtension::sprintf("%1\$s (%2\$s)", ($context["general"] ?? null), $this->extensions['Glpi\Application\View\Extension\ConfigExtension']->config($context["netfield"]));
                    // line 137
                    yield "            ";
                }
                // line 138
                yield "
            ";
                // line 139
                yield CoreExtension::callMacro($macros["fields"], "macro_dropdownNumberField", [                // line 140
$context["netfield"], (($__internal_compile_11 = CoreExtension::getAttribute($this->env, $this->source,                 // line 141
($context["item"] ?? null), "fields", [], "any", false, false, false, 141)) && is_array($__internal_compile_11) || $__internal_compile_11 instanceof ArrayAccess ? ($__internal_compile_11[$context["netfield"]] ?? null) : null),                 // line 142
$context["netlabel"], Twig\Extension\CoreExtension::merge(                // line 143
($context["field_options"] ?? null), ["min" => 1, "toadd" => [                // line 146
($context["general"] ?? null)]])], 139, $context, $this->getSourceContext());
                // line 149
                yield "
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['netfield'], $context['netlabel'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 151
            yield "
        <h2 class=\"header\">";
            // line 152
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Supported tasks"), "html", null, true);
            yield "*</h2>

        ";
            // line 154
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(["use_module_wake_on_lan" => __("Wake on LAN"), "use_module_computer_inventory" => __("Computer inventory"), "use_module_esx_remote_inventory" => __("ESX remote inventory"), "use_module_network_inventory" => __("Network inventory (SNMP)"), "use_module_network_discovery" => __("Network discovery (SNMP)"), "use_module_package_deployment" => __("Package Deployment"), "use_module_collect_data" => __("Collect data"), "use_module_remote_inventory" => __("Remote inventory")]);
            foreach ($context['_seq'] as $context["modulefield"] => $context["modulelabel"]) {
                // line 164
                yield "
        ";
                // line 165
                if ((($__internal_compile_12 = CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "fields", [], "any", false, false, false, 165)) && is_array($__internal_compile_12) || $__internal_compile_12 instanceof ArrayAccess ? ($__internal_compile_12[$context["modulefield"]] ?? null) : null)) {
                    // line 166
                    yield "            ";
                    $context["html"] = "<i class=\"ti ti-check\"></i>";
                    // line 167
                    yield "        ";
                } else {
                    // line 168
                    yield "            ";
                    $context["html"] = "";
                    // line 169
                    yield "        ";
                }
                // line 170
                yield "
        ";
                // line 171
                yield CoreExtension::callMacro($macros["fields"], "macro_htmlField", ["", ($context["html"] ?? null), $context["modulelabel"]], 171, $context, $this->getSourceContext());
                yield "
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['modulefield'], $context['modulelabel'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 173
            yield "        <i>* ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("when reported by GLPI agent via native inventory"), "html", null, true);
            yield "</i>
    ";
        }
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "pages/admin/inventory/agent.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  270 => 173,  262 => 171,  259 => 170,  256 => 169,  253 => 168,  250 => 167,  247 => 166,  245 => 165,  242 => 164,  238 => 154,  233 => 152,  230 => 151,  223 => 149,  221 => 146,  220 => 143,  219 => 142,  218 => 141,  217 => 140,  216 => 139,  213 => 138,  210 => 137,  207 => 136,  204 => 135,  201 => 134,  197 => 128,  192 => 126,  188 => 124,  186 => 123,  185 => 121,  184 => 119,  180 => 117,  178 => 116,  177 => 114,  176 => 112,  172 => 110,  170 => 109,  169 => 107,  168 => 105,  164 => 103,  162 => 102,  161 => 100,  159 => 98,  155 => 97,  149 => 95,  147 => 94,  144 => 93,  133 => 91,  129 => 90,  126 => 89,  123 => 88,  120 => 87,  118 => 86,  113 => 84,  110 => 83,  108 => 82,  107 => 80,  105 => 78,  102 => 77,  100 => 76,  96 => 74,  94 => 73,  93 => 71,  92 => 70,  91 => 68,  87 => 66,  85 => 65,  84 => 63,  83 => 61,  79 => 59,  77 => 58,  76 => 56,  75 => 54,  71 => 52,  69 => 51,  68 => 49,  67 => 47,  63 => 45,  61 => 44,  60 => 42,  58 => 40,  54 => 39,  49 => 34,  47 => 37,  45 => 36,  43 => 35,  36 => 34,);
    }

    public function getSourceContext()
    {
        return new Source("", "pages/admin/inventory/agent.html.twig", "/var/www/html/glpi/templates/pages/admin/inventory/agent.html.twig");
    }
}
