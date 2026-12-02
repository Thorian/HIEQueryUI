# Changelog

## Unreleased

- Add RadioButton groups with native keyboard selection, PHP option checks, disabled state and a standalone example.

- Checkbox now exposes boolean checked state, validates toggle values in PHP, and includes an example with associated labels.

- Add TextArea with multiline editing, PHP length checks, existing Input validators, and read-only/disabled states. Enter inserts a line; Ctrl+Enter or Command+Enter invokes the Enter listener.

- Add Input options, read-only and disabled states, and PHP validation before callbacks. Invalid values restore the accepted value with an accessible error description.

- Add Button disabled state, decorative icons, and an accessible name for icon-only actions. Disabled buttons reject events in PHP as well as in the browser.

- Add Label with escaped text, explicit trusted HTML, and native Input/Checkbox association.
- Include a standalone Label example and tests for updates, session restoration, and invalid targets.

## 0.2.0-rc.1

- Fresh/restored widget registration and deduplicated refresh queues.
- Container updates, cycle checks, escaped attributes, and explicit trusted markup.
- Registered-event-only POST dispatch with a session-bound token and controlled request errors.
- Configurable endpoints and a separate UTF-8 browser runtime, per-input debounce, and ordered requests.
- Full-page, AJAX, and embedded examples with no database dependency.
- Optional AdminLTE shell with configurable navigation and footer.
- Composer metadata, tests, CI configuration, documentation, and MIT license.
