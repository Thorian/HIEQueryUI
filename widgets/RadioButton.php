<?php
namespace HIEQueryUI;

class RadioButton extends InteractableWidget {
    protected string $title;
    protected array $options = array();
    protected bool $disabled = false;

    public function __construct(string $title = '', array $options = array()) {
        parent::__construct();
        $this->title = $title;
        $this->setOptions($options);
    }

    public function setOptions(array $options): void {
        foreach ($options as $key => $label) {
            if ((string)$key === '' || !is_string($label) || preg_match('//u', (string)$key) !== 1 || preg_match('//u', $label) !== 1) {
                throw new \InvalidArgumentException('Radio options need nonempty UTF-8 keys and text labels.');
            }
        }
        $this->options = $options;
        if ($this->value !== '' && !array_key_exists($this->value, $options)) $this->value = '';
        $this->changed();
    }

    public function __set($key, $value) {
        if ($key === 'options') {
            if (!is_array($value)) throw new \InvalidArgumentException('Options must be an array.');
            $this->setOptions($value);
            return;
        }
        if ($key === 'value' && (!is_string($value) || ($value !== '' && !array_key_exists($value, $this->options)))) {
            throw new \InvalidArgumentException('Select an available radio option or an empty string.');
        }
        parent::__set($key, $value);
    }

    public function canHandle(string $event): bool {
        return !$this->disabled && $event === 'onChange' && parent::canHandle($event);
    }

    public function dispatch(string $event, string $data): void {
        if (!$this->canHandle($event)) throw new \InvalidArgumentException('Event has no registered listener.');
        $value = base64_decode($data, true);
        if ($value === false) throw new \InvalidArgumentException('Invalid event data.');
        if ($value === '' || !array_key_exists($value, $this->options)) {
            $this->changed();
            return;
        }
        parent::dispatch($event, $data);
    }

    public function show() {
        $this->displayed();
        $html = '<div id="'.Html::escape($this->id).'" role="radiogroup" aria-label="'.Html::escape($this->title).'" class="'.Html::escape(implode(' ', $this->classes)).'"'.($this->disabled ? ' aria-disabled="true"' : '').'>';
        foreach ($this->options as $key => $label) {
            $key = (string)$key;
            $optionId = $this->id.'-'.hash('sha256', $key);
            $event = $this->canHandle('onChange') ? ' onchange="eventcall(\''.$this->id.'\',\'onChange\',this.value)"' : '';
            $html .= '<label for="'.$optionId.'"><input type="radio" id="'.$optionId.'" name="'.$this->id.'" value="'.Html::escape($key).'"'.$event.($this->value === $key ? ' checked' : '').($this->disabled ? ' disabled' : '').'> '.Html::escape($label).'</label> ';
        }
        return $html.'</div>';
    }
}
