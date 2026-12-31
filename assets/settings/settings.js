/******/ (function() { // webpackBootstrap
/******/ 	var __webpack_modules__ = ({

/***/ "./src/settings/App.js":
/*!*****************************!*\
  !*** ./src/settings/App.js ***!
  \*****************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": function() { return /* binding */ App; }
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var react_i18next__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! react-i18next */ "./node_modules/react-i18next/dist/es/useTranslation.js");
/* harmony import */ var react_toastify__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! react-toastify */ "./node_modules/react-toastify/dist/index.mjs");
/* harmony import */ var _api__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ./api */ "./src/settings/api.js");
/* harmony import */ var _Icon__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! ./Icon */ "./src/settings/Icon.js");
/* harmony import */ var _Colors__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! ./Colors */ "./src/settings/Colors.js");
/* harmony import */ var _Field__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! ./Field */ "./src/settings/Field.js");
/* harmony import */ var _Homepage__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__(/*! ./Homepage */ "./src/settings/Homepage.js");
/* harmony import */ var _Library__WEBPACK_IMPORTED_MODULE_8__ = __webpack_require__(/*! ./Library */ "./src/settings/Library.js");
/* harmony import */ var _Preview__WEBPACK_IMPORTED_MODULE_9__ = __webpack_require__(/*! ./Preview */ "./src/settings/Preview.js");
/* harmony import */ var _Promo__WEBPACK_IMPORTED_MODULE_10__ = __webpack_require__(/*! ./Promo */ "./src/settings/Promo.js");
/* harmony import */ var _Templates__WEBPACK_IMPORTED_MODULE_11__ = __webpack_require__(/*! ./Templates */ "./src/settings/Templates.js");
/* harmony import */ var _palette__WEBPACK_IMPORTED_MODULE_12__ = __webpack_require__(/*! ./palette */ "./src/settings/palette.js");














/** Settings section => Theme Builder templates that can be made from it, each with the setting that holds its design. */
const BUILDER = {
  header: [['header', 'header_layout']],
  footer: [['footer', 'footer_layout']],
  blog: [['archive', 'blog_layout'], ['single-post', 'post_layout']],
  shop: [['product-archive', 'shop_layout']],
  product: [['product', 'product_layout']]
};
const isColor = field => ['palette', 'palettes'].includes(field?.type) || !!field?.token;
/** Shown in the preview without loading the page again. */
const isLive = field => !!field?.css || isColor(field) || field?.key === 'scheme_default';

/** Has no effect on the preview. */
const isSilent = field => field?.type === 'snippets';
const same = (a, b) => JSON.stringify(a) === JSON.stringify(b);

/** Settings of `values` that differ from `saved`. */
const difference = (values, saved) => Object.fromEntries(Object.entries(values).filter(([key, value]) => !same(value, saved[key])));
function App({
  config
}) {
  const {
    t
  } = (0,react_i18next__WEBPACK_IMPORTED_MODULE_1__.useTranslation)();
  const api = (0,react__WEBPACK_IMPORTED_MODULE_0__.useMemo)(() => (0,_api__WEBPACK_IMPORTED_MODULE_3__.createApi)(config), [config]);
  const [state, setState] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(null);
  const [error, setError] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)('');
  const [values, setValues] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)({});
  const [section, setSection] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(new URLSearchParams(window.location.search).get('section') || 'templates');
  const [device, setDevice] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)('desktop');
  const [query, setQuery] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)('');
  const [saving, setSaving] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(false);
  const [template, setTemplate] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)('');
  const [showPreview, setShowPreview] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(false);
  const [scheme, setScheme] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)('light');
  const preview = (0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)(null);
  const draft = (0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)({
    timer: 0,
    reload: false
  });
  const latest = (0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)({});
  latest.current = state?.values || {};
  const load = (0,react__WEBPACK_IMPORTED_MODULE_0__.useCallback)(data => {
    setState(data);
    setValues(data.values);
  }, []);
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => {
    // A draft left by an earlier visit would show settings this screen does not list as changed.
    api.post('draft', {
      values: {}
    }).then(() => api.get('state')).then(load).catch(e => setError(e.message));
  }, [api, load]);
  const setPlugins = (0,react__WEBPACK_IMPORTED_MODULE_0__.useCallback)(plugins => setState(old => ({
    ...old,
    plugins
  })), []);
  /** A new plugin changes which templates and settings there are. Unsaved changes stay. */
  const refresh = (0,react__WEBPACK_IMPORTED_MODULE_0__.useCallback)(async () => {
    try {
      const data = await api.get('state');
      const saved = latest.current;
      setState(data);
      setValues(old => ({
        ...data.values,
        ...difference(old, saved)
      }));
      preview.current?.reload();
    } catch (e) {
      react_toastify__WEBPACK_IMPORTED_MODULE_2__.toast.error(e.message);
    }
  }, [api]);
  const changed = (0,react__WEBPACK_IMPORTED_MODULE_0__.useMemo)(() => state ? difference(values, state.values) : {}, [values, state]);
  const count = Object.keys(changed).length;
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => {
    if (!count) return undefined;
    const warn = event => {
      event.preventDefault();
      event.returnValue = '';
    };
    window.addEventListener('beforeunload', warn);
    return () => window.removeEventListener('beforeunload', warn);
  }, [count]);
  const fields = (0,react__WEBPACK_IMPORTED_MODULE_0__.useMemo)(() => Object.fromEntries((state?.sections || []).flatMap(s => s.fields.map(f => [f.key, f]))), [state]);
  const upload = (0,react__WEBPACK_IMPORTED_MODULE_0__.useCallback)(async file => api.upload('upload', file), [api]);

  /** Unsaved values the frame can show by itself. A template being looked at keeps its own colors. */
  const live = (0,react__WEBPACK_IMPORTED_MODULE_0__.useMemo)(() => {
    const keys = template ? [] : Object.keys(changed);
    const messages = [['scheme', {
      scheme
    }]];
    const vars = Object.fromEntries(keys.filter(key => fields[key]?.css).map(key => [key, changed[key]]));
    if (Object.keys(vars).length) messages.push(['vars', {
      values: vars
    }]);
    if (keys.some(key => isColor(fields[key]))) {
      const colors = which => (0,_palette__WEBPACK_IMPORTED_MODULE_12__.cssVariables)(state.palettes, (0,_palette__WEBPACK_IMPORTED_MODULE_12__.schemeColors)(state.palettes, values, which));
      messages.push(['colors', {
        colors: {
          light: colors('light'),
          dark: colors('dark')
        }
      }]);
    }
    return messages;
  }, [changed, fields, scheme, state, template, values]);
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => {
    live.forEach(([type, data]) => preview.current?.send(type, data));
  }, [live]);

  /** Sends unsaved values to the server so the preview can show them; colors and sizes are already in the frame. */
  const sendDraft = (0,react__WEBPACK_IMPORTED_MODULE_0__.useCallback)((next, reload) => {
    draft.current.reload = draft.current.reload || reload;
    clearTimeout(draft.current.timer);
    draft.current.timer = setTimeout(async () => {
      const again = draft.current.reload;
      draft.current.reload = false;
      try {
        await api.post('draft', {
          values: next
        });
        if (again) preview.current?.reload();
      } catch (e) {
        react_toastify__WEBPACK_IMPORTED_MODULE_2__.toast.error(e.message);
      }
    }, reload ? 350 : 800);
  }, [api]);
  const update = patch => {
    const next = {
      ...values,
      ...patch
    };
    setValues(next);
    setTemplate('');
    if (patch.scheme_default && patch.scheme_default !== 'system') setScheme(patch.scheme_default);
    const keys = Object.keys(patch);
    const own = keys.map(key => fields[key]?.scheme).find(Boolean);
    if (own) setScheme(own);
    if (keys.every(key => isSilent(fields[key]))) return;
    const shown = Object.entries(difference(next, state.values)).filter(([key]) => !isSilent(fields[key]));
    sendDraft(Object.fromEntries(shown), keys.some(key => !isLive(fields[key])));
  };
  const save = async () => {
    setSaving(true);
    try {
      const saved = await api.post('save', {
        values: changed
      });
      clearTimeout(draft.current.timer);
      await api.post('draft', {
        values: {}
      });
      setState(old => ({
        ...old,
        values: {
          ...old.values,
          ...saved
        }
      }));
      setValues(old => ({
        ...old,
        ...saved
      }));
      react_toastify__WEBPACK_IMPORTED_MODULE_2__.toast.success(t('Settings saved.'));
    } catch (e) {
      react_toastify__WEBPACK_IMPORTED_MODULE_2__.toast.error(e.message);
    } finally {
      setSaving(false);
    }
  };
  const discard = () => {
    setValues(state.values);
    sendDraft({}, true);
  };
  const open = id => {
    setSection(id);
    setQuery('');
    setTemplate('');
    const target = state.sections.find(s => s.id === id);
    if (target) {
      setDevice(target.device || 'desktop');
      preview.current?.open(state.pages[target.page] || state.pages.home);
    }
    const url = new URL(window.location.href);
    url.searchParams.set('section', id);
    window.history.replaceState(null, '', url);
  };
  const editInBuilder = async (type, setting) => {
    try {
      const {
        edit_url: url
      } = await api.post('builder-template', {
        type,
        design: values[setting]
      });
      window.location.assign(url);
    } catch (e) {
      react_toastify__WEBPACK_IMPORTED_MODULE_2__.toast.error(e.message);
    }
  };
  if (error) return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-error",
    role: "alert"
  }, error);
  if (!state) return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-loading",
    role: "status"
  }, t('Loading…'));
  const current = state.sections.find(s => s.id === section);
  const term = query.trim().toLowerCase();
  const found = term ? state.sections.map(s => ({
    ...s,
    fields: s.fields.filter(f => `${f.label} ${f.desc || ''} ${s.title}`.toLowerCase().includes(term))
  })).filter(s => s.fields.length) : null;
  const visible = field => !field.show_if || same(values[field.show_if[0]], field.show_if[1]);
  const renderFields = list => list.filter(visible).map(field => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_Field__WEBPACK_IMPORTED_MODULE_6__["default"], {
    key: field.key,
    field: field,
    value: values[field.key],
    onChange: value => update({
      [field.key]: value
    }),
    onFocus: () => preview.current?.send('outline', {
      selector: field.target || ''
    }),
    onUse: () => field.scheme && setScheme(field.scheme),
    onBlur: () => preview.current?.send('outline', {
      selector: ''
    })
  }));
  const builderLabels = {
    header: t('Edit the header'),
    footer: t('Edit the footer'),
    archive: t('Edit the article list'),
    'single-post': t('Edit the article page'),
    'product-archive': t('Edit the shop page'),
    product: t('Edit the product page')
  };
  const resettable = current ? current.fields.filter(f => !f.option && !same(values[f.key], f.default)) : [];
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_Field__WEBPACK_IMPORTED_MODULE_6__.UploadContext.Provider, {
    value: upload
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_Promo__WEBPACK_IMPORTED_MODULE_10__["default"], {
    url: config.promo
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: `wth ${showPreview ? 'is-previewing' : ''}`
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("header", {
    className: "wth-bar"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", {
    className: "wth-search"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_Icon__WEBPACK_IMPORTED_MODULE_4__["default"], {
    name: "search"
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
    type: "search",
    value: query,
    onChange: e => setQuery(e.target.value),
    placeholder: t('Find a setting'),
    "aria-label": t('Find a setting')
  })), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", {
    className: "wth-status",
    role: "status"
  }, count ? t('Unsaved changes: {{number}}', {
    number: count
  }) : t('Everything is saved')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-btn wth-only-small",
    onClick: () => setShowPreview(!showPreview)
  }, showPreview ? t('Settings') : t('Preview')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-btn",
    onClick: discard,
    disabled: !count || saving
  }, t('Discard')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-btn is-primary",
    onClick: save,
    disabled: !count || saving
  }, saving ? t('Saving…') : t('Save'))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-body"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("nav", {
    className: "wth-nav",
    "aria-label": t('Settings sections')
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    title: t('Website templates'),
    "aria-label": t('Website templates'),
    className: section === 'templates' && !found ? 'is-on' : '',
    onClick: () => open('templates')
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_Icon__WEBPACK_IMPORTED_MODULE_4__["default"], {
    name: "templates"
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", null, t('Website templates'))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    title: t('Section library'),
    "aria-label": t('Section library'),
    className: section === 'library' && !found ? 'is-on' : '',
    onClick: () => open('library')
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_Icon__WEBPACK_IMPORTED_MODULE_4__["default"], {
    name: "library"
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", null, t('Section library'))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    title: t('Home page'),
    "aria-label": t('Home page'),
    className: section === 'homepage' && !found ? 'is-on' : '',
    onClick: () => open('homepage')
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_Icon__WEBPACK_IMPORTED_MODULE_4__["default"], {
    name: "home"
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", null, t('Home page'))), state.sections.map(s => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    key: s.id,
    type: "button",
    title: s.title,
    "aria-label": s.title,
    className: s.id === section && !found ? 'is-on' : '',
    "aria-current": s.id === section ? 'page' : undefined,
    onClick: () => open(s.id)
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_Icon__WEBPACK_IMPORTED_MODULE_4__["default"], {
    name: s.icon
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", null, s.title), s.fields.some(f => f.key in changed) && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("i", {
    className: "wth-dot",
    title: t('Has unsaved changes')
  })))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("main", {
    className: "wth-panel"
  }, found && (found.length ? found.map(s => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("section", {
    key: s.id
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("h2", null, s.title), renderFields(s.fields))) : /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
    className: "wth-empty"
  }, t('No setting matches your search.'))), !found && section === 'templates' && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_Templates__WEBPACK_IMPORTED_MODULE_11__["default"], {
    api: api,
    data: state.templates,
    plugins: state.plugins,
    onPlugins: setPlugins,
    onInstalled: refresh,
    selected: template,
    unsaved: count > 0,
    onSelect: item => {
      setTemplate(item.id);
      if (item.scheme !== 'system') setScheme(item.scheme);
      setDevice('desktop');
      setShowPreview(window.innerWidth < 992);
      preview.current?.open(item.preview);
    },
    onApplied: next => {
      load(next);
      setTemplate('');
      preview.current?.open(next.pages.home);
    }
  }), !found && section === 'library' && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_Library__WEBPACK_IMPORTED_MODULE_8__["default"], {
    api: api,
    data: state.library,
    plugins: state.plugins,
    elementor: state.templates.elementor,
    onPlugins: setPlugins,
    onInstalled: refresh,
    onPreview: item => {
      setDevice('desktop');
      setShowPreview(window.innerWidth < 992);
      preview.current?.open(item.preview);
    },
    onAdded: refresh
  }), !found && section === 'homepage' && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_Homepage__WEBPACK_IMPORTED_MODULE_7__["default"], {
    key: state.homepage.page_id,
    api: api,
    data: state.homepage,
    onSaved: homepage => {
      setState(old => ({
        ...old,
        homepage
      }));
      preview.current?.open(state.pages.home);
    }
  }), !found && current && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("section", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-panel__head"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("h2", null, current.title), resettable.length > 0 && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-link",
    onClick: () => update(Object.fromEntries(resettable.map(f => [f.key, f.default])))
  }, t('Restore defaults'))), current.id === 'colors' ? /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_Colors__WEBPACK_IMPORTED_MODULE_5__["default"], {
    fields: current.fields,
    values: values,
    saved: state.values,
    data: state.palettes,
    scheme: scheme,
    onScheme: setScheme,
    update: update,
    renderFields: renderFields
  }) : renderFields(current.fields), state.templates.theme_builder && BUILDER[current.id] && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-note"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", null, t('Make an editable copy of this design in Elementor. It replaces the design above on the whole website.')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-row"
  }, BUILDER[current.id].map(([type, setting]) => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    key: type,
    type: "button",
    className: "wth-btn",
    disabled: count > 0,
    onClick: () => editInBuilder(type, setting)
  }, builderLabels[type]))), count > 0 && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("small", null, t('Save your changes first.'))))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_Preview__WEBPACK_IMPORTED_MODULE_9__["default"], {
    ref: preview,
    start: current && state.pages[current.page] || state.pages.home,
    device: device,
    onDevice: setDevice,
    scheme: scheme,
    onScheme: setScheme,
    live: live,
    template: state.templates.items.find(item => item.id === template)
  }))));
}

/***/ }),

/***/ "./src/settings/CodeInput.js":
/*!***********************************!*\
  !*** ./src/settings/CodeInput.js ***!
  \***********************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": function() { return /* binding */ CodeInput; }
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);


/**
 * Editor with syntax colors. It is the one WordPress brings; users who switched syntax highlighting
 * off in their profile get a plain text field.
 */
function CodeInput({
  id,
  value,
  onChange,
  mode,
  rows = 10,
  label
}) {
  const field = (0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)(null);
  const editor = (0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)(null);
  const silent = (0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)(false);
  const change = (0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)(onChange);
  change.current = onChange;
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => {
    const settings = window.WebsiteTheme_object?.codeEditor;
    if (!settings || !window.wp?.codeEditor) return undefined;
    const {
      codemirror
    } = window.wp.codeEditor.initialize(field.current, {
      ...settings,
      codemirror: {
        ...settings.codemirror,
        mode,
        direction: 'ltr',
        lint: false,
        gutters: [],
        lineWrapping: true,
        viewportMargin: 20
      }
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
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => {
    if (editor.current && editor.current.getValue() !== value) {
      silent.current = true;
      editor.current.setValue(value);
      silent.current = false;
    }
  }, [value]);
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => {
    editor.current?.setOption('mode', mode);
  }, [mode]);
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-code",
    dir: "ltr"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("textarea", {
    id: id,
    ref: field,
    className: "wth-input is-code",
    rows: rows,
    defaultValue: value,
    spellCheck: false,
    "aria-label": label,
    onChange: e => onChange(e.target.value)
  }));
}

/***/ }),

/***/ "./src/settings/Colors.js":
/*!********************************!*\
  !*** ./src/settings/Colors.js ***!
  \********************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": function() { return /* binding */ Colors; }
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/moon.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/sun.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/trash-2.js");
/* harmony import */ var react_i18next__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! react-i18next */ "./node_modules/react-i18next/dist/es/useTranslation.js");
/* harmony import */ var _palette__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! ./palette */ "./src/settings/palette.js");





/** A small page in the colors of a palette. */
function Swatch({
  colors: c
}) {
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("svg", {
    viewBox: "0 0 120 74",
    "aria-hidden": "true"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    width: "120",
    height: "74",
    fill: c.bg
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    width: "120",
    height: "13",
    fill: c.header_bg
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    y: "12.5",
    width: "120",
    height: ".5",
    fill: c.border
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    x: "6",
    y: "4",
    width: "16",
    height: "5",
    rx: "1.5",
    fill: c.primary
  }), [70, 84, 98].map(x => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    key: x,
    x: x,
    y: "5.5",
    width: "10",
    height: "2",
    rx: "1",
    fill: c.text
  })), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    x: "6",
    y: "18",
    width: "108",
    height: "16",
    rx: "3",
    fill: c.surface
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    x: "11",
    y: "22",
    width: "34",
    height: "3",
    rx: "1.5",
    fill: c.text
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    x: "11",
    y: "28",
    width: "22",
    height: "2",
    rx: "1",
    fill: c.muted
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    x: "92",
    y: "22",
    width: "17",
    height: "8",
    rx: "2",
    fill: c.button
  }), [6, 43, 80].map(x => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("g", {
    key: x
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    x: x,
    y: "39",
    width: "34",
    height: "23",
    rx: "2",
    fill: c.card,
    stroke: c.border,
    strokeWidth: ".7"
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    x: x + 4,
    y: "43",
    width: "26",
    height: "8",
    rx: "1",
    fill: c.surface
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    x: x + 4,
    y: "55",
    width: "14",
    height: "2.5",
    rx: "1",
    fill: c.text
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("circle", {
    cx: x + 28,
    cy: "56.5",
    r: "2.5",
    fill: c.accent
  }))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    y: "66",
    width: "120",
    height: "8",
    fill: c.footer_bg
  }));
}

/** The parts of a shop page, drawn with the tokens as they are now. */
function Specimen({
  data,
  colors
}) {
  const {
    t
  } = (0,react_i18next__WEBPACK_IMPORTED_MODULE_4__.useTranslation)();
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-specimen",
    style: (0,_palette__WEBPACK_IMPORTED_MODULE_5__.cssVariables)(data, colors),
    "aria-label": t('Palette sample'),
    role: "img"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-specimen__header"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("b", null, t('Logo')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", null, t('Shop')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", {
    className: "is-on"
  }, t('Offers')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", null, t('Blog'))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-specimen__body"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("strong", null, t('Page heading')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", null, t('Normal text with'), " ", /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("u", null, t('a link')), ". ", /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("small", null, t('Secondary text'))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-specimen__row"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("i", {
    className: "is-button"
  }, t('Add to cart')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("i", {
    className: "is-outline"
  }, t('Details'))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-specimen__cards"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", null), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("b", null, t('Product')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("del", null, 1250000 .toLocaleString()), " ", /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("em", null, 990000 .toLocaleString())), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("mark", null, t('In stock'))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "is-tinted"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("b", null, t('Your phone number')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", {
    className: "is-input"
  }, "0912\u2026"), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("mark", {
    className: "is-error"
  }, t('The number is not complete.'))))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-specimen__footer"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", null, t('Contact us')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", null, t('Terms'))));
}
function Token({
  token,
  value,
  inherited,
  onChange,
  warning
}) {
  const {
    t
  } = (0,react_i18next__WEBPACK_IMPORTED_MODULE_4__.useTranslation)();
  const changed = value !== '';
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("li", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
    type: "color",
    value: inherited,
    onChange: e => onChange(e.target.value)
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", null, token.label), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("code", {
    dir: "ltr"
  }, inherited)), changed && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-link",
    onClick: () => onChange(''),
    "aria-label": t('Palette color of {{name}}', {
      name: token.label
    })
  }, t('Palette color')), warning && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
    className: "wth-hint is-warn"
  }, warning));
}
function Colors({
  fields,
  values,
  saved,
  data,
  scheme,
  onScheme,
  update,
  renderFields
}) {
  const {
    t
  } = (0,react_i18next__WEBPACK_IMPORTED_MODULE_4__.useTranslation)();
  const [name, setName] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)('');
  const prefix = data.prefix[scheme];
  const chosen = values[`palette_${scheme}`];
  const palettes = (0,_palette__WEBPACK_IMPORTED_MODULE_5__.allPalettes)(data, values);
  const custom = values.palettes_custom || [];
  const colors = (0,_palette__WEBPACK_IMPORTED_MODULE_5__.schemeColors)(data, values, scheme);
  const changes = data.tokens.filter(({
    id
  }) => values[prefix + id]);
  const cleared = which => Object.fromEntries(which.flatMap(s => data.tokens.map(({
    id
  }) => [data.prefix[s] + id, ''])));
  const warnings = {};
  const check = (token, against, minimum, message) => {
    if ((0,_palette__WEBPACK_IMPORTED_MODULE_5__.contrast)(colors[token], colors[against]) < minimum) warnings[token] = message;
  };
  check('text', 'bg', 4.5, t('Hard to read on the page background.'));
  check('muted', 'bg', 4.5, t('Hard to read on the page background.'));
  check('link', 'bg', 4.5, t('Hard to read on the page background.'));
  check('button', 'bg', 1.5, t('The button hardly stands out from the page.'));
  const savePalette = () => {
    const id = `custom-${Date.now().toString(36)}`;
    const palette = {
      id,
      name: name.trim(),
      light: (0,_palette__WEBPACK_IMPORTED_MODULE_5__.schemeColors)(data, values, 'light'),
      dark: (0,_palette__WEBPACK_IMPORTED_MODULE_5__.schemeColors)(data, values, 'dark')
    };
    update({
      palettes_custom: [...custom, palette],
      palette_light: id,
      palette_dark: id,
      ...cleared(['light', 'dark'])
    });
    setName('');
  };
  const removePalette = id => update({
    palettes_custom: custom.filter(p => p.id !== id),
    ...(values.palette_light === id ? {
      palette_light: data.fallback
    } : {}),
    ...(values.palette_dark === id ? {
      palette_dark: data.fallback
    } : {})
  });
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement((react__WEBPACK_IMPORTED_MODULE_0___default().Fragment), null, renderFields(fields.filter(f => f.key.startsWith('scheme_'))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-tabs",
    role: "group",
    "aria-label": t('Colors of')
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    "aria-pressed": scheme === 'light',
    onClick: () => onScheme('light')
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_2__["default"], {
    size: 16
  }), " ", t('Light mode')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    "aria-pressed": scheme === 'dark',
    onClick: () => onScheme('dark')
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_1__["default"], {
    size: 16
  }), " ", t('Dark mode'))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(Specimen, {
    data: data,
    colors: colors
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("fieldset", {
    className: "wth-field"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("legend", {
    className: "wth-label"
  }, scheme === 'light' ? t('Palette for light mode') : t('Palette for dark mode')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
    className: "wth-hint"
  }, t('Choose a palette to see it here and in the preview. Visitors see it after you save.')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-choices wth-palettes"
  }, palettes.map(palette => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    key: palette.id,
    className: "wth-palette"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", {
    className: palette.id === chosen ? 'is-on' : ''
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
    type: "radio",
    name: "wth-palette",
    checked: palette.id === chosen,
    onChange: () => update({
      [`palette_${scheme}`]: palette.id,
      ...cleared([scheme])
    })
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(Swatch, {
    colors: palette[scheme]
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", null, palette.name, palette.id === saved[`palette_${scheme}`] && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("em", null, t('In use')))), custom.some(p => p.id === palette.id) && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    onClick: () => removePalette(palette.id),
    "aria-label": t('Delete palette {{name}}', {
      name: palette.name
    })
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_3__["default"], {
    size: 15
  })))))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-field"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-panel__head"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("h3", null, t('Single colors')), changes.length > 0 && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-link",
    onClick: () => update(cleared([scheme]))
  }, t('Restore the palette'))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("ul", {
    className: "wth-tokens"
  }, data.tokens.map(token => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(Token, {
    key: token.id,
    token: token,
    value: values[prefix + token.id],
    inherited: colors[token.id],
    warning: warnings[token.id],
    onChange: value => update({
      [prefix + token.id]: value
    })
  })))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-field"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", {
    className: "wth-label",
    htmlFor: "wth-palette-name"
  }, t('Save these colors as your own palette')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-row"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
    id: "wth-palette-name",
    className: "wth-input",
    maxLength: 60,
    value: name,
    placeholder: t('Palette name'),
    onChange: e => setName(e.target.value)
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-btn",
    disabled: !name.trim() || custom.length >= 20,
    onClick: savePalette
  }, t('Add'))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
    className: "wth-hint"
  }, t('The palette keeps the light and the dark colors as they are now.'))));
}

/***/ }),

/***/ "./src/settings/Field.js":
/*!*******************************!*\
  !*** ./src/settings/Field.js ***!
  \*******************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   UploadContext: function() { return /* binding */ UploadContext; },
/* harmony export */   "default": function() { return /* binding */ Field; }
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/arrow-down.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/arrow-up.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/plus.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/trash-2.js");
/* harmony import */ var react_i18next__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! react-i18next */ "./node_modules/react-i18next/dist/es/useTranslation.js");
/* harmony import */ var react_toastify__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! react-toastify */ "./node_modules/react-toastify/dist/index.mjs");
/* harmony import */ var _CodeInput__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__(/*! ./CodeInput */ "./src/settings/CodeInput.js");
/* harmony import */ var _Snippets__WEBPACK_IMPORTED_MODULE_8__ = __webpack_require__(/*! ./Snippets */ "./src/settings/Snippets.js");
/* harmony import */ var _Thumb__WEBPACK_IMPORTED_MODULE_9__ = __webpack_require__(/*! ./Thumb */ "./src/settings/Thumb.js");
function _extends() { return _extends = Object.assign ? Object.assign.bind() : function (n) { for (var e = 1; e < arguments.length; e++) { var t = arguments[e]; for (var r in t) ({}).hasOwnProperty.call(t, r) && (n[r] = t[r]); } return n; }, _extends.apply(null, arguments); }








/** Uploads an image file and resolves to its attachment ID and address. */
const UploadContext = /*#__PURE__*/(0,react__WEBPACK_IMPORTED_MODULE_0__.createContext)(null);

/** Upload and media library buttons for one image. onChange gets { id, url }. */
function ImageButtons({
  value,
  onChange,
  label
}) {
  const {
    t
  } = (0,react_i18next__WEBPACK_IMPORTED_MODULE_5__.useTranslation)();
  const upload = (0,react__WEBPACK_IMPORTED_MODULE_0__.useContext)(UploadContext);
  const [busy, setBusy] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(false);
  const send = async event => {
    const file = event.target.files[0];
    event.target.value = '';
    if (!file) return;
    setBusy(true);
    try {
      onChange(await upload(file));
    } catch (e) {
      react_toastify__WEBPACK_IMPORTED_MODULE_6__.toast.error(e.message);
    } finally {
      setBusy(false);
    }
  };
  const choose = () => {
    const frame = window.wp.media({
      title: t('Choose an image'),
      multiple: false,
      library: {
        type: 'image'
      }
    });
    frame.on('select', () => {
      const {
        id,
        url
      } = frame.state().get('selection').first().toJSON();
      onChange({
        id,
        url
      });
    });
    frame.open();
  };
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-row"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", {
    className: "wth-btn wth-upload"
  }, busy ? t('Uploading…') : t('Upload'), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
    type: "file",
    accept: "image/png,image/jpeg,image/webp,image/gif,image/avif",
    disabled: busy,
    onChange: send,
    "aria-label": t('Upload an image for {{name}}', {
      name: label
    })
  })), window.wp?.media && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-btn",
    onClick: choose
  }, t('Media library')), value && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-btn",
    onClick: () => onChange({
      id: 0,
      url: ''
    })
  }, t('Remove')));
}
function ImageInput({
  id,
  value,
  onChange,
  label,
  scheme
}) {
  const {
    t
  } = (0,react_i18next__WEBPACK_IMPORTED_MODULE_5__.useTranslation)();
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: `wth-image ${scheme === 'dark' ? 'is-dark' : ''}`
  }, value && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("img", {
    src: value,
    alt: ""
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(ImageButtons, {
    value: value,
    onChange: image => onChange(image.url),
    label: label
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
    id: id,
    type: "url",
    dir: "ltr",
    className: "wth-input",
    value: value,
    placeholder: "https://",
    "aria-label": t('Image address of {{name}}', {
      name: label
    }),
    onChange: e => onChange(e.target.value)
  }));
}

/** The site icon: an image of the media library, shown in the sizes of a browser tab and a phone. */
function IconInput({
  value,
  onChange,
  label
}) {
  const {
    t
  } = (0,react_i18next__WEBPACK_IMPORTED_MODULE_5__.useTranslation)();
  const [size, setSize] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(null);
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => setSize(null), [value.url]);
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-image"
  }, value.url && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-icons"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("img", {
    src: value.url,
    alt: "",
    onLoad: e => setSize([e.target.naturalWidth, e.target.naturalHeight])
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("img", {
    src: value.url,
    alt: ""
  })), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(ImageButtons, {
    value: value.url,
    onChange: onChange,
    label: label
  }), size && Math.min(...size) < 512 && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
    className: "wth-hint is-warn"
  }, t('This image is {{width}} × {{height}} pixels. It can look blurred on phones.', {
    width: size[0],
    height: size[1]
  })));
}

/** Items that are on come first, in their order; the others follow and can be switched on. */
function ListInput({
  field,
  value,
  onChange
}) {
  const {
    t
  } = (0,react_i18next__WEBPACK_IMPORTED_MODULE_5__.useTranslation)();
  if (field.fixed) {
    const toggle = key => onChange(field.choices.map(c => c.value).filter(k => k === key !== value.includes(k)));
    return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("ul", {
      className: "wth-list"
    }, field.choices.map(c => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("li", {
      key: c.value
    }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
      type: "checkbox",
      checked: value.includes(c.value),
      onChange: () => toggle(c.value)
    }), " ", c.label))));
  }
  const label = key => field.choices.find(c => c.value === key)?.label || key;
  const off = field.choices.filter(c => !value.includes(c.value));
  const full = field.max_items && value.length >= field.max_items;
  const move = (i, step) => {
    const next = [...value];
    [next[i], next[i + step]] = [next[i + step], next[i]];
    onChange(next);
  };
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("ul", {
    className: "wth-list"
  }, value.map((key, i) => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("li", {
    key: key
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
    type: "checkbox",
    checked: true,
    onChange: () => onChange(value.filter(k => k !== key))
  }), " ", label(key)), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    disabled: i === 0,
    onClick: () => move(i, -1),
    "aria-label": t('Move {{name}} up', {
      name: label(key)
    })
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_2__["default"], {
    size: 16
  })), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    disabled: i === value.length - 1,
    onClick: () => move(i, 1),
    "aria-label": t('Move {{name}} down', {
      name: label(key)
    })
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_1__["default"], {
    size: 16
  })))), off.map(choice => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("li", {
    key: choice.value,
    className: "is-off"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
    type: "checkbox",
    checked: false,
    disabled: full,
    onChange: () => onChange([...value, choice.value])
  }), " ", choice.label))), full && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("li", {
    className: "wth-hint"
  }, t('At most {{number}} items.', {
    number: field.max_items
  })));
}
function Cell({
  column,
  value,
  onChange
}) {
  if (column.type === 'image') return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(ImageInput, {
    value: value,
    onChange: onChange,
    label: column.label
  });
  if (column.type === 'select') {
    return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("select", {
      className: "wth-input",
      value: value,
      onChange: e => onChange(e.target.value)
    }, !column.choices.some(c => c.value === value) && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("option", {
      value: value
    }, value || '—'), column.choices.map(c => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("option", {
      key: c.value,
      value: c.value
    }, c.label)));
  }
  if (column.type === 'number') return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
    type: "number",
    className: "wth-input",
    dir: "ltr",
    min: column.min,
    max: column.max,
    step: column.step || 1,
    value: value,
    onChange: e => onChange(e.target.value === '' ? column.default : Number(e.target.value))
  });
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
    type: column.type === 'url' ? 'url' : 'text',
    dir: column.type === 'url' ? 'ltr' : 'auto',
    className: "wth-input",
    value: value,
    onChange: e => onChange(e.target.value)
  });
}

/** A list of records with the same columns, such as payment services or badge images. */
function RowsInput({
  field,
  value,
  onChange
}) {
  const {
    t
  } = (0,react_i18next__WEBPACK_IMPORTED_MODULE_5__.useTranslation)();
  const set = (i, patch) => onChange(value.map((row, n) => n === i ? {
    ...row,
    ...patch
  } : row));
  // The server drops a row whose first column is empty, so a list starts with its first choice.
  const empty = () => Object.fromEntries(field.columns.map((c, i) => [c.key, i === 0 && c.type === 'select' ? c.choices[0]?.value ?? c.default : c.default]));
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-rows"
  }, value.map((row, i) =>
  /*#__PURE__*/
  // eslint-disable-next-line react/no-array-index-key
  react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    key: i,
    className: "wth-rows__item"
  }, field.columns.map(column => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    key: column.key,
    className: ['number', 'select'].includes(column.type) ? '' : 'is-wide'
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", null, column.label), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(Cell, {
    column: column,
    value: row[column.key] ?? column.default,
    onChange: next => set(i, {
      [column.key]: next
    })
  }))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-link",
    onClick: () => onChange(value.filter((_, n) => n !== i))
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_4__["default"], {
    size: 14
  }), " ", t('Remove')))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-btn",
    disabled: !!field.max_items && value.length >= field.max_items,
    onClick: () => onChange([...value, empty()])
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_3__["default"], {
    size: 16
  }), " ", t('Add')));
}
function Field({
  field,
  value,
  onChange,
  onFocus,
  onUse,
  onBlur
}) {
  const {
    t
  } = (0,react_i18next__WEBPACK_IMPORTED_MODULE_5__.useTranslation)();
  const id = (0,react__WEBPACK_IMPORTED_MODULE_0__.useId)();
  const {
    type
  } = field;
  // A value that belongs to WordPress has no default to go back to.
  const isDefault = !!field.option || JSON.stringify(value) === JSON.stringify(field.default);
  const events = {
    onMouseEnter: onFocus,
    onMouseLeave: onBlur,
    onFocusCapture: () => {
      onUse?.();
      onFocus?.();
    },
    onBlurCapture: onBlur
  };
  const hint = field.desc && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
    className: "wth-hint"
  }, field.desc);
  if (type === 'toggle') {
    return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", _extends({
      className: "wth-field"
    }, events), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", {
      className: "wth-toggle"
    }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", null, field.label), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
      type: "checkbox",
      role: "switch",
      checked: !!value,
      onChange: e => onChange(e.target.checked)
    })), hint);
  }
  const grouped = ['visual', 'list', 'rows', 'media', 'snippets'].includes(type);
  let input;
  switch (type) {
    case 'range':
      input = /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
        className: "wth-row"
      }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
        id: id,
        type: "range",
        min: field.min,
        max: field.max,
        step: field.step || 1,
        value: value,
        onChange: e => onChange(Number(e.target.value))
      }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("output", {
        htmlFor: id,
        dir: "ltr"
      }, value, field.unit || ''));
      break;
    case 'number':
      input = /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
        id: id,
        type: "number",
        className: "wth-input",
        dir: "ltr",
        min: field.min,
        max: field.max,
        value: value,
        onChange: e => onChange(e.target.value === '' ? field.min : Number(e.target.value))
      });
      break;
    case 'color':
      input = /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
        className: "wth-row"
      }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
        id: id,
        type: "color",
        value: /^#[0-9a-f]{6}$/i.test(value) ? value : '#000000',
        onChange: e => onChange(e.target.value)
      }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
        type: "text",
        className: "wth-input wth-hex",
        dir: "ltr",
        maxLength: 7,
        value: value,
        "aria-label": t('Color code of {{name}}', {
          name: field.label
        }),
        onChange: e => onChange(e.target.value)
      }));
      break;
    case 'select':
      input = /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("select", {
        id: id,
        className: "wth-input",
        value: value,
        onChange: e => onChange(e.target.value)
      }, field.choices.map(c => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("option", {
        key: c.value,
        value: c.value
      }, c.label)));
      break;
    case 'visual':
      input = /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
        className: "wth-choices"
      }, field.choices.map(c => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", {
        key: c.value,
        className: c.value === value ? 'is-on' : ''
      }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
        type: "radio",
        name: id,
        value: c.value,
        checked: c.value === value,
        onChange: () => onChange(c.value)
      }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_Thumb__WEBPACK_IMPORTED_MODULE_9__["default"], {
        field: field.key,
        value: c.value
      }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", null, c.label))));
      break;
    case 'list':
      input = /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(ListInput, {
        field: field,
        value: value,
        onChange: onChange
      });
      break;
    case 'image':
      input = /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(ImageInput, {
        id: id,
        value: value,
        onChange: onChange,
        label: field.label,
        scheme: field.scheme
      });
      break;
    case 'media':
      input = /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(IconInput, {
        value: value,
        onChange: onChange,
        label: field.label
      });
      break;
    case 'snippets':
      input = /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_Snippets__WEBPACK_IMPORTED_MODULE_8__["default"], {
        field: field,
        value: value,
        onChange: onChange
      });
      break;
    case 'css':
      input = /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_CodeInput__WEBPACK_IMPORTED_MODULE_7__["default"], {
        id: id,
        value: value,
        onChange: onChange,
        mode: "css",
        rows: 16,
        label: field.label
      });
      break;
    case 'rows':
      input = /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(RowsInput, {
        field: field,
        value: value,
        onChange: onChange
      });
      break;
    case 'textarea':
    case 'html':
      input = /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("textarea", {
        id: id,
        className: `wth-input ${type === 'textarea' ? '' : 'is-code'}`,
        dir: type === 'textarea' ? undefined : 'ltr',
        rows: 4,
        value: value,
        onChange: e => onChange(e.target.value)
      });
      break;
    default:
      input = /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
        id: id,
        type: type === 'url' ? 'url' : 'text',
        dir: type === 'url' ? 'ltr' : 'auto',
        className: "wth-input",
        value: value,
        onChange: e => onChange(e.target.value)
      });
  }
  const Wrapper = grouped ? 'fieldset' : 'div';
  const Label = grouped ? 'legend' : 'label';
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(Wrapper, _extends({
    className: "wth-field"
  }, events), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(Label, _extends({
    className: "wth-label"
  }, grouped ? {} : {
    htmlFor: id
  }), field.label), !isDefault && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-link wth-reset",
    onClick: () => onChange(field.default),
    "aria-label": t('Default value of {{name}}', {
      name: field.label
    })
  }, t('Default')), input, hint);
}

