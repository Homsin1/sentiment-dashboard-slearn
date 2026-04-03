// resources/js/app.js
import './bootstrap';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import { ChartManager } from './charts';

window.Alpine = Alpine;
window.Chart = Chart;
window.ChartManager = ChartManager;

Alpine.start();

console.log('App.js loaded with ChartManager');