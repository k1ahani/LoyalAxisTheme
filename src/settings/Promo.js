import React, { useState } from 'react';
import { useTranslation } from 'react-i18next';
import { ArrowRight, Boxes, ChartNoAxesCombined, ClipboardList, Newspaper, Users, X } from 'lucide-react';

const KEY = 'loyalaxisPromoClosed';

/** LoyalAxis ERP & CRM, where the plugin is not active. `url` is the website in the language of this site. */
export default function Promo({ url }) {
    const { t } = useTranslation();
    const [closed, setClosed] = useState(() => {
        try { return window.localStorage.getItem(KEY) === '1'; } catch (e) { return false; }
    });
    if (!url || closed) return null;

    const close = () => {
        setClosed(true);
        try { window.localStorage.setItem(KEY, '1'); } catch (e) { /* Closed for this visit only. */ }
    };
    const features = [
        [Users, t('CRM')],
        [ClipboardList, t('Project management')],
        [ChartNoAxesCombined, t('Accounting')],
        [Boxes, t('Inventory')],
        [Newspaper, t('Blog management')],
    ];
    return (
        <aside className="wth-promo" aria-label="LoyalAxis ERP &amp; CRM">
            <div className="wth-promo__text">
                <h2>LoyalAxis ERP &amp; CRM</h2>
                <p>{t('Run the business from the same WordPress as the website. The plugin has hundreds of tools, and the trial is free for 15 days.')}</p>
                <ul>{features.map(([Glyph, label]) => <li key={label}><Glyph size={16} aria-hidden="true" />{label}</li>)}</ul>
            </div>
            <div className="wth-promo__actions">
                <a className="wth-promo__cta" href={`${url}/trial`} target="_blank" rel="noopener noreferrer">{t('Start Your Free 15-Day Trial')}<ArrowRight size={17} aria-hidden="true" /></a>
                <a className="wth-promo__more" href={url} target="_blank" rel="noopener noreferrer">{t('See all features')}</a>
            </div>
            <button type="button" className="wth-promo__close" onClick={close} aria-label={t('Close this message')}><X size={18} aria-hidden="true" /></button>
        </aside>
    );
}
