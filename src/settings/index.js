import React from 'react';
import ReactDOM from 'react-dom/client';
import i18n from 'i18next';
import { initReactI18next } from 'react-i18next';
import { ToastContainer } from 'react-toastify';
import 'react-toastify/dist/ReactToastify.css';
import { localeResources, resolveLanguage } from './languages';
import App from './App';
import './settings.css';

const config = window.loyalaxisSettings || {};
const resources = localeResources(require.context('./locales', false, /\.json$/));
i18n.use(initReactI18next).init({
    resources,
    lng: resolveLanguage(config.locale, resources),
    fallbackLng: 'en',
    keySeparator: false,
    nsSeparator: false,
    interpolation: { escapeValue: false },
});

const root = document.getElementById('loyalaxis-settings');
if (root) {
    ReactDOM.createRoot(root).render(
        <>
            <App config={config} />
            <ToastContainer position={config.direction === 'rtl' ? 'top-left' : 'top-right'} rtl={config.direction === 'rtl'} />
        </>,
    );
}
