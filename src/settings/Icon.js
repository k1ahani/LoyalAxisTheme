import React from 'react';
import {
    Blocks, Braces, Calendar, Code, Download, FileText, Globe, House, Image, LayoutGrid, LayoutTemplate, Package, PanelBottom, PanelTop, Palette, Search,
    ShoppingCart, SlidersHorizontal, Smartphone, SquareStack, TrendingUp, Type, Zap,
} from 'lucide-react';

const ICONS = {
    home: House, image: Image, palette: Palette, type: Type, layout: SquareStack, header: PanelTop, footer: PanelBottom, smartphone: Smartphone,
    grid: LayoutGrid, package: Package, 'shopping-cart': ShoppingCart, calendar: Calendar, search: Search, 'file-text': FileText,
    'trending-up': TrendingUp, zap: Zap, download: Download, code: Code, globe: Globe, braces: Braces, templates: LayoutTemplate, library: Blocks,
};

export default function Icon({ name, size = 18 }) {
    const Component = ICONS[name] || SlidersHorizontal;
    return <Component size={size} strokeWidth={1.75} aria-hidden="true" />;
}
