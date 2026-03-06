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

/* @formcreator/components/form/form_taglist.html.twig */
class __TwigTemplate_9b7dade28debf0692fe3006dc03d5198 extends Template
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
        // line 30
        yield "
";
        // line 31
        $macros["fields"] = $this->macros["fields"] = $this->loadTemplate("components/form/fields_macros.html.twig", "@formcreator/components/form/form_taglist.html.twig", 31)->unwrap();
        // line 32
        yield "
<div class=\"card-body d-flex flex-wrap\">
    <div class=\"col-12 col-xxl-";
        // line 34
        yield ((($context["item_has_pictures"] ?? null)) ? ("9") : ("12"));
        yield " flex-column\">
        <div class=\"d-flex flex-row flex-wrap flex-xl-nowrap\">
        <div class=\"row flex-row align-items-start flex-grow-1\">
            <div class=\"row flex-row\">
                <table class=\"table\">
                    <tr><th colspan=\"5\">";
        // line 39
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("List of available tags"), "html", null, true);
        yield "</th></tr>
                    <tr>
                        <th colspan=\"2\">";
        // line 41
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(_n("Question", "Questions", 1, "formcreator"), "html", null, true);
        yield "</th>
                        <th>";
        // line 42
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Title"), "html", null, true);
        yield "</th>
                        <th>";
        // line 43
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(_n("Answer", "Answers", 1, "formcreator"), "html", null, true);
        yield "</th>
                        <th>";
        // line 44
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(_n("Section", "Sections", 1, "formcreator"), "html", null, true);
        yield "</th>
                    </tr>
                    <tr>
                        <td colspan=\"2\"><strong>";
        // line 47
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Full form", "formcreator"), "html", null, true);
        yield "</strong></td>
                        <td>-</td>
                        <td><strong>##FULLFORM##</strong></td>
                        <td>-</td>
                    </tr>
                     ";
        // line 52
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["extra_tags"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["tag"]) {
            // line 53
            yield "                        <tr>
                            <td colspan=\"2\"><strong>";
            // line 54
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tag"], "question", [], "any", false, false, false, 54), "html", null, true);
            yield "</strong></td>
                            <td>";
            // line 55
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tag"], "title", [], "any", false, false, false, 55), "html", null, true);
            yield "</td>
                            <td><strong>";
            // line 56
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tag"], "answer", [], "any", false, false, false, 56), "html", null, true);
            yield "</strong></td>
                            <td>";
            // line 57
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tag"], "section", [], "any", false, false, false, 57), "html", null, true);
            yield "</td>
                        </tr>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['tag'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 60
        yield "                    ";
        $context["sections"] = $this->extensions['Glpi\Application\View\Extension\PhpExtension']->call("PluginFormcreatorQuestion::getQuestionsFromFormBySection", [($context["item"] ?? null)]);
        // line 61
        yield "                    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["sections"] ?? null));
        foreach ($context['_seq'] as $context["sectionName"] => $context["questions"]) {
            // line 62
            yield "                        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable($context["questions"]);
            foreach ($context['_seq'] as $context["questionId"] => $context["questionName"]) {
                // line 63
                yield "                            <tr>
                                <td colspan=\"2\">";
                // line 64
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["questionName"], "html", null, true);
                yield "</td>
                                <td>##question_";
                // line 65
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["questionId"], "html", null, true);
                yield "##</td>
                                <td>##answer_";
                // line 66
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["questionId"], "html", null, true);
                yield "##</td>
                                <td>";
                // line 67
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["sectionName"], "html", null, true);
                yield "</td>
                            </tr>
                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['questionId'], $context['questionName'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 70
            yield "                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['sectionName'], $context['questions'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 71
        yield "                </table>
            </div> ";
        // line 73
        yield "        </div> ";
        // line 74
        yield "        </div> ";
        // line 75
        yield "    </div>
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "@formcreator/components/form/form_taglist.html.twig";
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
        return array (  164 => 75,  162 => 74,  160 => 73,  157 => 71,  151 => 70,  142 => 67,  138 => 66,  134 => 65,  130 => 64,  127 => 63,  122 => 62,  117 => 61,  114 => 60,  105 => 57,  101 => 56,  97 => 55,  93 => 54,  90 => 53,  86 => 52,  78 => 47,  72 => 44,  68 => 43,  64 => 42,  60 => 41,  55 => 39,  47 => 34,  43 => 32,  41 => 31,  38 => 30,);
    }

    public function getSourceContext()
    {
        return new Source("{#
 # ---------------------------------------------------------------------
 # Formcreator is a plugin which allows creation of custom forms of
 # easy access.
 # ---------------------------------------------------------------------
 # LICENSE
 #
 # This file is part of Formcreator.
 #
 # Formcreator is free software; you can redistribute it and/or modify
 # it under the terms of the GNU General Public License as published by
 # the Free Software Foundation; either version 2 of the License, or
 # (at your option) any later version.
 #
 # Formcreator is distributed in the hope that it will be useful,
 # but WITHOUT ANY WARRANTY; without even the implied warranty of
 # MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 # GNU General Public License for more details.
 #
 # You should have received a copy of the GNU General Public License
 # along with Formcreator. If not, see <http://www.gnu.org/licenses/>.
 # ---------------------------------------------------------------------
 # @copyright Copyright © 2011 - 2021 Teclib'
 # @license   http://www.gnu.org/licenses/gpl.txt GPLv3+
 # @link      https://github.com/pluginsGLPI/formcreator/
 # @link      https://pluginsglpi.github.io/formcreator/
 # @link      http://plugins.glpi-project.org/#/plugin/formcreator
 # ---------------------------------------------------------------------
 #}

{% import 'components/form/fields_macros.html.twig' as fields %}

<div class=\"card-body d-flex flex-wrap\">
    <div class=\"col-12 col-xxl-{{ item_has_pictures ? '9' : '12' }} flex-column\">
        <div class=\"d-flex flex-row flex-wrap flex-xl-nowrap\">
        <div class=\"row flex-row align-items-start flex-grow-1\">
            <div class=\"row flex-row\">
                <table class=\"table\">
                    <tr><th colspan=\"5\">{{ __('List of available tags') }}</th></tr>
                    <tr>
                        <th colspan=\"2\">{{ _n('Question', 'Questions', 1, 'formcreator') }}</th>
                        <th>{{ __('Title') }}</th>
                        <th>{{ _n('Answer', 'Answers', 1, 'formcreator') }}</th>
                        <th>{{ _n('Section', 'Sections', 1, 'formcreator') }}</th>
                    </tr>
                    <tr>
                        <td colspan=\"2\"><strong>{{ __('Full form', 'formcreator') }}</strong></td>
                        <td>-</td>
                        <td><strong>##FULLFORM##</strong></td>
                        <td>-</td>
                    </tr>
                     {% for tag in extra_tags %}
                        <tr>
                            <td colspan=\"2\"><strong>{{ tag.question }}</strong></td>
                            <td>{{ tag.title }}</td>
                            <td><strong>{{ tag.answer }}</strong></td>
                            <td>{{ tag.section }}</td>
                        </tr>
                    {% endfor %}
                    {% set sections = call('PluginFormcreatorQuestion::getQuestionsFromFormBySection', [item]) %}
                    {% for sectionName, questions in sections %}
                        {% for questionId, questionName in questions %}
                            <tr>
                                <td colspan=\"2\">{{ questionName }}</td>
                                <td>##question_{{ questionId }}##</td>
                                <td>##answer_{{ questionId }}##</td>
                                <td>{{ sectionName }}</td>
                            </tr>
                        {% endfor %}
                    {% endfor %}
                </table>
            </div> {# .row #}
        </div> {# .row #}
        </div> {# .flex-row #}
    </div>
", "@formcreator/components/form/form_taglist.html.twig", "/var/www/html/glpi/marketplace/formcreator/templates/components/form/form_taglist.html.twig");
    }
}
