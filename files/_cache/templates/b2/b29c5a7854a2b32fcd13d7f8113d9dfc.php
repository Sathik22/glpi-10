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

/* @roundrobin/config.form.twig */
class __TwigTemplate_4a5f40e2267c51bc57b62dd8c2b6cfe3 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 1
        yield "<div class=\"center\">
\t<p>
\t\t<h1>";
        // line 3
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("RoundRobin Settings", "roundrobin"), "html", null, true);
        yield "</h1>
\t</p>

\t<form name=\"settingsForm\" action=\"config.form.php\" method=\"post\" enctype=\"multipart/form-data\">
\t\t";
        // line 7
        yield ($context["csrf_token"] ?? null);
        yield "
\t\t<table class=\"tab_cadre_fixe\">
\t\t\t<tr>
\t\t\t\t<th colspan=\"4\">";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Enable Group Round Robin Ticket Assignment for each ITILCategory", "roundrobin"), "html", null, true);
        yield "</th>
\t\t\t</tr>
\t\t\t<tr>
\t\t\t\t<th colspan=\"4\">
\t\t\t\t\t<hr/>
\t\t\t\t</th>
\t\t\t</tr>

\t\t\t<tr>
\t\t\t\t<th colspan=\"4\">
\t\t\t\t\t";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Assign also to the original Group:", "roundrobin"), "html", null, true);
        yield "
\t\t\t\t\t&nbsp;&nbsp;
\t\t\t\t\t<input type=\"radio\" name=\"auto_assign_group\" value=\"1\" ";
        // line 22
        if (($context["auto_assign_group"] ?? null)) {
            yield " checked=\"checked\" ";
        }
        yield ">
\t\t\t\t\t";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Yes"), "html", null, true);
        yield "&nbsp;&nbsp;
\t\t\t\t\t<input type=\"radio\" name=\"auto_assign_group\" value=\"0\" ";
        // line 24
        if ( !($context["auto_assign_group"] ?? null)) {
            yield " checked=\"checked\" ";
        }
        yield ">
\t\t\t\t\t";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("No"), "html", null, true);
        yield "
\t\t\t\t</th>
\t\t\t</tr>

\t\t\t<tr>
\t\t\t\t<th colspan=\"4\">
\t\t\t\t\t<hr/>
\t\t\t\t</th>
\t\t\t</tr>
\t\t\t<tr>
\t\t\t\t<th>";
        // line 35
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("ITILCategory", "roundrobin"), "html", null, true);
        yield "</th>
\t\t\t\t<th>";
        // line 36
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Group", "roundrobin"), "html", null, true);
        yield "</th>
\t\t\t\t<th>";
        // line 37
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Members #", "roundrobin"), "html", null, true);
        yield "</th>
\t\t\t\t<th>";
        // line 38
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Settings", "roundrobin"), "html", null, true);
        yield "</th>
\t\t\t</tr>

\t\t\t";
        // line 41
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["settings"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["row"]) {
            // line 42
            yield "\t\t\t\t<tr>
\t\t\t\t\t<td>";
            // line 43
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["row"], "category_name", [], "any", false, false, false, 43), "html", null, true);
            yield "</td>
\t\t\t\t\t<td>";
            // line 44
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["row"], "group_name", [], "any", true, true, false, 44)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["row"], "group_name", [], "any", false, false, false, 44), (("<em>" . __("No group assigned", "roundrobin")) . "</em>"))) : ((("<em>" . __("No group assigned", "roundrobin")) . "</em>")));
            yield "</td>
\t\t\t\t\t<td>";
            // line 45
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["row"], "num_group_members", [], "any", true, true, false, 45)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["row"], "num_group_members", [], "any", false, false, false, 45), "<em>N/A</em>")) : ("<em>N/A</em>"));
            yield "</td>
\t\t\t\t\t<td>
\t\t\t\t\t\t<input type=\"hidden\" name=\"itilcategories_id_";
            // line 47
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["row"], "id", [], "any", false, false, false, 47), "html", null, true);
            yield "\" value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["row"], "itilcategories_id", [], "any", false, false, false, 47), "html", null, true);
            yield "\">
\t\t\t\t\t\t<input type=\"radio\" name=\"is_active_";
            // line 48
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["row"], "id", [], "any", false, false, false, 48), "html", null, true);
            yield "\" value=\"1\" ";
            if (CoreExtension::getAttribute($this->env, $this->source, $context["row"], "is_active", [], "any", false, false, false, 48)) {
                yield " checked=\"checked\" ";
            }
            yield ">
\t\t\t\t\t\t";
            // line 49
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Enabled", "roundrobin"), "html", null, true);
            yield "&nbsp;&nbsp;
\t\t\t\t\t\t<input type=\"radio\" name=\"is_active_";
            // line 50
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["row"], "id", [], "any", false, false, false, 50), "html", null, true);
            yield "\" value=\"0\" ";
            if ( !CoreExtension::getAttribute($this->env, $this->source, $context["row"], "is_active", [], "any", false, false, false, 50)) {
                yield " checked=\"checked\" ";
            }
            yield ">
\t\t\t\t\t\t";
            // line 51
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Disabled", "roundrobin"), "html", null, true);
            yield "
\t\t\t\t\t</td>
\t\t\t\t</tr>
\t\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['row'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 55
        yield "
\t\t\t<tr>
\t\t\t\t<td colspan=\"4\">
\t\t\t\t\t<hr/>
\t\t\t\t</td>
\t\t\t</tr>
\t\t\t<tr>
\t\t\t\t<td colspan=\"3\">&nbsp;</td>
\t\t\t\t<td>
\t\t\t\t\t<input type=\"submit\" name=\"save\" class=\"submit\" value=\"";
        // line 64
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Save"), "html", null, true);
        yield "\">
\t\t\t\t\t&nbsp;&nbsp;
\t\t\t\t\t<input type=\"submit\" class=\"submit\" name=\"cancel\" value=\"";
        // line 66
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Cancel"), "html", null, true);
        yield "\">
\t\t\t\t</td>
\t\t\t</tr>
\t\t</table>
\t</form>
</div>
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "@roundrobin/config.form.twig";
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
        return array (  192 => 66,  187 => 64,  176 => 55,  166 => 51,  158 => 50,  154 => 49,  146 => 48,  140 => 47,  135 => 45,  131 => 44,  127 => 43,  124 => 42,  120 => 41,  114 => 38,  110 => 37,  106 => 36,  102 => 35,  89 => 25,  83 => 24,  79 => 23,  73 => 22,  68 => 20,  55 => 10,  49 => 7,  42 => 3,  38 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "@roundrobin/config.form.twig", "/var/www/html/glpi/marketplace/roundrobin/templates/config.form.twig");
    }
}