/***/ }),

/***/ "./src/settings/Homepage.js":
/*!**********************************!*\
  !*** ./src/settings/Homepage.js ***!
  \**********************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": function() { return /* binding */ Homepage; }
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/arrow-down.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/arrow-up.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/eye-off.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/eye.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/trash-2.js");
/* harmony import */ var react_i18next__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! react-i18next */ "./node_modules/react-i18next/dist/es/useTranslation.js");
/* harmony import */ var react_toastify__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__(/*! react-toastify */ "./node_modules/react-toastify/dist/index.mjs");





/** Which page is the home page, and the order of its sections. Saved apart from the theme settings. */
function Homepage({
  api,
  data,
  onSaved
}) {
  const {
    t
  } = (0,react_i18next__WEBPACK_IMPORTED_MODULE_6__.useTranslation)();
  const [rows, setRows] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(data.sections);
  const [adding, setAdding] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)('');
  const [busy, setBusy] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(false);
  const dirty = JSON.stringify(rows) !== JSON.stringify(data.sections);
  const post = async (body, message) => {
    setBusy(true);
    try {
      const next = await api.post('homepage', body);
      setRows(next.sections);
      react_toastify__WEBPACK_IMPORTED_MODULE_7__.toast.success(message);
      onSaved(next);
    } catch (e) {
      react_toastify__WEBPACK_IMPORTED_MODULE_7__.toast.error(e.message);
    } finally {
      setBusy(false);
    }
  };
  const move = (i, step) => {
    const next = [...rows];
    [next[i], next[i + step]] = [next[i + step], next[i]];
    setRows(next);
  };
  const add = () => {
    const section = data.available.find(s => s.id === adding);
    setRows([...rows, {
      key: `new-${Date.now()}`,
      add: section.id,
      title: section.title,
      hidden: false
    }]);
    setAdding('');
  };
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("section", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-panel__head"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("h2", null, t('Home page'))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-field"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", {
    className: "wth-label",
    htmlFor: "wth-home-page"
  }, t('Page shown as the home page')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("select", {
    id: "wth-home-page",
    className: "wth-input",
    value: data.page_id,
    disabled: busy || dirty,
    onChange: e => post({
      page_id: Number(e.target.value)
    }, t('The home page was changed.'))
  }, data.pages.map(page => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("option", {
    key: page.id,
    value: page.id
  }, page.title))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
    className: "wth-hint"
  }, dirty ? t('Save or discard the section changes first.') : t('This choice is saved at once.'))), rows.length > 0 && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-field"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("h3", null, t('Sections')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("ul", {
    className: "wth-list"
  }, rows.map((row, i) => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("li", {
    key: row.key,
    className: row.hidden ? 'is-off' : ''
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", {
    className: "wth-list__name"
  }, row.title), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    disabled: i === 0,
    onClick: () => move(i, -1),
    "aria-label": t('Move {{name}} up', {
      name: row.title
    })
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_2__["default"], {
    size: 16
  })), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    disabled: i === rows.length - 1,
    onClick: () => move(i, 1),
    "aria-label": t('Move {{name}} down', {
      name: row.title
    })
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_1__["default"], {
    size: 16
  })), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    "aria-pressed": row.hidden,
    onClick: () => setRows(rows.map(r => r === row ? {
      ...r,
      hidden: !r.hidden
    } : r)),
    "aria-label": t('Hide {{name}}', {
      name: row.title
    })
  }, row.hidden ? /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_3__["default"], {
    size: 16
  }) : /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_4__["default"], {
    size: 16
  })), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    onClick: () => setRows(rows.filter(r => r !== row)),
    "aria-label": t('Delete {{name}}', {
      name: row.title
    })
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_5__["default"], {
    size: 16
  }))))), data.available.length > 0 && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-row"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("select", {
    className: "wth-input",
    value: adding,
    "aria-label": t('Section to add'),
    onChange: e => setAdding(e.target.value)
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("option", {
    value: ""
  }, t('Add a section…')), data.available.map(s => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("option", {
    key: s.id,
    value: s.id
  }, s.title))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-btn",
    disabled: !adding,
    onClick: add
  }, t('Add'))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-row wth-actions"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-btn is-primary",
    disabled: busy || !dirty,
    onClick: () => post({
      page_id: data.page_id,
      sections: rows
    }, t('The sections were saved.'))
  }, busy ? t('Saving…') : t('Save sections')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-btn",
    disabled: busy || !dirty,
    onClick: () => setRows(data.sections)
  }, t('Discard')))), data.edit_url && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-note"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", null, data.elementor ? t('Texts and images of the sections are edited in Elementor.') : t('The content of this page is edited in the WordPress editor.')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("a", {
    className: "wth-btn",
    href: data.edit_url,
    target: "_blank",
    rel: "noreferrer"
  }, data.elementor ? t('Edit in Elementor') : t('Edit the page'))));
}

/***/ }),

/***/ "./src/settings/Icon.js":
/*!******************************!*\
  !*** ./src/settings/Icon.js ***!
  \******************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": function() { return /* binding */ Icon; }
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/braces.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/house.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/blocks.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/calendar.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/code.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/download.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/file-text.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_8__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/globe.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_9__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/image.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_10__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/layout-grid.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_11__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/layout-template.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_12__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/package.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_13__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/palette.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_14__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/panel-bottom.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_15__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/panel-top.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_16__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/search.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_17__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/shopping-cart.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_18__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/sliders-horizontal.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_19__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/smartphone.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_20__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/square-stack.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_21__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/trending-up.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_22__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/type.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_23__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/zap.js");


const ICONS = {
  home: lucide_react__WEBPACK_IMPORTED_MODULE_2__["default"],
  image: lucide_react__WEBPACK_IMPORTED_MODULE_9__["default"],
  palette: lucide_react__WEBPACK_IMPORTED_MODULE_13__["default"],
  type: lucide_react__WEBPACK_IMPORTED_MODULE_22__["default"],
  layout: lucide_react__WEBPACK_IMPORTED_MODULE_20__["default"],
  header: lucide_react__WEBPACK_IMPORTED_MODULE_15__["default"],
  footer: lucide_react__WEBPACK_IMPORTED_MODULE_14__["default"],
  smartphone: lucide_react__WEBPACK_IMPORTED_MODULE_19__["default"],
  grid: lucide_react__WEBPACK_IMPORTED_MODULE_10__["default"],
  package: lucide_react__WEBPACK_IMPORTED_MODULE_12__["default"],
  'shopping-cart': lucide_react__WEBPACK_IMPORTED_MODULE_17__["default"],
  calendar: lucide_react__WEBPACK_IMPORTED_MODULE_4__["default"],
  search: lucide_react__WEBPACK_IMPORTED_MODULE_16__["default"],
  'file-text': lucide_react__WEBPACK_IMPORTED_MODULE_7__["default"],
  'trending-up': lucide_react__WEBPACK_IMPORTED_MODULE_21__["default"],
  zap: lucide_react__WEBPACK_IMPORTED_MODULE_23__["default"],
  download: lucide_react__WEBPACK_IMPORTED_MODULE_6__["default"],
  code: lucide_react__WEBPACK_IMPORTED_MODULE_5__["default"],
  globe: lucide_react__WEBPACK_IMPORTED_MODULE_8__["default"],
  braces: lucide_react__WEBPACK_IMPORTED_MODULE_1__["default"],
  templates: lucide_react__WEBPACK_IMPORTED_MODULE_11__["default"],
  library: lucide_react__WEBPACK_IMPORTED_MODULE_3__["default"]
};
function Icon({
  name,
  size = 18
}) {
  const Component = ICONS[name] || lucide_react__WEBPACK_IMPORTED_MODULE_18__["default"];
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(Component, {
    size: size,
    strokeWidth: 1.75,
    "aria-hidden": "true"
  });
}

/***/ }),

/***/ "./src/settings/Library.js":
/*!*********************************!*\
  !*** ./src/settings/Library.js ***!
  \*********************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": function() { return /* binding */ Library; }
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var react_i18next__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! react-i18next */ "./node_modules/react-i18next/dist/es/useTranslation.js");
/* harmony import */ var react_toastify__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! react-toastify */ "./node_modules/react-toastify/dist/index.mjs");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/square-pen.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/layout-template.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/mouse-pointer-click.js");
/* harmony import */ var _Plugins__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! ./Plugins */ "./src/settings/Plugins.js");






/** Ready-made sections of all templates, to look at and to add to a page. */
function Library({
  api,
  data,
  plugins,
  elementor,
  onPlugins,
  onInstalled,
  onPreview,
  onAdded
}) {
  const {
    t
  } = (0,react_i18next__WEBPACK_IMPORTED_MODULE_1__.useTranslation)();
  const [category, setCategory] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)('');
  const [selected, setSelected] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)('');
  const [page, setPage] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)('0');
  const [busy, setBusy] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(false);
  const [added, setAdded] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(null);
  const items = data.items.filter(item => !category || item.category === category);
  const used = Object.entries(data.categories).filter(([id]) => data.items.some(item => item.category === id));
  const add = async () => {
    setBusy(true);
    try {
      const result = await api.post('section-page', {
        section: selected,
        page_id: Number(page)
      });
      setAdded({
        ...result,
        section: selected
      });
      react_toastify__WEBPACK_IMPORTED_MODULE_2__.toast.success(t('The section was added.'));
      onAdded();
    } catch (e) {
      react_toastify__WEBPACK_IMPORTED_MODULE_2__.toast.error(e.message);
    } finally {
      setBusy(false);
    }
  };
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("section", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("h2", null, t('Section library')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-intro"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("strong", null, t('Use any section of any template on any page.'))), elementor ? /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("ol", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("li", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_3__["default"], {
    size: 17,
    "aria-hidden": "true"
  }), t('Open a page in Elementor and click the folder icon in the editing area.')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("li", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_4__["default"], {
    size: 17,
    "aria-hidden": "true"
  }), t('Choose the tab “LoyalAxis sections”.')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("li", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_5__["default"], {
    size: 17,
    "aria-hidden": "true"
  }), t('Look at a section and insert it. Every part of it can then be edited.'))) : /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", null, t('The theme works without Elementor. With it you can edit these sections visually, and they appear in the Elementor template library too. We strongly recommend it.'))), !elementor && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_Plugins__WEBPACK_IMPORTED_MODULE_6__["default"], {
    api: api,
    plugins: plugins.filter(plugin => plugin.slug === 'elementor'),
    onChange: list => onPlugins(plugins.map(plugin => list.find(item => item.slug === plugin.slug) || plugin)),
    onInstalled: onInstalled
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("select", {
    className: "wth-input wth-library__filter",
    value: category,
    onChange: e => setCategory(e.target.value),
    "aria-label": t('Kind of section')
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("option", {
    value: ""
  }, t('All sections'), " (", data.items.length, ")"), used.map(([id, label]) => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("option", {
    key: id,
    value: id
  }, label))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-templates"
  }, items.map(item => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("article", {
    key: item.id,
    className: `wth-template ${item.id === selected ? 'is-on' : ''}`
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-template__open",
    "aria-pressed": item.id === selected,
    onClick: () => {
      setSelected(item.id);
      setAdded(null);
      onPreview(item);
    }
  }, item.thumbnail && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("img", {
    src: item.thumbnail,
    alt: "",
    loading: "lazy"
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("strong", null, item.title)), item.id === selected && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-template__apply"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", {
    htmlFor: "wth-library-page"
  }, t('Add it to')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("select", {
    id: "wth-library-page",
    className: "wth-input",
    value: page,
    onChange: e => setPage(e.target.value)
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("option", {
    value: "0"
  }, t('A new page (draft)')), data.pages.map(row => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("option", {
    key: row.id,
    value: row.id
  }, row.title))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-btn is-primary",
    disabled: busy,
    onClick: add
  }, busy ? t('Adding…') : t('Add the section')), added?.section === item.id && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
    className: "wth-hint",
    role: "status"
  }, t('Added to “{{name}}”.', {
    name: added.title
  }), " ", /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("a", {
    href: added.edit_url
  }, t('Edit the page')), " \xB7 ", /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("a", {
    href: added.view_url,
    target: "_blank",
    rel: "noopener noreferrer"
  }, t('View'))))))));
}

/***/ }),

/***/ "./src/settings/Plugins.js":
/*!*********************************!*\
  !*** ./src/settings/Plugins.js ***!
  \*********************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": function() { return /* binding */ Plugins; }
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var react_i18next__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! react-i18next */ "./node_modules/react-i18next/dist/es/useTranslation.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/circle-alert.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/loader-circle.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/check.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/download.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/eye-off.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/power.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_8__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/rotate-ccw.js");



const POLL = 1000;
/** How long the success message stays before the card goes. */
const FAREWELL = 4000;
const running = plugin => !!plugin.progress && plugin.progress.phase !== 'failed';
const wait = ms => new Promise(resolve => {
  setTimeout(resolve, ms);
});
function Logo({
  slug
}) {
  return slug === 'elementor' ? /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("svg", {
    viewBox: "0 0 32 32",
    "aria-hidden": "true"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("path", {
    fill: "currentColor",
    d: "M9 8h3.4v16H9zM15 8h8v3.2h-8zM15 14.4h8v3.2h-8zM15 20.8h8V24h-8z"
  })) : /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("svg", {
    viewBox: "0 0 32 32",
    fill: "none",
    stroke: "currentColor",
    strokeWidth: "2.6",
    strokeLinecap: "round",
    strokeLinejoin: "round",
    "aria-hidden": "true"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("path", {
    d: "M5 8h3.2l3 11.5h11.3L26 11.5H9.2"
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("circle", {
    cx: "13",
    cy: "24.5",
    r: "1.4"
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("circle", {
    cx: "21",
    cy: "24.5",
    r: "1.4"
  }));
}

/** One recommendation. `error` and `done` are the outcome of an installation started on this screen. */
function Card({
  plugin,
  busy,
  active,
  error,
  done,
  onInstall,
  onDismiss
}) {
  const {
    t
  } = (0,react_i18next__WEBPACK_IMPORTED_MODULE_1__.useTranslation)();
  const name = plugin.slug === 'elementor' ? 'Elementor' : 'WooCommerce';
  const text = plugin.slug === 'elementor' ? t('Strongly recommended. The advanced sections of the theme are Elementor widgets: with Elementor you edit them visually and reuse them on every page. Imported pages open in its live editor.') : t('Needed for the store: product pages, product categories, cart and checkout.');
  const phases = {
    prepare: t('Contacting WordPress.org…'),
    download: t('Downloading…'),
    unpack: t('Unpacking the files…'),
    install: t('Installing…'),
    activate: t('Activating…')
  };
  const inactive = plugin.status === 'inactive';
  const percent = done ? 100 : plugin.progress?.percent || 0;
  const failure = error || (!active && plugin.progress?.phase === 'failed' ? plugin.progress.message : '');
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("article", {
    className: `wth-plugin is-${plugin.slug} ${done ? 'is-done' : ''}`,
    "aria-label": name
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", {
    className: "wth-plugin__logo"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(Logo, {
    slug: plugin.slug
  })), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-plugin__head"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("h3", null, name), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", {
    className: "wth-plugin__state"
  }, done ? t('Active') : inactive ? t('Installed, not active') : t('Not installed'))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
    className: "wth-plugin__text"
  }, text), (active || done) && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-plugin__progress"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-plugin__bar",
    role: "progressbar",
    "aria-label": t('Installing {{name}}', {
      name
    }),
    "aria-valuemin": "0",
    "aria-valuemax": "100",
    "aria-valuenow": percent
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", {
    style: {
      width: `${percent}%`
    }
  })), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
    role: "status"
  }, done ? /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_4__["default"], {
    size: 16,
    "aria-hidden": "true"
  }) : /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_3__["default"], {
    size: 16,
    className: "wth-spin",
    "aria-hidden": "true"
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", null, done ? t('{{name}} is active.', {
    name
  }) : phases[plugin.progress?.phase] || phases.prepare), !done && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("output", null, percent, "%"))), failure && !active && !done && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
    className: "wth-plugin__error",
    role: "alert"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_2__["default"], {
    size: 16,
    "aria-hidden": "true"
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", null, failure)), !active && !done && (plugin.allowed ? /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-btn wth-plugin__install",
    disabled: busy,
    onClick: onInstall
  }, failure ? /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_8__["default"], {
    size: 16,
    "aria-hidden": "true"
  }) : inactive ? /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_7__["default"], {
    size: 16,
    "aria-hidden": "true"
  }) : /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_5__["default"], {
    size: 16,
    "aria-hidden": "true"
  }), failure ? t('Try again') : inactive ? t('Activate {{name}}', {
    name
  }) : t('Install and activate {{name}}', {
    name
  })) : /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
    className: "wth-hint"
  }, t('Your account may not install plugins on this website. Ask an administrator.'))), !active && !done && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-plugin__foot"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-plugin__dismiss",
    disabled: busy,
    onClick: onDismiss,
    "aria-label": t('Don\'t show the {{name}} message again', {
      name
    })
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_6__["default"], {
    size: 14,
    "aria-hidden": "true"
  }), t('Don\'t show this message again'))));
}

/** Elementor and WooCommerce, while they are missing and the user has not hidden the recommendation. */
function Plugins({
  api,
  plugins,
  onChange,
  onInstalled
}) {
  const {
    t
  } = (0,react_i18next__WEBPACK_IMPORTED_MODULE_1__.useTranslation)();
  const [installing, setInstalling] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(() => plugins.find(running)?.slug || '');
  const [errors, setErrors] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)({});
  const [done, setDone] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)([]);
  const [notice, setNotice] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)('');
  const alive = (0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)(true);
  const finish = (0,react__WEBPACK_IMPORTED_MODULE_0__.useCallback)(slug => {
    setDone(old => [...old, slug]);
    onInstalled();
    setTimeout(() => alive.current && setDone(old => old.filter(item => item !== slug)), FAREWELL);
  }, [onInstalled]);

  /** Follows an installation until it ends. The server goes on when the first request is cut off. */
  const follow = (0,react__WEBPACK_IMPORTED_MODULE_0__.useCallback)(async (slug, isOver = () => false) => {
    let misses = 0;
    while (alive.current && !isOver()) {
      await wait(POLL);
      try {
        const list = await api.get('plugins');
        misses = 0;
        if (!alive.current || isOver()) return null;
        onChange(list);
        const plugin = list.find(item => item.slug === slug);
        if (!running(plugin)) return plugin;
      } catch (e) {
        misses += 1;
        if (misses > 15) return null;
      }
    }
    return null;
  }, [api, onChange]);
  const conclude = (0,react__WEBPACK_IMPORTED_MODULE_0__.useCallback)((slug, plugin) => {
    if (!alive.current) return;
    if (plugin?.status === 'active') finish(slug);else setErrors(old => ({
      ...old,
      [slug]: plugin?.progress?.message || t('The connection to the website was lost. Reload the page to see the current state.')
    }));
  }, [finish, t]);
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => {
    alive.current = true;
    // An installation started before the page was reloaded.
    const slug = plugins.find(running)?.slug;
    if (slug) follow(slug).then(plugin => {
      conclude(slug, plugin);
      if (alive.current) setInstalling('');
    });
    return () => {
      alive.current = false;
    };
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, []);
  const install = async slug => {
    setInstalling(slug);
    setErrors(old => ({
      ...old,
      [slug]: ''
    }));
    // What is left of an earlier attempt must not show as this one's.
    onChange(plugins.map(item => item.slug === slug ? {
      ...item,
      progress: {
        phase: 'prepare',
        percent: 0,
        message: ''
      }
    } : item));
    let over = false;
    follow(slug, () => over);
    try {
      const list = await api.post('plugins/install', {
        plugin: slug
      });
      over = true;
      onChange(list);
      finish(slug);
    } catch (e) {
      over = true;
      // A gateway that stopped waiting says nothing about the installation itself.
      const list = await api.get('plugins').catch(() => null);
      const plugin = list?.find(item => item.slug === slug);
      if (list) onChange(list);
      if (plugin && (plugin.status === 'active' || running(plugin)) && e.status !== 409) {
        conclude(slug, plugin.status === 'active' ? plugin : await follow(slug));
      } else {
        setErrors(old => ({
          ...old,
          [slug]: e.status ? e.message : t('The connection to the website was lost. Reload the page to see the current state.')
        }));
      }
    } finally {
      if (alive.current) setInstalling('');
    }
  };
  const dismiss = async (slugs, dismissed) => {
    setNotice('');
    try {
      for (const slug of slugs) onChange(await api.post('plugins/dismiss', {
        plugin: slug,
        dismissed
      }));
    } catch (e) {
      setNotice(e.message);
    }
  };
  const missing = plugins.filter(plugin => plugin.status !== 'active');
  const shown = plugins.filter(plugin => done.includes(plugin.slug) || plugin.status !== 'active' && (!plugin.dismissed || plugin.slug === installing));
  const hidden = missing.filter(plugin => plugin.dismissed && plugin.slug !== installing);
  if (!shown.length && !hidden.length) return null;
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-plugins"
  }, shown.length > 0 && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("h3", null, t('Recommended plugins')), shown.map(plugin => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(Card, {
    key: plugin.slug,
    plugin: plugin,
    busy: !!installing,
    active: installing === plugin.slug,
    done: done.includes(plugin.slug),
    error: errors[plugin.slug],
    onInstall: () => install(plugin.slug),
    onDismiss: () => dismiss([plugin.slug], true)
  })), notice && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
    className: "wth-plugin__error",
    role: "alert"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_2__["default"], {
    size: 16,
    "aria-hidden": "true"
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", null, notice)), hidden.length > 0 && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-link",
    onClick: () => dismiss(hidden.map(plugin => plugin.slug), false)
  }, t('Show hidden plugin recommendations')));
}

/***/ }),

/***/ "./src/settings/Preview.js":
/*!*********************************!*\
  !*** ./src/settings/Preview.js ***!
  \*********************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/monitor.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/moon.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/rotate-cw.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/smartphone.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/sun.js");
/* harmony import */ var react_i18next__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! react-i18next */ "./node_modules/react-i18next/dist/es/useTranslation.js");



const WIDTH = {
  desktop: 1280,
  mobile: 390
};

/**
 * The website in a frame, scaled to the space there is. The frame runs the theme's preview.js:
 * it receives `vars`, `colors`, `scheme`, `outline` and `scroll`, and reports `ready` and `scroll`.
 */
const Preview = /*#__PURE__*/(0,react__WEBPACK_IMPORTED_MODULE_0__.forwardRef)(function Preview({
  start,
  device,
  onDevice,
  scheme,
  onScheme,
  live,
  template
}, ref) {
  const {
    t
  } = (0,react_i18next__WEBPACK_IMPORTED_MODULE_6__.useTranslation)();
  const frame = (0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)(null);
  const stage = (0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)(null);
  const top = (0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)(0);
  const messages = (0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)(live);
  const [src, setSrc] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(start);
  const [loading, setLoading] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(true);
  const [size, setSize] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)({
    scale: 1,
    height: 600
  });
  messages.current = live;
  const send = (type, data = {}) => frame.current?.contentWindow?.postMessage({
    source: 'loyalaxis-settings',
    type,
    ...data
  }, window.location.origin);
  const reload = () => {
    setLoading(true);
    frame.current?.contentWindow?.location.reload();
  };
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useImperativeHandle)(ref, () => ({
    send,
    reload,
    open(url) {
      top.current = 0;
      if (url === src) {
        reload();
      } else {
        setLoading(true);
        setSrc(url);
      }
    }
  }), [src]);
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => {
    const listen = event => {
      if (event.origin !== window.location.origin || event.source !== frame.current?.contentWindow || event.data?.source !== 'loyalaxis-preview') return;
      if (event.data.type === 'scroll') {
        top.current = event.data.top;
      } else if (event.data.type === 'ready') {
        setLoading(false);
        // The stored draft can be a moment behind what is on the screen.
        messages.current.forEach(([type, data]) => send(type, data));
        if (top.current) send('scroll', {
          top: top.current
        });
      }
    };
    window.addEventListener('message', listen);
    return () => window.removeEventListener('message', listen);
  }, []);
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => {
    const fit = () => {
      const {
        clientWidth,
        clientHeight
      } = stage.current;
      const scale = Math.min(1, clientWidth / WIDTH[device]);
      setSize({
        scale,
        height: clientHeight / scale
      });
    };
    const observer = new ResizeObserver(fit);
    observer.observe(stage.current);
    fit();
    return () => observer.disconnect();
  }, [device]);
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("aside", {
    className: "wth-preview",
    "aria-label": t('Preview')
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-preview__bar"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("strong", null, template ? t('Template: {{name}}', {
    name: template.name
  }) : t('Preview')), loading && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", {
    role: "status"
  }, t('Loading…')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-seg"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    "aria-pressed": device === 'desktop',
    onClick: () => onDevice('desktop'),
    title: t('Desktop'),
    "aria-label": t('Desktop')
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_1__["default"], {
    size: 18
  })), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    "aria-pressed": device === 'mobile',
    onClick: () => onDevice('mobile'),
    title: t('Mobile'),
    "aria-label": t('Mobile')
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_4__["default"], {
    size: 18
  })), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    "aria-pressed": scheme === 'dark',
    onClick: () => onScheme(scheme === 'dark' ? 'light' : 'dark'),
    title: t('Dark mode'),
    "aria-label": t('Dark mode')
  }, scheme === 'dark' ? /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_2__["default"], {
    size: 18
  }) : /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_5__["default"], {
    size: 18
  })), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    onClick: reload,
    title: t('Reload'),
    "aria-label": t('Reload')
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_3__["default"], {
    size: 18
  })))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: `wth-stage is-${device}`,
    ref: stage
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    style: {
      width: WIDTH[device] * size.scale,
      height: size.height * size.scale
    }
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("iframe", {
    ref: frame,
    src: src,
    title: t('Website preview'),
    onLoad: () => setLoading(false),
    style: {
      width: WIDTH[device],
      height: size.height,
      transform: `scale(${size.scale})`
    }
  }))));
});
/* harmony default export */ __webpack_exports__["default"] = (Preview);

/***/ }),

/***/ "./src/settings/Promo.js":
/*!*******************************!*\
  !*** ./src/settings/Promo.js ***!
  \*******************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": function() { return /* binding */ Promo; }
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var react_i18next__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! react-i18next */ "./node_modules/react-i18next/dist/es/useTranslation.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/arrow-right.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/boxes.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/chart-no-axes-combined.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/clipboard-list.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/newspaper.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/users.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_8__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/x.js");



const KEY = 'loyalaxisPromoClosed';

/** LoyalAxis ERP & CRM, where the plugin is not active. `url` is the website in the language of this site. */
function Promo({
  url
}) {
  const {
    t
  } = (0,react_i18next__WEBPACK_IMPORTED_MODULE_1__.useTranslation)();
  const [closed, setClosed] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(() => {
    try {
      return window.localStorage.getItem(KEY) === '1';
    } catch (e) {
      return false;
    }
  });
  if (!url || closed) return null;
  const close = () => {
    setClosed(true);
    try {
      window.localStorage.setItem(KEY, '1');
    } catch (e) {/* Closed for this visit only. */}
  };
  const features = [[lucide_react__WEBPACK_IMPORTED_MODULE_7__["default"], t('CRM')], [lucide_react__WEBPACK_IMPORTED_MODULE_5__["default"], t('Project management')], [lucide_react__WEBPACK_IMPORTED_MODULE_4__["default"], t('Accounting')], [lucide_react__WEBPACK_IMPORTED_MODULE_3__["default"], t('Inventory')], [lucide_react__WEBPACK_IMPORTED_MODULE_6__["default"], t('Blog management')]];
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("aside", {
    className: "wth-promo",
    "aria-label": "LoyalAxis ERP & CRM"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-promo__text"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("h2", null, "LoyalAxis ERP & CRM"), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", null, t('Run the business from the same WordPress as the website. The plugin has hundreds of tools, and the trial is free for 15 days.')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("ul", null, features.map(([Glyph, label]) => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("li", {
    key: label
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(Glyph, {
    size: 16,
    "aria-hidden": "true"
  }), label)))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-promo__actions"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("a", {
    className: "wth-promo__cta",
    href: `${url}/trial`,
    target: "_blank",
    rel: "noopener noreferrer"
  }, t('Start Your Free 15-Day Trial'), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_2__["default"], {
    size: 17,
    "aria-hidden": "true"
  })), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("a", {
    className: "wth-promo__more",
    href: url,
    target: "_blank",
    rel: "noopener noreferrer"
  }, t('See all features'))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-promo__close",
    onClick: close,
    "aria-label": t('Close this message')
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_8__["default"], {
    size: 18,
    "aria-hidden": "true"
  })));
}

/***/ }),

/***/ "./src/settings/Snippets.js":
/*!**********************************!*\
  !*** ./src/settings/Snippets.js ***!
  \**********************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": function() { return /* binding */ Snippets; }
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/arrow-down.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/arrow-up.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/chevron-down.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/plus.js");
/* harmony import */ var lucide_react__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! lucide-react */ "./node_modules/lucide-react/dist/esm/icons/trash-2.js");
/* harmony import */ var react_i18next__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! react-i18next */ "./node_modules/react-i18next/dist/es/useTranslation.js");
/* harmony import */ var _CodeInput__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__(/*! ./CodeInput */ "./src/settings/CodeInput.js");




const snippet = (name, code, place = 'head') => ({
  name,
  on: true,
  place,
  pages: 'all',
  paths: '',
  code
});

/** Services that need nothing but an ID. */
const SERVICES = [{
  name: 'Google Analytics',
  example: 'G-XXXXXXXXXX',
  valid: /^(G|GT|AW)-[A-Z0-9]{4,}$/,
  clean: id => id.toUpperCase(),
  build: id => [snippet('Google Analytics', `<script async src="https://www.googletagmanager.com/gtag/js?id=${id}"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', '${id}');
</script>`)]
}, {
  name: 'Google Tag Manager',
  example: 'GTM-XXXXXXX',
  valid: /^GTM-[A-Z0-9]{4,}$/,
  clean: id => id.toUpperCase(),
  build: id => [snippet('Google Tag Manager', `<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','${id}');</script>`), snippet('Google Tag Manager (noscript)', `<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=${id}"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>`, 'body')]
}, {
  name: 'Microsoft Clarity',
  example: 'abcde12345',
  valid: /^[a-z0-9]{6,20}$/,
  clean: id => id.toLowerCase(),
  build: id => [snippet('Microsoft Clarity', `<script>
(function(c,l,a,r,i,t,y){
c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
})(window, document, "clarity", "script", "${id}");
</script>`)]
}];
const isHtml = code => code.trimStart().startsWith('<');

/** Message of a syntax error in plain JavaScript. The code is compiled, not run. */
const syntaxError = code => {
  if (!code.trim() || isHtml(code)) return '';
  try {
    // eslint-disable-next-line no-new-func, no-new
    new Function(code);
  } catch (e) {
    if (e instanceof SyntaxError) return e.message;
  }
  return '';
};

/** Measurement and container IDs in a piece of code. */
const ids = code => code.match(/\b(?:G|GT|AW|GTM)-[A-Z0-9]{4,}\b/g) || [];
function AddService({
  service,
  items,
  onAdd,
  onClose
}) {
  const {
    t
  } = (0,react_i18next__WEBPACK_IMPORTED_MODULE_6__.useTranslation)();
  const [id, setId] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)('');
  const clean = service.clean(id.trim());
  const valid = service.valid.test(clean);
  const used = valid && items.some(item => item.code.includes(clean));
  const submit = event => {
    event.preventDefault();
    if (valid && !used) onAdd(service.build(clean));
  };
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("form", {
    className: "wth-note",
    onSubmit: submit
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", {
    className: "wth-label",
    htmlFor: "wth-service-id"
  }, t('ID from {{name}}', {
    name: service.name
  })), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
    id: "wth-service-id",
    autoFocus: true,
    className: "wth-input",
    dir: "ltr",
    autoComplete: "off",
    value: id,
    placeholder: service.example,
    onChange: e => setId(e.target.value)
  }), id.trim() !== '' && !valid && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
    className: "wth-hint"
  }, t('It looks like this: {{example}}', {
    example: service.example
  })), used && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
    className: "wth-hint is-warn"
  }, t('A script with this ID exists already.')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-row wth-actions"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "submit",
    className: "wth-btn is-primary",
    disabled: !valid || used
  }, t('Add')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-btn",
    onClick: onClose
  }, t('Cancel'))));
}
function Snippets({
  field,
  value,
  onChange
}) {
  const {
    t
  } = (0,react_i18next__WEBPACK_IMPORTED_MODULE_6__.useTranslation)();
  const next = (0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)(0);
  const keys = (0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)([]);
  const [open, setOpen] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(null);
  const [service, setService] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(null);
  // Rows have no ID of their own, and the editor of a row must follow it when the order changes.
  while (keys.current.length < value.length) keys.current.push(next.current += 1);
  keys.current.length = value.length;
  const set = (i, patch) => onChange(value.map((row, n) => n === i ? {
    ...row,
    ...patch
  } : row));
  const add = rows => {
    const first = value.length;
    onChange([...value, ...rows]);
    setService(null);
    if (rows.length === 1 && !rows[0].code) {
      keys.current.push(next.current += 1);
      setOpen(keys.current[first]);
    }
  };
  const remove = i => {
    keys.current.splice(i, 1);
    onChange(value.filter((_, n) => n !== i));
  };
  const move = (i, step) => {
    const rows = [...value];
    [rows[i], rows[i + step]] = [rows[i + step], rows[i]];
    [keys.current[i], keys.current[i + step]] = [keys.current[i + step], keys.current[i]];
    onChange(rows);
  };
  const full = value.length >= field.max_items;
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-snippets"
  }, value.map((row, i) => {
    const key = keys.current[i];
    const name = row.name || t('Script {{number}}', {
      number: i + 1
    });
    const error = syntaxError(row.code);
    // The noscript part of Tag Manager repeats the ID on purpose.
    const twice = row.on && !/^<noscript/i.test(row.code.trim()) && ids(row.code).some(id => value.some((other, n) => n < i && other.on && !/^<noscript/i.test(other.code.trim()) && other.code.includes(id)));
    return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
      key: key,
      className: `wth-snippet ${row.on ? '' : 'is-off'}`
    }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
      className: "wth-snippet__head"
    }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
      type: "button",
      className: "wth-snippet__open",
      "aria-expanded": open === key,
      onClick: () => setOpen(open === key ? null : key)
    }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_3__["default"], {
      size: 16
    }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("strong", null, name), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("small", null, field.places.find(p => p.value === row.place)?.label, " \xB7 ", field.pages.find(p => p.value === row.pages)?.label || row.pages))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", {
      className: "wth-toggle"
    }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
      type: "checkbox",
      role: "switch",
      checked: row.on,
      "aria-label": t('Use {{name}}', {
        name
      }),
      onChange: e => set(i, {
        on: e.target.checked
      })
    }))), (error || twice) && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
      className: "wth-hint is-warn"
    }, error ? /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement((react__WEBPACK_IMPORTED_MODULE_0___default().Fragment), null, t('The code has an error:'), " ", /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("bdi", {
      dir: "ltr"
    }, error)) : t('Another script has the same ID. Visits would be counted twice.')), open === key && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
      className: "wth-snippet__body"
    }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", {
      className: "wth-label",
      htmlFor: `wth-s-name-${key}`
    }, t('Name')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
      id: `wth-s-name-${key}`,
      className: "wth-input",
      dir: "auto",
      maxLength: 80,
      value: row.name,
      onChange: e => set(i, {
        name: e.target.value
      })
    }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", {
      className: "wth-label"
    }, t('Code')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_CodeInput__WEBPACK_IMPORTED_MODULE_7__["default"], {
      value: row.code,
      onChange: code => set(i, {
        code
      }),
      mode: isHtml(row.code) ? 'htmlmixed' : 'javascript',
      rows: 13,
      label: t('Code of {{name}}', {
        name
      })
    }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", {
      className: "wth-label",
      htmlFor: `wth-s-place-${key}`
    }, t('Place')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("select", {
      id: `wth-s-place-${key}`,
      className: "wth-input",
      value: row.place,
      onChange: e => set(i, {
        place: e.target.value
      })
    }, field.places.map(p => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("option", {
      key: p.value,
      value: p.value
    }, p.label))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", {
      className: "wth-label",
      htmlFor: `wth-s-pages-${key}`
    }, t('Pages')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("select", {
      id: `wth-s-pages-${key}`,
      className: "wth-input",
      value: row.pages,
      onChange: e => set(i, {
        pages: e.target.value
      })
    }, field.pages.map(p => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("option", {
      key: p.value,
      value: p.value
    }, p.label))), row.pages === 'paths' && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement((react__WEBPACK_IMPORTED_MODULE_0___default().Fragment), null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", {
      className: "wth-label",
      htmlFor: `wth-s-paths-${key}`
    }, t('Addresses, one per line')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("textarea", {
      id: `wth-s-paths-${key}`,
      className: "wth-input is-code",
      dir: "ltr",
      rows: 3,
      value: row.paths,
      placeholder: '/contact/\n/landing/*',
      onChange: e => set(i, {
        paths: e.target.value
      })
    }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
      className: "wth-hint"
    }, t('* stands for any text.'))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
      className: "wth-row wth-actions"
    }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
      type: "button",
      className: "wth-btn",
      disabled: i === 0,
      onClick: () => move(i, -1),
      "aria-label": t('Move {{name}} up', {
        name
      })
    }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_2__["default"], {
      size: 16
    })), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
      type: "button",
      className: "wth-btn",
      disabled: i === value.length - 1,
      onClick: () => move(i, 1),
      "aria-label": t('Move {{name}} down', {
        name
      })
    }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_1__["default"], {
      size: 16
    })), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
      type: "button",
      className: "wth-btn",
      onClick: () => remove(i)
    }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_5__["default"], {
      size: 16
    }), " ", t('Remove')))));
  }), service ? /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(AddService, {
    key: service.name,
    service: service,
    items: value,
    onAdd: add,
    onClose: () => setService(null)
  }) : /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-row"
  }, SERVICES.map(item => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    key: item.name,
    type: "button",
    className: "wth-btn",
    disabled: value.length + 1 >= field.max_items,
    onClick: () => setService(item)
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_4__["default"], {
    size: 16
  }), " ", item.name)), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-btn",
    disabled: full,
    onClick: () => add([snippet('', '')])
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(lucide_react__WEBPACK_IMPORTED_MODULE_4__["default"], {
    size: 16
  }), " ", t('Other script'))), full && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
    className: "wth-hint"
  }, t('At most {{number}} items.', {
    number: field.max_items
  })));
}

/***/ }),

