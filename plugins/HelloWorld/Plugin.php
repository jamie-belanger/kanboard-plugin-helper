<?php

namespace Kanboard\Plugin\HelloWorld;

use Kanboard\Core\Plugin\Base;

class Plugin extends Base
{
    /** Executed when the plugin is loaded */
    public function initialize()
    {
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
