<?php

namespace Kanboard\Plugin\HelloWorld;

use Kanboard\Core\Plugin\Base;

class Plugin extends Base
{
    /** Executed when the plugin is loaded */
    public function initialize()
    {
        // Inject a custom section into the dashboard by overriding the dashboard template
        // The first argument is the original Kanboard template name to override,
        // the second argument is the path to the plugin template file.
        //$this->template->setTemplateOverride('dashboard/dashboard', 'plugins/HelloWorld/Template/dashboard/section.php');

        $this->template->hook->attach('template:dashboard:sidebar', 'HelloWorld:dashboard/section');
    }

    /** Specifies the Kanboard version compatible with the plugin. I'm not 100% sure what to put here, so I just put in the latest release */
    public function getCompatibleVersion()
    {
        // Examples:
        // >=1.0.37
        // <1.0.37
        // <=1.0.37
        return '>=1.2.47';
    }

    /** Returns all classes that should be stored in the dependency injection container. */
    public function getClasses() {
        return array();
    }

    /** Listens to internal events */
    public function on($event, $callback) {}

    /** Returns the plugin name (must match the plugins.json "title": entry for “Plugin Directory” version update notifications to work). */
    public function getPluginName()
    {
        return 'Hello World';
    }

    /** Returns the plugin author */
    public function getPluginAuthor()
    {
        return "Your Name";
    }

    /** Returns the plugin version */
    public function getPluginVersion()
    {
        return "1.0";
    }

    /** Returns the plugin description */
    public function getPluginDescription()
    {
        return "Hello World plugin sample";
    }

    /** Returns the plugin homepage (link) */
    public function getPluginHomepage()
    {
        return "https://example.com";
    }
    
    /** Overrides default HTTP CSP rules */
    public function setContentSecurityPolicy(array $rules)
    {
        return array(); //?
    }

    /** If present, this method is executed automatically when the event app.bootstrap is triggered */
    public function onStartup()
    {
    }

}