/***/ "./src/settings/Templates.js":
/*!***********************************!*\
  !*** ./src/settings/Templates.js ***!
  \***********************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": function() { return /* binding */ Templates; }
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var react_i18next__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! react-i18next */ "./node_modules/react-i18next/dist/es/useTranslation.js");
/* harmony import */ var react_toastify__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! react-toastify */ "./node_modules/react-toastify/dist/index.mjs");
/* harmony import */ var _Plugins__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ./Plugins */ "./src/settings/Plugins.js");





/** A sketch of the template's home page in its own colors. */
function Sketch({
  colors: [primary, accent, surface, footer],
  shop
}) {
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("svg", {
    className: "wth-sketch",
    viewBox: "0 0 160 100",
    "aria-hidden": "true"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    width: "160",
    height: "100",
    fill: "#fff"
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    x: "8",
    y: "6",
    width: "22",
    height: "6",
    rx: "2",
    fill: primary
  }), shop ? /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    x: "38",
    y: "5",
    width: "70",
    height: "8",
    rx: "4",
    fill: surface
  }) : [60, 78, 96].map(x => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    key: x,
    x: x,
    y: "8",
    width: "12",
    height: "3",
    rx: "1",
    fill: "#c3cad3"
  })), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    x: "140",
    y: "5",
    width: "12",
    height: "8",
    rx: "4",
    fill: accent
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    x: "8",
    y: "19",
    width: "144",
    height: "30",
    rx: "5",
    fill: surface
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    x: "16",
    y: "26",
    width: "46",
    height: "5",
    rx: "2",
    fill: primary
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    x: "16",
    y: "35",
    width: "20",
    height: "7",
    rx: "3",
    fill: accent
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("circle", {
    cx: "126",
    cy: "34",
    r: "11",
    fill: primary,
    opacity: ".25"
  }), (shop ? [8, 45, 82, 119] : [8, 58, 108]).map(x => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    key: x,
    x: x,
    y: "55",
    width: shop ? 33 : 44,
    height: "26",
    rx: "4",
    fill: surface
  })), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
    y: "88",
    width: "160",
    height: "12",
    fill: footer
  }));
}
function Templates({
  api,
  data,
  plugins,
  selected,
  unsaved,
  onSelect,
  onApplied,
  onPlugins,
  onInstalled
}) {
  const {
    t
  } = (0,react_i18next__WEBPACK_IMPORTED_MODULE_1__.useTranslation)();
  const [parts, setParts] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(['settings', 'header', 'footer', 'blog', 'pages', 'menus', 'categories', 'products']);
  // Page key => primary, footer, both, none or off; a page not listed keeps the template's own place.
  const [places, setPlaces] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)({});
  const [busy, setBusy] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(false);
  // Pages imported without Elementor stay without it, so that is left to a user who hid the recommendation.
  const elementor = plugins.find(plugin => plugin.slug === 'elementor');
  const waiting = elementor.status !== 'active' && !elementor.dismissed;
  const labels = {
    settings: t('Colors, fonts and layout'),
    header: t('Header design'),
    footer: t('Footer design'),
    blog: t('Blog design'),
    pages: t('Pages'),
    menus: t('Menus'),
    categories: t('Suggested product categories'),
    products: t('Sample products')
  };
  const run = async (path, body, message) => {
    setBusy(true);
    try {
      const {
        state
      } = await api.post(path, body);
      react_toastify__WEBPACK_IMPORTED_MODULE_2__.toast.success(message);
      onApplied(state);
    } catch (e) {
      react_toastify__WEBPACK_IMPORTED_MODULE_2__.toast.error(e.message);
    } finally {
      setBusy(false);
    }
  };
  const card = item => {
    const shop = item.type === 'shop';
    const place = page => places[page.key] || page.nav;
    const chosen = item.pages.filter(page => place(page) !== 'off');
    const importBody = () => ({
      template: item.id,
      parts: offered.filter(key => parts.includes(key) && (key !== 'pages' || chosen.length)),
      pages: Object.fromEntries(chosen.map(page => [page.key, place(page)]))
    });
    const offered = Object.keys(labels).filter(key => data.parts.includes(key) && (shop || !['categories', 'products'].includes(key)));
    const needsElementor = waiting && offered.includes('pages') && parts.includes('pages') && chosen.length > 0;
    return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("article", {
      key: item.id,
      className: `wth-template ${item.id === selected ? 'is-on' : ''}`
    }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
      type: "button",
      className: "wth-template__open",
      onClick: () => {
        setPlaces({});
        onSelect(item);
      },
      "aria-pressed": item.id === selected
    }, item.image ? /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("img", {
      src: item.image,
      alt: "",
      loading: "lazy"
    }) : /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(Sketch, {
      colors: item.colors,
      shop: shop
    }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("strong", null, item.name, item.applied && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", {
      className: "wth-tag"
    }, t('In use'))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", null, item.description), item.for && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", {
      className: "wth-template__for"
    }, t('For:'), " ", item.for), item.features.length > 0 && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", {
      className: "wth-template__features"
    }, item.features.map(feature => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("i", {
      key: feature
    }, feature)))), item.id === selected && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
      className: "wth-template__apply"
    }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("fieldset", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("legend", null, t('What should be added?')), offered.map(key => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", {
      key: key
    }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
      type: "checkbox",
      checked: parts.includes(key),
      onChange: () => setParts(parts.includes(key) ? parts.filter(p => p !== key) : [...parts, key])
    }), " ", labels[key]))), offered.includes('pages') && parts.includes('pages') && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("table", {
      className: "wth-pages"
    }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("thead", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("tr", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("th", {
      scope: "col"
    }, t('Page')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("th", {
      scope: "col"
    }, t('Link to it in')))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("tbody", null, item.pages.map(page => /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("tr", {
      key: page.key
    }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("td", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("label", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("input", {
      type: "checkbox",
      checked: place(page) !== 'off',
      onChange: e => setPlaces({
        ...places,
        [page.key]: e.target.checked ? page.nav : 'off'
      })
    }), " ", page.title)), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("td", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("select", {
      className: "wth-input",
      value: place(page) === 'off' ? 'none' : place(page),
      disabled: place(page) === 'off' || !parts.includes('menus'),
      "aria-label": t('Menu for {{name}}', {
        name: page.title
      }),
      onChange: e => setPlaces({
        ...places,
        [page.key]: e.target.value
      })
    }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("option", {
      value: "primary"
    }, t('Main menu')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("option", {
      value: "footer"
    }, t('Footer menu')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("option", {
      value: "both"
    }, t('Both menus')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("option", {
      value: "none"
    }, t('No menu')))))))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
      className: "wth-hint"
    }, t('Your existing pages and products stay, and a page that already exists is used instead of a copy. You can undo all of this.')), !item.available && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
      className: "wth-hint is-warn"
    }, t('This template needs WooCommerce.')), needsElementor && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
      className: "wth-hint is-warn"
    }, t('Activate Elementor above to import the pages, or hide its recommendation to import them without it.')), unsaved && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
      className: "wth-hint is-warn"
    }, t('Save or discard your changes first.')), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
      type: "button",
      className: "wth-btn is-primary",
      disabled: busy || unsaved || needsElementor || !item.available || !offered.some(key => parts.includes(key)),
      onClick: () => run('import', importBody(), t('The template was applied.'))
    }, busy ? t('Applying…') : t('Apply this template'))));
  };
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("section", null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
    className: "wth-panel__head"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("h2", null, t('Website templates')), data.can_undo && /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("button", {
    type: "button",
    className: "wth-link",
    disabled: busy || unsaved,
    onClick: () => run('undo-import', {}, t('The website is back to how it was before the template.'))
  }, t('Undo the applied template'))), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_Plugins__WEBPACK_IMPORTED_MODULE_3__["default"], {
    api: api,
    plugins: plugins,
    onChange: onPlugins,
    onInstalled: onInstalled
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("p", {
    className: "wth-hint"
  }, t('Select a template to see it in the preview. Nothing changes until you apply it.')), Object.entries(data.groups).map(([group, title]) => {
    const items = data.items.filter(item => item.group === group);
    return items.length ? /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
      key: group
    }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("h3", null, title), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("div", {
      className: "wth-templates"
    }, items.map(card))) : null;
  }));
}

/***/ }),

/***/ "./src/settings/Thumb.js":
/*!*******************************!*\
  !*** ./src/settings/Thumb.js ***!
  \*******************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": function() { return /* binding */ Thumb; }
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);


/*
 * Small drawings of what a choice looks like, on a 96 x 60 canvas. Each shape is
 * [kind, x, y, width, height]: b = box, l = line of text, a = accent, c = circle, d = dark box.
 */
const nav = y => [['l', 34, y, 8, 3], ['l', 45, y, 8, 3], ['l', 56, y, 8, 3]];
const page = [['b', 6, 32, 84, 22]];
const cards = (x, y, cols, width, height, gap = 3) => Array.from({
  length: cols
}, (_, i) => ['b', x + i * (width + gap), y, width, height]);
const DRAWINGS = {
  'header_layout:standard': [['a', 6, 9, 16, 6], ...nav(10.5), ['c', 80, 9, 6, 6], ['c', 88, 9, 6, 6], ...page],
  'header_layout:floating': [['b', 0, 0, 96, 60], ['o', 6, 6, 84, 12, 5], ['a', 11, 9.5, 14, 5], ...nav(10.5), ['a', 72, 9, 14, 6]],
  'header_layout:market': [['a', 6, 6, 14, 6], ['b', 24, 5, 46, 8], ['c', 78, 6, 6, 6], ['c', 87, 6, 6, 6], ['l', 6, 20, 10, 3], ['l', 19, 20, 10, 3], ['l', 32, 20, 10, 3], ...page],
  'header_layout:centered': [['a', 40, 6, 16, 6], ['c', 6, 6, 6, 6], ['c', 84, 6, 6, 6], ['l', 26, 19, 10, 3], ['l', 43, 19, 10, 3], ['l', 60, 19, 10, 3], ...page],
  'header_layout:stacked': [['b', 0, 0, 96, 7], ['l', 6, 2, 16, 3], ['a', 6, 14, 16, 6], ...nav(15.5), ['c', 84, 14, 6, 6], ...page],
  'header_layout:minimal': [['a', 6, 9, 16, 6], ['l', 82, 9, 8, 2], ['l', 82, 13, 8, 2], ...page],
  'footer_layout:columns': [['b', 0, 22, 96, 38], ['a', 8, 28, 14, 5], ['l', 8, 37, 18, 2], ['l', 8, 41, 14, 2], ['l', 38, 28, 12, 3], ['l', 38, 35, 10, 2], ['l', 38, 40, 10, 2], ['l', 66, 28, 12, 3], ['l', 66, 35, 10, 2], ['l', 66, 40, 10, 2]],
  'footer_layout:statement': [['b', 0, 12, 96, 48], ['l', 8, 19, 42, 5], ['l', 8, 27, 30, 5], ['a', 70, 20, 18, 8], ['l', 8, 43, 14, 2], ['l', 34, 43, 10, 2], ['l', 34, 48, 10, 2], ['l', 56, 43, 10, 2], ['l', 56, 48, 10, 2]],
  'footer_layout:store': [['b', 0, 16, 96, 44], ['a', 8, 22, 14, 5], ['l', 30, 22, 10, 2], ['l', 30, 27, 10, 2], ['l', 48, 22, 10, 2], ['l', 48, 27, 10, 2], ['c', 66, 22, 11, 11], ['c', 80, 22, 11, 11], ['l', 8, 48, 80, 2]],
  'footer_layout:centered': [['b', 0, 22, 96, 38], ['a', 40, 27, 16, 6], ['l', 22, 39, 12, 2], ['l', 42, 39, 12, 2], ['l', 62, 39, 12, 2], ['l', 36, 48, 24, 2]],
  'footer_layout:simple': [['b', 0, 44, 96, 16], ['l', 8, 51, 24, 2], ['l', 66, 51, 8, 2], ['l', 78, 51, 8, 2]],
  'shop_layout:start': [['b', 6, 8, 18, 46], ...cards(29, 8, 3, 18, 21), ...cards(29, 33, 3, 18, 21)],
  'shop_layout:end': [['b', 72, 8, 18, 46], ...cards(6, 8, 3, 18, 21), ...cards(6, 33, 3, 18, 21)],
  'shop_layout:drawer': [['a', 6, 6, 16, 6], ...cards(6, 16, 4, 18.7, 18), ...cards(6, 37, 4, 18.7, 18)],
  'card_style:market': [['b', 30, 5, 36, 28], ['c', 56, 23, 9, 9, 'a'], ['l', 30, 37, 30, 3], ['l', 30, 44, 18, 3]],
  'card_style:classic': [['o', 26, 3, 44, 54], ['b', 30, 7, 36, 22], ['l', 30, 33, 28, 3], ['l', 30, 39, 16, 3], ['a', 30, 46, 36, 7]],
  'card_style:plain': [['b', 24, 3, 48, 40], ['l', 24, 47, 32, 3], ['l', 24, 53, 18, 3]],
  'product_layout:split': [['b', 6, 8, 40, 44], ['l', 52, 10, 34, 4], ['l', 52, 19, 24, 3], ['l', 52, 25, 30, 3], ['a', 52, 40, 34, 9]],
  'product_layout:buybox': [['b', 6, 8, 30, 44], ['l', 41, 10, 22, 4], ['l', 41, 19, 18, 3], ['l', 41, 25, 20, 3], ['o', 67, 8, 24, 36], ['a', 70, 33, 18, 7]],
  'product_layout:wide': [['b', 6, 5, 84, 30], ['l', 6, 40, 36, 4], ['l', 6, 48, 26, 3], ['a', 58, 41, 32, 9]],
  'product_tabs:stacked': [['l', 8, 8, 24, 4], ['l', 8, 16, 78, 2], ['l', 8, 21, 70, 2], ['l', 8, 34, 24, 4], ['l', 8, 42, 78, 2], ['l', 8, 47, 60, 2]],
  'product_tabs:tabs': [['a', 8, 8, 22, 8], ['b', 33, 8, 22, 8], ['o', 8, 16, 80, 36], ['l', 14, 24, 64, 2], ['l', 14, 30, 58, 2], ['l', 14, 36, 40, 2]],
  'blog_layout:grid': [...cards(6, 8, 3, 26, 24), ['l', 6, 37, 22, 3], ['l', 35, 37, 22, 3], ['l', 64, 37, 22, 3], ['l', 6, 44, 16, 2], ['l', 35, 44, 16, 2], ['l', 64, 44, 16, 2]],
  'blog_layout:list': [['b', 6, 7, 26, 20], ['l', 38, 10, 46, 4], ['l', 38, 19, 34, 2], ['b', 6, 33, 26, 20], ['l', 38, 36, 46, 4], ['l', 38, 45, 34, 2]],
  'post_layout:classic': [['l', 14, 7, 44, 4], ['l', 14, 14, 20, 2], ['b', 14, 20, 68, 18], ['l', 14, 43, 68, 2], ['l', 14, 48, 60, 2]],
  'post_layout:cover': [['b', 6, 6, 84, 30], ['a', 12, 24, 40, 4], ['l', 14, 42, 68, 2], ['l', 14, 47, 60, 2]],
  'post_layout:sidebar': [['l', 6, 7, 36, 4], ['b', 6, 15, 56, 18], ['l', 6, 38, 56, 2], ['l', 6, 43, 50, 2], ['b', 68, 7, 22, 46]],
  'scheme_default:light': [['o', 14, 8, 68, 44], ['a', 20, 14, 14, 4], ['l', 20, 26, 40, 3], ['l', 20, 33, 30, 3]],
  'scheme_default:dark': [['d', 14, 8, 68, 44], ['a', 20, 14, 14, 4], ['l', 20, 26, 40, 3], ['l', 20, 33, 30, 3]],
  'scheme_default:system': [['o', 14, 8, 68, 44], ['d', 48, 8, 34, 44, 0], ['a', 20, 14, 14, 4], ['l', 20, 26, 20, 3], ['l', 54, 26, 20, 3]],
  'blog_sidebar:none': [['b', 14, 8, 68, 44]],
  'blog_sidebar:start': [['b', 6, 8, 22, 44, 'a'], ['b', 33, 8, 57, 44]],
  'blog_sidebar:end': [['b', 6, 8, 57, 44], ['b', 68, 8, 22, 44, 'a']],
  'btn_shape:square': [['a', 18, 20, 60, 20, 0]],
  'btn_shape:rounded': [['a', 18, 20, 60, 20, 5]],
  'btn_shape:pill': [['a', 18, 20, 60, 20, 10]]
};
const FONTS = {
  vazirmatn: 'Vazirmatn',
  system: 'Tahoma, sans-serif'
};
function Thumb({
  field,
  value
}) {
  if (field === 'font_fa') {
    return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("span", {
      className: "wth-thumb wth-thumb--font",
      style: {
        fontFamily: FONTS[value]
      },
      lang: "fa"
    }, "\u0646\u0645\u0648\u0646\u0647 \u0645\u062A\u0646");
  }
  const shapes = DRAWINGS[`${field}:${value}`];
  if (!shapes) return null;
  // The drawings are left to right; on a right-to-left page start and end swap sides.
  const flip = document.dir === 'rtl' || getComputedStyle(document.body).direction === 'rtl';
  return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("svg", {
    className: "wth-thumb",
    viewBox: "0 0 96 60",
    "aria-hidden": "true"
  }, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("g", {
    transform: flip ? 'translate(96 0) scale(-1 1)' : undefined
  }, shapes.map(([kind, x, y, width, height, extra], i) => {
    const name = `is-${extra === 'a' ? 'a' : kind}`;
    return /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement("rect", {
      key: i,
      className: name,
      x: x,
      y: y,
      width: width,
      height: height,
      rx: kind === 'c' ? width / 2 : typeof extra === 'number' ? extra : 1.5
    });
  })));
}

/***/ }),

/***/ "./src/settings/api.js":
/*!*****************************!*\
  !*** ./src/settings/api.js ***!
  \*****************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   createApi: function() { return /* binding */ createApi; }
/* harmony export */ });
/**
 * Calls the settings routes of the theme with the WordPress login of the user.
 * Rejects with the server's message; error.status holds the HTTP status.
 */
function createApi({
  endpoint,
  nonce,
  nonceUrl
}) {
  let token = nonce;
  const send = (path, options) => fetch(`${endpoint}${path}`, {
    ...options,
    credentials: 'same-origin',
    headers: {
      ...(options.body && !(options.body instanceof FormData) ? {
        'Content-Type': 'application/json'
      } : {}),
      'X-WP-Nonce': token
    }
  });
  const request = async (path, options = {}) => {
    let response = await send(path, options);
    let body = await response.json().catch(() => ({}));
    if (response.status === 403 && body.code === 'rest_cookie_invalid_nonce') {
      // The page was open longer than a nonce lives.
      const fresh = await fetch(nonceUrl, {
        credentials: 'same-origin'
      });
      if (fresh.ok) {
        token = (await fresh.text()).trim();
        response = await send(path, options);
        body = await response.json().catch(() => ({}));
      }
    }
    if (!response.ok || body.success === false) {
      const error = new Error(body.message || `HTTP ${response.status}`);
      error.status = response.status;
      throw error;
    }
    return body.data;
  };
  return {
    get: path => request(path),
    post: (path, body = {}) => request(path, {
      method: 'POST',
      body: JSON.stringify(body)
    }),
    upload(path, file) {
      const body = new FormData();
      body.append('file', file);
      return request(path, {
        method: 'POST',
        body
      });
    }
  };
}

/***/ }),

/***/ "./src/settings/languages.js":
/*!***********************************!*\
  !*** ./src/settings/languages.js ***!
  \***********************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   isRtlLocale: function() { return /* binding */ isRtlLocale; },
/* harmony export */   localeResources: function() { return /* binding */ localeResources; },
/* harmony export */   resolveLanguage: function() { return /* binding */ resolveLanguage; }
/* harmony export */ });
/**
 * i18next resources built from every JSON file in a bundle's locales folder:
 * locales/fr.json becomes language "fr", locales/pt-BR.json becomes "pt-BR".
 * Pass the folder as require.context('./locales', false, /\.json$/); contexts
 * of shared folders go after it and sit underneath the bundle's own keys.
 */
function localeResources(context, ...sharedContexts) {
  const resources = {};
  [...sharedContexts, context].forEach(ctx => {
    ctx.keys().forEach(file => {
      const lang = file.replace(/^.*\//, '').replace(/\.json$/, '');
      const previous = resources[lang] ? resources[lang].translation : {};
      resources[lang] = {
        translation: {
          ...previous,
          ...ctx(file)
        }
      };
    });
  });
  return resources;
}

/**
 * The resources language for a WordPress or BCP 47 locale (fa_IR, fr-FR, ar):
 * the full code when the bundle has it, then the base language, then "en".
 */
function resolveLanguage(locale, resources) {
  const code = String(locale || '').replace('_', '-');
  if (code && resources[code]) {
    return code;
  }
  const base = code.split('-')[0].toLowerCase();
  return base && resources[base] ? base : 'en';
}
const RTL_LANGUAGES = ['ar', 'ckb', 'dv', 'fa', 'he', 'ps', 'sd', 'ug', 'ur', 'yi'];

/** Whether a locale is written right to left, for bundles the host page gives no direction. */
function isRtlLocale(locale) {
  return RTL_LANGUAGES.includes(String(locale || '').split(/[-_]/)[0].toLowerCase());
}

/***/ }),

/***/ "./src/settings/palette.js":
/*!*********************************!*\
  !*** ./src/settings/palette.js ***!
  \*********************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   allPalettes: function() { return /* binding */ allPalettes; },
/* harmony export */   contrast: function() { return /* binding */ contrast; },
/* harmony export */   cssVariables: function() { return /* binding */ cssVariables; },
/* harmony export */   ink: function() { return /* binding */ ink; },
/* harmony export */   isHex: function() { return /* binding */ isHex; },
/* harmony export */   schemeColors: function() { return /* binding */ schemeColors; }
/* harmony export */ });
/** Color rules of the theme (inc/Settings/Palettes.php), for the preview while nothing is saved yet. */

const isHex = value => /^#[0-9a-f]{6}$/i.test(value || '');
const luminance = hex => [0.2126, 0.7152, 0.0722].reduce((sum, weight, i) => {
  const c = parseInt(hex.slice(1 + i * 2, 3 + i * 2), 16) / 255;
  return sum + weight * (c <= 0.03928 ? c / 12.92 : ((c + 0.055) / 1.055) ** 2.4);
}, 0);
const contrast = (a, b) => {
  const [x, y] = [luminance(a), luminance(b)];
  return (Math.max(x, y) + 0.05) / (Math.min(x, y) + 0.05);
};
const ink = hex => contrast(hex, '#ffffff') >= 4.5 ? '#ffffff' : '#14181f';
const allPalettes = (data, values) => [...data.built_in, ...(values.palettes_custom || [])];

/** Colors of a scheme: the chosen palette with the single changes on top. */
function schemeColors(data, values, scheme) {
  const list = allPalettes(data, values);
  const palette = (list.find(p => p.id === values[`palette_${scheme}`]) || list.find(p => p.id === data.fallback))[scheme];
  const own = {};
  data.tokens.forEach(({
    id
  }) => {
    const value = values[data.prefix[scheme] + id];
    if (isHex(value)) own[id] = value;
  });
  Object.entries(data.follow).forEach(([token, leader]) => {
    if (!own[token] && own[leader] && palette[token] === palette[leader]) own[token] = own[leader];
  });
  return {
    ...palette,
    ...own
  };
}
function cssVariables(data, colors) {
  const vars = {};
  data.tokens.forEach(({
    id,
    css,
    ink: hasInk
  }) => {
    vars[css] = colors[id];
    if (hasInk) vars[`${css}-ink`] = ink(colors[id]);
  });
  return vars;
}

/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/Icon.js":
/*!****************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/Icon.js ***!
  \****************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": function() { return /* binding */ Icon; }
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var _defaultAttributes_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./defaultAttributes.js */ "./node_modules/lucide-react/dist/esm/defaultAttributes.js");
/* harmony import */ var _shared_src_utils_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./shared/src/utils.js */ "./node_modules/lucide-react/dist/esm/shared/src/utils.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */





const Icon = (0,react__WEBPACK_IMPORTED_MODULE_0__.forwardRef)(
  ({
    color = "currentColor",
    size = 24,
    strokeWidth = 2,
    absoluteStrokeWidth,
    className = "",
    children,
    iconNode,
    ...rest
  }, ref) => (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)(
    "svg",
    {
      ref,
      ..._defaultAttributes_js__WEBPACK_IMPORTED_MODULE_1__["default"],
      width: size,
      height: size,
      stroke: color,
      strokeWidth: absoluteStrokeWidth ? Number(strokeWidth) * 24 / Number(size) : strokeWidth,
      className: (0,_shared_src_utils_js__WEBPACK_IMPORTED_MODULE_2__.mergeClasses)("lucide", className),
      ...!children && !(0,_shared_src_utils_js__WEBPACK_IMPORTED_MODULE_2__.hasA11yProp)(rest) && { "aria-hidden": "true" },
      ...rest
    },
    [
      ...iconNode.map(([tag, attrs]) => (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)(tag, attrs)),
      ...Array.isArray(children) ? children : [children]
    ]
  )
);


//# sourceMappingURL=Icon.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/createLucideIcon.js":
/*!****************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/createLucideIcon.js ***!
  \****************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": function() { return /* binding */ createLucideIcon; }
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var _shared_src_utils_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./shared/src/utils.js */ "./node_modules/lucide-react/dist/esm/shared/src/utils.js");
/* harmony import */ var _Icon_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./Icon.js */ "./node_modules/lucide-react/dist/esm/Icon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */





const createLucideIcon = (iconName, iconNode) => {
  const Component = (0,react__WEBPACK_IMPORTED_MODULE_0__.forwardRef)(
    ({ className, ...props }, ref) => (0,react__WEBPACK_IMPORTED_MODULE_0__.createElement)(_Icon_js__WEBPACK_IMPORTED_MODULE_2__["default"], {
      ref,
      iconNode,
      className: (0,_shared_src_utils_js__WEBPACK_IMPORTED_MODULE_1__.mergeClasses)(
        `lucide-${(0,_shared_src_utils_js__WEBPACK_IMPORTED_MODULE_1__.toKebabCase)((0,_shared_src_utils_js__WEBPACK_IMPORTED_MODULE_1__.toPascalCase)(iconName))}`,
        `lucide-${iconName}`,
        className
      ),
      ...props
    })
  );
  Component.displayName = (0,_shared_src_utils_js__WEBPACK_IMPORTED_MODULE_1__.toPascalCase)(iconName);
  return Component;
};


//# sourceMappingURL=createLucideIcon.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/defaultAttributes.js":
/*!*****************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/defaultAttributes.js ***!
  \*****************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": function() { return /* binding */ defaultAttributes; }
/* harmony export */ });
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */

var defaultAttributes = {
  xmlns: "http://www.w3.org/2000/svg",
  width: 24,
  height: 24,
  viewBox: "0 0 24 24",
  fill: "none",
  stroke: "currentColor",
  strokeWidth: 2,
  strokeLinecap: "round",
  strokeLinejoin: "round"
};


//# sourceMappingURL=defaultAttributes.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/arrow-down.js":
/*!****************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/arrow-down.js ***!
  \****************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ ArrowDown; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M12 5v14", key: "s699le" }],
  ["path", { d: "m19 12-7 7-7-7", key: "1idqje" }]
];
const ArrowDown = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("arrow-down", __iconNode);


//# sourceMappingURL=arrow-down.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/arrow-right.js":
/*!*****************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/arrow-right.js ***!
  \*****************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ ArrowRight; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M5 12h14", key: "1ays0h" }],
  ["path", { d: "m12 5 7 7-7 7", key: "xquz4c" }]
];
const ArrowRight = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("arrow-right", __iconNode);


//# sourceMappingURL=arrow-right.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/arrow-up.js":
/*!**************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/arrow-up.js ***!
  \**************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ ArrowUp; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "m5 12 7-7 7 7", key: "hav0vg" }],
  ["path", { d: "M12 19V5", key: "x0mq9r" }]
];
const ArrowUp = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("arrow-up", __iconNode);


//# sourceMappingURL=arrow-up.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/blocks.js":
/*!************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/blocks.js ***!
  \************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Blocks; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  [
    "path",
    {
      d: "M10 22V7a1 1 0 0 0-1-1H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5a1 1 0 0 0-1-1H2",
      key: "1ah6g2"
    }
  ],
  ["rect", { x: "14", y: "2", width: "8", height: "8", rx: "1", key: "88lufb" }]
];
const Blocks = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("blocks", __iconNode);


//# sourceMappingURL=blocks.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/boxes.js":
/*!***********************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/boxes.js ***!
  \***********************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Boxes; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  [
    "path",
    {
      d: "M2.97 12.92A2 2 0 0 0 2 14.63v3.24a2 2 0 0 0 .97 1.71l3 1.8a2 2 0 0 0 2.06 0L12 19v-5.5l-5-3-4.03 2.42Z",
      key: "lc1i9w"
    }
  ],
  ["path", { d: "m7 16.5-4.74-2.85", key: "1o9zyk" }],
  ["path", { d: "m7 16.5 5-3", key: "va8pkn" }],
  ["path", { d: "M7 16.5v5.17", key: "jnp8gn" }],
  [
    "path",
    {
      d: "M12 13.5V19l3.97 2.38a2 2 0 0 0 2.06 0l3-1.8a2 2 0 0 0 .97-1.71v-3.24a2 2 0 0 0-.97-1.71L17 10.5l-5 3Z",
      key: "8zsnat"
    }
  ],
  ["path", { d: "m17 16.5-5-3", key: "8arw3v" }],
  ["path", { d: "m17 16.5 4.74-2.85", key: "8rfmw" }],
  ["path", { d: "M17 16.5v5.17", key: "k6z78m" }],
  [
    "path",
    {
      d: "M7.97 4.42A2 2 0 0 0 7 6.13v4.37l5 3 5-3V6.13a2 2 0 0 0-.97-1.71l-3-1.8a2 2 0 0 0-2.06 0l-3 1.8Z",
      key: "1xygjf"
    }
  ],
  ["path", { d: "M12 8 7.26 5.15", key: "1vbdud" }],
  ["path", { d: "m12 8 4.74-2.85", key: "3rx089" }],
  ["path", { d: "M12 13.5V8", key: "1io7kd" }]
];
const Boxes = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("boxes", __iconNode);


//# sourceMappingURL=boxes.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/braces.js":
/*!************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/braces.js ***!
  \************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Braces; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  [
    "path",
    { d: "M8 3H7a2 2 0 0 0-2 2v5a2 2 0 0 1-2 2 2 2 0 0 1 2 2v5c0 1.1.9 2 2 2h1", key: "ezmyqa" }
  ],
  [
    "path",
    {
      d: "M16 21h1a2 2 0 0 0 2-2v-5c0-1.1.9-2 2-2a2 2 0 0 1-2-2V5a2 2 0 0 0-2-2h-1",
      key: "e1hn23"
    }
  ]
];
const Braces = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("braces", __iconNode);


//# sourceMappingURL=braces.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/calendar.js":
/*!**************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/calendar.js ***!
  \**************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Calendar; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M8 2v4", key: "1cmpym" }],
  ["path", { d: "M16 2v4", key: "4m81vk" }],
  ["rect", { width: "18", height: "18", x: "3", y: "4", rx: "2", key: "1hopcy" }],
  ["path", { d: "M3 10h18", key: "8toen8" }]
];
const Calendar = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("calendar", __iconNode);


//# sourceMappingURL=calendar.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/chart-no-axes-combined.js":
/*!****************************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/chart-no-axes-combined.js ***!
  \****************************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ ChartNoAxesCombined; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M12 16v5", key: "zza2cw" }],
  ["path", { d: "M16 14v7", key: "1g90b9" }],
  ["path", { d: "M20 10v11", key: "1iqoj0" }],
  [
    "path",
    { d: "m22 3-8.646 8.646a.5.5 0 0 1-.708 0L9.354 8.354a.5.5 0 0 0-.707 0L2 15", key: "1fw8x9" }
  ],
  ["path", { d: "M4 18v3", key: "1yp0dc" }],
  ["path", { d: "M8 14v7", key: "n3cwzv" }]
];
const ChartNoAxesCombined = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("chart-no-axes-combined", __iconNode);


//# sourceMappingURL=chart-no-axes-combined.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/check.js":
/*!***********************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/check.js ***!
  \***********************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Check; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [["path", { d: "M20 6 9 17l-5-5", key: "1gmf2c" }]];
const Check = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("check", __iconNode);


//# sourceMappingURL=check.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/chevron-down.js":
/*!******************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/chevron-down.js ***!
  \******************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ ChevronDown; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [["path", { d: "m6 9 6 6 6-6", key: "qrunsl" }]];
const ChevronDown = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("chevron-down", __iconNode);


//# sourceMappingURL=chevron-down.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/circle-alert.js":
/*!******************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/circle-alert.js ***!
  \******************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ CircleAlert; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["circle", { cx: "12", cy: "12", r: "10", key: "1mglay" }],
  ["line", { x1: "12", x2: "12", y1: "8", y2: "12", key: "1pkeuh" }],
  ["line", { x1: "12", x2: "12.01", y1: "16", y2: "16", key: "4dfq90" }]
];
const CircleAlert = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("circle-alert", __iconNode);


//# sourceMappingURL=circle-alert.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/clipboard-list.js":
/*!********************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/clipboard-list.js ***!
  \********************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ ClipboardList; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["rect", { width: "8", height: "4", x: "8", y: "2", rx: "1", ry: "1", key: "tgr4d6" }],
  [
    "path",
    {
      d: "M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2",
      key: "116196"
    }
  ],
  ["path", { d: "M12 11h4", key: "1jrz19" }],
  ["path", { d: "M12 16h4", key: "n85exb" }],
  ["path", { d: "M8 11h.01", key: "1dfujw" }],
  ["path", { d: "M8 16h.01", key: "18s6g9" }]
];
const ClipboardList = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("clipboard-list", __iconNode);


//# sourceMappingURL=clipboard-list.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/code.js":
/*!**********************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/code.js ***!
  \**********************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Code; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "m16 18 6-6-6-6", key: "eg8j8" }],
  ["path", { d: "m8 6-6 6 6 6", key: "ppft3o" }]
];
const Code = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("code", __iconNode);


//# sourceMappingURL=code.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/download.js":
/*!**************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/download.js ***!
  \**************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Download; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M12 15V3", key: "m9g1x1" }],
  ["path", { d: "M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4", key: "ih7n3h" }],
  ["path", { d: "m7 10 5 5 5-5", key: "brsn70" }]
];
const Download = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("download", __iconNode);


//# sourceMappingURL=download.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/eye-off.js":
/*!*************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/eye-off.js ***!
  \*************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ EyeOff; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  [
    "path",
    {
      d: "M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49",
      key: "ct8e1f"
    }
  ],
  ["path", { d: "M14.084 14.158a3 3 0 0 1-4.242-4.242", key: "151rxh" }],
  [
    "path",
    {
      d: "M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143",
      key: "13bj9a"
    }
  ],
  ["path", { d: "m2 2 20 20", key: "1ooewy" }]
];
const EyeOff = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("eye-off", __iconNode);


//# sourceMappingURL=eye-off.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/eye.js":
/*!*********************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/eye.js ***!
  \*********************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Eye; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  [
    "path",
    {
      d: "M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0",
      key: "1nclc0"
    }
  ],
  ["circle", { cx: "12", cy: "12", r: "3", key: "1v7zrd" }]
];
const Eye = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("eye", __iconNode);


//# sourceMappingURL=eye.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/file-text.js":
/*!***************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/file-text.js ***!
  \***************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ FileText; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z", key: "1rqfz7" }],
  ["path", { d: "M14 2v4a2 2 0 0 0 2 2h4", key: "tnqrlb" }],
  ["path", { d: "M10 9H8", key: "b1mrlr" }],
  ["path", { d: "M16 13H8", key: "t4e002" }],
  ["path", { d: "M16 17H8", key: "z1uh3a" }]
];
const FileText = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("file-text", __iconNode);


//# sourceMappingURL=file-text.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/globe.js":
/*!***********************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/globe.js ***!
  \***********************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Globe; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["circle", { cx: "12", cy: "12", r: "10", key: "1mglay" }],
  ["path", { d: "M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20", key: "13o1zl" }],
  ["path", { d: "M2 12h20", key: "9i4pu4" }]
];
const Globe = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("globe", __iconNode);


//# sourceMappingURL=globe.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/house.js":
/*!***********************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/house.js ***!
  \***********************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ House; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8", key: "5wwlr5" }],
  [
    "path",
    {
      d: "M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z",
      key: "1d0kgt"
    }
  ]
];
const House = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("house", __iconNode);


//# sourceMappingURL=house.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/image.js":
/*!***********************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/image.js ***!
  \***********************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Image; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["rect", { width: "18", height: "18", x: "3", y: "3", rx: "2", ry: "2", key: "1m3agn" }],
  ["circle", { cx: "9", cy: "9", r: "2", key: "af1f0g" }],
  ["path", { d: "m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21", key: "1xmnt7" }]
];
const Image = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("image", __iconNode);


//# sourceMappingURL=image.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/layout-grid.js":
/*!*****************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/layout-grid.js ***!
  \*****************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ LayoutGrid; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["rect", { width: "7", height: "7", x: "3", y: "3", rx: "1", key: "1g98yp" }],
  ["rect", { width: "7", height: "7", x: "14", y: "3", rx: "1", key: "6d4xhi" }],
  ["rect", { width: "7", height: "7", x: "14", y: "14", rx: "1", key: "nxv5o0" }],
  ["rect", { width: "7", height: "7", x: "3", y: "14", rx: "1", key: "1bb6yr" }]
];
const LayoutGrid = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("layout-grid", __iconNode);


//# sourceMappingURL=layout-grid.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/layout-template.js":
/*!*********************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/layout-template.js ***!
  \*********************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ LayoutTemplate; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["rect", { width: "18", height: "7", x: "3", y: "3", rx: "1", key: "f1a2em" }],
  ["rect", { width: "9", height: "7", x: "3", y: "14", rx: "1", key: "jqznyg" }],
  ["rect", { width: "5", height: "7", x: "16", y: "14", rx: "1", key: "q5h2i8" }]
];
const LayoutTemplate = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("layout-template", __iconNode);


//# sourceMappingURL=layout-template.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/loader-circle.js":
/*!*******************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/loader-circle.js ***!
  \*******************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ LoaderCircle; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [["path", { d: "M21 12a9 9 0 1 1-6.219-8.56", key: "13zald" }]];
const LoaderCircle = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("loader-circle", __iconNode);


//# sourceMappingURL=loader-circle.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/monitor.js":
/*!*************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/monitor.js ***!
  \*************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Monitor; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["rect", { width: "20", height: "14", x: "2", y: "3", rx: "2", key: "48i651" }],
  ["line", { x1: "8", x2: "16", y1: "21", y2: "21", key: "1svkeh" }],
  ["line", { x1: "12", x2: "12", y1: "17", y2: "21", key: "vw1qmm" }]
];
const Monitor = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("monitor", __iconNode);


//# sourceMappingURL=monitor.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/moon.js":
/*!**********************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/moon.js ***!
  \**********************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Moon; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z", key: "a7tn18" }]
];
const Moon = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("moon", __iconNode);


//# sourceMappingURL=moon.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/mouse-pointer-click.js":
/*!*************************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/mouse-pointer-click.js ***!
  \*************************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ MousePointerClick; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M14 4.1 12 6", key: "ita8i4" }],
  ["path", { d: "m5.1 8-2.9-.8", key: "1go3kf" }],
  ["path", { d: "m6 12-1.9 2", key: "mnht97" }],
  ["path", { d: "M7.2 2.2 8 5.1", key: "1cfko1" }],
  [
    "path",
    {
      d: "M9.037 9.69a.498.498 0 0 1 .653-.653l11 4.5a.5.5 0 0 1-.074.949l-4.349 1.041a1 1 0 0 0-.74.739l-1.04 4.35a.5.5 0 0 1-.95.074z",
      key: "s0h3yz"
    }
  ]
];
const MousePointerClick = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("mouse-pointer-click", __iconNode);


//# sourceMappingURL=mouse-pointer-click.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/newspaper.js":
/*!***************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/newspaper.js ***!
  \***************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Newspaper; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M15 18h-5", key: "95g1m2" }],
  ["path", { d: "M18 14h-8", key: "sponae" }],
  [
    "path",
    {
      d: "M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-4 0v-9a2 2 0 0 1 2-2h2",
      key: "39pd36"
    }
  ],
  ["rect", { width: "8", height: "4", x: "10", y: "6", rx: "1", key: "aywv1n" }]
];
const Newspaper = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("newspaper", __iconNode);


//# sourceMappingURL=newspaper.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/package.js":
/*!*************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/package.js ***!
  \*************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Package; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  [
    "path",
    {
      d: "M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z",
      key: "1a0edw"
    }
  ],
  ["path", { d: "M12 22V12", key: "d0xqtd" }],
  ["polyline", { points: "3.29 7 12 12 20.71 7", key: "ousv84" }],
  ["path", { d: "m7.5 4.27 9 5.15", key: "1c824w" }]
];
const Package = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("package", __iconNode);


//# sourceMappingURL=package.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/palette.js":
/*!*************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/palette.js ***!
  \*************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Palette; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  [
    "path",
    {
      d: "M12 22a1 1 0 0 1 0-20 10 9 0 0 1 10 9 5 5 0 0 1-5 5h-2.25a1.75 1.75 0 0 0-1.4 2.8l.3.4a1.75 1.75 0 0 1-1.4 2.8z",
      key: "e79jfc"
    }
  ],
  ["circle", { cx: "13.5", cy: "6.5", r: ".5", fill: "currentColor", key: "1okk4w" }],
  ["circle", { cx: "17.5", cy: "10.5", r: ".5", fill: "currentColor", key: "f64h9f" }],
  ["circle", { cx: "6.5", cy: "12.5", r: ".5", fill: "currentColor", key: "qy21gx" }],
  ["circle", { cx: "8.5", cy: "7.5", r: ".5", fill: "currentColor", key: "fotxhn" }]
];
const Palette = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("palette", __iconNode);


//# sourceMappingURL=palette.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/panel-bottom.js":
/*!******************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/panel-bottom.js ***!
  \******************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ PanelBottom; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["rect", { width: "18", height: "18", x: "3", y: "3", rx: "2", key: "afitv7" }],
  ["path", { d: "M3 15h18", key: "5xshup" }]
];
const PanelBottom = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("panel-bottom", __iconNode);


//# sourceMappingURL=panel-bottom.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/panel-top.js":
/*!***************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/panel-top.js ***!
  \***************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ PanelTop; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["rect", { width: "18", height: "18", x: "3", y: "3", rx: "2", key: "afitv7" }],
  ["path", { d: "M3 9h18", key: "1pudct" }]
];
const PanelTop = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("panel-top", __iconNode);


//# sourceMappingURL=panel-top.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/plus.js":
/*!**********************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/plus.js ***!
  \**********************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Plus; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M5 12h14", key: "1ays0h" }],
  ["path", { d: "M12 5v14", key: "s699le" }]
];
const Plus = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("plus", __iconNode);


//# sourceMappingURL=plus.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/power.js":
/*!***********************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/power.js ***!
  \***********************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Power; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M12 2v10", key: "mnfbl" }],
  ["path", { d: "M18.4 6.6a9 9 0 1 1-12.77.04", key: "obofu9" }]
];
const Power = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("power", __iconNode);


//# sourceMappingURL=power.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/rotate-ccw.js":
/*!****************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/rotate-ccw.js ***!
  \****************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ RotateCcw; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8", key: "1357e3" }],
  ["path", { d: "M3 3v5h5", key: "1xhq8a" }]
];
const RotateCcw = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("rotate-ccw", __iconNode);


//# sourceMappingURL=rotate-ccw.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/rotate-cw.js":
/*!***************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/rotate-cw.js ***!
  \***************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ RotateCw; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8", key: "1p45f6" }],
  ["path", { d: "M21 3v5h-5", key: "1q7to0" }]
];
const RotateCw = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("rotate-cw", __iconNode);


//# sourceMappingURL=rotate-cw.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/search.js":
/*!************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/search.js ***!
  \************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Search; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "m21 21-4.34-4.34", key: "14j7rj" }],
  ["circle", { cx: "11", cy: "11", r: "8", key: "4ej97u" }]
];
const Search = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("search", __iconNode);


//# sourceMappingURL=search.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/shopping-cart.js":
/*!*******************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/shopping-cart.js ***!
  \*******************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ ShoppingCart; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["circle", { cx: "8", cy: "21", r: "1", key: "jimo8o" }],
  ["circle", { cx: "19", cy: "21", r: "1", key: "13723u" }],
  [
    "path",
    {
      d: "M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12",
      key: "9zh506"
    }
  ]
];
const ShoppingCart = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("shopping-cart", __iconNode);


//# sourceMappingURL=shopping-cart.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/sliders-horizontal.js":
/*!************************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/sliders-horizontal.js ***!
  \************************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ SlidersHorizontal; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["line", { x1: "21", x2: "14", y1: "4", y2: "4", key: "obuewd" }],
  ["line", { x1: "10", x2: "3", y1: "4", y2: "4", key: "1q6298" }],
  ["line", { x1: "21", x2: "12", y1: "12", y2: "12", key: "1iu8h1" }],
  ["line", { x1: "8", x2: "3", y1: "12", y2: "12", key: "ntss68" }],
  ["line", { x1: "21", x2: "16", y1: "20", y2: "20", key: "14d8ph" }],
  ["line", { x1: "12", x2: "3", y1: "20", y2: "20", key: "m0wm8r" }],
  ["line", { x1: "14", x2: "14", y1: "2", y2: "6", key: "14e1ph" }],
  ["line", { x1: "8", x2: "8", y1: "10", y2: "14", key: "1i6ji0" }],
  ["line", { x1: "16", x2: "16", y1: "18", y2: "22", key: "1lctlv" }]
];
const SlidersHorizontal = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("sliders-horizontal", __iconNode);


//# sourceMappingURL=sliders-horizontal.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/smartphone.js":
/*!****************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/smartphone.js ***!
  \****************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Smartphone; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["rect", { width: "14", height: "20", x: "5", y: "2", rx: "2", ry: "2", key: "1yt0o3" }],
  ["path", { d: "M12 18h.01", key: "mhygvu" }]
];
const Smartphone = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("smartphone", __iconNode);


//# sourceMappingURL=smartphone.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/square-pen.js":
/*!****************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/square-pen.js ***!
  \****************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ SquarePen; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7", key: "1m0v6g" }],
  [
    "path",
    {
      d: "M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z",
      key: "ohrbg2"
    }
  ]
];
const SquarePen = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("square-pen", __iconNode);


//# sourceMappingURL=square-pen.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/square-stack.js":
/*!******************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/square-stack.js ***!
  \******************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ SquareStack; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M4 10c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h4c1.1 0 2 .9 2 2", key: "4i38lg" }],
  ["path", { d: "M10 16c-1.1 0-2-.9-2-2v-4c0-1.1.9-2 2-2h4c1.1 0 2 .9 2 2", key: "mlte4a" }],
  ["rect", { width: "8", height: "8", x: "14", y: "14", rx: "2", key: "1fa9i4" }]
];
const SquareStack = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("square-stack", __iconNode);


//# sourceMappingURL=square-stack.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/sun.js":
/*!*********************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/sun.js ***!
  \*********************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Sun; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["circle", { cx: "12", cy: "12", r: "4", key: "4exip2" }],
  ["path", { d: "M12 2v2", key: "tus03m" }],
  ["path", { d: "M12 20v2", key: "1lh1kg" }],
  ["path", { d: "m4.93 4.93 1.41 1.41", key: "149t6j" }],
  ["path", { d: "m17.66 17.66 1.41 1.41", key: "ptbguv" }],
  ["path", { d: "M2 12h2", key: "1t8f8n" }],
  ["path", { d: "M20 12h2", key: "1q8mjw" }],
  ["path", { d: "m6.34 17.66-1.41 1.41", key: "1m8zz5" }],
  ["path", { d: "m19.07 4.93-1.41 1.41", key: "1shlcs" }]
];
const Sun = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("sun", __iconNode);


//# sourceMappingURL=sun.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/trash-2.js":
/*!*************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/trash-2.js ***!
  \*************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Trash2; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M3 6h18", key: "d0wm0j" }],
  ["path", { d: "M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6", key: "4alrt4" }],
  ["path", { d: "M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2", key: "v07s0e" }],
  ["line", { x1: "10", x2: "10", y1: "11", y2: "17", key: "1uufr5" }],
  ["line", { x1: "14", x2: "14", y1: "11", y2: "17", key: "xtxkd" }]
];
const Trash2 = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("trash-2", __iconNode);


//# sourceMappingURL=trash-2.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/trending-up.js":
/*!*****************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/trending-up.js ***!
  \*****************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ TrendingUp; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M16 7h6v6", key: "box55l" }],
  ["path", { d: "m22 7-8.5 8.5-5-5L2 17", key: "1t1m79" }]
];
const TrendingUp = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("trending-up", __iconNode);


//# sourceMappingURL=trending-up.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/type.js":
/*!**********************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/type.js ***!
  \**********************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Type; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M12 4v16", key: "1654pz" }],
  ["path", { d: "M4 7V5a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v2", key: "e0r10z" }],
  ["path", { d: "M9 20h6", key: "s66wpe" }]
];
const Type = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("type", __iconNode);


//# sourceMappingURL=type.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/users.js":
/*!***********************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/users.js ***!
  \***********************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Users; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2", key: "1yyitq" }],
  ["path", { d: "M16 3.128a4 4 0 0 1 0 7.744", key: "16gr8j" }],
  ["path", { d: "M22 21v-2a4 4 0 0 0-3-3.87", key: "kshegd" }],
  ["circle", { cx: "9", cy: "7", r: "4", key: "nufk8" }]
];
const Users = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("users", __iconNode);


//# sourceMappingURL=users.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/x.js":
/*!*******************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/x.js ***!
  \*******************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ X; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  ["path", { d: "M18 6 6 18", key: "1bl5f8" }],
  ["path", { d: "m6 6 12 12", key: "d8bk6v" }]
];
const X = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("x", __iconNode);


//# sourceMappingURL=x.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/icons/zap.js":
/*!*********************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/icons/zap.js ***!
  \*********************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   __iconNode: function() { return /* binding */ __iconNode; },
