import "./bootstrap";

import * as bootstrap from "bootstrap";
window.bootstrap = bootstrap;

import Swiper from "swiper/bundle";
import AOS from "aos";
import GLightbox from "glightbox";

// Registrasi Global
window.Swiper = Swiper;
window.AOS = AOS;
window.GLightbox = GLightbox;

// Inisialisasi AOS
AOS.init({
    duration: 1000,
    once: true,
});

import $ from "jquery";
window.$ = window.jQuery = $;

// Import DataTables
import DataTable from "datatables.net-bs5";
window.DataTable = DataTable;   

import Swal from "sweetalert2";
window.Swal = Swal;
