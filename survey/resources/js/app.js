import Alpine from 'alpinejs';
import flatpickr from "flatpickr";
import "flatpickr/dist/flatpickr.min.css";
import { Indonesian } from "flatpickr/dist/l10n/id.js";

window.flatpickr = flatpickr;
window.flatpickr.localize(Indonesian);

window.Alpine = Alpine;

Alpine.start();