/* harmony export */   "default": function() { return /* binding */ Zap; }
/* harmony export */ });
/* harmony import */ var _createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../createLucideIcon.js */ "./node_modules/lucide-react/dist/esm/createLucideIcon.js");
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */



const __iconNode = [
  [
    "path",
    {
      d: "M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z",
      key: "1xq2db"
    }
  ]
];
const Zap = (0,_createLucideIcon_js__WEBPACK_IMPORTED_MODULE_0__["default"])("zap", __iconNode);


//# sourceMappingURL=zap.js.map


/***/ }),

/***/ "./node_modules/lucide-react/dist/esm/shared/src/utils.js":
/*!****************************************************************!*\
  !*** ./node_modules/lucide-react/dist/esm/shared/src/utils.js ***!
  \****************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   hasA11yProp: function() { return /* binding */ hasA11yProp; },
/* harmony export */   mergeClasses: function() { return /* binding */ mergeClasses; },
/* harmony export */   toCamelCase: function() { return /* binding */ toCamelCase; },
/* harmony export */   toKebabCase: function() { return /* binding */ toKebabCase; },
/* harmony export */   toPascalCase: function() { return /* binding */ toPascalCase; }
/* harmony export */ });
/**
 * @license lucide-react v0.525.0 - ISC
 *
 * This source code is licensed under the ISC license.
 * See the LICENSE file in the root directory of this source tree.
 */

const toKebabCase = (string) => string.replace(/([a-z0-9])([A-Z])/g, "$1-$2").toLowerCase();
const toCamelCase = (string) => string.replace(
  /^([A-Z])|[\s-_]+(\w)/g,
  (match, p1, p2) => p2 ? p2.toUpperCase() : p1.toLowerCase()
);
const toPascalCase = (string) => {
  const camelCase = toCamelCase(string);
  return camelCase.charAt(0).toUpperCase() + camelCase.slice(1);
};
const mergeClasses = (...classes) => classes.filter((className, index, array) => {
  return Boolean(className) && className.trim() !== "" && array.indexOf(className) === index;
}).join(" ").trim();
const hasA11yProp = (props) => {
  for (const prop in props) {
    if (prop.startsWith("aria-") || prop === "role" || prop === "title") {
      return true;
    }
  }
};


//# sourceMappingURL=utils.js.map


/***/ }),

/***/ "./node_modules/react-toastify/dist/ReactToastify.css":
/*!************************************************************!*\
  !*** ./node_modules/react-toastify/dist/ReactToastify.css ***!
  \************************************************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }),

/***/ "./src/settings/settings.css":
/*!***********************************!*\
  !*** ./src/settings/settings.css ***!
  \***********************************/
/***/ (function(__unused_webpack_module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
// extracted by mini-css-extract-plugin


/***/ }),

/***/ "./src/settings/locales sync \\.json$":
/*!*********************************************************!*\
  !*** ./src/settings/locales/ sync nonrecursive \.json$ ***!
  \*********************************************************/
/***/ (function(module, __unused_webpack_exports, __webpack_require__) {

var map = {
	"./ar.json": "./src/settings/locales/ar.json",
	"./en.json": "./src/settings/locales/en.json",
	"./fa.json": "./src/settings/locales/fa.json"
};


function webpackContext(req) {
	var id = webpackContextResolve(req);
	return __webpack_require__(id);
}
function webpackContextResolve(req) {
	if(!__webpack_require__.o(map, req)) {
		var e = new Error("Cannot find module '" + req + "'");
		e.code = 'MODULE_NOT_FOUND';
		throw e;
	}
	return map[req];
}
webpackContext.keys = function webpackContextKeys() {
	return Object.keys(map);
};
webpackContext.resolve = webpackContextResolve;
module.exports = webpackContext;
webpackContext.id = "./src/settings/locales sync \\.json$";

/***/ }),

/***/ "react":
/*!************************!*\
  !*** external "React" ***!
  \************************/
/***/ (function(module) {

"use strict";
module.exports = React;

/***/ }),

/***/ "react-dom/client":
/*!***************************!*\
  !*** external "ReactDOM" ***!
  \***************************/
/***/ (function(module) {

"use strict";
module.exports = ReactDOM;

/***/ }),

/***/ "./node_modules/clsx/dist/clsx.mjs":
/*!*****************************************!*\
  !*** ./node_modules/clsx/dist/clsx.mjs ***!
  \*****************************************/
/***/ (function(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   clsx: function() { return /* binding */ clsx; }
/* harmony export */ });
function r(e){var t,f,n="";if("string"==typeof e||"number"==typeof e)n+=e;else if("object"==typeof e)if(Array.isArray(e)){var o=e.length;for(t=0;t<o;t++)e[t]&&(f=r(e[t]))&&(n&&(n+=" "),n+=f)}else for(f in e)e[f]&&(n&&(n+=" "),n+=f);return n}function clsx(){for(var e,t,f=0,n="",o=arguments.length;f<o;f++)(e=arguments[f])&&(t=r(e))&&(n&&(n+=" "),n+=t);return n}/* harmony default export */ __webpack_exports__["default"] = (clsx);

/***/ }),

/***/ "./node_modules/i18next/dist/esm/i18next.js":
/*!**************************************************!*\
  !*** ./node_modules/i18next/dist/esm/i18next.js ***!
  \**************************************************/
