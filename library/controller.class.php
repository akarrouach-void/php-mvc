<?php

class Controller {

    protected $_model;
    protected $_controller;
    protected $_action;
    protected $_template;
    private $_modelInstances = [];

    function __set($name, $value) {
        if ($name[0] === '_') {
            $this->$name = $value;
        } else {
            $this->_modelInstances[$name] = $value;
        }
    }

    function __get($name) {
        if (isset($this->_modelInstances[$name])) {
            return $this->_modelInstances[$name];
        }
        return null;
    }

    function __construct($model, $controller, $action) {

        $this->_controller = $controller;
        $this->_action     = $action;
        $this->_model      = $model;

        $this->$model      = new $model;
        $this->_template   = new Template($controller, $action);
    }

    function set($name, $value) {
        $this->_template->set($name, $value);
    }

    function __destruct() {
        $this->_template->render();
    }
}