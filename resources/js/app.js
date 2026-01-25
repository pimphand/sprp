import './bootstrap';
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import TomSelect from 'tom-select';
import Sortable from 'sortablejs';

// Cukup ekspos library ke window agar bisa diakses oleh Blade
window.TomSelect = TomSelect;
Alpine.plugin(collapse);
window.Alpine = Alpine;
window.Sortable = Sortable;

// ⬇️ tambahkan ini supaya datalist sekolah ikut kebundle
import './school-lookup.js';

Alpine.start();