/***/ (function(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   changeLanguage: function() { return /* binding */ changeLanguage; },
/* harmony export */   createInstance: function() { return /* binding */ createInstance; },
/* harmony export */   "default": function() { return /* binding */ instance; },
/* harmony export */   dir: function() { return /* binding */ dir; },
/* harmony export */   exists: function() { return /* binding */ exists; },
/* harmony export */   getFixedT: function() { return /* binding */ getFixedT; },
/* harmony export */   hasLoadedNamespace: function() { return /* binding */ hasLoadedNamespace; },
/* harmony export */   init: function() { return /* binding */ init; },
/* harmony export */   loadLanguages: function() { return /* binding */ loadLanguages; },
/* harmony export */   loadNamespaces: function() { return /* binding */ loadNamespaces; },
/* harmony export */   loadResources: function() { return /* binding */ loadResources; },
/* harmony export */   reloadResources: function() { return /* binding */ reloadResources; },
/* harmony export */   setDefaultNamespace: function() { return /* binding */ setDefaultNamespace; },
/* harmony export */   t: function() { return /* binding */ t; },
/* harmony export */   use: function() { return /* binding */ use; }
/* harmony export */ });
const isString = obj => typeof obj === 'string';
const defer = () => {
  let res;
  let rej;
  const promise = new Promise((resolve, reject) => {
    res = resolve;
    rej = reject;
  });
  promise.resolve = res;
  promise.reject = rej;
  return promise;
};
const makeString = object => {
  if (object == null) return '';
  return '' + object;
};
const copy = (a, s, t) => {
  a.forEach(m => {
    if (s[m]) t[m] = s[m];
  });
};
const lastOfPathSeparatorRegExp = /###/g;
const cleanKey = key => key && key.indexOf('###') > -1 ? key.replace(lastOfPathSeparatorRegExp, '.') : key;
const canNotTraverseDeeper = object => !object || isString(object);
const getLastOfPath = (object, path, Empty) => {
  const stack = !isString(path) ? path : path.split('.');
  let stackIndex = 0;
  while (stackIndex < stack.length - 1) {
    if (canNotTraverseDeeper(object)) return {};
    const key = cleanKey(stack[stackIndex]);
    if (!object[key] && Empty) object[key] = new Empty();
    if (Object.prototype.hasOwnProperty.call(object, key)) {
      object = object[key];
    } else {
      object = {};
    }
    ++stackIndex;
  }
  if (canNotTraverseDeeper(object)) return {};
  return {
    obj: object,
    k: cleanKey(stack[stackIndex])
  };
};
const setPath = (object, path, newValue) => {
  const {
    obj,
    k
  } = getLastOfPath(object, path, Object);
  if (obj !== undefined || path.length === 1) {
    obj[k] = newValue;
    return;
  }
  let e = path[path.length - 1];
  let p = path.slice(0, path.length - 1);
  let last = getLastOfPath(object, p, Object);
  while (last.obj === undefined && p.length) {
    e = `${p[p.length - 1]}.${e}`;
    p = p.slice(0, p.length - 1);
    last = getLastOfPath(object, p, Object);
    if (last?.obj && typeof last.obj[`${last.k}.${e}`] !== 'undefined') {
      last.obj = undefined;
    }
  }
  last.obj[`${last.k}.${e}`] = newValue;
};
const pushPath = (object, path, newValue, concat) => {
  const {
    obj,
    k
  } = getLastOfPath(object, path, Object);
  obj[k] = obj[k] || [];
  obj[k].push(newValue);
};
const getPath = (object, path) => {
  const {
    obj,
    k
  } = getLastOfPath(object, path);
  if (!obj) return undefined;
  if (!Object.prototype.hasOwnProperty.call(obj, k)) return undefined;
  return obj[k];
};
const getPathWithDefaults = (data, defaultData, key) => {
  const value = getPath(data, key);
  if (value !== undefined) {
    return value;
  }
  return getPath(defaultData, key);
};
const deepExtend = (target, source, overwrite) => {
  for (const prop in source) {
    if (prop !== '__proto__' && prop !== 'constructor') {
      if (prop in target) {
        if (isString(target[prop]) || target[prop] instanceof String || isString(source[prop]) || source[prop] instanceof String) {
          if (overwrite) target[prop] = source[prop];
        } else {
          deepExtend(target[prop], source[prop], overwrite);
        }
      } else {
        target[prop] = source[prop];
      }
    }
  }
  return target;
};
const regexEscape = str => str.replace(/[\-\[\]\/\{\}\(\)\*\+\?\.\\\^\$\|]/g, '\\$&');
var _entityMap = {
  '&': '&amp;',
  '<': '&lt;',
  '>': '&gt;',
  '"': '&quot;',
  "'": '&#39;',
  '/': '&#x2F;'
};
const escape = data => {
  if (isString(data)) {
    return data.replace(/[&<>"'\/]/g, s => _entityMap[s]);
  }
  return data;
};
class RegExpCache {
  constructor(capacity) {
    this.capacity = capacity;
    this.regExpMap = new Map();
    this.regExpQueue = [];
  }
  getRegExp(pattern) {
    const regExpFromCache = this.regExpMap.get(pattern);
    if (regExpFromCache !== undefined) {
      return regExpFromCache;
    }
    const regExpNew = new RegExp(pattern);
    if (this.regExpQueue.length === this.capacity) {
      this.regExpMap.delete(this.regExpQueue.shift());
    }
    this.regExpMap.set(pattern, regExpNew);
    this.regExpQueue.push(pattern);
    return regExpNew;
  }
}
const chars = [' ', ',', '?', '!', ';'];
const looksLikeObjectPathRegExpCache = new RegExpCache(20);
const looksLikeObjectPath = (key, nsSeparator, keySeparator) => {
  nsSeparator = nsSeparator || '';
  keySeparator = keySeparator || '';
  const possibleChars = chars.filter(c => nsSeparator.indexOf(c) < 0 && keySeparator.indexOf(c) < 0);
  if (possibleChars.length === 0) return true;
  const r = looksLikeObjectPathRegExpCache.getRegExp(`(${possibleChars.map(c => c === '?' ? '\\?' : c).join('|')})`);
  let matched = !r.test(key);
  if (!matched) {
    const ki = key.indexOf(keySeparator);
    if (ki > 0 && !r.test(key.substring(0, ki))) {
      matched = true;
    }
  }
  return matched;
};
const deepFind = function (obj, path) {
  let keySeparator = arguments.length > 2 && arguments[2] !== undefined ? arguments[2] : '.';
  if (!obj) return undefined;
  if (obj[path]) {
    if (!Object.prototype.hasOwnProperty.call(obj, path)) return undefined;
    return obj[path];
  }
  const tokens = path.split(keySeparator);
  let current = obj;
  for (let i = 0; i < tokens.length;) {
    if (!current || typeof current !== 'object') {
      return undefined;
    }
    let next;
    let nextPath = '';
    for (let j = i; j < tokens.length; ++j) {
      if (j !== i) {
        nextPath += keySeparator;
      }
      nextPath += tokens[j];
      next = current[nextPath];
      if (next !== undefined) {
        if (['string', 'number', 'boolean'].indexOf(typeof next) > -1 && j < tokens.length - 1) {
          continue;
        }
        i += j - i + 1;
        break;
      }
    }
    current = next;
  }
  return current;
};
const getCleanedCode = code => code?.replace('_', '-');

const consoleLogger = {
  type: 'logger',
  log(args) {
    this.output('log', args);
  },
  warn(args) {
    this.output('warn', args);
  },
  error(args) {
    this.output('error', args);
  },
  output(type, args) {
    console?.[type]?.apply?.(console, args);
  }
};
class Logger {
  constructor(concreteLogger) {
    let options = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : {};
    this.init(concreteLogger, options);
  }
  init(concreteLogger) {
    let options = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : {};
    this.prefix = options.prefix || 'i18next:';
    this.logger = concreteLogger || consoleLogger;
    this.options = options;
    this.debug = options.debug;
  }
  log() {
    for (var _len = arguments.length, args = new Array(_len), _key = 0; _key < _len; _key++) {
      args[_key] = arguments[_key];
    }
    return this.forward(args, 'log', '', true);
  }
  warn() {
    for (var _len2 = arguments.length, args = new Array(_len2), _key2 = 0; _key2 < _len2; _key2++) {
      args[_key2] = arguments[_key2];
    }
    return this.forward(args, 'warn', '', true);
  }
  error() {
    for (var _len3 = arguments.length, args = new Array(_len3), _key3 = 0; _key3 < _len3; _key3++) {
      args[_key3] = arguments[_key3];
    }
    return this.forward(args, 'error', '');
  }
  deprecate() {
    for (var _len4 = arguments.length, args = new Array(_len4), _key4 = 0; _key4 < _len4; _key4++) {
      args[_key4] = arguments[_key4];
    }
    return this.forward(args, 'warn', 'WARNING DEPRECATED: ', true);
  }
  forward(args, lvl, prefix, debugOnly) {
    if (debugOnly && !this.debug) return null;
    if (isString(args[0])) args[0] = `${prefix}${this.prefix} ${args[0]}`;
    return this.logger[lvl](args);
  }
  create(moduleName) {
    return new Logger(this.logger, {
      ...{
        prefix: `${this.prefix}:${moduleName}:`
      },
      ...this.options
    });
  }
  clone(options) {
    options = options || this.options;
    options.prefix = options.prefix || this.prefix;
    return new Logger(this.logger, options);
  }
}
var baseLogger = new Logger();

class EventEmitter {
  constructor() {
    this.observers = {};
  }
  on(events, listener) {
    events.split(' ').forEach(event => {
      if (!this.observers[event]) this.observers[event] = new Map();
      const numListeners = this.observers[event].get(listener) || 0;
      this.observers[event].set(listener, numListeners + 1);
    });
    return this;
  }
  off(event, listener) {
    if (!this.observers[event]) return;
    if (!listener) {
      delete this.observers[event];
      return;
    }
    this.observers[event].delete(listener);
  }
  emit(event) {
    for (var _len = arguments.length, args = new Array(_len > 1 ? _len - 1 : 0), _key = 1; _key < _len; _key++) {
      args[_key - 1] = arguments[_key];
    }
    if (this.observers[event]) {
      const cloned = Array.from(this.observers[event].entries());
      cloned.forEach(_ref => {
        let [observer, numTimesAdded] = _ref;
        for (let i = 0; i < numTimesAdded; i++) {
          observer(...args);
        }
      });
    }
    if (this.observers['*']) {
      const cloned = Array.from(this.observers['*'].entries());
      cloned.forEach(_ref2 => {
        let [observer, numTimesAdded] = _ref2;
        for (let i = 0; i < numTimesAdded; i++) {
          observer.apply(observer, [event, ...args]);
        }
      });
    }
  }
}

class ResourceStore extends EventEmitter {
  constructor(data) {
    let options = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : {
      ns: ['translation'],
      defaultNS: 'translation'
    };
    super();
    this.data = data || {};
    this.options = options;
    if (this.options.keySeparator === undefined) {
      this.options.keySeparator = '.';
    }
    if (this.options.ignoreJSONStructure === undefined) {
      this.options.ignoreJSONStructure = true;
    }
  }
  addNamespaces(ns) {
    if (this.options.ns.indexOf(ns) < 0) {
      this.options.ns.push(ns);
    }
  }
  removeNamespaces(ns) {
    const index = this.options.ns.indexOf(ns);
    if (index > -1) {
      this.options.ns.splice(index, 1);
    }
  }
  getResource(lng, ns, key) {
    let options = arguments.length > 3 && arguments[3] !== undefined ? arguments[3] : {};
    const keySeparator = options.keySeparator !== undefined ? options.keySeparator : this.options.keySeparator;
    const ignoreJSONStructure = options.ignoreJSONStructure !== undefined ? options.ignoreJSONStructure : this.options.ignoreJSONStructure;
    let path;
    if (lng.indexOf('.') > -1) {
      path = lng.split('.');
    } else {
      path = [lng, ns];
      if (key) {
        if (Array.isArray(key)) {
          path.push(...key);
        } else if (isString(key) && keySeparator) {
          path.push(...key.split(keySeparator));
        } else {
          path.push(key);
        }
      }
    }
    const result = getPath(this.data, path);
    if (!result && !ns && !key && lng.indexOf('.') > -1) {
      lng = path[0];
      ns = path[1];
      key = path.slice(2).join('.');
    }
    if (result || !ignoreJSONStructure || !isString(key)) return result;
    return deepFind(this.data?.[lng]?.[ns], key, keySeparator);
  }
  addResource(lng, ns, key, value) {
    let options = arguments.length > 4 && arguments[4] !== undefined ? arguments[4] : {
      silent: false
    };
    const keySeparator = options.keySeparator !== undefined ? options.keySeparator : this.options.keySeparator;
    let path = [lng, ns];
    if (key) path = path.concat(keySeparator ? key.split(keySeparator) : key);
    if (lng.indexOf('.') > -1) {
      path = lng.split('.');
      value = ns;
      ns = path[1];
    }
    this.addNamespaces(ns);
    setPath(this.data, path, value);
    if (!options.silent) this.emit('added', lng, ns, key, value);
  }
  addResources(lng, ns, resources) {
    let options = arguments.length > 3 && arguments[3] !== undefined ? arguments[3] : {
      silent: false
    };
    for (const m in resources) {
      if (isString(resources[m]) || Array.isArray(resources[m])) this.addResource(lng, ns, m, resources[m], {
        silent: true
      });
    }
    if (!options.silent) this.emit('added', lng, ns, resources);
  }
  addResourceBundle(lng, ns, resources, deep, overwrite) {
    let options = arguments.length > 5 && arguments[5] !== undefined ? arguments[5] : {
      silent: false,
      skipCopy: false
    };
    let path = [lng, ns];
    if (lng.indexOf('.') > -1) {
      path = lng.split('.');
      deep = resources;
      resources = ns;
      ns = path[1];
    }
    this.addNamespaces(ns);
    let pack = getPath(this.data, path) || {};
    if (!options.skipCopy) resources = JSON.parse(JSON.stringify(resources));
    if (deep) {
      deepExtend(pack, resources, overwrite);
    } else {
      pack = {
        ...pack,
        ...resources
      };
    }
    setPath(this.data, path, pack);
    if (!options.silent) this.emit('added', lng, ns, resources);
  }
  removeResourceBundle(lng, ns) {
    if (this.hasResourceBundle(lng, ns)) {
      delete this.data[lng][ns];
    }
    this.removeNamespaces(ns);
    this.emit('removed', lng, ns);
  }
  hasResourceBundle(lng, ns) {
    return this.getResource(lng, ns) !== undefined;
  }
  getResourceBundle(lng, ns) {
    if (!ns) ns = this.options.defaultNS;
    return this.getResource(lng, ns);
  }
  getDataByLanguage(lng) {
    return this.data[lng];
  }
  hasLanguageSomeTranslations(lng) {
    const data = this.getDataByLanguage(lng);
    const n = data && Object.keys(data) || [];
    return !!n.find(v => data[v] && Object.keys(data[v]).length > 0);
  }
  toJSON() {
    return this.data;
  }
}

var postProcessor = {
  processors: {},
  addPostProcessor(module) {
    this.processors[module.name] = module;
  },
  handle(processors, value, key, options, translator) {
    processors.forEach(processor => {
      value = this.processors[processor]?.process(value, key, options, translator) ?? value;
    });
    return value;
  }
};

const checkedLoadedFor = {};
const shouldHandleAsObject = res => !isString(res) && typeof res !== 'boolean' && typeof res !== 'number';
class Translator extends EventEmitter {
  constructor(services) {
    let options = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : {};
    super();
    copy(['resourceStore', 'languageUtils', 'pluralResolver', 'interpolator', 'backendConnector', 'i18nFormat', 'utils'], services, this);
    this.options = options;
    if (this.options.keySeparator === undefined) {
      this.options.keySeparator = '.';
    }
    this.logger = baseLogger.create('translator');
  }
  changeLanguage(lng) {
    if (lng) this.language = lng;
  }
  exists(key) {
    let options = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : {
      interpolation: {}
    };
    if (key == null) {
      return false;
    }
    const resolved = this.resolve(key, options);
    return resolved?.res !== undefined;
  }
  extractFromKey(key, options) {
    let nsSeparator = options.nsSeparator !== undefined ? options.nsSeparator : this.options.nsSeparator;
    if (nsSeparator === undefined) nsSeparator = ':';
    const keySeparator = options.keySeparator !== undefined ? options.keySeparator : this.options.keySeparator;
    let namespaces = options.ns || this.options.defaultNS || [];
    const wouldCheckForNsInKey = nsSeparator && key.indexOf(nsSeparator) > -1;
    const seemsNaturalLanguage = !this.options.userDefinedKeySeparator && !options.keySeparator && !this.options.userDefinedNsSeparator && !options.nsSeparator && !looksLikeObjectPath(key, nsSeparator, keySeparator);
    if (wouldCheckForNsInKey && !seemsNaturalLanguage) {
      const m = key.match(this.interpolator.nestingRegexp);
      if (m && m.length > 0) {
        return {
          key,
          namespaces: isString(namespaces) ? [namespaces] : namespaces
        };
      }
      const parts = key.split(nsSeparator);
      if (nsSeparator !== keySeparator || nsSeparator === keySeparator && this.options.ns.indexOf(parts[0]) > -1) namespaces = parts.shift();
      key = parts.join(keySeparator);
    }
    return {
      key,
      namespaces: isString(namespaces) ? [namespaces] : namespaces
    };
  }
  translate(keys, options, lastKey) {
    if (typeof options !== 'object' && this.options.overloadTranslationOptionHandler) {
      options = this.options.overloadTranslationOptionHandler(arguments);
    }
    if (typeof options === 'object') options = {
      ...options
    };
    if (!options) options = {};
    if (keys == null) return '';
    if (!Array.isArray(keys)) keys = [String(keys)];
    const returnDetails = options.returnDetails !== undefined ? options.returnDetails : this.options.returnDetails;
    const keySeparator = options.keySeparator !== undefined ? options.keySeparator : this.options.keySeparator;
    const {
      key,
      namespaces
    } = this.extractFromKey(keys[keys.length - 1], options);
    const namespace = namespaces[namespaces.length - 1];
    const lng = options.lng || this.language;
    const appendNamespaceToCIMode = options.appendNamespaceToCIMode || this.options.appendNamespaceToCIMode;
    if (lng?.toLowerCase() === 'cimode') {
      if (appendNamespaceToCIMode) {
        const nsSeparator = options.nsSeparator || this.options.nsSeparator;
        if (returnDetails) {
          return {
            res: `${namespace}${nsSeparator}${key}`,
            usedKey: key,
            exactUsedKey: key,
            usedLng: lng,
            usedNS: namespace,
            usedParams: this.getUsedParamsDetails(options)
          };
        }
        return `${namespace}${nsSeparator}${key}`;
      }
      if (returnDetails) {
        return {
          res: key,
          usedKey: key,
          exactUsedKey: key,
          usedLng: lng,
          usedNS: namespace,
          usedParams: this.getUsedParamsDetails(options)
        };
      }
      return key;
    }
    const resolved = this.resolve(keys, options);
    let res = resolved?.res;
    const resUsedKey = resolved?.usedKey || key;
    const resExactUsedKey = resolved?.exactUsedKey || key;
    const noObject = ['[object Number]', '[object Function]', '[object RegExp]'];
    const joinArrays = options.joinArrays !== undefined ? options.joinArrays : this.options.joinArrays;
    const handleAsObjectInI18nFormat = !this.i18nFormat || this.i18nFormat.handleAsObject;
    const needsPluralHandling = options.count !== undefined && !isString(options.count);
    const hasDefaultValue = Translator.hasDefaultValue(options);
    const defaultValueSuffix = needsPluralHandling ? this.pluralResolver.getSuffix(lng, options.count, options) : '';
    const defaultValueSuffixOrdinalFallback = options.ordinal && needsPluralHandling ? this.pluralResolver.getSuffix(lng, options.count, {
      ordinal: false
    }) : '';
    const needsZeroSuffixLookup = needsPluralHandling && !options.ordinal && options.count === 0;
    const defaultValue = needsZeroSuffixLookup && options[`defaultValue${this.options.pluralSeparator}zero`] || options[`defaultValue${defaultValueSuffix}`] || options[`defaultValue${defaultValueSuffixOrdinalFallback}`] || options.defaultValue;
    let resForObjHndl = res;
    if (handleAsObjectInI18nFormat && !res && hasDefaultValue) {
      resForObjHndl = defaultValue;
    }
    const handleAsObject = shouldHandleAsObject(resForObjHndl);
    const resType = Object.prototype.toString.apply(resForObjHndl);
    if (handleAsObjectInI18nFormat && resForObjHndl && handleAsObject && noObject.indexOf(resType) < 0 && !(isString(joinArrays) && Array.isArray(resForObjHndl))) {
      if (!options.returnObjects && !this.options.returnObjects) {
        if (!this.options.returnedObjectHandler) {
          this.logger.warn('accessing an object - but returnObjects options is not enabled!');
        }
        const r = this.options.returnedObjectHandler ? this.options.returnedObjectHandler(resUsedKey, resForObjHndl, {
          ...options,
          ns: namespaces
        }) : `key '${key} (${this.language})' returned an object instead of string.`;
        if (returnDetails) {
          resolved.res = r;
          resolved.usedParams = this.getUsedParamsDetails(options);
          return resolved;
        }
        return r;
      }
      if (keySeparator) {
        const resTypeIsArray = Array.isArray(resForObjHndl);
        const copy = resTypeIsArray ? [] : {};
        const newKeyToUse = resTypeIsArray ? resExactUsedKey : resUsedKey;
        for (const m in resForObjHndl) {
          if (Object.prototype.hasOwnProperty.call(resForObjHndl, m)) {
            const deepKey = `${newKeyToUse}${keySeparator}${m}`;
            if (hasDefaultValue && !res) {
              copy[m] = this.translate(deepKey, {
                ...options,
                defaultValue: shouldHandleAsObject(defaultValue) ? defaultValue[m] : undefined,
                ...{
                  joinArrays: false,
                  ns: namespaces
                }
              });
            } else {
              copy[m] = this.translate(deepKey, {
                ...options,
                ...{
                  joinArrays: false,
                  ns: namespaces
                }
              });
            }
            if (copy[m] === deepKey) copy[m] = resForObjHndl[m];
          }
        }
        res = copy;
      }
    } else if (handleAsObjectInI18nFormat && isString(joinArrays) && Array.isArray(res)) {
      res = res.join(joinArrays);
      if (res) res = this.extendTranslation(res, keys, options, lastKey);
    } else {
      let usedDefault = false;
      let usedKey = false;
      if (!this.isValidLookup(res) && hasDefaultValue) {
        usedDefault = true;
        res = defaultValue;
      }
      if (!this.isValidLookup(res)) {
        usedKey = true;
        res = key;
      }
      const missingKeyNoValueFallbackToKey = options.missingKeyNoValueFallbackToKey || this.options.missingKeyNoValueFallbackToKey;
      const resForMissing = missingKeyNoValueFallbackToKey && usedKey ? undefined : res;
      const updateMissing = hasDefaultValue && defaultValue !== res && this.options.updateMissing;
      if (usedKey || usedDefault || updateMissing) {
        this.logger.log(updateMissing ? 'updateKey' : 'missingKey', lng, namespace, key, updateMissing ? defaultValue : res);
        if (keySeparator) {
          const fk = this.resolve(key, {
            ...options,
            keySeparator: false
          });
          if (fk && fk.res) this.logger.warn('Seems the loaded translations were in flat JSON format instead of nested. Either set keySeparator: false on init or make sure your translations are published in nested format.');
        }
        let lngs = [];
        const fallbackLngs = this.languageUtils.getFallbackCodes(this.options.fallbackLng, options.lng || this.language);
        if (this.options.saveMissingTo === 'fallback' && fallbackLngs && fallbackLngs[0]) {
          for (let i = 0; i < fallbackLngs.length; i++) {
            lngs.push(fallbackLngs[i]);
          }
        } else if (this.options.saveMissingTo === 'all') {
          lngs = this.languageUtils.toResolveHierarchy(options.lng || this.language);
        } else {
          lngs.push(options.lng || this.language);
        }
        const send = (l, k, specificDefaultValue) => {
          const defaultForMissing = hasDefaultValue && specificDefaultValue !== res ? specificDefaultValue : resForMissing;
          if (this.options.missingKeyHandler) {
            this.options.missingKeyHandler(l, namespace, k, defaultForMissing, updateMissing, options);
          } else if (this.backendConnector?.saveMissing) {
            this.backendConnector.saveMissing(l, namespace, k, defaultForMissing, updateMissing, options);
          }
          this.emit('missingKey', l, namespace, k, res);
        };
        if (this.options.saveMissing) {
          if (this.options.saveMissingPlurals && needsPluralHandling) {
            lngs.forEach(language => {
              const suffixes = this.pluralResolver.getSuffixes(language, options);
              if (needsZeroSuffixLookup && options[`defaultValue${this.options.pluralSeparator}zero`] && suffixes.indexOf(`${this.options.pluralSeparator}zero`) < 0) {
                suffixes.push(`${this.options.pluralSeparator}zero`);
              }
              suffixes.forEach(suffix => {
                send([language], key + suffix, options[`defaultValue${suffix}`] || defaultValue);
              });
            });
          } else {
            send(lngs, key, defaultValue);
          }
        }
      }
      res = this.extendTranslation(res, keys, options, resolved, lastKey);
      if (usedKey && res === key && this.options.appendNamespaceToMissingKey) res = `${namespace}:${key}`;
      if ((usedKey || usedDefault) && this.options.parseMissingKeyHandler) {
        res = this.options.parseMissingKeyHandler(this.options.appendNamespaceToMissingKey ? `${namespace}:${key}` : key, usedDefault ? res : undefined);
      }
    }
    if (returnDetails) {
      resolved.res = res;
      resolved.usedParams = this.getUsedParamsDetails(options);
      return resolved;
    }
    return res;
  }
  extendTranslation(res, key, options, resolved, lastKey) {
    var _this = this;
    if (this.i18nFormat?.parse) {
      res = this.i18nFormat.parse(res, {
        ...this.options.interpolation.defaultVariables,
        ...options
      }, options.lng || this.language || resolved.usedLng, resolved.usedNS, resolved.usedKey, {
        resolved
      });
    } else if (!options.skipInterpolation) {
      if (options.interpolation) this.interpolator.init({
        ...options,
        ...{
          interpolation: {
            ...this.options.interpolation,
            ...options.interpolation
          }
        }
      });
      const skipOnVariables = isString(res) && (options?.interpolation?.skipOnVariables !== undefined ? options.interpolation.skipOnVariables : this.options.interpolation.skipOnVariables);
      let nestBef;
      if (skipOnVariables) {
        const nb = res.match(this.interpolator.nestingRegexp);
        nestBef = nb && nb.length;
      }
      let data = options.replace && !isString(options.replace) ? options.replace : options;
      if (this.options.interpolation.defaultVariables) data = {
        ...this.options.interpolation.defaultVariables,
        ...data
      };
      res = this.interpolator.interpolate(res, data, options.lng || this.language || resolved.usedLng, options);
      if (skipOnVariables) {
        const na = res.match(this.interpolator.nestingRegexp);
        const nestAft = na && na.length;
        if (nestBef < nestAft) options.nest = false;
      }
      if (!options.lng && resolved && resolved.res) options.lng = this.language || resolved.usedLng;
      if (options.nest !== false) res = this.interpolator.nest(res, function () {
        for (var _len = arguments.length, args = new Array(_len), _key = 0; _key < _len; _key++) {
          args[_key] = arguments[_key];
        }
        if (lastKey?.[0] === args[0] && !options.context) {
          _this.logger.warn(`It seems you are nesting recursively key: ${args[0]} in key: ${key[0]}`);
          return null;
        }
        return _this.translate(...args, key);
      }, options);
      if (options.interpolation) this.interpolator.reset();
    }
    const postProcess = options.postProcess || this.options.postProcess;
    const postProcessorNames = isString(postProcess) ? [postProcess] : postProcess;
    if (res != null && postProcessorNames?.length && options.applyPostProcessor !== false) {
      res = postProcessor.handle(postProcessorNames, res, key, this.options && this.options.postProcessPassResolved ? {
        i18nResolved: {
          ...resolved,
          usedParams: this.getUsedParamsDetails(options)
        },
        ...options
      } : options, this);
    }
    return res;
  }
  resolve(keys) {
    let options = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : {};
    let found;
    let usedKey;
    let exactUsedKey;
    let usedLng;
    let usedNS;
    if (isString(keys)) keys = [keys];
    keys.forEach(k => {
      if (this.isValidLookup(found)) return;
      const extracted = this.extractFromKey(k, options);
      const key = extracted.key;
      usedKey = key;
      let namespaces = extracted.namespaces;
      if (this.options.fallbackNS) namespaces = namespaces.concat(this.options.fallbackNS);
      const needsPluralHandling = options.count !== undefined && !isString(options.count);
      const needsZeroSuffixLookup = needsPluralHandling && !options.ordinal && options.count === 0;
      const needsContextHandling = options.context !== undefined && (isString(options.context) || typeof options.context === 'number') && options.context !== '';
      const codes = options.lngs ? options.lngs : this.languageUtils.toResolveHierarchy(options.lng || this.language, options.fallbackLng);
      namespaces.forEach(ns => {
        if (this.isValidLookup(found)) return;
        usedNS = ns;
        if (!checkedLoadedFor[`${codes[0]}-${ns}`] && this.utils?.hasLoadedNamespace && !this.utils?.hasLoadedNamespace(usedNS)) {
          checkedLoadedFor[`${codes[0]}-${ns}`] = true;
          this.logger.warn(`key "${usedKey}" for languages "${codes.join(', ')}" won't get resolved as namespace "${usedNS}" was not yet loaded`, 'This means something IS WRONG in your setup. You access the t function before i18next.init / i18next.loadNamespace / i18next.changeLanguage was done. Wait for the callback or Promise to resolve before accessing it!!!');
        }
        codes.forEach(code => {
          if (this.isValidLookup(found)) return;
          usedLng = code;
          const finalKeys = [key];
          if (this.i18nFormat?.addLookupKeys) {
            this.i18nFormat.addLookupKeys(finalKeys, key, code, ns, options);
          } else {
            let pluralSuffix;
            if (needsPluralHandling) pluralSuffix = this.pluralResolver.getSuffix(code, options.count, options);
            const zeroSuffix = `${this.options.pluralSeparator}zero`;
            const ordinalPrefix = `${this.options.pluralSeparator}ordinal${this.options.pluralSeparator}`;
            if (needsPluralHandling) {
              finalKeys.push(key + pluralSuffix);
              if (options.ordinal && pluralSuffix.indexOf(ordinalPrefix) === 0) {
                finalKeys.push(key + pluralSuffix.replace(ordinalPrefix, this.options.pluralSeparator));
              }
              if (needsZeroSuffixLookup) {
                finalKeys.push(key + zeroSuffix);
              }
            }
            if (needsContextHandling) {
              const contextKey = `${key}${this.options.contextSeparator}${options.context}`;
              finalKeys.push(contextKey);
              if (needsPluralHandling) {
                finalKeys.push(contextKey + pluralSuffix);
                if (options.ordinal && pluralSuffix.indexOf(ordinalPrefix) === 0) {
                  finalKeys.push(contextKey + pluralSuffix.replace(ordinalPrefix, this.options.pluralSeparator));
                }
                if (needsZeroSuffixLookup) {
                  finalKeys.push(contextKey + zeroSuffix);
                }
              }
            }
          }
          let possibleKey;
          while (possibleKey = finalKeys.pop()) {
            if (!this.isValidLookup(found)) {
              exactUsedKey = possibleKey;
              found = this.getResource(code, ns, possibleKey, options);
            }
          }
        });
      });
    });
    return {
      res: found,
      usedKey,
      exactUsedKey,
      usedLng,
      usedNS
    };
  }
  isValidLookup(res) {
    return res !== undefined && !(!this.options.returnNull && res === null) && !(!this.options.returnEmptyString && res === '');
  }
  getResource(code, ns, key) {
    let options = arguments.length > 3 && arguments[3] !== undefined ? arguments[3] : {};
    if (this.i18nFormat?.getResource) return this.i18nFormat.getResource(code, ns, key, options);
    return this.resourceStore.getResource(code, ns, key, options);
  }
  getUsedParamsDetails() {
    let options = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : {};
    const optionsKeys = ['defaultValue', 'ordinal', 'context', 'replace', 'lng', 'lngs', 'fallbackLng', 'ns', 'keySeparator', 'nsSeparator', 'returnObjects', 'returnDetails', 'joinArrays', 'postProcess', 'interpolation'];
    const useOptionsReplaceForData = options.replace && !isString(options.replace);
    let data = useOptionsReplaceForData ? options.replace : options;
    if (useOptionsReplaceForData && typeof options.count !== 'undefined') {
      data.count = options.count;
    }
    if (this.options.interpolation.defaultVariables) {
      data = {
        ...this.options.interpolation.defaultVariables,
        ...data
      };
    }
    if (!useOptionsReplaceForData) {
      data = {
        ...data
      };
      for (const key of optionsKeys) {
        delete data[key];
      }
    }
    return data;
  }
  static hasDefaultValue(options) {
    const prefix = 'defaultValue';
    for (const option in options) {
      if (Object.prototype.hasOwnProperty.call(options, option) && prefix === option.substring(0, prefix.length) && undefined !== options[option]) {
        return true;
      }
    }
    return false;
  }
}

class LanguageUtil {
  constructor(options) {
    this.options = options;
    this.supportedLngs = this.options.supportedLngs || false;
    this.logger = baseLogger.create('languageUtils');
  }
  getScriptPartFromCode(code) {
    code = getCleanedCode(code);
    if (!code || code.indexOf('-') < 0) return null;
    const p = code.split('-');
    if (p.length === 2) return null;
    p.pop();
    if (p[p.length - 1].toLowerCase() === 'x') return null;
    return this.formatLanguageCode(p.join('-'));
  }
  getLanguagePartFromCode(code) {
    code = getCleanedCode(code);
    if (!code || code.indexOf('-') < 0) return code;
    const p = code.split('-');
    return this.formatLanguageCode(p[0]);
  }
  formatLanguageCode(code) {
    if (isString(code) && code.indexOf('-') > -1) {
      let formattedCode;
      try {
        formattedCode = Intl.getCanonicalLocales(code)[0];
      } catch (e) {}
      if (formattedCode && this.options.lowerCaseLng) {
        formattedCode = formattedCode.toLowerCase();
      }
      if (formattedCode) return formattedCode;
      if (this.options.lowerCaseLng) {
        return code.toLowerCase();
      }
      return code;
    }
    return this.options.cleanCode || this.options.lowerCaseLng ? code.toLowerCase() : code;
  }
  isSupportedCode(code) {
    if (this.options.load === 'languageOnly' || this.options.nonExplicitSupportedLngs) {
      code = this.getLanguagePartFromCode(code);
    }
    return !this.supportedLngs || !this.supportedLngs.length || this.supportedLngs.indexOf(code) > -1;
  }
  getBestMatchFromCodes(codes) {
    if (!codes) return null;
    let found;
    codes.forEach(code => {
      if (found) return;
      const cleanedLng = this.formatLanguageCode(code);
      if (!this.options.supportedLngs || this.isSupportedCode(cleanedLng)) found = cleanedLng;
    });
    if (!found && this.options.supportedLngs) {
      codes.forEach(code => {
        if (found) return;
        const lngOnly = this.getLanguagePartFromCode(code);
        if (this.isSupportedCode(lngOnly)) return found = lngOnly;
        found = this.options.supportedLngs.find(supportedLng => {
          if (supportedLng === lngOnly) return supportedLng;
          if (supportedLng.indexOf('-') < 0 && lngOnly.indexOf('-') < 0) return;
          if (supportedLng.indexOf('-') > 0 && lngOnly.indexOf('-') < 0 && supportedLng.substring(0, supportedLng.indexOf('-')) === lngOnly) return supportedLng;
          if (supportedLng.indexOf(lngOnly) === 0 && lngOnly.length > 1) return supportedLng;
        });
      });
    }
    if (!found) found = this.getFallbackCodes(this.options.fallbackLng)[0];
    return found;
  }
  getFallbackCodes(fallbacks, code) {
    if (!fallbacks) return [];
    if (typeof fallbacks === 'function') fallbacks = fallbacks(code);
    if (isString(fallbacks)) fallbacks = [fallbacks];
    if (Array.isArray(fallbacks)) return fallbacks;
    if (!code) return fallbacks.default || [];
    let found = fallbacks[code];
    if (!found) found = fallbacks[this.getScriptPartFromCode(code)];
    if (!found) found = fallbacks[this.formatLanguageCode(code)];
    if (!found) found = fallbacks[this.getLanguagePartFromCode(code)];
    if (!found) found = fallbacks.default;
    return found || [];
  }
  toResolveHierarchy(code, fallbackCode) {
    const fallbackCodes = this.getFallbackCodes(fallbackCode || this.options.fallbackLng || [], code);
    const codes = [];
    const addCode = c => {
      if (!c) return;
      if (this.isSupportedCode(c)) {
        codes.push(c);
      } else {
        this.logger.warn(`rejecting language code not found in supportedLngs: ${c}`);
      }
    };
    if (isString(code) && (code.indexOf('-') > -1 || code.indexOf('_') > -1)) {
      if (this.options.load !== 'languageOnly') addCode(this.formatLanguageCode(code));
      if (this.options.load !== 'languageOnly' && this.options.load !== 'currentOnly') addCode(this.getScriptPartFromCode(code));
      if (this.options.load !== 'currentOnly') addCode(this.getLanguagePartFromCode(code));
    } else if (isString(code)) {
      addCode(this.formatLanguageCode(code));
    }
    fallbackCodes.forEach(fc => {
      if (codes.indexOf(fc) < 0) addCode(this.formatLanguageCode(fc));
    });
    return codes;
  }
}

const suffixesOrder = {
  zero: 0,
  one: 1,
  two: 2,
  few: 3,
  many: 4,
  other: 5
};
const dummyRule = {
  select: count => count === 1 ? 'one' : 'other',
  resolvedOptions: () => ({
    pluralCategories: ['one', 'other']
  })
};
class PluralResolver {
  constructor(languageUtils) {
    let options = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : {};
    this.languageUtils = languageUtils;
    this.options = options;
    this.logger = baseLogger.create('pluralResolver');
    this.pluralRulesCache = {};
  }
  addRule(lng, obj) {
    this.rules[lng] = obj;
  }
  clearCache() {
    this.pluralRulesCache = {};
  }
  getRule(code) {
    let options = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : {};
    const cleanedCode = getCleanedCode(code === 'dev' ? 'en' : code);
    const type = options.ordinal ? 'ordinal' : 'cardinal';
    const cacheKey = JSON.stringify({
      cleanedCode,
      type
    });
    if (cacheKey in this.pluralRulesCache) {
      return this.pluralRulesCache[cacheKey];
    }
    let rule;
    try {
      rule = new Intl.PluralRules(cleanedCode, {
        type
      });
    } catch (err) {
      if (!Intl) {
        this.logger.error('No Intl support, please use an Intl polyfill!');
        return dummyRule;
      }
      if (!code.match(/-|_/)) return dummyRule;
      const lngPart = this.languageUtils.getLanguagePartFromCode(code);
      rule = this.getRule(lngPart, options);
    }
    this.pluralRulesCache[cacheKey] = rule;
    return rule;
  }
  needsPlural(code) {
    let options = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : {};
    let rule = this.getRule(code, options);
    if (!rule) rule = this.getRule('dev', options);
    return rule?.resolvedOptions().pluralCategories.length > 1;
  }
  getPluralFormsOfKey(code, key) {
    let options = arguments.length > 2 && arguments[2] !== undefined ? arguments[2] : {};
    return this.getSuffixes(code, options).map(suffix => `${key}${suffix}`);
  }
  getSuffixes(code) {
    let options = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : {};
    let rule = this.getRule(code, options);
    if (!rule) rule = this.getRule('dev', options);
    if (!rule) return [];
    return rule.resolvedOptions().pluralCategories.sort((pluralCategory1, pluralCategory2) => suffixesOrder[pluralCategory1] - suffixesOrder[pluralCategory2]).map(pluralCategory => `${this.options.prepend}${options.ordinal ? `ordinal${this.options.prepend}` : ''}${pluralCategory}`);
  }
  getSuffix(code, count) {
    let options = arguments.length > 2 && arguments[2] !== undefined ? arguments[2] : {};
    const rule = this.getRule(code, options);
    if (rule) {
      return `${this.options.prepend}${options.ordinal ? `ordinal${this.options.prepend}` : ''}${rule.select(count)}`;
    }
    this.logger.warn(`no plural rule found for: ${code}`);
    return this.getSuffix('dev', count, options);
  }
}

const deepFindWithDefaults = function (data, defaultData, key) {
  let keySeparator = arguments.length > 3 && arguments[3] !== undefined ? arguments[3] : '.';
  let ignoreJSONStructure = arguments.length > 4 && arguments[4] !== undefined ? arguments[4] : true;
  let path = getPathWithDefaults(data, defaultData, key);
  if (!path && ignoreJSONStructure && isString(key)) {
    path = deepFind(data, key, keySeparator);
    if (path === undefined) path = deepFind(defaultData, key, keySeparator);
  }
  return path;
};
const regexSafe = val => val.replace(/\$/g, '$$$$');
class Interpolator {
  constructor() {
    let options = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : {};
    this.logger = baseLogger.create('interpolator');
    this.options = options;
    this.format = options?.interpolation?.format || (value => value);
    this.init(options);
  }
  init() {
    let options = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : {};
    if (!options.interpolation) options.interpolation = {
      escapeValue: true
    };
    const {
      escape: escape$1,
      escapeValue,
      useRawValueToEscape,
      prefix,
      prefixEscaped,
      suffix,
      suffixEscaped,
      formatSeparator,
      unescapeSuffix,
      unescapePrefix,
      nestingPrefix,
      nestingPrefixEscaped,
      nestingSuffix,
      nestingSuffixEscaped,
      nestingOptionsSeparator,
      maxReplaces,
      alwaysFormat
    } = options.interpolation;
    this.escape = escape$1 !== undefined ? escape$1 : escape;
    this.escapeValue = escapeValue !== undefined ? escapeValue : true;
    this.useRawValueToEscape = useRawValueToEscape !== undefined ? useRawValueToEscape : false;
    this.prefix = prefix ? regexEscape(prefix) : prefixEscaped || '{{';
    this.suffix = suffix ? regexEscape(suffix) : suffixEscaped || '}}';
    this.formatSeparator = formatSeparator || ',';
    this.unescapePrefix = unescapeSuffix ? '' : unescapePrefix || '-';
    this.unescapeSuffix = this.unescapePrefix ? '' : unescapeSuffix || '';
    this.nestingPrefix = nestingPrefix ? regexEscape(nestingPrefix) : nestingPrefixEscaped || regexEscape('$t(');
    this.nestingSuffix = nestingSuffix ? regexEscape(nestingSuffix) : nestingSuffixEscaped || regexEscape(')');
    this.nestingOptionsSeparator = nestingOptionsSeparator || ',';
    this.maxReplaces = maxReplaces || 1000;
    this.alwaysFormat = alwaysFormat !== undefined ? alwaysFormat : false;
    this.resetRegExp();
  }
  reset() {
    if (this.options) this.init(this.options);
  }
  resetRegExp() {
    const getOrResetRegExp = (existingRegExp, pattern) => {
      if (existingRegExp?.source === pattern) {
        existingRegExp.lastIndex = 0;
        return existingRegExp;
      }
      return new RegExp(pattern, 'g');
    };
    this.regexp = getOrResetRegExp(this.regexp, `${this.prefix}(.+?)${this.suffix}`);
    this.regexpUnescape = getOrResetRegExp(this.regexpUnescape, `${this.prefix}${this.unescapePrefix}(.+?)${this.unescapeSuffix}${this.suffix}`);
    this.nestingRegexp = getOrResetRegExp(this.nestingRegexp, `${this.nestingPrefix}(.+?)${this.nestingSuffix}`);
  }
  interpolate(str, data, lng, options) {
    let match;
    let value;
    let replaces;
    const defaultData = this.options && this.options.interpolation && this.options.interpolation.defaultVariables || {};
    const handleFormat = key => {
      if (key.indexOf(this.formatSeparator) < 0) {
        const path = deepFindWithDefaults(data, defaultData, key, this.options.keySeparator, this.options.ignoreJSONStructure);
        return this.alwaysFormat ? this.format(path, undefined, lng, {
          ...options,
          ...data,
          interpolationkey: key
        }) : path;
      }
      const p = key.split(this.formatSeparator);
      const k = p.shift().trim();
      const f = p.join(this.formatSeparator).trim();
      return this.format(deepFindWithDefaults(data, defaultData, k, this.options.keySeparator, this.options.ignoreJSONStructure), f, lng, {
        ...options,
        ...data,
        interpolationkey: k
      });
    };
    this.resetRegExp();
    const missingInterpolationHandler = options?.missingInterpolationHandler || this.options.missingInterpolationHandler;
    const skipOnVariables = options?.interpolation?.skipOnVariables !== undefined ? options.interpolation.skipOnVariables : this.options.interpolation.skipOnVariables;
    const todos = [{
      regex: this.regexpUnescape,
      safeValue: val => regexSafe(val)
    }, {
      regex: this.regexp,
      safeValue: val => this.escapeValue ? regexSafe(this.escape(val)) : regexSafe(val)
    }];
    todos.forEach(todo => {
      replaces = 0;
      while (match = todo.regex.exec(str)) {
        const matchedVar = match[1].trim();
        value = handleFormat(matchedVar);
        if (value === undefined) {
          if (typeof missingInterpolationHandler === 'function') {
            const temp = missingInterpolationHandler(str, match, options);
            value = isString(temp) ? temp : '';
          } else if (options && Object.prototype.hasOwnProperty.call(options, matchedVar)) {
            value = '';
          } else if (skipOnVariables) {
            value = match[0];
            continue;
          } else {
            this.logger.warn(`missed to pass in variable ${matchedVar} for interpolating ${str}`);
            value = '';
          }
        } else if (!isString(value) && !this.useRawValueToEscape) {
          value = makeString(value);
        }
        const safeValue = todo.safeValue(value);
        str = str.replace(match[0], safeValue);
        if (skipOnVariables) {
          todo.regex.lastIndex += value.length;
          todo.regex.lastIndex -= match[0].length;
        } else {
          todo.regex.lastIndex = 0;
        }
        replaces++;
        if (replaces >= this.maxReplaces) {
          break;
        }
      }
    });
    return str;
  }
  nest(str, fc) {
    let options = arguments.length > 2 && arguments[2] !== undefined ? arguments[2] : {};
    let match;
    let value;
    let clonedOptions;
    const handleHasOptions = (key, inheritedOptions) => {
      const sep = this.nestingOptionsSeparator;
      if (key.indexOf(sep) < 0) return key;
      const c = key.split(new RegExp(`${sep}[ ]*{`));
      let optionsString = `{${c[1]}`;
      key = c[0];
      optionsString = this.interpolate(optionsString, clonedOptions);
      const matchedSingleQuotes = optionsString.match(/'/g);
      const matchedDoubleQuotes = optionsString.match(/"/g);
      if ((matchedSingleQuotes?.length ?? 0) % 2 === 0 && !matchedDoubleQuotes || matchedDoubleQuotes.length % 2 !== 0) {
        optionsString = optionsString.replace(/'/g, '"');
      }
      try {
        clonedOptions = JSON.parse(optionsString);
        if (inheritedOptions) clonedOptions = {
          ...inheritedOptions,
          ...clonedOptions
        };
      } catch (e) {
        this.logger.warn(`failed parsing options string in nesting for key ${key}`, e);
        return `${key}${sep}${optionsString}`;
      }
      if (clonedOptions.defaultValue && clonedOptions.defaultValue.indexOf(this.prefix) > -1) delete clonedOptions.defaultValue;
      return key;
    };
    while (match = this.nestingRegexp.exec(str)) {
      let formatters = [];
      clonedOptions = {
        ...options
      };
      clonedOptions = clonedOptions.replace && !isString(clonedOptions.replace) ? clonedOptions.replace : clonedOptions;
      clonedOptions.applyPostProcessor = false;
      delete clonedOptions.defaultValue;
      let doReduce = false;
      if (match[0].indexOf(this.formatSeparator) !== -1 && !/{.*}/.test(match[1])) {
        const r = match[1].split(this.formatSeparator).map(elem => elem.trim());
        match[1] = r.shift();
        formatters = r;
        doReduce = true;
      }
      value = fc(handleHasOptions.call(this, match[1].trim(), clonedOptions), clonedOptions);
      if (value && match[0] === str && !isString(value)) return value;
      if (!isString(value)) value = makeString(value);
      if (!value) {
        this.logger.warn(`missed to resolve ${match[1]} for nesting ${str}`);
        value = '';
      }
      if (doReduce) {
        value = formatters.reduce((v, f) => this.format(v, f, options.lng, {
          ...options,
          interpolationkey: match[1].trim()
        }), value.trim());
      }
      str = str.replace(match[0], value);
      this.regexp.lastIndex = 0;
    }
    return str;
  }
}

const parseFormatStr = formatStr => {
  let formatName = formatStr.toLowerCase().trim();
  const formatOptions = {};
  if (formatStr.indexOf('(') > -1) {
    const p = formatStr.split('(');
    formatName = p[0].toLowerCase().trim();
    const optStr = p[1].substring(0, p[1].length - 1);
    if (formatName === 'currency' && optStr.indexOf(':') < 0) {
      if (!formatOptions.currency) formatOptions.currency = optStr.trim();
    } else if (formatName === 'relativetime' && optStr.indexOf(':') < 0) {
      if (!formatOptions.range) formatOptions.range = optStr.trim();
    } else {
      const opts = optStr.split(';');
      opts.forEach(opt => {
        if (opt) {
          const [key, ...rest] = opt.split(':');
          const val = rest.join(':').trim().replace(/^'+|'+$/g, '');
          const trimmedKey = key.trim();
          if (!formatOptions[trimmedKey]) formatOptions[trimmedKey] = val;
          if (val === 'false') formatOptions[trimmedKey] = false;
          if (val === 'true') formatOptions[trimmedKey] = true;
          if (!isNaN(val)) formatOptions[trimmedKey] = parseInt(val, 10);
        }
      });
    }
  }
  return {
    formatName,
    formatOptions
  };
};
const createCachedFormatter = fn => {
  const cache = {};
  return (val, lng, options) => {
    let optForCache = options;
    if (options && options.interpolationkey && options.formatParams && options.formatParams[options.interpolationkey] && options[options.interpolationkey]) {
      optForCache = {
        ...optForCache,
        [options.interpolationkey]: undefined
      };
    }
    const key = lng + JSON.stringify(optForCache);
    let formatter = cache[key];
    if (!formatter) {
      formatter = fn(getCleanedCode(lng), options);
      cache[key] = formatter;
    }
    return formatter(val);
  };
};
class Formatter {
  constructor() {
    let options = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : {};
    this.logger = baseLogger.create('formatter');
    this.options = options;
    this.formats = {
      number: createCachedFormatter((lng, opt) => {
        const formatter = new Intl.NumberFormat(lng, {
          ...opt
        });
        return val => formatter.format(val);
      }),
      currency: createCachedFormatter((lng, opt) => {
        const formatter = new Intl.NumberFormat(lng, {
          ...opt,
          style: 'currency'
        });
        return val => formatter.format(val);
      }),
      datetime: createCachedFormatter((lng, opt) => {
        const formatter = new Intl.DateTimeFormat(lng, {
          ...opt
        });
        return val => formatter.format(val);
      }),
      relativetime: createCachedFormatter((lng, opt) => {
        const formatter = new Intl.RelativeTimeFormat(lng, {
          ...opt
        });
        return val => formatter.format(val, opt.range || 'day');
      }),
      list: createCachedFormatter((lng, opt) => {
        const formatter = new Intl.ListFormat(lng, {
          ...opt
        });
        return val => formatter.format(val);
      })
    };
    this.init(options);
  }
  init(services) {
    let options = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : {
      interpolation: {}
    };
    this.formatSeparator = options.interpolation.formatSeparator || ',';
  }
  add(name, fc) {
    this.formats[name.toLowerCase().trim()] = fc;
  }
  addCached(name, fc) {
    this.formats[name.toLowerCase().trim()] = createCachedFormatter(fc);
  }
  format(value, format, lng) {
    let options = arguments.length > 3 && arguments[3] !== undefined ? arguments[3] : {};
    const formats = format.split(this.formatSeparator);
    if (formats.length > 1 && formats[0].indexOf('(') > 1 && formats[0].indexOf(')') < 0 && formats.find(f => f.indexOf(')') > -1)) {
      const lastIndex = formats.findIndex(f => f.indexOf(')') > -1);
      formats[0] = [formats[0], ...formats.splice(1, lastIndex)].join(this.formatSeparator);
    }
    const result = formats.reduce((mem, f) => {
      const {
        formatName,
        formatOptions
      } = parseFormatStr(f);
      if (this.formats[formatName]) {
        let formatted = mem;
        try {
          const valOptions = options?.formatParams?.[options.interpolationkey] || {};
          const l = valOptions.locale || valOptions.lng || options.locale || options.lng || lng;
          formatted = this.formats[formatName](mem, l, {
            ...formatOptions,
            ...options,
            ...valOptions
          });
        } catch (error) {
          this.logger.warn(error);
        }
        return formatted;
      } else {
        this.logger.warn(`there was no format function for ${formatName}`);
      }
      return mem;
    }, value);
    return result;
  }
}

const removePending = (q, name) => {
  if (q.pending[name] !== undefined) {
    delete q.pending[name];
    q.pendingCount--;
  }
};
class Connector extends EventEmitter {
  constructor(backend, store, services) {
    let options = arguments.length > 3 && arguments[3] !== undefined ? arguments[3] : {};
    super();
    this.backend = backend;
    this.store = store;
    this.services = services;
    this.languageUtils = services.languageUtils;
    this.options = options;
    this.logger = baseLogger.create('backendConnector');
    this.waitingReads = [];
    this.maxParallelReads = options.maxParallelReads || 10;
    this.readingCalls = 0;
    this.maxRetries = options.maxRetries >= 0 ? options.maxRetries : 5;
    this.retryTimeout = options.retryTimeout >= 1 ? options.retryTimeout : 350;
    this.state = {};
    this.queue = [];
    this.backend?.init?.(services, options.backend, options);
  }
  queueLoad(languages, namespaces, options, callback) {
    const toLoad = {};
    const pending = {};
    const toLoadLanguages = {};
    const toLoadNamespaces = {};
    languages.forEach(lng => {
      let hasAllNamespaces = true;
      namespaces.forEach(ns => {
        const name = `${lng}|${ns}`;
        if (!options.reload && this.store.hasResourceBundle(lng, ns)) {
          this.state[name] = 2;
        } else if (this.state[name] < 0) ; else if (this.state[name] === 1) {
          if (pending[name] === undefined) pending[name] = true;
        } else {
          this.state[name] = 1;
          hasAllNamespaces = false;
          if (pending[name] === undefined) pending[name] = true;
          if (toLoad[name] === undefined) toLoad[name] = true;
          if (toLoadNamespaces[ns] === undefined) toLoadNamespaces[ns] = true;
        }
      });
      if (!hasAllNamespaces) toLoadLanguages[lng] = true;
    });
    if (Object.keys(toLoad).length || Object.keys(pending).length) {
      this.queue.push({
        pending,
        pendingCount: Object.keys(pending).length,
        loaded: {},
        errors: [],
        callback
      });
    }
    return {
      toLoad: Object.keys(toLoad),
      pending: Object.keys(pending),
      toLoadLanguages: Object.keys(toLoadLanguages),
      toLoadNamespaces: Object.keys(toLoadNamespaces)
    };
  }
  loaded(name, err, data) {
    const s = name.split('|');
    const lng = s[0];
    const ns = s[1];
    if (err) this.emit('failedLoading', lng, ns, err);
    if (!err && data) {
      this.store.addResourceBundle(lng, ns, data, undefined, undefined, {
        skipCopy: true
      });
    }
    this.state[name] = err ? -1 : 2;
    if (err && data) this.state[name] = 0;
    const loaded = {};
    this.queue.forEach(q => {
      pushPath(q.loaded, [lng], ns);
      removePending(q, name);
      if (err) q.errors.push(err);
      if (q.pendingCount === 0 && !q.done) {
        Object.keys(q.loaded).forEach(l => {
          if (!loaded[l]) loaded[l] = {};
          const loadedKeys = q.loaded[l];
          if (loadedKeys.length) {
            loadedKeys.forEach(n => {
              if (loaded[l][n] === undefined) loaded[l][n] = true;
            });
          }
        });
        q.done = true;
        if (q.errors.length) {
          q.callback(q.errors);
        } else {
          q.callback();
        }
      }
    });
    this.emit('loaded', loaded);
    this.queue = this.queue.filter(q => !q.done);
  }
  read(lng, ns, fcName) {
    let tried = arguments.length > 3 && arguments[3] !== undefined ? arguments[3] : 0;
    let wait = arguments.length > 4 && arguments[4] !== undefined ? arguments[4] : this.retryTimeout;
    let callback = arguments.length > 5 ? arguments[5] : undefined;
    if (!lng.length) return callback(null, {});
    if (this.readingCalls >= this.maxParallelReads) {
      this.waitingReads.push({
        lng,
        ns,
        fcName,
        tried,
        wait,
        callback
      });
      return;
    }
    this.readingCalls++;
    const resolver = (err, data) => {
      this.readingCalls--;
      if (this.waitingReads.length > 0) {
        const next = this.waitingReads.shift();
        this.read(next.lng, next.ns, next.fcName, next.tried, next.wait, next.callback);
      }
      if (err && data && tried < this.maxRetries) {
        setTimeout(() => {
          this.read.call(this, lng, ns, fcName, tried + 1, wait * 2, callback);
        }, wait);
        return;
      }
      callback(err, data);
    };
    const fc = this.backend[fcName].bind(this.backend);
    if (fc.length === 2) {
      try {
        const r = fc(lng, ns);
        if (r && typeof r.then === 'function') {
          r.then(data => resolver(null, data)).catch(resolver);
        } else {
          resolver(null, r);
        }
      } catch (err) {
        resolver(err);
      }
      return;
    }
    return fc(lng, ns, resolver);
  }
  prepareLoading(languages, namespaces) {
    let options = arguments.length > 2 && arguments[2] !== undefined ? arguments[2] : {};
    let callback = arguments.length > 3 ? arguments[3] : undefined;
    if (!this.backend) {
      this.logger.warn('No backend was added via i18next.use. Will not load resources.');
      return callback && callback();
    }
    if (isString(languages)) languages = this.languageUtils.toResolveHierarchy(languages);
    if (isString(namespaces)) namespaces = [namespaces];
    const toLoad = this.queueLoad(languages, namespaces, options, callback);
    if (!toLoad.toLoad.length) {
      if (!toLoad.pending.length) callback();
      return null;
    }
    toLoad.toLoad.forEach(name => {
      this.loadOne(name);
    });
  }
  load(languages, namespaces, callback) {
    this.prepareLoading(languages, namespaces, {}, callback);
  }
  reload(languages, namespaces, callback) {
    this.prepareLoading(languages, namespaces, {
      reload: true
    }, callback);
  }
  loadOne(name) {
    let prefix = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : '';
    const s = name.split('|');
    const lng = s[0];
    const ns = s[1];
    this.read(lng, ns, 'read', undefined, undefined, (err, data) => {
      if (err) this.logger.warn(`${prefix}loading namespace ${ns} for language ${lng} failed`, err);
      if (!err && data) this.logger.log(`${prefix}loaded namespace ${ns} for language ${lng}`, data);
      this.loaded(name, err, data);
    });
  }
  saveMissing(languages, namespace, key, fallbackValue, isUpdate) {
    let options = arguments.length > 5 && arguments[5] !== undefined ? arguments[5] : {};
    let clb = arguments.length > 6 && arguments[6] !== undefined ? arguments[6] : () => {};
    if (this.services?.utils?.hasLoadedNamespace && !this.services?.utils?.hasLoadedNamespace(namespace)) {
      this.logger.warn(`did not save key "${key}" as the namespace "${namespace}" was not yet loaded`, 'This means something IS WRONG in your setup. You access the t function before i18next.init / i18next.loadNamespace / i18next.changeLanguage was done. Wait for the callback or Promise to resolve before accessing it!!!');
      return;
    }
    if (key === undefined || key === null || key === '') return;
    if (this.backend?.create) {
      const opts = {
        ...options,
        isUpdate
      };
      const fc = this.backend.create.bind(this.backend);
      if (fc.length < 6) {
        try {
          let r;
          if (fc.length === 5) {
            r = fc(languages, namespace, key, fallbackValue, opts);
          } else {
            r = fc(languages, namespace, key, fallbackValue);
          }
          if (r && typeof r.then === 'function') {
            r.then(data => clb(null, data)).catch(clb);
          } else {
            clb(null, r);
          }
        } catch (err) {
          clb(err);
        }
      } else {
        fc(languages, namespace, key, fallbackValue, clb, opts);
      }
    }
    if (!languages || !languages[0]) return;
    this.store.addResource(languages[0], namespace, key, fallbackValue);
  }
}

const get = () => ({
  debug: false,
  initAsync: true,
  ns: ['translation'],
  defaultNS: ['translation'],
  fallbackLng: ['dev'],
  fallbackNS: false,
  supportedLngs: false,
  nonExplicitSupportedLngs: false,
  load: 'all',
  preload: false,
  simplifyPluralSuffix: true,
  keySeparator: '.',
  nsSeparator: ':',
  pluralSeparator: '_',
  contextSeparator: '_',
  partialBundledLanguages: false,
  saveMissing: false,
  updateMissing: false,
  saveMissingTo: 'fallback',
  saveMissingPlurals: true,
  missingKeyHandler: false,
  missingInterpolationHandler: false,
  postProcess: false,
  postProcessPassResolved: false,
  returnNull: false,
  returnEmptyString: true,
  returnObjects: false,
  joinArrays: false,
  returnedObjectHandler: false,
  parseMissingKeyHandler: false,
  appendNamespaceToMissingKey: false,
  appendNamespaceToCIMode: false,
  overloadTranslationOptionHandler: args => {
    let ret = {};
    if (typeof args[1] === 'object') ret = args[1];
    if (isString(args[1])) ret.defaultValue = args[1];
    if (isString(args[2])) ret.tDescription = args[2];
    if (typeof args[2] === 'object' || typeof args[3] === 'object') {
      const options = args[3] || args[2];
      Object.keys(options).forEach(key => {
        ret[key] = options[key];
      });
    }
    return ret;
  },
  interpolation: {
    escapeValue: true,
    format: value => value,
    prefix: '{{',
    suffix: '}}',
    formatSeparator: ',',
    unescapePrefix: '-',
    nestingPrefix: '$t(',
    nestingSuffix: ')',
    nestingOptionsSeparator: ',',
    maxReplaces: 1000,
    skipOnVariables: true
  }
});
const transformOptions = options => {
  if (isString(options.ns)) options.ns = [options.ns];
  if (isString(options.fallbackLng)) options.fallbackLng = [options.fallbackLng];
  if (isString(options.fallbackNS)) options.fallbackNS = [options.fallbackNS];
  if (options.supportedLngs?.indexOf?.('cimode') < 0) {
    options.supportedLngs = options.supportedLngs.concat(['cimode']);
  }
  if (typeof options.initImmediate === 'boolean') options.initAsync = options.initImmediate;
  return options;
};

const noop = () => {};
const bindMemberFunctions = inst => {
  const mems = Object.getOwnPropertyNames(Object.getPrototypeOf(inst));
  mems.forEach(mem => {
    if (typeof inst[mem] === 'function') {
      inst[mem] = inst[mem].bind(inst);
    }
  });
};
class I18n extends EventEmitter {
  constructor() {
    let options = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : {};
    let callback = arguments.length > 1 ? arguments[1] : undefined;
    super();
    this.options = transformOptions(options);
    this.services = {};
    this.logger = baseLogger;
    this.modules = {
      external: []
    };
    bindMemberFunctions(this);
    if (callback && !this.isInitialized && !options.isClone) {
      if (!this.options.initAsync) {
        this.init(options, callback);
        return this;
      }
      setTimeout(() => {
        this.init(options, callback);
      }, 0);
    }
  }
  init() {
    var _this = this;
    let options = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : {};
    let callback = arguments.length > 1 ? arguments[1] : undefined;
    this.isInitializing = true;
    if (typeof options === 'function') {
      callback = options;
      options = {};
    }
    if (options.defaultNS == null && options.ns) {
      if (isString(options.ns)) {
        options.defaultNS = options.ns;
      } else if (options.ns.indexOf('translation') < 0) {
        options.defaultNS = options.ns[0];
      }
    }
    const defOpts = get();
    this.options = {
      ...defOpts,
      ...this.options,
      ...transformOptions(options)
    };
    this.options.interpolation = {
      ...defOpts.interpolation,
      ...this.options.interpolation
    };
    if (options.keySeparator !== undefined) {
      this.options.userDefinedKeySeparator = options.keySeparator;
    }
    if (options.nsSeparator !== undefined) {
      this.options.userDefinedNsSeparator = options.nsSeparator;
    }
    const createClassOnDemand = ClassOrObject => {
      if (!ClassOrObject) return null;
      if (typeof ClassOrObject === 'function') return new ClassOrObject();
      return ClassOrObject;
    };
    if (!this.options.isClone) {
      if (this.modules.logger) {
        baseLogger.init(createClassOnDemand(this.modules.logger), this.options);
      } else {
        baseLogger.init(null, this.options);
      }
      let formatter;
      if (this.modules.formatter) {
        formatter = this.modules.formatter;
      } else {
        formatter = Formatter;
      }
      const lu = new LanguageUtil(this.options);
      this.store = new ResourceStore(this.options.resources, this.options);
      const s = this.services;
      s.logger = baseLogger;
      s.resourceStore = this.store;
      s.languageUtils = lu;
      s.pluralResolver = new PluralResolver(lu, {
        prepend: this.options.pluralSeparator,
        simplifyPluralSuffix: this.options.simplifyPluralSuffix
      });
      if (formatter && (!this.options.interpolation.format || this.options.interpolation.format === defOpts.interpolation.format)) {
        s.formatter = createClassOnDemand(formatter);
        s.formatter.init(s, this.options);
        this.options.interpolation.format = s.formatter.format.bind(s.formatter);
      }
      s.interpolator = new Interpolator(this.options);
      s.utils = {
        hasLoadedNamespace: this.hasLoadedNamespace.bind(this)
      };
      s.backendConnector = new Connector(createClassOnDemand(this.modules.backend), s.resourceStore, s, this.options);
      s.backendConnector.on('*', function (event) {
        for (var _len = arguments.length, args = new Array(_len > 1 ? _len - 1 : 0), _key = 1; _key < _len; _key++) {
          args[_key - 1] = arguments[_key];
        }
        _this.emit(event, ...args);
      });
      if (this.modules.languageDetector) {
        s.languageDetector = createClassOnDemand(this.modules.languageDetector);
        if (s.languageDetector.init) s.languageDetector.init(s, this.options.detection, this.options);
      }
      if (this.modules.i18nFormat) {
        s.i18nFormat = createClassOnDemand(this.modules.i18nFormat);
        if (s.i18nFormat.init) s.i18nFormat.init(this);
      }
      this.translator = new Translator(this.services, this.options);
      this.translator.on('*', function (event) {
        for (var _len2 = arguments.length, args = new Array(_len2 > 1 ? _len2 - 1 : 0), _key2 = 1; _key2 < _len2; _key2++) {
          args[_key2 - 1] = arguments[_key2];
        }
        _this.emit(event, ...args);
      });
      this.modules.external.forEach(m => {
        if (m.init) m.init(this);
      });
    }
    this.format = this.options.interpolation.format;
    if (!callback) callback = noop;
    if (this.options.fallbackLng && !this.services.languageDetector && !this.options.lng) {
      const codes = this.services.languageUtils.getFallbackCodes(this.options.fallbackLng);
      if (codes.length > 0 && codes[0] !== 'dev') this.options.lng = codes[0];
    }
    if (!this.services.languageDetector && !this.options.lng) {
      this.logger.warn('init: no languageDetector is used and no lng is defined');
    }
    const storeApi = ['getResource', 'hasResourceBundle', 'getResourceBundle', 'getDataByLanguage'];
    storeApi.forEach(fcName => {
      this[fcName] = function () {
        return _this.store[fcName](...arguments);
      };
    });
    const storeApiChained = ['addResource', 'addResources', 'addResourceBundle', 'removeResourceBundle'];
    storeApiChained.forEach(fcName => {
      this[fcName] = function () {
        _this.store[fcName](...arguments);
        return _this;
      };
    });
    const deferred = defer();
    const load = () => {
      const finish = (err, t) => {
        this.isInitializing = false;
        if (this.isInitialized && !this.initializedStoreOnce) this.logger.warn('init: i18next is already initialized. You should call init just once!');
        this.isInitialized = true;
        if (!this.options.isClone) this.logger.log('initialized', this.options);
        this.emit('initialized', this.options);
        deferred.resolve(t);
        callback(err, t);
      };
      if (this.languages && !this.isInitialized) return finish(null, this.t.bind(this));
      this.changeLanguage(this.options.lng, finish);
    };
    if (this.options.resources || !this.options.initAsync) {
      load();
    } else {
      setTimeout(load, 0);
    }
    return deferred;
  }
  loadResources(language) {
    let callback = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : noop;
    let usedCallback = callback;
    const usedLng = isString(language) ? language : this.language;
    if (typeof language === 'function') usedCallback = language;
    if (!this.options.resources || this.options.partialBundledLanguages) {
      if (usedLng?.toLowerCase() === 'cimode' && (!this.options.preload || this.options.preload.length === 0)) return usedCallback();
      const toLoad = [];
      const append = lng => {
        if (!lng) return;
        if (lng === 'cimode') return;
        const lngs = this.services.languageUtils.toResolveHierarchy(lng);
        lngs.forEach(l => {
          if (l === 'cimode') return;
          if (toLoad.indexOf(l) < 0) toLoad.push(l);
        });
      };
      if (!usedLng) {
        const fallbacks = this.services.languageUtils.getFallbackCodes(this.options.fallbackLng);
        fallbacks.forEach(l => append(l));
      } else {
        append(usedLng);
      }
      this.options.preload?.forEach?.(l => append(l));
      this.services.backendConnector.load(toLoad, this.options.ns, e => {
        if (!e && !this.resolvedLanguage && this.language) this.setResolvedLanguage(this.language);
        usedCallback(e);
      });
    } else {
      usedCallback(null);
    }
  }
  reloadResources(lngs, ns, callback) {
    const deferred = defer();
    if (typeof lngs === 'function') {
      callback = lngs;
      lngs = undefined;
    }
    if (typeof ns === 'function') {
      callback = ns;
      ns = undefined;
    }
    if (!lngs) lngs = this.languages;
    if (!ns) ns = this.options.ns;
    if (!callback) callback = noop;
    this.services.backendConnector.reload(lngs, ns, err => {
      deferred.resolve();
      callback(err);
    });
    return deferred;
  }
  use(module) {
    if (!module) throw new Error('You are passing an undefined module! Please check the object you are passing to i18next.use()');
    if (!module.type) throw new Error('You are passing a wrong module! Please check the object you are passing to i18next.use()');
    if (module.type === 'backend') {
      this.modules.backend = module;
    }
    if (module.type === 'logger' || module.log && module.warn && module.error) {
      this.modules.logger = module;
    }
    if (module.type === 'languageDetector') {
      this.modules.languageDetector = module;
    }
    if (module.type === 'i18nFormat') {
      this.modules.i18nFormat = module;
    }
    if (module.type === 'postProcessor') {
      postProcessor.addPostProcessor(module);
    }
    if (module.type === 'formatter') {
      this.modules.formatter = module;
    }
    if (module.type === '3rdParty') {
      this.modules.external.push(module);
    }
    return this;
  }
  setResolvedLanguage(l) {
    if (!l || !this.languages) return;
    if (['cimode', 'dev'].indexOf(l) > -1) return;
    for (let li = 0; li < this.languages.length; li++) {
      const lngInLngs = this.languages[li];
      if (['cimode', 'dev'].indexOf(lngInLngs) > -1) continue;
      if (this.store.hasLanguageSomeTranslations(lngInLngs)) {
        this.resolvedLanguage = lngInLngs;
        break;
      }
    }
  }
  changeLanguage(lng, callback) {
    var _this2 = this;
    this.isLanguageChangingTo = lng;
    const deferred = defer();
    this.emit('languageChanging', lng);
    const setLngProps = l => {
      this.language = l;
      this.languages = this.services.languageUtils.toResolveHierarchy(l);
      this.resolvedLanguage = undefined;
      this.setResolvedLanguage(l);
    };
    const done = (err, l) => {
      if (l) {
        setLngProps(l);
        this.translator.changeLanguage(l);
        this.isLanguageChangingTo = undefined;
        this.emit('languageChanged', l);
        this.logger.log('languageChanged', l);
      } else {
        this.isLanguageChangingTo = undefined;
      }
      deferred.resolve(function () {
        return _this2.t(...arguments);
      });
      if (callback) callback(err, function () {
        return _this2.t(...arguments);
      });
    };
    const setLng = lngs => {
      if (!lng && !lngs && this.services.languageDetector) lngs = [];
      const l = isString(lngs) ? lngs : this.services.languageUtils.getBestMatchFromCodes(lngs);
      if (l) {
        if (!this.language) {
          setLngProps(l);
        }
        if (!this.translator.language) this.translator.changeLanguage(l);
        this.services.languageDetector?.cacheUserLanguage?.(l);
      }
      this.loadResources(l, err => {
        done(err, l);
      });
    };
    if (!lng && this.services.languageDetector && !this.services.languageDetector.async) {
      setLng(this.services.languageDetector.detect());
    } else if (!lng && this.services.languageDetector && this.services.languageDetector.async) {
      if (this.services.languageDetector.detect.length === 0) {
        this.services.languageDetector.detect().then(setLng);
      } else {
        this.services.languageDetector.detect(setLng);
      }
    } else {
      setLng(lng);
    }
    return deferred;
  }
  getFixedT(lng, ns, keyPrefix) {
    var _this3 = this;
    const fixedT = function (key, opts) {
      let options;
      if (typeof opts !== 'object') {
        for (var _len3 = arguments.length, rest = new Array(_len3 > 2 ? _len3 - 2 : 0), _key3 = 2; _key3 < _len3; _key3++) {
          rest[_key3 - 2] = arguments[_key3];
        }
        options = _this3.options.overloadTranslationOptionHandler([key, opts].concat(rest));
      } else {
        options = {
          ...opts
        };
      }
      options.lng = options.lng || fixedT.lng;
      options.lngs = options.lngs || fixedT.lngs;
      options.ns = options.ns || fixedT.ns;
      if (options.keyPrefix !== '') options.keyPrefix = options.keyPrefix || keyPrefix || fixedT.keyPrefix;
      const keySeparator = _this3.options.keySeparator || '.';
      let resultKey;
      if (options.keyPrefix && Array.isArray(key)) {
        resultKey = key.map(k => `${options.keyPrefix}${keySeparator}${k}`);
      } else {
        resultKey = options.keyPrefix ? `${options.keyPrefix}${keySeparator}${key}` : key;
      }
      return _this3.t(resultKey, options);
    };
    if (isString(lng)) {
      fixedT.lng = lng;
    } else {
      fixedT.lngs = lng;
    }
    fixedT.ns = ns;
    fixedT.keyPrefix = keyPrefix;
    return fixedT;
  }
  t() {
    for (var _len4 = arguments.length, args = new Array(_len4), _key4 = 0; _key4 < _len4; _key4++) {
      args[_key4] = arguments[_key4];
    }
    return this.translator?.translate(...args);
  }
  exists() {
    for (var _len5 = arguments.length, args = new Array(_len5), _key5 = 0; _key5 < _len5; _key5++) {
      args[_key5] = arguments[_key5];
    }
    return this.translator?.exists(...args);
  }
  setDefaultNamespace(ns) {
    this.options.defaultNS = ns;
  }
  hasLoadedNamespace(ns) {
    let options = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : {};
    if (!this.isInitialized) {
      this.logger.warn('hasLoadedNamespace: i18next was not initialized', this.languages);
      return false;
    }
    if (!this.languages || !this.languages.length) {
      this.logger.warn('hasLoadedNamespace: i18n.languages were undefined or empty', this.languages);
      return false;
    }
    const lng = options.lng || this.resolvedLanguage || this.languages[0];
    const fallbackLng = this.options ? this.options.fallbackLng : false;
    const lastLng = this.languages[this.languages.length - 1];
    if (lng.toLowerCase() === 'cimode') return true;
    const loadNotPending = (l, n) => {
      const loadState = this.services.backendConnector.state[`${l}|${n}`];
      return loadState === -1 || loadState === 0 || loadState === 2;
    };
    if (options.precheck) {
      const preResult = options.precheck(this, loadNotPending);
      if (preResult !== undefined) return preResult;
    }
    if (this.hasResourceBundle(lng, ns)) return true;
    if (!this.services.backendConnector.backend || this.options.resources && !this.options.partialBundledLanguages) return true;
    if (loadNotPending(lng, ns) && (!fallbackLng || loadNotPending(lastLng, ns))) return true;
    return false;
  }
  loadNamespaces(ns, callback) {
    const deferred = defer();
    if (!this.options.ns) {
      if (callback) callback();
      return Promise.resolve();
    }
    if (isString(ns)) ns = [ns];
    ns.forEach(n => {
      if (this.options.ns.indexOf(n) < 0) this.options.ns.push(n);
    });
    this.loadResources(err => {
      deferred.resolve();
      if (callback) callback(err);
    });
    return deferred;
  }
  loadLanguages(lngs, callback) {
    const deferred = defer();
    if (isString(lngs)) lngs = [lngs];
    const preloaded = this.options.preload || [];
    const newLngs = lngs.filter(lng => preloaded.indexOf(lng) < 0 && this.services.languageUtils.isSupportedCode(lng));
    if (!newLngs.length) {
      if (callback) callback();
      return Promise.resolve();
    }
    this.options.preload = preloaded.concat(newLngs);
    this.loadResources(err => {
      deferred.resolve();
      if (callback) callback(err);
    });
    return deferred;
  }
  dir(lng) {
    if (!lng) lng = this.resolvedLanguage || (this.languages?.length > 0 ? this.languages[0] : this.language);
    if (!lng) return 'rtl';
    const rtlLngs = ['ar', 'shu', 'sqr', 'ssh', 'xaa', 'yhd', 'yud', 'aao', 'abh', 'abv', 'acm', 'acq', 'acw', 'acx', 'acy', 'adf', 'ads', 'aeb', 'aec', 'afb', 'ajp', 'apc', 'apd', 'arb', 'arq', 'ars', 'ary', 'arz', 'auz', 'avl', 'ayh', 'ayl', 'ayn', 'ayp', 'bbz', 'pga', 'he', 'iw', 'ps', 'pbt', 'pbu', 'pst', 'prp', 'prd', 'ug', 'ur', 'ydd', 'yds', 'yih', 'ji', 'yi', 'hbo', 'men', 'xmn', 'fa', 'jpr', 'peo', 'pes', 'prs', 'dv', 'sam', 'ckb'];
    const languageUtils = this.services?.languageUtils || new LanguageUtil(get());
    return rtlLngs.indexOf(languageUtils.getLanguagePartFromCode(lng)) > -1 || lng.toLowerCase().indexOf('-arab') > 1 ? 'rtl' : 'ltr';
  }
  static createInstance() {
    let options = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : {};
    let callback = arguments.length > 1 ? arguments[1] : undefined;
    return new I18n(options, callback);
  }
  cloneInstance() {
    let options = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : {};
    let callback = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : noop;
    const forkResourceStore = options.forkResourceStore;
    if (forkResourceStore) delete options.forkResourceStore;
    const mergedOptions = {
      ...this.options,
      ...options,
      ...{
        isClone: true
      }
    };
    const clone = new I18n(mergedOptions);
    if (options.debug !== undefined || options.prefix !== undefined) {
      clone.logger = clone.logger.clone(options);
    }
    const membersToCopy = ['store', 'services', 'language'];
    membersToCopy.forEach(m => {
      clone[m] = this[m];
    });
    clone.services = {
      ...this.services
    };
    clone.services.utils = {
      hasLoadedNamespace: clone.hasLoadedNamespace.bind(clone)
    };
    if (forkResourceStore) {
      const clonedData = Object.keys(this.store.data).reduce((prev, l) => {
        prev[l] = {
          ...this.store.data[l]
        };
        return Object.keys(prev[l]).reduce((acc, n) => {
          acc[n] = {
            ...prev[l][n]
          };
          return acc;
        }, {});
      }, {});
      clone.store = new ResourceStore(clonedData, mergedOptions);
      clone.services.resourceStore = clone.store;
    }
    clone.translator = new Translator(clone.services, mergedOptions);
    clone.translator.on('*', function (event) {
      for (var _len6 = arguments.length, args = new Array(_len6 > 1 ? _len6 - 1 : 0), _key6 = 1; _key6 < _len6; _key6++) {
        args[_key6 - 1] = arguments[_key6];
      }
      clone.emit(event, ...args);
    });
    clone.init(mergedOptions, callback);
    clone.translator.options = mergedOptions;
    clone.translator.backendConnector.services.utils = {
      hasLoadedNamespace: clone.hasLoadedNamespace.bind(clone)
    };
    return clone;
  }
  toJSON() {
    return {
      options: this.options,
      store: this.store,
      language: this.language,
      languages: this.languages,
      resolvedLanguage: this.resolvedLanguage
    };
  }
}
const instance = I18n.createInstance();
instance.createInstance = I18n.createInstance;

const createInstance = instance.createInstance;
const dir = instance.dir;
const init = instance.init;
const loadResources = instance.loadResources;
const reloadResources = instance.reloadResources;
const use = instance.use;
const changeLanguage = instance.changeLanguage;
const getFixedT = instance.getFixedT;
const t = instance.t;
const exists = instance.exists;
const setDefaultNamespace = instance.setDefaultNamespace;
const hasLoadedNamespace = instance.hasLoadedNamespace;
const loadNamespaces = instance.loadNamespaces;
const loadLanguages = instance.loadLanguages;




/***/ }),

/***/ "./node_modules/react-i18next/dist/es/context.js":
/*!*******************************************************!*\
  !*** ./node_modules/react-i18next/dist/es/context.js ***!
  \*******************************************************/
/***/ (function(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   I18nContext: function() { return /* binding */ I18nContext; },
/* harmony export */   ReportNamespaces: function() { return /* binding */ ReportNamespaces; },
/* harmony export */   composeInitialProps: function() { return /* binding */ composeInitialProps; },
/* harmony export */   getDefaults: function() { return /* reexport safe */ _defaults_js__WEBPACK_IMPORTED_MODULE_1__.getDefaults; },
/* harmony export */   getI18n: function() { return /* reexport safe */ _i18nInstance_js__WEBPACK_IMPORTED_MODULE_2__.getI18n; },
/* harmony export */   getInitialProps: function() { return /* binding */ getInitialProps; },
/* harmony export */   setDefaults: function() { return /* reexport safe */ _defaults_js__WEBPACK_IMPORTED_MODULE_1__.setDefaults; },
/* harmony export */   setI18n: function() { return /* reexport safe */ _i18nInstance_js__WEBPACK_IMPORTED_MODULE_2__.setI18n; }
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var _defaults_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./defaults.js */ "./node_modules/react-i18next/dist/es/defaults.js");
/* harmony import */ var _i18nInstance_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./i18nInstance.js */ "./node_modules/react-i18next/dist/es/i18nInstance.js");





const I18nContext = (0,react__WEBPACK_IMPORTED_MODULE_0__.createContext)();
class ReportNamespaces {
  constructor() {
    this.usedNamespaces = {};
  }
  addUsedNamespaces(namespaces) {
    namespaces.forEach(ns => {
      if (!this.usedNamespaces[ns]) this.usedNamespaces[ns] = true;
    });
  }
  getUsedNamespaces() {
    return Object.keys(this.usedNamespaces);
  }
}
const composeInitialProps = ForComponent => async ctx => {
  const componentsInitialProps = (await ForComponent.getInitialProps?.(ctx)) ?? {};
  const i18nInitialProps = getInitialProps();
  return {
    ...componentsInitialProps,
    ...i18nInitialProps
  };
};
const getInitialProps = () => {
  const i18n = (0,_i18nInstance_js__WEBPACK_IMPORTED_MODULE_2__.getI18n)();
  const namespaces = i18n.reportNamespaces?.getUsedNamespaces() ?? [];
  const ret = {};
  const initialI18nStore = {};
  i18n.languages.forEach(l => {
    initialI18nStore[l] = {};
    namespaces.forEach(ns => {
      initialI18nStore[l][ns] = i18n.getResourceBundle(l, ns) || {};
    });
  });
  ret.initialI18nStore = initialI18nStore;
  ret.initialLanguage = i18n.language;
  return ret;
};

/***/ }),

/***/ "./node_modules/react-i18next/dist/es/defaults.js":
/*!********************************************************!*\
  !*** ./node_modules/react-i18next/dist/es/defaults.js ***!
  \********************************************************/
/***/ (function(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   getDefaults: function() { return /* binding */ getDefaults; },
/* harmony export */   setDefaults: function() { return /* binding */ setDefaults; }
/* harmony export */ });
/* harmony import */ var _unescape_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./unescape.js */ "./node_modules/react-i18next/dist/es/unescape.js");

