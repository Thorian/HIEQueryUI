<?php
namespace HIEQueryUI\Examples;
use HIEQueryUI\{Container, RadioButton, Button, Label, Html, Widget, onClick, onChange};

class RadioButtonDemo extends Container implements onClick, onChange {
    public $delivery;
    public $payment;
    public $toggle;
    public $clear;
    public $status;

    public function __construct() {
        parent::__construct();
        $this->add(new Label(Html::raw('<h1>Radio buttons</h1>')));
        $this->delivery = new RadioButton('Delivery', array('pickup' => 'Pick up', 'ship' => 'Ship'));
        $this->payment = new RadioButton('Payment', array('cash' => 'Cash', 'card' => 'Card'));
        $this->payment->value = 'card';
        foreach (array($this->delivery, $this->payment) as $group) {
            $group->addChangeListener($this);
            $this->add(new Label($group->title));
            $this->add($group);
        }
        $this->toggle = new Button('Disable delivery');
        $this->clear = new Button('Clear delivery');
        foreach (array($this->toggle, $this->clear) as $button) {
            $button->addClickListener($this);
            $this->add($button);
        }
        $this->status = new Label('Delivery: none; payment: card');
        $this->add($this->status);
    }

    public function onChange(Widget $widget) { $this->refreshStatus(); }
    public function onClick(Widget $widget) {
        if ($widget === $this->toggle) {
            $this->delivery->disabled = !$this->delivery->disabled;
            $this->toggle->title = $this->delivery->disabled ? 'Enable delivery' : 'Disable delivery';
        }
        if ($widget === $this->clear) $this->delivery->value = '';
        $this->refreshStatus();
    }
    private function refreshStatus(): void {
        $this->status->text = 'Delivery: '.($this->delivery->value === '' ? 'none' : $this->delivery->value).'; payment: '.$this->payment->value;
    }
}
