<?php
namespace HIEQueryUI\Examples;
use HIEQueryUI\{Container, Checkbox, Button, Label, Html, Widget, onClick};

class CheckboxDemo extends Container implements onClick {
    public $updates;
    public $receipts;
    public $toggle;
    public $reset;
    public $status;

    public function __construct() {
        parent::__construct();
        $this->add(new Label(Html::raw('<h1>Checkboxes</h1>')));
        $this->updates = new Checkbox('Receive updates');
        $this->receipts = new Checkbox('Email receipts');
        $this->receipts->checked = true;
        foreach (array($this->updates, $this->receipts) as $option) {
            $option->addClickListener($this);
            $this->add(new Label($option->title, $option));
            $this->add($option);
        }
        $this->toggle = new Button('Disable Receive updates');
        $this->reset = new Button('Clear choices');
        foreach (array($this->toggle, $this->reset) as $button) {
            $button->addClickListener($this);
            $this->add($button);
        }
        $this->status = new Label('Updates: no; receipts: yes');
        $this->add($this->status);
    }

    public function onClick(Widget $widget) {
        if ($widget === $this->toggle) {
            $this->updates->disabled = !$this->updates->disabled;
            $this->toggle->title = $this->updates->disabled ? 'Enable Receive updates' : 'Disable Receive updates';
        }
        if ($widget === $this->reset) {
            $this->updates->checked = false;
            $this->receipts->checked = false;
        }
        $this->status->text = 'Updates: '.($this->updates->checked ? 'yes' : 'no').'; receipts: '.($this->receipts->checked ? 'yes' : 'no');
    }
}