let defaultOptions = {
  bindI18n: 'languageChanged',
  bindI18nStore: '',
  transEmptyNodeValue: '',
  transSupportBasicHtmlNodes: true,
  transWrapTextNodes: '',
  transKeepBasicHtmlNodesFor: ['br', 'strong', 'i', 'p'],
  useSuspense: true,
  unescape: _unescape_js__WEBPACK_IMPORTED_MODULE_0__.unescape
};
const setDefaults = (options = {}) => {
  defaultOptions = {
    ...defaultOptions,
    ...options
  };
};
const getDefaults = () => defaultOptions;

/***/ }),

/***/ "./node_modules/react-i18next/dist/es/i18nInstance.js":
/*!************************************************************!*\
  !*** ./node_modules/react-i18next/dist/es/i18nInstance.js ***!
  \************************************************************/
/***/ (function(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   getI18n: function() { return /* binding */ getI18n; },
/* harmony export */   setI18n: function() { return /* binding */ setI18n; }
/* harmony export */ });
let i18nInstance;
const setI18n = instance => {
  i18nInstance = instance;
};
const getI18n = () => i18nInstance;

/***/ }),

/***/ "./node_modules/react-i18next/dist/es/initReactI18next.js":
/*!****************************************************************!*\
  !*** ./node_modules/react-i18next/dist/es/initReactI18next.js ***!
  \****************************************************************/
/***/ (function(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   initReactI18next: function() { return /* binding */ initReactI18next; }
/* harmony export */ });
/* harmony import */ var _defaults_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./defaults.js */ "./node_modules/react-i18next/dist/es/defaults.js");
/* harmony import */ var _i18nInstance_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./i18nInstance.js */ "./node_modules/react-i18next/dist/es/i18nInstance.js");


const initReactI18next = {
  type: '3rdParty',
  init(instance) {
    (0,_defaults_js__WEBPACK_IMPORTED_MODULE_0__.setDefaults)(instance.options.react);
    (0,_i18nInstance_js__WEBPACK_IMPORTED_MODULE_1__.setI18n)(instance);
  }
};

/***/ }),

/***/ "./node_modules/react-i18next/dist/es/unescape.js":
/*!********************************************************!*\
  !*** ./node_modules/react-i18next/dist/es/unescape.js ***!
  \********************************************************/
/***/ (function(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   unescape: function() { return /* binding */ unescape; }
/* harmony export */ });
const matchHtmlEntity = /&(?:amp|#38|lt|#60|gt|#62|apos|#39|quot|#34|nbsp|#160|copy|#169|reg|#174|hellip|#8230|#x2F|#47);/g;
const htmlEntities = {
  '&amp;': '&',
  '&#38;': '&',
  '&lt;': '<',
  '&#60;': '<',
  '&gt;': '>',
  '&#62;': '>',
  '&apos;': "'",
  '&#39;': "'",
  '&quot;': '"',
  '&#34;': '"',
  '&nbsp;': ' ',
  '&#160;': ' ',
  '&copy;': '©',
  '&#169;': '©',
  '&reg;': '®',
  '&#174;': '®',
  '&hellip;': '…',
  '&#8230;': '…',
  '&#x2F;': '/',
  '&#47;': '/'
};
const unescapeHtmlEntity = m => htmlEntities[m];
const unescape = text => text.replace(matchHtmlEntity, unescapeHtmlEntity);

/***/ }),

/***/ "./node_modules/react-i18next/dist/es/useTranslation.js":
/*!**************************************************************!*\
  !*** ./node_modules/react-i18next/dist/es/useTranslation.js ***!
  \**************************************************************/
/***/ (function(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   useTranslation: function() { return /* binding */ useTranslation; }
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var _context_js__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./context.js */ "./node_modules/react-i18next/dist/es/context.js");
/* harmony import */ var _context_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./context.js */ "./node_modules/react-i18next/dist/es/defaults.js");
/* harmony import */ var _context_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ./context.js */ "./node_modules/react-i18next/dist/es/i18nInstance.js");
/* harmony import */ var _utils_js__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! ./utils.js */ "./node_modules/react-i18next/dist/es/utils.js");



const usePrevious = (value, ignore) => {
  const ref = (0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)();
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => {
    ref.current = ignore ? ref.current : value;
  }, [value, ignore]);
  return ref.current;
};
const alwaysNewT = (i18n, language, namespace, keyPrefix) => i18n.getFixedT(language, namespace, keyPrefix);
const useMemoizedT = (i18n, language, namespace, keyPrefix) => (0,react__WEBPACK_IMPORTED_MODULE_0__.useCallback)(alwaysNewT(i18n, language, namespace, keyPrefix), [i18n, language, namespace, keyPrefix]);
const useTranslation = (ns, props = {}) => {
  const {
    i18n: i18nFromProps
  } = props;
  const {
    i18n: i18nFromContext,
    defaultNS: defaultNSFromContext
  } = (0,react__WEBPACK_IMPORTED_MODULE_0__.useContext)(_context_js__WEBPACK_IMPORTED_MODULE_1__.I18nContext) || {};
  const i18n = i18nFromProps || i18nFromContext || (0,_context_js__WEBPACK_IMPORTED_MODULE_3__.getI18n)();
  if (i18n && !i18n.reportNamespaces) i18n.reportNamespaces = new _context_js__WEBPACK_IMPORTED_MODULE_1__.ReportNamespaces();
  if (!i18n) {
    (0,_utils_js__WEBPACK_IMPORTED_MODULE_4__.warnOnce)(i18n, 'NO_I18NEXT_INSTANCE', 'useTranslation: You will need to pass in an i18next instance by using initReactI18next');
    const notReadyT = (k, optsOrDefaultValue) => {
      if ((0,_utils_js__WEBPACK_IMPORTED_MODULE_4__.isString)(optsOrDefaultValue)) return optsOrDefaultValue;
      if ((0,_utils_js__WEBPACK_IMPORTED_MODULE_4__.isObject)(optsOrDefaultValue) && (0,_utils_js__WEBPACK_IMPORTED_MODULE_4__.isString)(optsOrDefaultValue.defaultValue)) return optsOrDefaultValue.defaultValue;
      return Array.isArray(k) ? k[k.length - 1] : k;
    };
    const retNotReady = [notReadyT, {}, false];
    retNotReady.t = notReadyT;
    retNotReady.i18n = {};
    retNotReady.ready = false;
    return retNotReady;
  }
  if (i18n.options.react?.wait) (0,_utils_js__WEBPACK_IMPORTED_MODULE_4__.warnOnce)(i18n, 'DEPRECATED_OPTION', 'useTranslation: It seems you are still using the old wait option, you may migrate to the new useSuspense behaviour.');
  const i18nOptions = {
    ...(0,_context_js__WEBPACK_IMPORTED_MODULE_2__.getDefaults)(),
    ...i18n.options.react,
    ...props
  };
  const {
    useSuspense,
    keyPrefix
  } = i18nOptions;
  let namespaces = ns || defaultNSFromContext || i18n.options?.defaultNS;
  namespaces = (0,_utils_js__WEBPACK_IMPORTED_MODULE_4__.isString)(namespaces) ? [namespaces] : namespaces || ['translation'];
  i18n.reportNamespaces.addUsedNamespaces?.(namespaces);
  const ready = (i18n.isInitialized || i18n.initializedStoreOnce) && namespaces.every(n => (0,_utils_js__WEBPACK_IMPORTED_MODULE_4__.hasLoadedNamespace)(n, i18n, i18nOptions));
  const memoGetT = useMemoizedT(i18n, props.lng || null, i18nOptions.nsMode === 'fallback' ? namespaces : namespaces[0], keyPrefix);
  const getT = () => memoGetT;
  const getNewT = () => alwaysNewT(i18n, props.lng || null, i18nOptions.nsMode === 'fallback' ? namespaces : namespaces[0], keyPrefix);
  const [t, setT] = (0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(getT);
  let joinedNS = namespaces.join();
  if (props.lng) joinedNS = `${props.lng}${joinedNS}`;
  const previousJoinedNS = usePrevious(joinedNS);
  const isMounted = (0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)(true);
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => {
    const {
      bindI18n,
      bindI18nStore
    } = i18nOptions;
    isMounted.current = true;
    if (!ready && !useSuspense) {
      if (props.lng) {
        (0,_utils_js__WEBPACK_IMPORTED_MODULE_4__.loadLanguages)(i18n, props.lng, namespaces, () => {
          if (isMounted.current) setT(getNewT);
        });
      } else {
        (0,_utils_js__WEBPACK_IMPORTED_MODULE_4__.loadNamespaces)(i18n, namespaces, () => {
          if (isMounted.current) setT(getNewT);
        });
      }
    }
    if (ready && previousJoinedNS && previousJoinedNS !== joinedNS && isMounted.current) {
      setT(getNewT);
    }
    const boundReset = () => {
      if (isMounted.current) setT(getNewT);
    };
    if (bindI18n) i18n?.on(bindI18n, boundReset);
    if (bindI18nStore) i18n?.store.on(bindI18nStore, boundReset);
    return () => {
      isMounted.current = false;
      if (i18n && bindI18n) bindI18n?.split(' ').forEach(e => i18n.off(e, boundReset));
      if (bindI18nStore && i18n) bindI18nStore.split(' ').forEach(e => i18n.store.off(e, boundReset));
    };
  }, [i18n, joinedNS]);
  (0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(() => {
    if (isMounted.current && ready) {
      setT(getT);
    }
  }, [i18n, keyPrefix, ready]);
  const ret = [t, i18n, ready];
  ret.t = t;
  ret.i18n = i18n;
  ret.ready = ready;
  if (ready) return ret;
  if (!ready && !useSuspense) return ret;
  throw new Promise(resolve => {
    if (props.lng) {
      (0,_utils_js__WEBPACK_IMPORTED_MODULE_4__.loadLanguages)(i18n, props.lng, namespaces, () => resolve());
    } else {
      (0,_utils_js__WEBPACK_IMPORTED_MODULE_4__.loadNamespaces)(i18n, namespaces, () => resolve());
    }
  });
};

/***/ }),

/***/ "./node_modules/react-i18next/dist/es/utils.js":
/*!*****************************************************!*\
  !*** ./node_modules/react-i18next/dist/es/utils.js ***!
  \*****************************************************/
/***/ (function(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   getDisplayName: function() { return /* binding */ getDisplayName; },
/* harmony export */   hasLoadedNamespace: function() { return /* binding */ hasLoadedNamespace; },
/* harmony export */   isObject: function() { return /* binding */ isObject; },
/* harmony export */   isString: function() { return /* binding */ isString; },
/* harmony export */   loadLanguages: function() { return /* binding */ loadLanguages; },
/* harmony export */   loadNamespaces: function() { return /* binding */ loadNamespaces; },
/* harmony export */   warn: function() { return /* binding */ warn; },
/* harmony export */   warnOnce: function() { return /* binding */ warnOnce; }
/* harmony export */ });
const warn = (i18n, code, msg, rest) => {
  const args = [msg, {
    code,
    ...(rest || {})
  }];
  if (i18n?.services?.logger?.forward) {
    return i18n.services.logger.forward(args, 'warn', 'react-i18next::', true);
  }
  if (isString(args[0])) args[0] = `react-i18next:: ${args[0]}`;
  if (i18n?.services?.logger?.warn) {
    i18n.services.logger.warn(...args);
  } else if (console?.warn) {
    console.warn(...args);
  }
};
const alreadyWarned = {};
const warnOnce = (i18n, code, msg, rest) => {
  if (isString(msg) && alreadyWarned[msg]) return;
  if (isString(msg)) alreadyWarned[msg] = new Date();
  warn(i18n, code, msg, rest);
};
const loadedClb = (i18n, cb) => () => {
  if (i18n.isInitialized) {
    cb();
  } else {
    const initialized = () => {
      setTimeout(() => {
        i18n.off('initialized', initialized);
      }, 0);
      cb();
    };
    i18n.on('initialized', initialized);
  }
};
const loadNamespaces = (i18n, ns, cb) => {
  i18n.loadNamespaces(ns, loadedClb(i18n, cb));
};
const loadLanguages = (i18n, lng, ns, cb) => {
  if (isString(ns)) ns = [ns];
  if (i18n.options.preload && i18n.options.preload.indexOf(lng) > -1) return loadNamespaces(i18n, ns, cb);
  ns.forEach(n => {
    if (i18n.options.ns.indexOf(n) < 0) i18n.options.ns.push(n);
  });
  i18n.loadLanguages(lng, loadedClb(i18n, cb));
};
const hasLoadedNamespace = (ns, i18n, options = {}) => {
  if (!i18n.languages || !i18n.languages.length) {
    warnOnce(i18n, 'NO_LANGUAGES', 'i18n.languages were undefined or empty', {
      languages: i18n.languages
    });
    return true;
  }
  return i18n.hasLoadedNamespace(ns, {
    lng: options.lng,
    precheck: (i18nInstance, loadNotPending) => {
      if (options.bindI18n && options.bindI18n.indexOf('languageChanging') > -1 && i18nInstance.services.backendConnector.backend && i18nInstance.isLanguageChangingTo && !loadNotPending(i18nInstance.isLanguageChangingTo, ns)) return false;
    }
  });
};
const getDisplayName = Component => Component.displayName || Component.name || (isString(Component) && Component.length > 0 ? Component : 'Unknown');
const isString = obj => typeof obj === 'string';
const isObject = obj => typeof obj === 'object' && obj !== null;

/***/ }),

/***/ "./node_modules/react-toastify/dist/index.mjs":
/*!****************************************************!*\
  !*** ./node_modules/react-toastify/dist/index.mjs ***!
  \****************************************************/
