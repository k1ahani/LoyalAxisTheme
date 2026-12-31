
These entries come from the i18next JSON locale files of the plugin's React apps, not from PHP:

11. msgctxt is "<app folder>:<JSON key>". It only identifies the string: never translate or change
    it, but use the key as a hint to the meaning (e.g. a "Btn" suffix is a button label).
12. Preserve exactly: i18next interpolations such as {{name}}, {{count}}, {{- html}} and
    {{value, number}}; nested $t(...) calls; numbered component tags such as <0>...</0>, <1/> and
    <strong>...</strong> (they wrap React elements); single-brace placeholders such as {name}.
13. An entry whose "#." comment names an i18next plural form ("zero", "one", "two", "few", "many",
    "other") is one plural category of a key. Its msgid is the closest English form; write the
    grammatically correct {{LANGUAGE_NAME}} form for that category and keep {{count}} if present.
14. The plugin's approved PHP translations for this language are in {{REFERENCE_PO_FILE_PATH}}
    (read-only). Match its terminology; Grep it for a term when needed, never Read it whole.
