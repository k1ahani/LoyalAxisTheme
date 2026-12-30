import React from 'react';

/*
 * Small drawings of what a choice looks like, on a 96 x 60 canvas. Each shape is
 * [kind, x, y, width, height]: b = box, l = line of text, a = accent, c = circle, d = dark box.
 */
const nav = (y) => [['l', 34, y, 8, 3], ['l', 45, y, 8, 3], ['l', 56, y, 8, 3]];
const page = [['b', 6, 32, 84, 22]];
const cards = (x, y, cols, width, height, gap = 3) => Array.from({ length: cols }, (_, i) => ['b', x + i * (width + gap), y, width, height]);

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
    'btn_shape:pill': [['a', 18, 20, 60, 20, 10]],
};

const FONTS = { vazirmatn: 'Vazirmatn', iransans: 'IRANSans, "IRANSansX"', system: 'Tahoma, sans-serif' };

export default function Thumb({ field, value }) {
    if (field === 'font_fa') {
        return <span className="wth-thumb wth-thumb--font" style={{ fontFamily: FONTS[value] }} lang="fa">نمونه متن</span>;
    }
    const shapes = DRAWINGS[`${field}:${value}`];
    if (!shapes) return null;
    // The drawings are left to right; on a right-to-left page start and end swap sides.
    const flip = document.dir === 'rtl' || getComputedStyle(document.body).direction === 'rtl';
    return (
        <svg className="wth-thumb" viewBox="0 0 96 60" aria-hidden="true">
            <g transform={flip ? 'translate(96 0) scale(-1 1)' : undefined}>
                {shapes.map(([kind, x, y, width, height, extra], i) => {
                    const name = `is-${extra === 'a' ? 'a' : kind}`;
                    return <rect key={i} className={name} x={x} y={y} width={width} height={height} rx={kind === 'c' ? width / 2 : typeof extra === 'number' ? extra : 1.5} />;
                })}
            </g>
        </svg>
    );
}