/***/ (function(__unused_webpack___webpack_module__, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   Bounce: function() { return /* binding */ Q; },
/* harmony export */   Flip: function() { return /* binding */ de; },
/* harmony export */   Icons: function() { return /* binding */ X; },
/* harmony export */   Slide: function() { return /* binding */ le; },
/* harmony export */   ToastContainer: function() { return /* binding */ _e; },
/* harmony export */   Zoom: function() { return /* binding */ ue; },
/* harmony export */   collapseToast: function() { return /* binding */ g; },
/* harmony export */   cssTransition: function() { return /* binding */ _; },
/* harmony export */   toast: function() { return /* binding */ W; }
/* harmony export */ });
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var clsx__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! clsx */ "./node_modules/clsx/dist/clsx.mjs");
"use client";
const l=e=>typeof e==`number`&&!isNaN(e),u=e=>typeof e==`string`,d=e=>typeof e==`function`,f=e=>u(e)||l(e),p=e=>u(e)||d(e)?e:null,m=(e,t)=>e===!1||l(e)&&e>0?e:t,h=e=>(0,react__WEBPACK_IMPORTED_MODULE_0__.isValidElement)(e)||u(e)||d(e)||l(e);function g(e,t,n=300){let{scrollHeight:r,style:i}=e;requestAnimationFrame(()=>{i.minHeight=`initial`,i.height=r+`px`,i.transition=`all ${n}ms`,requestAnimationFrame(()=>{i.height=`0`,i.padding=`0`,i.margin=`0`,setTimeout(t,n)})})}function _({enter:t,exit:n,appendPosition:o=!1,collapse:s=!0,collapseDuration:c=300}){return function({children:l,position:u,preventExitTransition:d,done:f,nodeRef:p,isIn:m,playToast:h}){let _=o?`${t}--${u}`:t,v=o?`${n}--${u}`:n,y=(0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)(0);return (0,react__WEBPACK_IMPORTED_MODULE_0__.useLayoutEffect)(()=>{let e=p.current,t=_.split(` `),n=r=>{r.target===p.current&&(h(),e.removeEventListener(`animationend`,n),e.removeEventListener(`animationcancel`,n),y.current===0&&r.type!==`animationcancel`&&e.classList.remove(...t))};e.classList.add(...t),e.addEventListener(`animationend`,n),e.addEventListener(`animationcancel`,n)},[]),(0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(()=>{let e=p.current,t=()=>{e.removeEventListener(`animationend`,t),s?g(e,f,c):f()};m||(d?t():(y.current=1,e.className+=` ${v}`,e.addEventListener(`animationend`,t)))},[m]),/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(react__WEBPACK_IMPORTED_MODULE_0__.Fragment,null,l)}}function v(e,t){return{content:y(e.content,e.props),containerId:e.props.containerId,id:e.props.toastId,theme:e.props.theme,type:e.props.type,data:e.props.data||{},isLoading:e.props.isLoading,icon:e.props.icon,reason:e.removalReason,status:t}}function y(e,r,i=!1){return (0,react__WEBPACK_IMPORTED_MODULE_0__.isValidElement)(e)&&!u(e.type)?(0,react__WEBPACK_IMPORTED_MODULE_0__.cloneElement)(e,{closeToast:r.closeToast,toastProps:r,data:r.data,isPaused:i}):d(e)?e({closeToast:r.closeToast,toastProps:r,data:r.data,isPaused:i}):e}function b({closeToast:t,theme:n,ariaLabel:r=`close`}){return/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(`button`,{className:`Toastify__close-button Toastify__close-button--${n}`,type:`button`,onClick:e=>{e.stopPropagation(),t(!0)},"aria-label":r},/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(`svg`,{"aria-hidden":`true`,viewBox:`0 0 14 16`},/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(`path`,{fillRule:`evenodd`,d:`M7.71 8.23l3.75 3.75-1.48 1.48-3.75-3.75-3.75 3.75L1 11.98l3.75-3.75L1 4.48 2.48 3l3.75 3.75L9.98 3l1.48 1.48-3.75 3.75z`})))}function x({delay:t,isRunning:n,closeToast:r,type:i=`default`,hide:a,className:o,controlledProgress:s,progress:l,rtl:u,isIn:f,theme:p}){let m=a||s&&l===0,h={animationDuration:`${t}ms`,animationPlayState:n?`running`:`paused`};s&&(h.transform=`scaleX(${l})`);let g=(0,clsx__WEBPACK_IMPORTED_MODULE_1__["default"])(`Toastify__progress-bar`,s?`Toastify__progress-bar--controlled`:`Toastify__progress-bar--animated`,`Toastify__progress-bar-theme--${p}`,`Toastify__progress-bar--${i}`,{"Toastify__progress-bar--rtl":u}),_=d(o)?o({rtl:u,type:i,defaultClassName:g}):(0,clsx__WEBPACK_IMPORTED_MODULE_1__["default"])(g,o),v={[s&&l>=1?`onTransitionEnd`:`onAnimationEnd`]:s&&l<1?null:()=>{f&&r()}};return/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(`div`,{className:`Toastify__progress-bar--wrp`,"data-hidden":m},/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(`div`,{className:`Toastify__progress-bar--bg Toastify__progress-bar-theme--${p} Toastify__progress-bar--${i}`}),/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(`div`,{role:`progressbar`,"aria-hidden":m?`true`:`false`,"aria-label":`notification timer`,"aria-valuenow":s?Math.round(l*100):void 0,"aria-valuemin":0,"aria-valuemax":100,className:_,style:h,...v}))}let S=1;const C=()=>`${S++}`;function w(e,t,n){let r=1,i=0,a=[],o=[],s=t,c=/* @__PURE__ */ new Map,u=/* @__PURE__ */ new Set,d=e=>(u.add(e),()=>u.delete(e)),f=()=>{o=Array.from(c.values()),u.forEach(e=>e())},g=({containerId:t,toastId:n,updateId:r})=>{let i=t?t!==e:e!==1,a=c.has(n)&&r==null;return i||a},_=(e,t)=>{c.forEach(n=>{var r;t!=null&&t!==n.props.toastId||(r=n.toggle)==null||r.call(n,e)})},y=e=>{var t,r;e.isActive&&((t=e.props)==null||(r=t.onClose)==null||r.call(t,e.removalReason),e.isActive=!1,n(v(e,`removed`)))},b=e=>{if(e==null)c.forEach(y);else{let t=c.get(e);t&&y(t)}f()},x=()=>{i-=a.length,a=[]},S=e=>{var t,r;let{toastId:i,updateId:a}=e.props,o=a==null;e.staleId&&c.delete(e.staleId),e.isActive=!0,c.set(i,e),f(),n(v(e,o?`added`:`updated`)),o&&((t=(r=e.props).onOpen)==null||t.call(r))};return{id:e,props:s,observe:d,toggle:_,removeToast:b,toasts:c,clearQueue:x,buildToast:(e,t)=>{if(g(t))return;let{toastId:n,updateId:o,data:u,staleId:d,delay:_}=t,v=o==null;v&&i++;let y={...s,style:s.toastStyle,key:r++,...Object.fromEntries(Object.entries(t).filter(([e,t])=>t!=null)),toastId:n,updateId:o,data:u,isIn:!1,className:p(t.className||s.toastClassName),progressClassName:p(t.progressClassName||s.progressClassName),autoClose:!t.isLoading&&m(t.autoClose,s.autoClose),closeToast(e){let t=c.get(n);t&&(t.removalReason=e,b(n))},deleteToast(){c.get(n)!=null&&(c.delete(n),i--,i<0&&(i=0),a.length>0?S(a.shift()):f())}};y.closeButton=s.closeButton,t.closeButton===!1||h(t.closeButton)?y.closeButton=t.closeButton:t.closeButton===!0&&(y.closeButton=!h(s.closeButton)||s.closeButton);let x={content:e,props:y,staleId:d};s.limit&&s.limit>0&&i>s.limit&&v?a.push(x):l(_)?setTimeout(()=>{S(x)},_):S(x)},setProps(e){s=e},setToggle:(e,t)=>{let n=c.get(e);n&&(n.toggle=t)},isToastActive:e=>{var t;return(t=c.get(e))==null?void 0:t.isActive},getSnapshot:()=>o}}const T=/* @__PURE__ */ new Map;let E=[];const D=/* @__PURE__ */ new Set,O=e=>D.forEach(t=>t(e)),k=()=>T.size>0;function A(){E.forEach(e=>F(e.content,e.options)),E=[]}const j=(e,{containerId:t})=>{var n;return(n=T.get(t||1))==null?void 0:n.toasts.get(e)};function M(e,t){var n;if(t)return!!((n=T.get(t))!=null&&n.isToastActive(e));let r=!1;return T.forEach(t=>{t.isToastActive(e)&&(r=!0)}),r}function N(e){if(!k())E=E.filter(t=>e!=null&&t.options.toastId!==e);else if(e==null||f(e))T.forEach(t=>{t.removeToast(e)});else if(e&&(`containerId`in e||`id`in e)){let t=T.get(e.containerId);t?t.removeToast(e.id):T.forEach(t=>{t.removeToast(e.id)})}}const P=(e={})=>{T.forEach(t=>{t.props.limit&&(!e.containerId||t.id===e.containerId)&&t.clearQueue()})};function F(e,t){h(e)&&(k()||E.push({content:e,options:t}),T.forEach(n=>{n.buildToast(e,t)}))}function I(e){var t;(t=T.get(e.containerId||1))==null||t.setToggle(e.id,e.fn)}function L(e,t){T.forEach(n=>{t!=null&&t!=null&&t.containerId&&(t==null?void 0:t.containerId)!==n.id||n.toggle(e,t==null?void 0:t.id)})}function R(e){let t=e.containerId||1;return{subscribe(n){let r=w(t,e,O);T.set(t,r);let i=r.observe(n);return A(),()=>{i(),T.delete(t)}},setProps(e){var n;(n=T.get(t))==null||n.setProps(e)},getSnapshot(){var e;return(e=T.get(t))==null?void 0:e.getSnapshot()}}}function z(e){return D.add(e),()=>{D.delete(e)}}function B(e){return e&&(u(e.toastId)||l(e.toastId))?e.toastId:C()}function V(e,t){return F(e,t),t.toastId}function H(e,t){return{...t,type:t&&t.type||e,toastId:B(t)}}function U(e){return(t,n)=>V(t,H(e,n))}function W(e,t){return V(e,H(`default`,t))}W.loading=(e,t)=>V(e,H(`default`,{isLoading:!0,autoClose:!1,closeOnClick:!1,closeButton:!1,draggable:!1,...t}));function G(e,{pending:t,error:n,success:r},i){let a;t&&(a=u(t)?W.loading(t,i):W.loading(t.render,{...i,...t}));let o={isLoading:null,autoClose:null,closeOnClick:null,closeButton:null,draggable:null},s=(e,t,n)=>{if(t==null){W.dismiss(a);return}let r={type:e,...o,...i,data:n},s=u(t)?{render:t}:t;return a?W.update(a,{...r,...s}):W(s.render,{...r,...s}),n},c=d(e)?e():e;return c.then(e=>s(`success`,r,e)).catch(e=>s(`error`,n,e)),c}W.promise=G,W.success=U(`success`),W.info=U(`info`),W.error=U(`error`),W.warning=U(`warning`),W.warn=W.warning,W.dark=(e,t)=>V(e,H(`default`,{theme:`dark`,...t}));function K(e){N(e)}W.dismiss=K,W.clearWaitingQueue=P,W.isActive=M,W.update=(e,t={})=>{let n=j(e,t);if(n){let{props:r,content:i}=n,a={delay:100,...r,...t,toastId:t.toastId||e,updateId:C()};a.toastId!==e&&(a.staleId=e);let o=a.render||i;delete a.render,V(o,a)}},W.done=e=>{W.update(e,{progress:1})},W.onChange=z,W.play=e=>L(!0,e),W.pause=e=>L(!1,e);function q(e){var t;let{subscribe:n,getSnapshot:r,setProps:i}=(0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)(R(e)).current;i(e);let o=(t=(0,react__WEBPACK_IMPORTED_MODULE_0__.useSyncExternalStore)(n,r,r))==null?void 0:t.slice();function c(t){if(!o)return[];let n=/* @__PURE__ */ new Map;return e.newestOnTop&&o.reverse(),o.forEach(e=>{let{position:t}=e.props;n.has(t)||n.set(t,[]),n.get(t).push(e)}),Array.from(n,e=>t(e[0],e[1]))}return{getToastToRender:c,isToastActive:M,count:o==null?void 0:o.length}}function ee(e){let[t,n]=(0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(!1),[i,s]=(0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(!1),c=(0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)(null),l=(0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)({start:0,delta:0,removalDistance:0,canCloseOnClick:!0,canDrag:!1,didMove:!1}).current,{autoClose:u,pauseOnHover:d,closeToast:f,onClick:p,closeOnClick:m}=e;I({id:e.toastId,containerId:e.containerId,fn:n}),(0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(()=>{if(e.pauseOnFocusLoss)return h(),()=>{g()}},[e.pauseOnFocusLoss]);function h(){document.hasFocus()||b(),window.addEventListener(`focus`,y),window.addEventListener(`blur`,b)}function g(){window.removeEventListener(`focus`,y),window.removeEventListener(`blur`,b)}function _(t){if(e.draggable===!0||e.draggable===t.pointerType){x();let n=c.current;l.canCloseOnClick=!0,l.canDrag=!0,n.style.transition=`none`,e.draggableDirection===`x`?(l.start=t.clientX,l.removalDistance=n.offsetWidth*(e.draggablePercent/100)):(l.start=t.clientY,l.removalDistance=n.offsetHeight*(e.draggablePercent===80?e.draggablePercent*1.5:e.draggablePercent)/100)}}function v(t){let{top:n,bottom:r,left:i,right:a}=c.current.getBoundingClientRect();t.pointerType===`mouse`&&e.pauseOnHover&&t.clientX>=i&&t.clientX<=a&&t.clientY>=n&&t.clientY<=r?b():y()}function y(){n(!0)}function b(){n(!1)}function x(){l.didMove=!1,document.addEventListener(`pointermove`,C),document.addEventListener(`pointerup`,w)}function S(){document.removeEventListener(`pointermove`,C),document.removeEventListener(`pointerup`,w)}function C(n){let r=c.current;if(l.canDrag&&r){l.didMove=!0,t&&b(),e.draggableDirection===`x`?l.delta=n.clientX-l.start:l.delta=n.clientY-l.start,l.start!==n.clientX&&(l.canCloseOnClick=!1);let i=e.draggableDirection===`x`?`${l.delta}px, var(--y)`:`0, calc(${l.delta}px + var(--y))`;r.style.transform=`translate3d(${i},0)`,r.style.opacity=`${1-Math.abs(l.delta/l.removalDistance)}`}}function w(){S();let t=c.current;if(l.canDrag&&l.didMove&&t){if(l.canDrag=!1,Math.abs(l.delta)>l.removalDistance){s(!0),e.closeToast(!0),e.collapseAll();return}t.style.transition=`transform 0.2s, opacity 0.2s`,t.style.removeProperty(`transform`),t.style.removeProperty(`opacity`)}}let T={onPointerDown:_,onPointerUp:v};return u&&d&&(T.onMouseEnter=b,e.stacked||(T.onMouseLeave=y)),m&&(T.onClick=e=>{p&&p(e),l.canCloseOnClick&&f(!0)}),{playToast:y,pauseToast:b,isRunning:t,preventExitTransition:i,toastRef:c,eventHandlers:T}}const J=typeof window<`u`?react__WEBPACK_IMPORTED_MODULE_0__.useLayoutEffect:react__WEBPACK_IMPORTED_MODULE_0__.useEffect,Y=({theme:t,type:n,isLoading:r,...i})=>/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(`svg`,{viewBox:`0 0 24 24`,width:`100%`,height:`100%`,fill:t===`colored`?`currentColor`:`var(--toastify-icon-color-${n})`,...i});function te(t){return/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(Y,t,/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(`path`,{d:`M23.32 17.191L15.438 2.184C14.728.833 13.416 0 11.996 0c-1.42 0-2.733.833-3.443 2.184L.533 17.448a4.744 4.744 0 000 4.368C1.243 23.167 2.555 24 3.975 24h16.05C22.22 24 24 22.044 24 19.632c0-.904-.251-1.746-.68-2.44zm-9.622 1.46c0 1.033-.724 1.823-1.698 1.823s-1.698-.79-1.698-1.822v-.043c0-1.028.724-1.822 1.698-1.822s1.698.79 1.698 1.822v.043zm.039-12.285l-.84 8.06c-.057.581-.408.943-.897.943-.49 0-.84-.367-.896-.942l-.84-8.065c-.057-.624.25-1.095.779-1.095h1.91c.528.005.84.476.784 1.1z`}))}function ne(t){return/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(Y,t,/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(`path`,{d:`M12 0a12 12 0 1012 12A12.013 12.013 0 0012 0zm.25 5a1.5 1.5 0 11-1.5 1.5 1.5 1.5 0 011.5-1.5zm2.25 13.5h-4a1 1 0 010-2h.75a.25.25 0 00.25-.25v-4.5a.25.25 0 00-.25-.25h-.75a1 1 0 010-2h1a2 2 0 012 2v4.75a.25.25 0 00.25.25h.75a1 1 0 110 2z`}))}function re(t){return/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(Y,t,/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(`path`,{d:`M12 0a12 12 0 1012 12A12.014 12.014 0 0012 0zm6.927 8.2l-6.845 9.289a1.011 1.011 0 01-1.43.188l-4.888-3.908a1 1 0 111.25-1.562l4.076 3.261 6.227-8.451a1 1 0 111.61 1.183z`}))}function ie(t){return/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(Y,t,/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(`path`,{d:`M11.983 0a12.206 12.206 0 00-8.51 3.653A11.8 11.8 0 000 12.207 11.779 11.779 0 0011.8 24h.214A12.111 12.111 0 0024 11.791 11.766 11.766 0 0011.983 0zM10.5 16.542a1.476 1.476 0 011.449-1.53h.027a1.527 1.527 0 011.523 1.47 1.475 1.475 0 01-1.449 1.53h-.027a1.529 1.529 0 01-1.523-1.47zM11 12.5v-6a1 1 0 012 0v6a1 1 0 11-2 0z`}))}function ae(){return/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(`div`,{className:`Toastify__spinner`})}const X={info:ne,warning:te,success:re,error:ie,spinner:ae},oe=e=>e in X;function se({theme:e,type:r,isLoading:i,icon:a}){let o=null,s={theme:e,type:r};return a===!1||(d(a)?o=a({...s,isLoading:i}):(0,react__WEBPACK_IMPORTED_MODULE_0__.isValidElement)(a)?o=(0,react__WEBPACK_IMPORTED_MODULE_0__.cloneElement)(a,s):i?o=X.spinner():oe(r)&&(o=X[r](s))),o}const Z=(e,t=!1)=>({enter:`Toastify--animate Toastify__${e}-enter`,exit:`Toastify--animate Toastify__${e}-exit`,appendPosition:t}),ce=({children:t,isIn:n,done:a,playToast:o})=>((0,react__WEBPACK_IMPORTED_MODULE_0__.useLayoutEffect)(()=>{o()},[]),(0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(()=>{n||a()},[n]),/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(react__WEBPACK_IMPORTED_MODULE_0__.Fragment,null,t)),Q=_(Z(`bounce`,!0)),le=_(Z(`slide`,!0)),ue=_(Z(`zoom`)),de=_(Z(`flip`)),fe=r=>{let{isRunning:i,preventExitTransition:a,toastRef:o,eventHandlers:s,playToast:l}=ee(r),{closeButton:u,children:f,autoClose:p,onClick:m,type:h,hideProgressBar:g,closeToast:_,transition:v,position:S,className:C,style:w,progressClassName:T,updateId:E,role:D,progress:O,rtl:k,toastId:A,deleteToast:j,isIn:M,isLoading:N,closeOnClick:P,theme:F,ariaLabel:I}=r,L=(0,clsx__WEBPACK_IMPORTED_MODULE_1__["default"])(`Toastify__toast`,`Toastify__toast-theme--${F}`,`Toastify__toast--${h}`,{"Toastify__toast--rtl":k},{"Toastify__toast--close-on-click":P}),R=d(C)?C({rtl:k,position:S,type:h,defaultClassName:L}):(0,clsx__WEBPACK_IMPORTED_MODULE_1__["default"])(L,C),z=se(r),B=v||ce,V=!!O||!p,H={closeToast:_,type:h,theme:F},U=null;return u===!1||(U=d(u)?u(H):(0,react__WEBPACK_IMPORTED_MODULE_0__.isValidElement)(u)?(0,react__WEBPACK_IMPORTED_MODULE_0__.cloneElement)(u,H):b(H)),/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(B,{isIn:M,done:j,position:S,preventExitTransition:a,nodeRef:o,playToast:l},/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(`div`,{id:A,tabIndex:0,onClick:m,"data-in":M,className:R,...s,style:w,ref:o,...M&&{role:D,"aria-label":I}},z!=null&&/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(`div`,{className:(0,clsx__WEBPACK_IMPORTED_MODULE_1__["default"])(`Toastify__toast-icon`,{"Toastify--animate-icon Toastify__zoom-enter":!N})},z),y(f,r,!i),U,!r.customProgressBar&&/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(x,{...E&&!V?{key:`p-${E}`}:{},rtl:k,theme:F,delay:p,isRunning:i,isIn:M,closeToast:_,hide:g,type:h,className:T,controlledProgress:V,progress:O||0})))},pe={position:`top-right`,transition:Q,autoClose:5e3,closeButton:!0,pauseOnHover:!0,pauseOnFocusLoss:!0,draggable:`touch`,draggablePercent:80,draggableDirection:`x`,role:`alert`,theme:`light`,"aria-label":`Notifications Alt+T`,hotKeys:e=>e.altKey&&e.code===`KeyT`};function me(t){let n={...pe,...t},i=t.stacked,[s,l]=(0,react__WEBPACK_IMPORTED_MODULE_0__.useState)(!0),u=(0,react__WEBPACK_IMPORTED_MODULE_0__.useRef)(null),{getToastToRender:f,isToastActive:m,count:h}=q(n),{className:g,style:_,rtl:v,containerId:y,hotKeys:b}=n;function x(e){let t=(0,clsx__WEBPACK_IMPORTED_MODULE_1__["default"])(`Toastify__toast-container`,`Toastify__toast-container--${e}`,{"Toastify__toast-container--rtl":v});return d(g)?g({position:e,rtl:v,defaultClassName:t}):(0,clsx__WEBPACK_IMPORTED_MODULE_1__["default"])(t,p(g))}function S(){i&&(l(!0),W.play())}return J(()=>{if(i){var e;let t=u.current.querySelectorAll(`[data-in="true"]`),r=(e=n.position)==null?void 0:e.includes(`top`),i=0,a=0;Array.from(t).reverse().forEach((e,t)=>{let n=e;n.classList.add(`Toastify__toast--stacked`),t>0&&(n.dataset.collapsed=`${s}`),n.dataset.pos||(n.dataset.pos=r?`top`:`bot`);let o=i*(s?.2:1)+(s?0:12*t),c=Math.max(.5,1-(s?a:0));n.style.setProperty(`--y`,`${r?o:o*-1}px`),n.style.setProperty(`--g`,`12`),n.style.setProperty(`--s`,`${c}`),i+=n.offsetHeight,a+=.025})}},[s,h,i]),(0,react__WEBPACK_IMPORTED_MODULE_0__.useEffect)(()=>{function e(e){let t=u.current;if(b(e)){var n;t==null||(n=t.querySelector(`[tabIndex="0"]`))==null||n.focus(),l(!1),W.pause()}e.key===`Escape`&&(document.activeElement===t||t!=null&&t.contains(document.activeElement))&&(l(!0),W.play())}return document.addEventListener(`keydown`,e),()=>{document.removeEventListener(`keydown`,e)}},[b]),/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(`section`,{ref:u,className:`Toastify`,id:y,onMouseEnter:()=>{i&&(l(!1),W.pause())},onMouseLeave:S,"aria-live":`polite`,"aria-atomic":`false`,"aria-relevant":`additions text`,"aria-label":n[`aria-label`]},f((t,n)=>{let r=n.length?{..._}:{..._,pointerEvents:`none`};return/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(`div`,{tabIndex:-1,className:x(t),"data-stacked":i,style:r,key:`c-${t}`},n.map(({content:t,props:n})=>/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(fe,{...n,stacked:i,collapseAll:S,isIn:m(n.toastId,n.containerId),key:`t-${n.key}`},t)))}))}var he=`:root {
  --toastify-color-light: #fff;
  --toastify-color-dark: #121212;
  --toastify-color-info: #3498db;
  --toastify-color-success: #07bc0c;
  --toastify-color-warning: #f1c40f;
  --toastify-color-error: hsl(6, 78%, 57%);
  --toastify-color-transparent: rgba(255, 255, 255, 0.7);

  --toastify-icon-color-info: var(--toastify-color-info);
  --toastify-icon-color-success: var(--toastify-color-success);
  --toastify-icon-color-warning: var(--toastify-color-warning);
  --toastify-icon-color-error: var(--toastify-color-error);

  --toastify-container-width: fit-content;
  --toastify-toast-width: 320px;
  --toastify-toast-offset: 16px;
  --toastify-toast-top: max(var(--toastify-toast-offset), env(safe-area-inset-top));
  --toastify-toast-right: max(var(--toastify-toast-offset), env(safe-area-inset-right));
  --toastify-toast-left: max(var(--toastify-toast-offset), env(safe-area-inset-left));
  --toastify-toast-bottom: max(var(--toastify-toast-offset), env(safe-area-inset-bottom));
  --toastify-toast-background: #fff;
  --toastify-toast-padding: 14px;
  --toastify-toast-min-height: 64px;
  --toastify-toast-max-height: 800px;
  --toastify-toast-bd-radius: 6px;
  --toastify-toast-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
  --toastify-font-family: sans-serif;
  --toastify-z-index: 9999;
  --toastify-text-color-light: #757575;
  --toastify-text-color-dark: #fff;

  /* Used only for colored theme */
  --toastify-text-color-info: #fff;
  --toastify-text-color-success: #fff;
  --toastify-text-color-warning: #fff;
  --toastify-text-color-error: #fff;

  --toastify-spinner-color: #616161;
  --toastify-spinner-color-empty-area: #e0e0e0;
  --toastify-color-progress-light: linear-gradient(to right, #4cd964, #5ac8fa, #007aff, #34aadc, #5856d6, #ff2d55);
  --toastify-color-progress-dark: #bb86fc;
  --toastify-color-progress-info: var(--toastify-color-info);
  --toastify-color-progress-success: var(--toastify-color-success);
  --toastify-color-progress-warning: var(--toastify-color-warning);
  --toastify-color-progress-error: var(--toastify-color-error);
  /* used to control the opacity of the progress trail */
  --toastify-color-progress-bgo: 0.2;
}

.Toastify__toast-container {
  z-index: var(--toastify-z-index);
  -webkit-transform: translate3d(0, 0, var(--toastify-z-index));
  position: fixed;
  width: var(--toastify-container-width);
  box-sizing: border-box;
  color: #fff;
  display: flex;
  flex-direction: column;
}

.Toastify__toast-container--top-left {
  top: var(--toastify-toast-top);
  left: var(--toastify-toast-left);
}
.Toastify__toast-container--top-center {
  top: var(--toastify-toast-top);
  left: 50%;
  transform: translateX(-50%);
  align-items: center;
}
.Toastify__toast-container--top-right {
  top: var(--toastify-toast-top);
  right: var(--toastify-toast-right);
  align-items: end;
}
.Toastify__toast-container--bottom-left {
  bottom: var(--toastify-toast-bottom);
  left: var(--toastify-toast-left);
}
.Toastify__toast-container--bottom-center {
  bottom: var(--toastify-toast-bottom);
  left: 50%;
  transform: translateX(-50%);
  align-items: center;
}
.Toastify__toast-container--bottom-right {
  bottom: var(--toastify-toast-bottom);
  right: var(--toastify-toast-right);
  align-items: end;
}

.Toastify__toast {
  --y: 0px;
  position: relative;
  touch-action: none;
  width: var(--toastify-toast-width);
  min-height: var(--toastify-toast-min-height);
  box-sizing: border-box;
  margin-bottom: 1rem;
  padding: var(--toastify-toast-padding);
  border-radius: var(--toastify-toast-bd-radius);
  box-shadow: var(--toastify-toast-shadow);
  max-height: var(--toastify-toast-max-height);
  font-family: var(--toastify-font-family);
  /* webkit only issue #791 */
  z-index: 0;
  /* inner swag */
  display: flex;
  flex: 1 auto;
  align-items: center;
  word-break: break-word;
}

@media only screen and (max-width: 480px) {
  .Toastify__toast-container {
    width: 100vw;
    left: env(safe-area-inset-left);
    margin: 0;
  }
  .Toastify__toast-container--top-left,
  .Toastify__toast-container--top-center,
  .Toastify__toast-container--top-right {
    top: env(safe-area-inset-top);
    transform: translateX(0);
  }
  .Toastify__toast-container--bottom-left,
  .Toastify__toast-container--bottom-center,
  .Toastify__toast-container--bottom-right {
    bottom: env(safe-area-inset-bottom);
    transform: translateX(0);
  }
  .Toastify__toast-container--rtl {
    right: env(safe-area-inset-right);
    left: initial;
  }
  .Toastify__toast {
    --toastify-toast-width: 100%;
    margin-bottom: 0;
    border-radius: 0;
  }
}

.Toastify__toast-container[data-stacked='true'] {
  width: var(--toastify-toast-width);
}

@media only screen and (max-width: 480px) {
  .Toastify__toast-container[data-stacked='true'] {
    width: 100vw;
  }
}

.Toastify__toast--stacked {
  position: absolute;
  width: 100%;
  transform: translate3d(0, var(--y), 0) scale(var(--s));
  transition: transform 0.3s;
}

.Toastify__toast--stacked[data-collapsed] .Toastify__toast-body,
.Toastify__toast--stacked[data-collapsed] .Toastify__close-button {
  transition: opacity 0.1s;
}

.Toastify__toast--stacked[data-collapsed='false'] {
  overflow: visible;
}

.Toastify__toast--stacked[data-collapsed='true']:not(:last-child) > * {
  opacity: 0;
}

.Toastify__toast--stacked:after {
  content: '';
  position: absolute;
  left: 0;
  right: 0;
  height: calc(var(--g) * 1px);
  bottom: 100%;
}

.Toastify__toast--stacked[data-pos='top'] {
  top: 0;
}

.Toastify__toast--stacked[data-pos='bot'] {
  bottom: 0;
}

.Toastify__toast--stacked[data-pos='bot'].Toastify__toast--stacked:before {
  transform-origin: top;
}

.Toastify__toast--stacked[data-pos='top'].Toastify__toast--stacked:before {
  transform-origin: bottom;
}

.Toastify__toast--stacked:before {
  content: '';
  position: absolute;
  left: 0;
  right: 0;
  bottom: 0;
  height: 100%;
  transform: scaleY(3);
  z-index: -1;
}

.Toastify__toast--rtl {
  direction: rtl;
}

.Toastify__toast--close-on-click {
  cursor: pointer;
}

.Toastify__toast-icon {
  margin-inline-end: 10px;
  width: 22px;
  flex-shrink: 0;
  display: flex;
}

.Toastify--animate {
  animation-fill-mode: both;
  animation-duration: 0.5s;
}

.Toastify--animate-icon {
  animation-fill-mode: both;
  animation-duration: 0.3s;
}

.Toastify__toast-theme--dark {
  background: var(--toastify-color-dark);
  color: var(--toastify-text-color-dark);
}

.Toastify__toast-theme--light {
  background: var(--toastify-color-light);
  color: var(--toastify-text-color-light);
}

.Toastify__toast-theme--auto {
  background: var(--toastify-color-light);
  color: var(--toastify-text-color-light);
}

.Toastify__toast-theme--colored.Toastify__toast--default {
  background: var(--toastify-color-light);
  color: var(--toastify-text-color-light);
}

.Toastify__toast-theme--colored.Toastify__toast--info {
  color: var(--toastify-text-color-info);
  background: var(--toastify-color-info);
}

.Toastify__toast-theme--colored.Toastify__toast--success {
  color: var(--toastify-text-color-success);
  background: var(--toastify-color-success);
}

.Toastify__toast-theme--colored.Toastify__toast--warning {
  color: var(--toastify-text-color-warning);
  background: var(--toastify-color-warning);
}

.Toastify__toast-theme--colored.Toastify__toast--error {
  color: var(--toastify-text-color-error);
  background: var(--toastify-color-error);
}

.Toastify__progress-bar-theme--light {
  background: var(--toastify-color-progress-light);
}

.Toastify__progress-bar-theme--dark {
  background: var(--toastify-color-progress-dark);
}

.Toastify__progress-bar-theme--auto {
  background: var(--toastify-color-progress-light);
}

.Toastify__progress-bar--info {
  background: var(--toastify-color-progress-info);
}

.Toastify__progress-bar--success {
  background: var(--toastify-color-progress-success);
}

.Toastify__progress-bar--warning {
  background: var(--toastify-color-progress-warning);
}

.Toastify__progress-bar--error {
  background: var(--toastify-color-progress-error);
}

.Toastify__progress-bar-theme--colored.Toastify__progress-bar--info,
.Toastify__progress-bar-theme--colored.Toastify__progress-bar--success,
.Toastify__progress-bar-theme--colored.Toastify__progress-bar--warning,
.Toastify__progress-bar-theme--colored.Toastify__progress-bar--error {
  background: var(--toastify-color-transparent);
}

.Toastify__close-button {
  color: #fff;
  position: absolute;
  top: 6px;
  right: 6px;
  background: transparent;
  outline: none;
  border: none;
  padding: 0;
  cursor: pointer;
  opacity: 0.7;
  transition: 0.3s ease;
  z-index: 1;
}

.Toastify__toast--rtl .Toastify__close-button {
  left: 6px;
  right: unset;
}

.Toastify__close-button--light {
  color: #000;
  opacity: 0.3;
}

.Toastify__close-button--auto {
  color: #000;
  opacity: 0.3;
}

@media (prefers-color-scheme: dark) {
  .Toastify__toast-theme--auto {
    background: var(--toastify-color-dark);
    color: var(--toastify-text-color-dark);
  }

  .Toastify__progress-bar-theme--auto {
    background: var(--toastify-color-progress-dark);
  }

  .Toastify__close-button--auto {
    color: #fff;
    opacity: 0.7;
  }
}

.Toastify__close-button > svg {
  fill: currentColor;
  height: 16px;
  width: 14px;
}

.Toastify__close-button:hover,
.Toastify__close-button:focus {
  opacity: 1;
}

@keyframes Toastify__trackProgress {
  0% {
    transform: scaleX(1);
  }
  100% {
    transform: scaleX(0);
  }
}

.Toastify__progress-bar {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 1;
  opacity: 0.7;
  transform-origin: left;
}

.Toastify__progress-bar--animated {
  animation: Toastify__trackProgress linear 1 forwards;
}

.Toastify__progress-bar--controlled {
  transition: transform 0.2s;
}

.Toastify__progress-bar--rtl {
  right: 0;
  left: initial;
  transform-origin: right;
  border-bottom-left-radius: initial;
}

.Toastify__progress-bar--wrp {
  position: absolute;
  overflow: hidden;
  bottom: 0;
  left: 0;
  width: 100%;
  height: 5px;
  border-bottom-left-radius: var(--toastify-toast-bd-radius);
  border-bottom-right-radius: var(--toastify-toast-bd-radius);
}

.Toastify__progress-bar--wrp[data-hidden='true'] {
  opacity: 0;
}

.Toastify__progress-bar--bg {
  opacity: var(--toastify-color-progress-bgo);
  width: 100%;
  height: 100%;
}

.Toastify__spinner {
  width: 20px;
  height: 20px;
  box-sizing: border-box;
  border: 2px solid;
  border-radius: 100%;
  border-color: var(--toastify-spinner-color-empty-area);
  border-right-color: var(--toastify-spinner-color);
  animation: Toastify__spin 0.65s linear infinite;
}

@keyframes Toastify__bounceInRight {
  from,
  60%,
  75%,
  90%,
  to {
    animation-timing-function: cubic-bezier(0.215, 0.61, 0.355, 1);
  }
  from {
    opacity: 0;
    transform: translate3d(3000px, 0, 0);
  }
  60% {
    opacity: 1;
    transform: translate3d(-25px, 0, 0);
  }
  75% {
    transform: translate3d(10px, 0, 0);
  }
  90% {
    transform: translate3d(-5px, 0, 0);
  }
  to {
    transform: none;
  }
}

@keyframes Toastify__bounceOutRight {
  20% {
    opacity: 1;
    transform: translate3d(-20px, var(--y), 0);
  }
  to {
    opacity: 0;
    transform: translate3d(2000px, var(--y), 0);
  }
}

@keyframes Toastify__bounceInLeft {
  from,
  60%,
  75%,
  90%,
  to {
    animation-timing-function: cubic-bezier(0.215, 0.61, 0.355, 1);
  }
  0% {
    opacity: 0;
    transform: translate3d(-3000px, 0, 0);
  }
  60% {
    opacity: 1;
    transform: translate3d(25px, 0, 0);
  }
  75% {
    transform: translate3d(-10px, 0, 0);
  }
  90% {
    transform: translate3d(5px, 0, 0);
  }
  to {
    transform: none;
  }
}

@keyframes Toastify__bounceOutLeft {
  20% {
    opacity: 1;
    transform: translate3d(20px, var(--y), 0);
  }
  to {
    opacity: 0;
    transform: translate3d(-2000px, var(--y), 0);
  }
}

@keyframes Toastify__bounceInUp {
  from,
  60%,
  75%,
  90%,
  to {
    animation-timing-function: cubic-bezier(0.215, 0.61, 0.355, 1);
  }
  from {
    opacity: 0;
    transform: translate3d(0, 3000px, 0);
  }
  60% {
    opacity: 1;
    transform: translate3d(0, -20px, 0);
  }
  75% {
    transform: translate3d(0, 10px, 0);
  }
  90% {
    transform: translate3d(0, -5px, 0);
  }
  to {
    transform: translate3d(0, 0, 0);
  }
}

@keyframes Toastify__bounceOutUp {
  20% {
    transform: translate3d(0, calc(var(--y) - 10px), 0);
  }
  40%,
  45% {
    opacity: 1;
    transform: translate3d(0, calc(var(--y) + 20px), 0);
  }
  to {
    opacity: 0;
    transform: translate3d(0, -2000px, 0);
  }
}

@keyframes Toastify__bounceInDown {
  from,
  60%,
  75%,
  90%,
  to {
    animation-timing-function: cubic-bezier(0.215, 0.61, 0.355, 1);
  }
  0% {
    opacity: 0;
    transform: translate3d(0, -3000px, 0);
  }
  60% {
    opacity: 1;
    transform: translate3d(0, 25px, 0);
  }
  75% {
    transform: translate3d(0, -10px, 0);
  }
  90% {
    transform: translate3d(0, 5px, 0);
  }
  to {
    transform: none;
  }
}

@keyframes Toastify__bounceOutDown {
  20% {
    transform: translate3d(0, calc(var(--y) - 10px), 0);
  }
  40%,
  45% {
    opacity: 1;
    transform: translate3d(0, calc(var(--y) + 20px), 0);
  }
  to {
    opacity: 0;
    transform: translate3d(0, 2000px, 0);
  }
}

.Toastify__bounce-enter--top-left,
.Toastify__bounce-enter--bottom-left {
  animation-name: Toastify__bounceInLeft;
}

.Toastify__bounce-enter--top-right,
.Toastify__bounce-enter--bottom-right {
  animation-name: Toastify__bounceInRight;
}

.Toastify__bounce-enter--top-center {
  animation-name: Toastify__bounceInDown;
}

.Toastify__bounce-enter--bottom-center {
  animation-name: Toastify__bounceInUp;
}

.Toastify__bounce-exit--top-left,
.Toastify__bounce-exit--bottom-left {
  animation-name: Toastify__bounceOutLeft;
}

.Toastify__bounce-exit--top-right,
.Toastify__bounce-exit--bottom-right {
  animation-name: Toastify__bounceOutRight;
}

.Toastify__bounce-exit--top-center {
  animation-name: Toastify__bounceOutUp;
}

.Toastify__bounce-exit--bottom-center {
  animation-name: Toastify__bounceOutDown;
}

@keyframes Toastify__zoomIn {
  from {
    opacity: 0;
    transform: scale3d(0.3, 0.3, 0.3);
  }
  50% {
    opacity: 1;
  }
}

@keyframes Toastify__zoomOut {
  from {
    opacity: 1;
  }
  50% {
    opacity: 0;
    transform: translate3d(0, var(--y), 0) scale3d(0.3, 0.3, 0.3);
  }
  to {
    opacity: 0;
  }
}

.Toastify__zoom-enter {
  animation-name: Toastify__zoomIn;
}

.Toastify__zoom-exit {
  animation-name: Toastify__zoomOut;
}

@keyframes Toastify__flipIn {
  from {
    transform: perspective(400px) rotate3d(1, 0, 0, 90deg);
    animation-timing-function: ease-in;
    opacity: 0;
  }
  40% {
    transform: perspective(400px) rotate3d(1, 0, 0, -20deg);
    animation-timing-function: ease-in;
  }
  60% {
    transform: perspective(400px) rotate3d(1, 0, 0, 10deg);
    opacity: 1;
  }
  80% {
    transform: perspective(400px) rotate3d(1, 0, 0, -5deg);
  }
  to {
    transform: perspective(400px);
  }
}

@keyframes Toastify__flipOut {
  from {
    transform: translate3d(0, var(--y), 0) perspective(400px);
  }
  30% {
    transform: translate3d(0, var(--y), 0) perspective(400px) rotate3d(1, 0, 0, -20deg);
    opacity: 1;
  }
  to {
    transform: translate3d(0, var(--y), 0) perspective(400px) rotate3d(1, 0, 0, 90deg);
    opacity: 0;
  }
}

.Toastify__flip-enter {
  animation-name: Toastify__flipIn;
}

.Toastify__flip-exit {
  animation-name: Toastify__flipOut;
}

@keyframes Toastify__slideInRight {
  from {
    transform: translate3d(110%, 0, 0);
    visibility: visible;
  }
  to {
    transform: translate3d(0, var(--y), 0);
  }
}

@keyframes Toastify__slideInLeft {
  from {
    transform: translate3d(-110%, 0, 0);
    visibility: visible;
  }
  to {
    transform: translate3d(0, var(--y), 0);
  }
}

@keyframes Toastify__slideInUp {
  from {
    transform: translate3d(0, 110%, 0);
    visibility: visible;
  }
  to {
    transform: translate3d(0, var(--y), 0);
  }
}

@keyframes Toastify__slideInDown {
  from {
    transform: translate3d(0, -110%, 0);
    visibility: visible;
  }
  to {
    transform: translate3d(0, var(--y), 0);
  }
}

@keyframes Toastify__slideOutRight {
  from {
    transform: translate3d(0, var(--y), 0);
  }
  to {
    visibility: hidden;
    transform: translate3d(110%, var(--y), 0);
  }
}

@keyframes Toastify__slideOutLeft {
  from {
    transform: translate3d(0, var(--y), 0);
  }
  to {
    visibility: hidden;
    transform: translate3d(-110%, var(--y), 0);
  }
}

@keyframes Toastify__slideOutDown {
  from {
    transform: translate3d(0, var(--y), 0);
  }
  to {
    visibility: hidden;
    transform: translate3d(0, 500px, 0);
  }
}

@keyframes Toastify__slideOutUp {
  from {
    transform: translate3d(0, var(--y), 0);
  }
  to {
    visibility: hidden;
    transform: translate3d(0, -500px, 0);
  }
}

.Toastify__slide-enter--top-left,
.Toastify__slide-enter--bottom-left {
  animation-name: Toastify__slideInLeft;
}

.Toastify__slide-enter--top-right,
.Toastify__slide-enter--bottom-right {
  animation-name: Toastify__slideInRight;
}

.Toastify__slide-enter--top-center {
  animation-name: Toastify__slideInDown;
}

.Toastify__slide-enter--bottom-center {
  animation-name: Toastify__slideInUp;
}

.Toastify__slide-exit--top-left,
.Toastify__slide-exit--bottom-left {
  animation-name: Toastify__slideOutLeft;
  animation-timing-function: ease-in;
  animation-duration: 0.3s;
}

.Toastify__slide-exit--top-right,
.Toastify__slide-exit--bottom-right {
  animation-name: Toastify__slideOutRight;
  animation-timing-function: ease-in;
  animation-duration: 0.3s;
}

.Toastify__slide-exit--top-center {
  animation-name: Toastify__slideOutUp;
  animation-timing-function: ease-in;
  animation-duration: 0.3s;
}

.Toastify__slide-exit--bottom-center {
  animation-name: Toastify__slideOutDown;
  animation-timing-function: ease-in;
  animation-duration: 0.3s;
}

@keyframes Toastify__spin {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}
`;const $=/* @__PURE__ */ new Map,ge=(e,t,n=!1)=>{J(()=>{if(!e||typeof document>`u`)return;let r=document,i=$.get(r);if(i){t&&i.setAttribute(`nonce`,t);return}let a=r.createElement(`style`);a.textContent=e,t&&a.setAttribute(`nonce`,t),n?r.head.appendChild(a):r.head.prepend(a),$.set(r,a)},[t])};function _e(t){return ge(he,t.nonce,t.appendStyleSheet),/* @__PURE__ */ react__WEBPACK_IMPORTED_MODULE_0__.createElement(me,t)}
//# sourceMappingURL=index.mjs.map

/***/ }),

/***/ "./src/settings/locales/ar.json":
/*!**************************************!*\
  !*** ./src/settings/locales/ar.json ***!
  \**************************************/
/***/ (function(module) {

"use strict";
module.exports = /*#__PURE__*/JSON.parse('{"Settings saved.":"تم حفظ الإعدادات.","Loading…":"جارٍ التحميل…","Find a setting":"البحث عن إعداد","Unsaved changes: {{number}}":"تغييرات غير محفوظة: {{number}}","Everything is saved":"تم حفظ كل شيء","Settings":"الإعدادات","Preview":"معاينة","Discard":"تجاهل","Saving…":"جارٍ الحفظ…","Save":"حفظ","Settings sections":"أقسام الإعدادات","Website templates":"قوالب الموقع الإلكتروني","Has unsaved changes":"يحتوي على تغييرات غير محفوظة","No setting matches your search.":"لا يوجد إعداد يطابق بحثك.","Restore defaults":"استعادة الإعدادات الافتراضية","Make an editable copy of this design in Elementor. It replaces the design above on the whole website.":"أنشئ نسخة قابلة للتعديل من هذا التصميم في Elementor. ستحل محل التصميم أعلاه في الموقع الإلكتروني بأكمله.","Edit in Elementor":"تحرير في Elementor","Save your changes first.":"احفظ تغييراتك أولًا.","Choose an image":"اختيار صورة","Remove":"إزالة","Move {{name}} up":"نقل {{name}} لأعلى","Move {{name}} down":"نقل {{name}} لأسفل","At most {{number}} items.":"عدد العناصر بحد أقصى: {{number}}.","Color code of {{name}}":"رمز لون {{name}}","Default value of {{name}}":"القيمة الافتراضية لـ {{name}}","Default":"افتراضي","Template: {{name}}":"القالب: {{name}}","Desktop":"سطح المكتب","Mobile":"الجوال","Reload":"إعادة التحميل","Website preview":"معاينة الموقع الإلكتروني","Colors, fonts and layout":"الألوان والخطوط والتخطيط","Menus":"القوائم","Suggested product categories":"تصنيفات المنتجات المقترحة","Sample products":"منتجات نموذجية","In use":"قيد الاستخدام","What should be added?":"ما الذي تجب إضافته؟","This template needs WooCommerce.":"يتطلب هذا القالب ووكومرس.","Save or discard your changes first.":"احفظ تغييراتك أو تجاهلها أولًا.","The template was applied.":"تم تطبيق القالب.","Applying…":"جارٍ التطبيق…","Apply this template":"تطبيق هذا القالب","The website is back to how it was before the template.":"عاد الموقع الإلكتروني إلى ما كان عليه قبل تطبيق القالب.","Undo the applied template":"التراجع عن القالب المطبَّق","Select a template to see it in the preview. Nothing changes until you apply it.":"حدد قالبًا لرؤيته في المعاينة. لن يتغير شيء حتى تطبّقه.","Edit the header":"تحرير الترويسة","Edit the footer":"تحرير التذييل","Edit the article list":"تحرير قائمة المقالات","Edit the article page":"تحرير صفحة المقالة","Edit the shop page":"تحرير صفحة المتجر","Edit the product page":"تحرير صفحة المنتج","Home page":"الصفحة الرئيسية","Palette sample":"نموذج لوحة الألوان","Logo":"الشعار","Shop":"المتجر","Offers":"العروض","Blog":"المدونة","Page heading":"عنوان الصفحة","Normal text with":"نص عادي مع","a link":"رابط","Secondary text":"نص ثانوي","Add to cart":"إضافة إلى السلة","Details":"التفاصيل","Product":"المنتج","In stock":"المخزون","Your phone number":"رقم هاتفك","The number is not complete.":"الرقم غير مكتمل.","Contact us":"اتصل بنا","Terms":"المصطلحات","Palette color of {{name}}":"لون {{name}} من لوحة الألوان","Palette color":"لون من لوحة الألوان","Hard to read on the page background.":"تصعب قراءته على خلفية الصفحة.","The button hardly stands out from the page.":"لا يكاد الزر يبرز عن الصفحة.","Colors of":"ألوان","Light mode":"الوضع الفاتح","Dark mode":"الوضع الداكن","Palette for light mode":"لوحة ألوان الوضع الفاتح","Palette for dark mode":"لوحة ألوان الوضع الداكن","Choose a palette to see it here and in the preview. Visitors see it after you save.":"اختر لوحة ألوان لرؤيتها هنا وفي المعاينة. سيراها الزوار بعد الحفظ.","Delete palette {{name}}":"حذف لوحة الألوان {{name}}","Single colors":"ألوان منفردة","Restore the palette":"استعادة لوحة الألوان","Save these colors as your own palette":"حفظ هذه الألوان كلوحة ألوان خاصة بك","Palette name":"اسم لوحة الألوان","Add":"إضافة","The palette keeps the light and the dark colors as they are now.":"تحتفظ لوحة الألوان بالألوان الفاتحة والداكنة كما هي الآن.","Uploading…":"جارٍ الرفع…","Upload":"رفع","Upload an image for {{name}}":"رفع صورة لـ {{name}}","Media library":"مكتبة الوسائط","Image address of {{name}}":"عنوان صورة {{name}}","Page shown as the home page":"الصفحة المعروضة كصفحة رئيسية","The home page was changed.":"تم تغيير الصفحة الرئيسية.","Save or discard the section changes first.":"احفظ تغييرات المقاطع أو تجاهلها أولًا.","This choice is saved at once.":"يُحفظ هذا الاختيار فورًا.","Sections":"المقاطع","Hide {{name}}":"إخفاء {{name}}","Delete {{name}}":"حذف {{name}}","Section to add":"المقطع المراد إضافته","Add a section…":"إضافة مقطع…","The sections were saved.":"تم حفظ المقاطع.","Save sections":"حفظ المقاطع","Texts and images of the sections are edited in Elementor.":"تُحرَّر نصوص المقاطع وصورها في Elementor.","The content of this page is edited in the WordPress editor.":"يُحرَّر محتوى هذه الصفحة في محرر ووردبريس.","Edit the page":"تحرير الصفحة","Header design":"تصميم الترويسة","Footer design":"تصميم التذييل","Blog design":"تصميم المدونة","Pages":"الصفحات","Page":"الصفحة","Link to it in":"إضافة رابط إليها في","Menu for {{name}}":"قائمة {{name}}","Main menu":"القائمة الرئيسية","Footer menu":"قائمة التذييل","Both menus":"كلتا القائمتين","No menu":"بلا قائمة","Your existing pages and products stay, and a page that already exists is used instead of a copy. You can undo all of this.":"تبقى صفحاتك ومنتجاتك الحالية كما هي، وتُستخدم الصفحة الموجودة مسبقًا بدلًا من إنشاء نسخة. يمكنك التراجع عن كل ذلك.","ID from {{name}}":"المعرّف من {{name}}","It looks like this: {{example}}":"مثال: {{example}}","A script with this ID exists already.":"يوجد نص برمجي بهذا المعرّف.","Cancel":"إلغاء","Script {{number}}":"النص البرمجي {{number}}","Use {{name}}":"تفعيل {{name}}","The code has an error:":"في الشيفرة خطأ:","Another script has the same ID. Visits would be counted twice.":"يوجد نص برمجي آخر بالمعرّف نفسه، وستُحسب الزيارات مرتين.","Name":"الاسم","Code":"الشيفرة","Code of {{name}}":"شيفرة {{name}}","Place":"الموضع","Addresses, one per line":"العناوين، كل عنوان في سطر","* stands for any text.":"العلامة * تعني أي نص.","Other script":"نص برمجي آخر","This image is {{width}} × {{height}} pixels. It can look blurred on phones.":"أبعاد هذه الصورة {{width}} × {{height}} بكسل، وقد تظهر غير واضحة على الهواتف.","Recommended plugins":"الإضافات الموصى بها","Needed for the store: product pages, product categories, cart and checkout.":"مطلوبة للمتجر: صفحات المنتجات وتصنيفاتها وسلة المشتريات وإتمام الطلب.","Contacting WordPress.org…":"جارٍ الاتصال بـ WordPress.org…","Downloading…":"جارٍ التنزيل…","Unpacking the files…":"جارٍ فك ضغط الملفات…","Installing…":"جارٍ التثبيت…","Activating…":"جارٍ التفعيل…","Active":"مفعّلة","Installed, not active":"مثبّتة وغير مفعّلة","Not installed":"غير مثبّتة","Installing {{name}}":"تثبيت {{name}}","{{name}} is active.":"تم تفعيل {{name}}.","Try again":"إعادة المحاولة","Activate {{name}}":"تفعيل {{name}}","Install and activate {{name}}":"تثبيت {{name}} وتفعيلها","Your account may not install plugins on this website. Ask an administrator.":"لا يملك حسابك صلاحية تثبيت الإضافات على هذا الموقع. اطلب ذلك من مدير الموقع.","Don\'t show the {{name}} message again":"عدم إظهار رسالة {{name}} مجددًا","Don\'t show this message again":"عدم إظهار هذه الرسالة مجددًا","The connection to the website was lost. Reload the page to see the current state.":"انقطع الاتصال بالموقع. أعد تحميل الصفحة لمعرفة الحالة الحالية.","Show hidden plugin recommendations":"إظهار توصيات الإضافات المخفية","Activate Elementor above to import the pages, or hide its recommendation to import them without it.":"فعّل Elementor من الأعلى لاستيراد الصفحات، أو أخفِ التوصية به لاستيرادها من دونه.","CRM":"إدارة علاقات العملاء","Project management":"إدارة المشاريع","Accounting":"المحاسبة","Inventory":"إدارة المخزون","Blog management":"إدارة المدونة","Run the business from the same WordPress as the website. The plugin has hundreds of tools, and the trial is free for 15 days.":"أدر عملك من ووردبريس نفسه الذي يعمل عليه موقعك. تضم الإضافة مئات الأدوات، ويمكنك تجربتها مجانًا لمدة 15 يومًا.","Start Your Free 15-Day Trial":"ابدأ تجربتك المجانية لمدة 15 يومًا","See all features":"عرض كل الميزات","Close this message":"إغلاق هذه الرسالة","Section library":"مكتبة الأقسام","The section was added.":"أُضيف القسم.","Use any section of any template on any page.":"استخدم أي قسم من أي قالب في أي صفحة.","Open a page in Elementor and click the folder icon in the editing area.":"افتح صفحة في Elementor وانقر أيقونة المجلد في منطقة التحرير.","Choose the tab “LoyalAxis sections”.":"اختر تبويب «أقسام LoyalAxis».","Look at a section and insert it. Every part of it can then be edited.":"عاين القسم ثم أدرجه. يمكنك بعد ذلك تعديل كل جزء منه.","The theme works without Elementor. With it you can edit these sections visually, and they appear in the Elementor template library too. We strongly recommend it.":"يعمل القالب دون Elementor. ومعه يمكنك تعديل هذه الأقسام بصريًا، وتظهر أيضًا في مكتبة قوالب Elementor. ننصح به بشدة.","Kind of section":"نوع القسم","All sections":"كل الأقسام","Add it to":"أضفه إلى","A new page (draft)":"صفحة جديدة (مسودة)","Adding…":"جارٍ الإضافة…","Add the section":"إضافة القسم","Added to “{{name}}”.":"أُضيف إلى «{{name}}».","View":"عرض","For:":"مناسب لـ:","Strongly recommended. The advanced sections of the theme are Elementor widgets: with Elementor you edit them visually and reuse them on every page. Imported pages open in its live editor.":"ننصح به بشدة. الأقسام المتقدمة في القالب هي ودجات Elementor: تعدلها بصريًا وتستخدمها في كل صفحة. وتُفتح الصفحات المستوردة في محرره المباشر."}');

/***/ }),

/***/ "./src/settings/locales/en.json":
/*!**************************************!*\
  !*** ./src/settings/locales/en.json ***!
  \**************************************/
/***/ (function(module) {

"use strict";
module.exports = /*#__PURE__*/JSON.parse('{"Settings saved.":"Settings saved.","Loading…":"Loading…","Find a setting":"Find a setting","Unsaved changes: {{number}}":"Unsaved changes: {{number}}","Everything is saved":"Everything is saved","Settings":"Settings","Preview":"Preview","Discard":"Discard","Saving…":"Saving…","Save":"Save","Settings sections":"Settings sections","Website templates":"Website templates","Has unsaved changes":"Has unsaved changes","No setting matches your search.":"No setting matches your search.","Restore defaults":"Restore defaults","Make an editable copy of this design in Elementor. It replaces the design above on the whole website.":"Make an editable copy of this design in Elementor. It replaces the design above on the whole website.","Edit in Elementor":"Edit in Elementor","Save your changes first.":"Save your changes first.","Choose an image":"Choose an image","Remove":"Remove","Move {{name}} up":"Move {{name}} up","Move {{name}} down":"Move {{name}} down","At most {{number}} items.":"At most {{number}} items.","Color code of {{name}}":"Color code of {{name}}","Default value of {{name}}":"Default value of {{name}}","Default":"Default","Template: {{name}}":"Template: {{name}}","Desktop":"Desktop","Mobile":"Mobile","Reload":"Reload","Website preview":"Website preview","Colors, fonts and layout":"Colors, fonts and layout","Menus":"Menus","Suggested product categories":"Suggested product categories","Sample products":"Sample products","In use":"In use","What should be added?":"What should be added?","This template needs WooCommerce.":"This template needs WooCommerce.","Save or discard your changes first.":"Save or discard your changes first.","The template was applied.":"The template was applied.","Applying…":"Applying…","Apply this template":"Apply this template","The website is back to how it was before the template.":"The website is back to how it was before the template.","Undo the applied template":"Undo the applied template","Select a template to see it in the preview. Nothing changes until you apply it.":"Select a template to see it in the preview. Nothing changes until you apply it.","Edit the header":"Edit the header","Edit the footer":"Edit the footer","Edit the article list":"Edit the article list","Edit the article page":"Edit the article page","Edit the shop page":"Edit the shop page","Edit the product page":"Edit the product page","Home page":"Home page","Palette sample":"Palette sample","Logo":"Logo","Shop":"Shop","Offers":"Offers","Blog":"Blog","Page heading":"Page heading","Normal text with":"Normal text with","a link":"a link","Secondary text":"Secondary text","Add to cart":"Add to cart","Details":"Details","Product":"Product","In stock":"In stock","Your phone number":"Your phone number","The number is not complete.":"The number is not complete.","Contact us":"Contact us","Terms":"Terms","Palette color of {{name}}":"Palette color of {{name}}","Palette color":"Palette color","Hard to read on the page background.":"Hard to read on the page background.","The button hardly stands out from the page.":"The button hardly stands out from the page.","Colors of":"Colors of","Light mode":"Light mode","Dark mode":"Dark mode","Palette for light mode":"Palette for light mode","Palette for dark mode":"Palette for dark mode","Choose a palette to see it here and in the preview. Visitors see it after you save.":"Choose a palette to see it here and in the preview. Visitors see it after you save.","Delete palette {{name}}":"Delete palette {{name}}","Single colors":"Single colors","Restore the palette":"Restore the palette","Save these colors as your own palette":"Save these colors as your own palette","Palette name":"Palette name","Add":"Add","The palette keeps the light and the dark colors as they are now.":"The palette keeps the light and the dark colors as they are now.","Uploading…":"Uploading…","Upload":"Upload","Upload an image for {{name}}":"Upload an image for {{name}}","Media library":"Media library","Image address of {{name}}":"Image address of {{name}}","Page shown as the home page":"Page shown as the home page","The home page was changed.":"The home page was changed.","Save or discard the section changes first.":"Save or discard the section changes first.","This choice is saved at once.":"This choice is saved at once.","Sections":"Sections","Hide {{name}}":"Hide {{name}}","Delete {{name}}":"Delete {{name}}","Section to add":"Section to add","Add a section…":"Add a section…","The sections were saved.":"The sections were saved.","Save sections":"Save sections","Texts and images of the sections are edited in Elementor.":"Texts and images of the sections are edited in Elementor.","The content of this page is edited in the WordPress editor.":"The content of this page is edited in the WordPress editor.","Edit the page":"Edit the page","Header design":"Header design","Footer design":"Footer design","Blog design":"Blog design","Pages":"Pages","Page":"Page","Link to it in":"Link to it in","Menu for {{name}}":"Menu for {{name}}","Main menu":"Main menu","Footer menu":"Footer menu","Both menus":"Both menus","No menu":"No menu","Your existing pages and products stay, and a page that already exists is used instead of a copy. You can undo all of this.":"Your existing pages and products stay, and a page that already exists is used instead of a copy. You can undo all of this.","ID from {{name}}":"ID from {{name}}","It looks like this: {{example}}":"It looks like this: {{example}}","A script with this ID exists already.":"A script with this ID exists already.","Cancel":"Cancel","Script {{number}}":"Script {{number}}","Use {{name}}":"Use {{name}}","The code has an error:":"The code has an error:","Another script has the same ID. Visits would be counted twice.":"Another script has the same ID. Visits would be counted twice.","Name":"Name","Code":"Code","Code of {{name}}":"Code of {{name}}","Place":"Place","Addresses, one per line":"Addresses, one per line","* stands for any text.":"* stands for any text.","Other script":"Other script","This image is {{width}} × {{height}} pixels. It can look blurred on phones.":"This image is {{width}} × {{height}} pixels. It can look blurred on phones.","Recommended plugins":"Recommended plugins","Needed for the store: product pages, product categories, cart and checkout.":"Needed for the store: product pages, product categories, cart and checkout.","Contacting WordPress.org…":"Contacting WordPress.org…","Downloading…":"Downloading…","Unpacking the files…":"Unpacking the files…","Installing…":"Installing…","Activating…":"Activating…","Active":"Active","Installed, not active":"Installed, not active","Not installed":"Not installed","Installing {{name}}":"Installing {{name}}","{{name}} is active.":"{{name}} is active.","Try again":"Try again","Activate {{name}}":"Activate {{name}}","Install and activate {{name}}":"Install and activate {{name}}","Your account may not install plugins on this website. Ask an administrator.":"Your account may not install plugins on this website. Ask an administrator.","Don\'t show the {{name}} message again":"Don\'t show the {{name}} message again","Don\'t show this message again":"Don\'t show this message again","The connection to the website was lost. Reload the page to see the current state.":"The connection to the website was lost. Reload the page to see the current state.","Show hidden plugin recommendations":"Show hidden plugin recommendations","Activate Elementor above to import the pages, or hide its recommendation to import them without it.":"Activate Elementor above to import the pages, or hide its recommendation to import them without it.","CRM":"CRM","Project management":"Project management","Accounting":"Accounting","Inventory":"Inventory","Blog management":"Blog management","Run the business from the same WordPress as the website. The plugin has hundreds of tools, and the trial is free for 15 days.":"Run the business from the same WordPress as the website. The plugin has hundreds of tools, and the trial is free for 15 days.","Start Your Free 15-Day Trial":"Start Your Free 15-Day Trial","See all features":"See all features","Close this message":"Close this message","Section library":"Section library","The section was added.":"The section was added.","Use any section of any template on any page.":"Use any section of any template on any page.","Open a page in Elementor and click the folder icon in the editing area.":"Open a page in Elementor and click the folder icon in the editing area.","Choose the tab “LoyalAxis sections”.":"Choose the tab “LoyalAxis sections”.","Look at a section and insert it. Every part of it can then be edited.":"Look at a section and insert it. Every part of it can then be edited.","The theme works without Elementor. With it you can edit these sections visually, and they appear in the Elementor template library too. We strongly recommend it.":"The theme works without Elementor. With it you can edit these sections visually, and they appear in the Elementor template library too. We strongly recommend it.","Kind of section":"Kind of section","All sections":"All sections","Add it to":"Add it to","A new page (draft)":"A new page (draft)","Adding…":"Adding…","Add the section":"Add the section","Added to “{{name}}”.":"Added to “{{name}}”.","View":"View","For:":"For:","Strongly recommended. The advanced sections of the theme are Elementor widgets: with Elementor you edit them visually and reuse them on every page. Imported pages open in its live editor.":"Strongly recommended. The advanced sections of the theme are Elementor widgets: with Elementor you edit them visually and reuse them on every page. Imported pages open in its live editor."}');

/***/ }),

/***/ "./src/settings/locales/fa.json":
/*!**************************************!*\
  !*** ./src/settings/locales/fa.json ***!
  \**************************************/
/***/ (function(module) {

"use strict";
module.exports = /*#__PURE__*/JSON.parse('{"Settings saved.":"تنظیمات ذخیره شد.","Loading…":"در حال بارگذاری…","Find a setting":"جستجوی تنظیمات","Unsaved changes: {{number}}":"{{number}} تغییر ذخیره نشده","Everything is saved":"همه تغییرات ذخیره شده","Settings":"تنظیمات","Preview":"پیش‌نمایش","Discard":"لغو تغییرات","Saving…":"در حال ذخیره…","Save":"ذخیره","Settings sections":"بخش‌های تنظیمات","Website templates":"قالب‌های آماده سایت","Has unsaved changes":"تغییر ذخیره نشده دارد","No setting matches your search.":"تنظیمی با این عبارت پیدا نشد.","Restore defaults":"بازگشت به پیش‌فرض‌ها","Make an editable copy of this design in Elementor. It replaces the design above on the whole website.":"یک نسخه قابل ویرایش از این طرح در المنتور بسازید. این نسخه در همه سایت جای طرح بالا را می‌گیرد.","Edit in Elementor":"ویرایش با المنتور","Save your changes first.":"ابتدا تغییرات را ذخیره کنید.","Choose an image":"انتخاب تصویر","Remove":"حذف","Move {{name}} up":"انتقال «{{name}}» به بالا","Move {{name}} down":"انتقال «{{name}}» به پایین","At most {{number}} items.":"حداکثر {{number}} مورد.","Color code of {{name}}":"کد رنگ {{name}}","Default value of {{name}}":"مقدار پیش‌فرض {{name}}","Default":"پیش‌فرض","Template: {{name}}":"قالب: {{name}}","Desktop":"دسکتاپ","Mobile":"موبایل","Reload":"بارگذاری دوباره","Website preview":"پیش‌نمایش سایت","Colors, fonts and layout":"رنگ‌ها، فونت‌ها و چیدمان","Menus":"منوها","Suggested product categories":"دسته‌بندی‌های پیشنهادی محصولات","Sample products":"محصولات نمونه","In use":"فعال","What should be added?":"چه بخش‌هایی اضافه شود؟","This template needs WooCommerce.":"این قالب به ووکامرس نیاز دارد.","Save or discard your changes first.":"ابتدا تغییرات را ذخیره یا لغو کنید.","The template was applied.":"قالب اعمال شد.","Applying…":"در حال اعمال…","Apply this template":"اعمال این قالب","The website is back to how it was before the template.":"سایت به وضعیت پیش از اعمال قالب برگشت.","Undo the applied template":"برگرداندن قالب اعمال‌شده","Select a template to see it in the preview. Nothing changes until you apply it.":"یک قالب را انتخاب کنید تا در پیش‌نمایش نمایش داده شود. تا وقتی آن را اعمال نکنید، چیزی در سایت تغییر نمی‌کند.","Edit the header":"ویرایش سربرگ","Edit the footer":"ویرایش پابرگ","Edit the article list":"ویرایش فهرست مقاله‌ها","Edit the article page":"ویرایش صفحه مقاله","Edit the shop page":"ویرایش صفحه فروشگاه","Edit the product page":"ویرایش صفحه محصول","Home page":"صفحه اصلی","Palette sample":"نمونه پالت","Logo":"لوگو","Shop":"فروشگاه","Offers":"تخفیف‌ها","Blog":"وبلاگ","Page heading":"عنوان صفحه","Normal text with":"متن معمولی با","a link":"یک پیوند","Secondary text":"متن فرعی","Add to cart":"افزودن به سبد خرید","Details":"جزئیات","Product":"محصول","In stock":"موجود","Your phone number":"شماره تلفن شما","The number is not complete.":"شماره کامل نیست.","Contact us":"تماس با ما","Terms":"قوانین","Palette color of {{name}}":"رنگ پالت برای {{name}}","Palette color":"رنگ پالت","Hard to read on the page background.":"روی پس‌زمینه صفحه سخت خوانده می‌شود.","The button hardly stands out from the page.":"دکمه به‌سختی از پس‌زمینه جدا دیده می‌شود.","Colors of":"رنگ‌های","Light mode":"حالت روشن","Dark mode":"حالت تیره","Palette for light mode":"پالت حالت روشن","Palette for dark mode":"پالت حالت تیره","Choose a palette to see it here and in the preview. Visitors see it after you save.":"با انتخاب هر پالت، آن را همین‌جا و در پیش‌نمایش می‌بینید. بازدیدکنندگان بعد از ذخیره آن را می‌بینند.","Delete palette {{name}}":"حذف پالت {{name}}","Single colors":"رنگ‌های جداگانه","Restore the palette":"بازگشت به رنگ‌های پالت","Save these colors as your own palette":"ذخیره این رنگ‌ها به‌عنوان پالت خودتان","Palette name":"نام پالت","Add":"افزودن","The palette keeps the light and the dark colors as they are now.":"پالت، رنگ‌های فعلی حالت روشن و تیره را نگه می‌دارد.","Uploading…":"در حال بارگذاری…","Upload":"بارگذاری","Upload an image for {{name}}":"بارگذاری تصویر برای {{name}}","Media library":"کتابخانه رسانه","Image address of {{name}}":"آدرس تصویر {{name}}","Page shown as the home page":"برگه‌ای که صفحه اصلی است","The home page was changed.":"صفحه اصلی تغییر کرد.","Save or discard the section changes first.":"اول تغییرات بخش‌ها را ذخیره یا لغو کنید.","This choice is saved at once.":"این انتخاب همان لحظه ذخیره می‌شود.","Sections":"بخش‌ها","Hide {{name}}":"پنهان کردن {{name}}","Delete {{name}}":"حذف {{name}}","Section to add":"بخشی که اضافه می‌شود","Add a section…":"افزودن بخش…","The sections were saved.":"بخش‌ها ذخیره شد.","Save sections":"ذخیره بخش‌ها","Texts and images of the sections are edited in Elementor.":"متن‌ها و تصویرهای بخش‌ها در المنتور ویرایش می‌شوند.","The content of this page is edited in the WordPress editor.":"محتوای این برگه در ویرایشگر وردپرس ویرایش می‌شود.","Edit the page":"ویرایش برگه","Header design":"طرح سربرگ","Footer design":"طرح پابرگ","Blog design":"طرح وبلاگ","Pages":"برگه‌ها","Page":"برگه","Link to it in":"پیوند در","Menu for {{name}}":"منوی {{name}}","Main menu":"منوی اصلی","Footer menu":"منوی پابرگ","Both menus":"هر دو منو","No menu":"هیچ‌کدام","Your existing pages and products stay, and a page that already exists is used instead of a copy. You can undo all of this.":"برگه‌ها و محصولات فعلی شما می‌مانند و اگر برگه‌ای از قبل باشد، همان به کار می‌رود و نسخه دومی ساخته نمی‌شود. همه این تغییرات را می‌توانید برگردانید.","ID from {{name}}":"شناسه‌ای که {{name}} داده است","It looks like this: {{example}}":"نمونه: {{example}}","A script with this ID exists already.":"اسکریپتی با این شناسه از قبل وجود دارد.","Cancel":"انصراف","Script {{number}}":"اسکریپت {{number}}","Use {{name}}":"فعال بودن {{name}}","The code has an error:":"کد خطا دارد:","Another script has the same ID. Visits would be counted twice.":"اسکریپت دیگری همین شناسه را دارد و بازدیدها دو بار شمرده می‌شود.","Name":"نام","Code":"کد","Code of {{name}}":"کد {{name}}","Place":"محل قرارگیری","Addresses, one per line":"آدرس‌ها، هر کدام در یک خط","* stands for any text.":"علامت * یعنی هر متنی.","Other script":"اسکریپت دیگر","This image is {{width}} × {{height}} pixels. It can look blurred on phones.":"اندازه این تصویر {{width}} در {{height}} پیکسل است و ممکن است در گوشی تار دیده شود.","Recommended plugins":"افزونه‌های پیشنهادی","Needed for the store: product pages, product categories, cart and checkout.":"برای فروشگاه لازم است: صفحه محصول، دسته‌بندی محصولات، سبد خرید و تسویه‌حساب.","Contacting WordPress.org…":"در حال اتصال به WordPress.org…","Downloading…":"در حال دانلود…","Unpacking the files…":"در حال باز کردن فایل‌ها…","Installing…":"در حال نصب…","Activating…":"در حال فعال‌سازی…","Active":"فعال","Installed, not active":"نصب شده، غیرفعال","Not installed":"نصب نشده","Installing {{name}}":"نصب {{name}}","{{name}} is active.":"{{name}} فعال شد.","Try again":"تلاش دوباره","Activate {{name}}":"فعال‌سازی {{name}}","Install and activate {{name}}":"نصب و فعال‌سازی {{name}}","Your account may not install plugins on this website. Ask an administrator.":"حساب شما اجازه نصب افزونه در این وب‌سایت را ندارد. از مدیر سایت بخواهید آن را نصب کند.","Don\'t show the {{name}} message again":"پیام {{name}} دیگر نمایش داده نشود","Don\'t show this message again":"این پیام دیگر نمایش داده نشود","The connection to the website was lost. Reload the page to see the current state.":"ارتباط با وب‌سایت قطع شد. برای دیدن وضعیت فعلی، صفحه را دوباره بارگذاری کنید.","Show hidden plugin recommendations":"نمایش افزونه‌های پیشنهادی پنهان‌شده","Activate Elementor above to import the pages, or hide its recommendation to import them without it.":"برای درون‌ریزی صفحه‌ها، المنتور را از بالا فعال کنید. اگر المنتور نمی‌خواهید، پیشنهاد آن را پنهان کنید تا صفحه‌ها بدون آن ساخته شوند.","CRM":"مدیریت ارتباط با مشتری (CRM)","Project management":"مدیریت پروژه","Accounting":"حسابداری","Inventory":"مدیریت انبار","Blog management":"مدیریت وبلاگ","Run the business from the same WordPress as the website. The plugin has hundreds of tools, and the trial is free for 15 days.":"کسب‌وکارتان را در همان وردپرسی مدیریت کنید که سایت روی آن است. این افزونه صدها ابزار دارد و می‌توانید ۱۵ روز رایگان امتحانش کنید.","Start Your Free 15-Day Trial":"شروع ۱۵ روز استفاده رایگان","See all features":"دیدن همه امکانات","Close this message":"بستن این پیام","Section library":"کتابخانه بخش‌ها","The section was added.":"بخش اضافه شد.","Use any section of any template on any page.":"هر بخش از هر قالب را در هر صفحه‌ای به کار ببرید.","Open a page in Elementor and click the folder icon in the editing area.":"یک صفحه را در المنتور باز کنید و در محل ویرایش روی آیکن پوشه بزنید.","Choose the tab “LoyalAxis sections”.":"تب «بخش‌های LoyalAxis» را انتخاب کنید.","Look at a section and insert it. Every part of it can then be edited.":"پیش‌نمایش بخش را ببینید و آن را درج کنید. بعد از آن همه اجزایش قابل ویرایش است.","The theme works without Elementor. With it you can edit these sections visually, and they appear in the Elementor template library too. We strongly recommend it.":"پوسته بدون المنتور هم کار می‌کند. با المنتور می‌توانید این بخش‌ها را به‌صورت بصری ویرایش کنید و آن‌ها را در کتابخانه قالب المنتور هم داشته باشید. نصب آن را اکیداً توصیه می‌کنیم.","Kind of section":"نوع بخش","All sections":"همه بخش‌ها","Add it to":"افزودن به","A new page (draft)":"برگه جدید (پیش‌نویس)","Adding…":"در حال افزودن…","Add the section":"افزودن بخش","Added to “{{name}}”.":"به «{{name}}» اضافه شد.","View":"نمایش","For:":"مناسب برای:","Strongly recommended. The advanced sections of the theme are Elementor widgets: with Elementor you edit them visually and reuse them on every page. Imported pages open in its live editor.":"نصب آن را اکیداً توصیه می‌کنیم. بخش‌های پیشرفته پوسته ویجت المنتور هستند: با المنتور آن‌ها را بصری ویرایش می‌کنید و در هر صفحه‌ای به کار می‌برید. برگه‌های درون‌ریزی‌شده هم در ویرایشگر زنده آن باز می‌شوند."}');

/***/ })

/******/ 	});
/************************************************************************/
/******/ 	// The module cache
/******/ 	var __webpack_module_cache__ = {};
/******/ 	
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/ 		// Check if module is in cache
/******/ 		var cachedModule = __webpack_module_cache__[moduleId];
/******/ 		if (cachedModule !== undefined) {
/******/ 			return cachedModule.exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = __webpack_module_cache__[moduleId] = {
/******/ 			// no module.id needed
/******/ 			// no module.loaded needed
/******/ 			exports: {}
/******/ 		};
/******/ 	
/******/ 		// Execute the module function
/******/ 		if (!(moduleId in __webpack_modules__)) {
/******/ 			delete __webpack_module_cache__[moduleId];
/******/ 			var e = new Error("Cannot find module '" + moduleId + "'");
/******/ 			e.code = 'MODULE_NOT_FOUND';
/******/ 			throw e;
/******/ 		}
/******/ 		__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/ 	
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/ 	
/************************************************************************/
/******/ 	/* webpack/runtime/compat get default export */
/******/ 	// getDefaultExport function for compatibility with non-harmony modules
/******/ 	__webpack_require__.n = function(module) {
/******/ 		var getter = module && module.__esModule ?
/******/ 			function() { return module['default']; } :
/******/ 			function() { return module; };
/******/ 		__webpack_require__.d(getter, { a: getter });
/******/ 		return getter;
/******/ 	};
/******/ 	
/******/ 	/* webpack/runtime/define property getters */
/******/ 	// define getter/value functions for harmony exports
/******/ 	__webpack_require__.d = function(exports, definition) {
/******/ 		for(var key in definition) {
/******/ 			if(__webpack_require__.o(definition, key) && !__webpack_require__.o(exports, key)) {
/******/ 				Object.defineProperty(exports, key, { enumerable: true, get: definition[key] });
/******/ 			}
/******/ 		}
/******/ 	};
/******/ 	
/******/ 	/* webpack/runtime/hasOwnProperty shorthand */
/******/ 	__webpack_require__.o = function(obj, prop) { return Object.prototype.hasOwnProperty.call(obj, prop); };
/******/ 	
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	// define __esModule on exports
/******/ 	__webpack_require__.r = function(exports) {
/******/ 		if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 			Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 		}
/******/ 		Object.defineProperty(exports, '__esModule', { value: true });
/******/ 	};
/******/ 	
/************************************************************************/
var __webpack_exports__ = {};
// This entry needs to be wrapped in an IIFE because it needs to be in strict mode.
!function() {
"use strict";
/*!*******************************!*\
  !*** ./src/settings/index.js ***!
  \*******************************/
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! react */ "react");
/* harmony import */ var react__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(react__WEBPACK_IMPORTED_MODULE_0__);
/* harmony import */ var react_dom_client__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! react-dom/client */ "react-dom/client");
/* harmony import */ var react_dom_client__WEBPACK_IMPORTED_MODULE_1___default = /*#__PURE__*/__webpack_require__.n(react_dom_client__WEBPACK_IMPORTED_MODULE_1__);
/* harmony import */ var i18next__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! i18next */ "./node_modules/i18next/dist/esm/i18next.js");
/* harmony import */ var react_i18next__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! react-i18next */ "./node_modules/react-i18next/dist/es/initReactI18next.js");
/* harmony import */ var react_toastify__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! react-toastify */ "./node_modules/react-toastify/dist/index.mjs");
/* harmony import */ var react_toastify_dist_ReactToastify_css__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! react-toastify/dist/ReactToastify.css */ "./node_modules/react-toastify/dist/ReactToastify.css");
/* harmony import */ var _languages__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! ./languages */ "./src/settings/languages.js");
/* harmony import */ var _App__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__(/*! ./App */ "./src/settings/App.js");
/* harmony import */ var _settings_css__WEBPACK_IMPORTED_MODULE_8__ = __webpack_require__(/*! ./settings.css */ "./src/settings/settings.css");









