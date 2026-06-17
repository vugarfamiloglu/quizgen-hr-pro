<script setup>
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { Chart, BarController, BarElement, CategoryScale, LinearScale, Tooltip } from 'chart.js';

Chart.register(BarController, BarElement, CategoryScale, LinearScale, Tooltip);
const props = defineProps({ labels: Array, values: Array });
const cv = ref(null);
let chart = null;
const v = (n) => getComputedStyle(document.documentElement).getPropertyValue(n).trim();

function build() {
  if (chart) chart.destroy();
  chart = new Chart(cv.value, {
    type: 'bar',
    data: { labels: props.labels, datasets: [{ data: props.values, backgroundColor: v('--teal'), borderRadius: 6, maxBarThickness: 38 }] },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false }, tooltip: { backgroundColor: v('--ink'), titleColor: v('--bg'), bodyColor: v('--bg'), padding: 10, cornerRadius: 8 } },
      scales: {
        x: { grid: { display: false }, ticks: { color: v('--ink-2'), font: { size: 10 }, maxRotation: 0, callback(i) { const l = this.getLabelForValue(i); return l.length > 12 ? l.slice(0, 11) + '…' : l; } } },
        y: { grid: { color: v('--line') }, ticks: { color: v('--ink-2'), precision: 0 }, beginAtZero: true, max: 100 },
      },
    },
  });
}

const obs = new MutationObserver(build);
onMounted(() => { build(); obs.observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] }); });
watch(() => [props.labels, props.values], build, { deep: true });
onBeforeUnmount(() => { obs.disconnect(); chart?.destroy(); });
</script>

<template>
  <div class="chart"><canvas ref="cv" /></div>
</template>
