<script setup>
import { computed, onMounted, ref } from 'vue';
import Icon from '../components/Icon.vue';
import { api } from '../api';

const rows = ref([]);
const quizzes = ref([]);
const quizId = ref('');

async function load() { rows.value = await api.results(quizId.value || undefined); }
onMounted(async () => { quizzes.value = await api.quizzes(); load(); });
const exportUrl = computed(() => api.exportResults(quizId.value));
const fmt = (s) => (s ? new Date(s).toLocaleDateString('en', { year: 'numeric', month: 'short', day: 'numeric' }) : '—');
</script>

<template>
  <div class="page-head"><h2 class="page-h">Results report</h2><p class="page-sub">Completed assessments across the company. Filter by quiz and export to PDF.</p></div>

  <div class="toolbar">
    <select class="select" style="max-width:260px" v-model="quizId" @change="load">
      <option value="">All quizzes</option>
      <option v-for="q in quizzes" :key="q.id" :value="q.id">{{ q.title }}</option>
    </select>
    <span class="chip">{{ rows.length }} results</span>
    <div class="grow" />
    <a class="btn teal" :href="exportUrl" target="_blank" rel="noreferrer"><Icon name="download" :size="15" />Export PDF</a>
  </div>

  <div class="card">
    <div class="tablewrap" v-resizable>
      <table class="rt">
        <thead><tr><th>Employee</th><th style="width:150px">Department</th><th>Quiz</th><th style="width:140px">Score</th><th style="width:100px">Result</th><th style="width:130px">Date</th></tr></thead>
        <tbody>
          <tr v-for="r in rows" :key="r.id">
            <td><b>{{ r.user.name }}</b></td>
            <td>{{ r.user.department || '—' }}</td>
            <td>{{ r.quiz.title }}</td>
            <td><span class="mono">{{ r.score }}%</span> <span class="faint">({{ r.correct_count }}/{{ r.total }})</span></td>
            <td><span :class="['pill', r.passed ? 'pass' : 'fail']"><span class="dot" />{{ r.passed ? 'Pass' : 'Fail' }}</span></td>
            <td class="faint mono" style="font-size:12px">{{ fmt(r.completed_at) }}</td>
          </tr>
          <tr v-if="!rows.length"><td colspan="6"><div class="empty"><span class="i"><Icon name="list" :size="20" /></span>No completed results for this filter.</div></td></tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