const config = window.loyalaxisSettings || {};
const resources = (0,_languages__WEBPACK_IMPORTED_MODULE_6__.localeResources)(__webpack_require__("./src/settings/locales sync \\.json$"));
i18next__WEBPACK_IMPORTED_MODULE_2__["default"].use(react_i18next__WEBPACK_IMPORTED_MODULE_3__.initReactI18next).init({
  resources,
  lng: (0,_languages__WEBPACK_IMPORTED_MODULE_6__.resolveLanguage)(config.locale, resources),
  fallbackLng: 'en',
  keySeparator: false,
  nsSeparator: false,
  interpolation: {
    escapeValue: false
  }
});
const root = document.getElementById('loyalaxis-settings');
if (root) {
  react_dom_client__WEBPACK_IMPORTED_MODULE_1___default().createRoot(root).render(/*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement((react__WEBPACK_IMPORTED_MODULE_0___default().Fragment), null, /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(_App__WEBPACK_IMPORTED_MODULE_7__["default"], {
    config: config
  }), /*#__PURE__*/react__WEBPACK_IMPORTED_MODULE_0___default().createElement(react_toastify__WEBPACK_IMPORTED_MODULE_4__.ToastContainer, {
    position: config.direction === 'rtl' ? 'top-left' : 'top-right',
    rtl: config.direction === 'rtl'
  })));
}
}();
/******/ })()
;