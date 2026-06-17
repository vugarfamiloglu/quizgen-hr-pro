<script setup>
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { Chart, LineController, LineElement, PointElement, CategoryScale, LinearScale, Filler, Tooltip } from 'chart.js';

Chart.register(LineController, LineElement, PointElement, CategoryScale, LinearScale, Filler, Tooltip);
const props = defineProps({ labels: Array, values: Array });
const cv = ref(null);
let chart = null;
const v = (n) => getComputedStyle(document.documentElement).getPropertyValue(n).trim();

function build() {
  if (chart) chart.destroy();
  const ctx = cv.value.getContext('2d');
  const teal = v('--teal');
  const grad = ctx.createLinearGradient(0, 0, 0, 220);
  grad.addColorStop(0, teal + '55');
  grad.addColorStop(1, teal + '00');
  chart = new Chart(cv.value, {
    type: 'line',
    data: { labels: props.labels, datasets: [{ data: props.values, borderColor: teal, backgroundColor: grad, borderWidth: 2.5, fill: true, tension: 0.4, pointRadius: 3, pointBackgroundColor: teal }] },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false }, tooltip: { backgroundColor: v('--ink'), titleColor: v('--bg'), bodyColor: v('--bg'), padding: 10, cornerRadius: 8 } },
      scales: { x: { grid: { display: false }, ticks: { color: v('--ink-2'), font: { size: 11 } } }, y: { grid: { color: v('--line') }, ticks: { color: v('--ink-2'), precision: 0 }, beginAtZero: true } },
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
