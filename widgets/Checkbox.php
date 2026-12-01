<?php
namespace HIEQueryUI;
class Checkbox extends Button {
    public function __construct($title = '') { parent::__construct($title); }

    public function __get($key) {
        return $key === 'checked' ? $this->value === '1' : parent::__get($key);
    }

    public function __set($key, $value) {
        if ($key === 'checked') {
            if (!is_bool($value)) throw new \InvalidArgumentException('Checked must be a boolean.');
            $key = 'value';
        }
        if ($key === 'value') {
            if (!in_array($value, array(true, false, 1, 0, '1', ''), true)) {
                throw new \InvalidArgumentException('Checkbox value must be true, false, 1, 0, "1", or an empty string.');
            }
            $value = $value === true || $value === 1 || $value === '1' ? '1' : '';
        }
        parent::__set($key, $value);
    }

    public function dispatch(string $event, string $data): void {
        if (!$this->canHandle($event)) throw new \InvalidArgumentException('Event has no registered listener.');
        $value = base64_decode($data, true);
        if ($value === false) throw new \InvalidArgumentException('Invalid event data.');
        if ($value !== '' && $value !== '1') {
            $this->changed();
            return;
        }
        parent::dispatch($event, $data);
    }

    public function show() {
        $this->displayed();
        $event = $this->canHandle('onClick') ? ' onchange="eventcall(\''.$this->id.'\',\'onClick\')"' : '';
        return '<input type="checkbox" id="'.Html::escape($this->id).'" aria-label="'.Html::escape($this->ariaLabel !== '' ? $this->ariaLabel : $this->title).'" class="'.Html::escape(implode(' ', $this->classes)).'"'.$event.($this->value === '1' ? ' checked' : '').($this->disabled ? ' disabled' : '').'>';
    }
}
