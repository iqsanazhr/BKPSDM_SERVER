import flatpickr from "flatpickr";
import "flatpickr/dist/flatpickr.min.css";
import { Indonesian } from "flatpickr/dist/l10n/id.js";
import Alpine from "alpinejs";

window.Alpine = Alpine;
window.flatpickr = flatpickr;
window.flatpickr.localize(Indonesian);

Alpine.start();
