import React, { useEffect, useRef } from 'react';

/**
 * Editor with syntax colors. It is the one WordPress brings; users who switched syntax highlighting
 * off in their profile get a plain text field.
 */
export default function CodeInput({ id, value, onChange, mode, rows = 10, label }) {
    const field = useRef(null);
    const editor = useRef(null);
    const silent = useRef(false);
    const change = useRef(onChange);
    change.current = onChange;

    useEffect(() => {
        const settings = window.WebsiteTheme_object?.codeEditor;
        if (!settings || !window.wp?.codeEditor) return undefined;
        const { codemirror } = window.wp.codeEditor.initialize(field.current, {
            ...settings,
            codemirror: { ...settings.codemirror, mode, direction: 'ltr', lint: false, gutters: [], lineWrapping: true, viewportMargin: 20 },
        });
        editor.current = codemirror;
        codemirror.setSize(null, rows * 21);
        codemirror.getInputField().setAttribute('aria-label', label);
        codemirror.on('change', () => {
            if (!silent.current) change.current(codemirror.getValue());
        });
        return () => {
            editor.current = null;
            codemirror.toTextArea();
        };
    }, []);

    useEffect(() => {
        if (editor.current && editor.current.getValue() !== value) {
            silent.current = true;
            editor.current.setValue(value);
            silent.current = false;
        }
    }, [value]);

    useEffect(() => {
        editor.current?.setOption('mode', mode);
    }, [mode]);

    return (
        <div className="wth-code" dir="ltr">
            <textarea id={id} ref={field} className="wth-input is-code" rows={rows} defaultValue={value} spellCheck={false} aria-label={label} onChange={(e) => onChange(e.target.value)} />
        </div>
    );
}
