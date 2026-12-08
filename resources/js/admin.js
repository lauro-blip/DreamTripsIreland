// Admin area only (the public site uses resources/js/app.js). Alpine powers the admin screens.
import '@fontsource/cormorant-garamond/500.css';
import '@fontsource/cormorant-garamond/600.css';
import '@fontsource/cormorant-garamond/700.css';
import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import collapse from '@alpinejs/collapse';
import './admin/sortable';
import pageBuilder from './admin/page-builder';
import menuEditor from './admin/menu-editor';
import richText from './admin/rich-text';

window.Alpine = Alpine;
Alpine.plugin(focus);
Alpine.plugin(collapse);
Alpine.data('pageBuilder', pageBuilder);
Alpine.data('menuEditor', menuEditor);
Alpine.data('rte', richText);
Alpine.start();
