<?php
use HIEQueryUI\{Checkbox, Label, Widget, HIEQueryUI};
$choice = new Checkbox("Updates <Zo\u{00EB}> \u{1F99E}");
check($choice->checked === false && $choice->value === '', 'checkbox defaults to canonical unchecked state');
check(str_contains($choice->show(), "Updates &lt;Zo\u{00EB}&gt; \u{1F99E}"), 'checkbox title escaped');
foreach (array(true, 1, '1') as $value) {
    $choice->value = $value;
    check($choice->checked && $choice->value === '1' && str_contains($choice->show(), ' checked'), 'checked assignments normalize');
}
foreach (array(false, 0, '') as $value) {
    $choice->value = $value;
    check(!$choice->checked && $choice->value === '' && !str_contains($choice->show(), ' checked'), 'unchecked assignments normalize');
}
$choice->checked = true;
check(isset(Widget::$changed[$choice->getId()]), 'checked alias queues refresh');
foreach (array('0', 'yes', 2, null, array()) as $value) {
    check(fails(fn() => $choice->value = $value) && $choice->checked, 'invalid assignment leaves accepted state');
}
check(fails(fn() => $choice->checked = '1') && $choice->checked, 'checked alias requires boolean');
$label = new Label('Updates', $choice);
check(str_contains($label->show(), 'for="'.$choice->getId().'"'), 'native label targets checkbox root');
require_once dirname(__DIR__).'/examples/CheckboxDemo.php';
$choiceApp = unserialize(serialize(new HIEQueryUI(new \HIEQueryUI\Examples\CheckboxDemo(), 'ajax')));
$demo = $choiceApp->entrypoint; $demo->show();
check(!$demo->updates->checked && $demo->receipts->checked, 'independent checkbox state survives session');
[$status] = request($choiceApp, $demo->updates->getId(), 'onClick', '1');
check($status === 200 && $demo->updates->checked && $demo->status->text === 'Updates: yes; receipts: yes', 'listener sees accepted checked state');
[$status, $body] = request($choiceApp, $demo->updates->getId(), 'onClick', 'false');
check($status === 200 && $demo->updates->checked && $demo->status->text === 'Updates: yes; receipts: yes', 'invalid browser value does not invoke listener');
check(str_contains(base64_decode(json_decode($body, true)[0][$demo->updates->getId()]), ' checked'), 'rejected browser value restores accepted markup');
[$status] = request($choiceApp, $demo->updates->getId(), 'onClick', '');
check($status === 200 && !$demo->updates->checked && $demo->receipts->checked, 'unchecked event remains independent');
request($choiceApp, $demo->toggle->getId(), 'onClick');
[$status] = request($choiceApp, $demo->updates->getId(), 'onClick', '1');
check($status === 400 && !$demo->updates->checked && str_contains($demo->updates->show(), ' disabled'), 'disabled checkbox rejects browser changes');
check(fails(fn() => $demo->updates->dispatch('onClick', base64_encode('1'))), 'disabled direct dispatch rejected');
request($choiceApp, $demo->toggle->getId(), 'onClick');
[$status, $body] = request($choiceApp, $demo->reset->getId(), 'onClick');
check(!$demo->updates->checked && !$demo->receipts->checked && isset(json_decode($body, true)[0][$demo->receipts->getId()]), 'PHP action clears choices and queues updates');
Widget::$changed = array();
