<script setup>
import { onMounted, ref } from 'vue';
import { RouterLink } from 'vue-router';
import Icon from '../components/Icon.vue';
import BarChart from '../components/BarChart.vue';
import LineChart from '../components/LineChart.vue';
import { api } from '../api';

const d = ref(null);
const mine = ref([]);
const distColors = { '0–49': 'var(--fail)', '50–69': 'var(--amber)', '70–89': 'var(--teal)', '90–100': 'var(--pass)' };

onMounted(async () => {
  d.value = await api.dashboard();
  if (d.value.role === 'employee') mine.value = await api.myAttempts();
});
const maxDist = () => Math.max(1, ...(d.value?.distribution || []).map((x) => x.count));
const fmtDate = (s) => (s ? new Date(s).toLocaleDateString('en', { month: 'short', day: 'numeric' }) : '—');
</script>

<template>
  <div v-if="!d" class="empty"><span class="spin" /></div>

  <!-- ADMIN -->
  <template v-else-if="d.role === 'admin'">
    <div class="page-head"><h2 class="page-h">Assessment overview</h2><p class="page-sub">{{ d.employees }} employees · {{ d.attempts }} completed attempts · {{ d.passRate }}% pass rate.</p></div>

    <div class="grid grid-kpi" style="margin-bottom:16px">
      <div class="card stat"><span class="chip-ic"><Icon name="clipboard" /></span><div><div class="v">{{ d.quizzes }}</div><div class="k">Quizzes</div></div></div>
      <div class="card stat"><span class="chip-ic"><Icon name="users" /></span><div><div class="v">{{ d.employees }}</div><div class="k">Employees</div></div></div>
      <div class="card stat pass"><span class="chip-ic"><Icon name="checkCircle" /></span><div><div class="v">{{ d.passRate }}%</div><div class="k">Pass rate</div></div></div>
      <div class="card stat amber"><span class="chip-ic"><Icon name="gauge" /></span><div><div class="v">{{ d.avg }}%</div><div class="k">Average score</div></div></div>
    </div>

    <div class="split" style="margin-bottom:16px">
      <div class="card">
        <div class="card-head"><div class="card-title">Average score by quiz</div><span class="card-tag">%</span></div>
        <div class="card-body"><BarChart :labels="d.perQuiz.map(q => q.title)" :values="d.perQuiz.map(q => q.avg)" v-if="d.perQuiz.length" /><div v-else class="empty">No completed attempts yet.</div></div>
      </div>
      <div class="card">
        <div class="card-head"><div class="card-title">Score distribution</div><span class="card-tag">attempts</span></div>
        <div class="card-body">
          <div class="dist">
            <div class="row-d" v-for="b in d.distribution" :key="b.label">
              <span class="muted">{{ b.label }}</span>
              <span class="bar"><i :style="{ width: (b.count / maxDist() * 100) + '%', background: distColors[b.label] }" /></span>
              <span class="mono" style="text-align:right">{{ b.count }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="split">
      <div class="card">
        <div class="card-head"><div class="card-title">Attempts trend</div><span class="card-tag">6 months</span></div>
        <div class="card-body"><LineChart :labels="d.trend.map(t => t.label)" :values="d.trend.map(t => t.count)" /></div>
      </div>
      <div class="card">
        <div class="card-head"><div class="card-title">Recent results</div><RouterLink class="btn ghost sm" to="/results">All<Icon name="chevronR" :size="14" /></RouterLink></div>
        <div class="card-body" style="padding-top:6px">
          <div class="kv" v-for="(r, i) in d.recent" :key="i">
            <span class="row"><b>{{ r.name }}</b><span class="muted" style="font-size:12px">{{ r.quiz }}</span></span>
            <span class="row"><span class="mono">{{ r.score }}%</span><span :class="['pill', r.passed ? 'pass' : 'fail']"><span class="dot" />{{ r.passed ? 'Pass' : 'Fail' }}</span></span>
          </div>
          <div v-if="!d.recent.length" class="empty"><span class="i"><Icon name="list" :size="20" /></span>No results yet.</div>
        </div>
      </div>
    </div>
  </template>

  <!-- EMPLOYEE -->
  <template v-else>
    <div class="page-head"><h2 class="page-h">Your assessments</h2><p class="page-sub">{{ d.completed }} of {{ d.assigned }} completed · {{ d.avg }}% average score.</p></div>
    <div class="grid grid-kpi" style="margin-bottom:16px">
      <div class="card stat"><span class="chip-ic"><Icon name="clipboard" /></span><div><div class="v">{{ d.assigned }}</div><div class="k">Assigned</div></div></div>
      <div class="card stat pass"><span class="chip-ic"><Icon name="checkCircle" /></span><div><div class="v">{{ d.completed }}</div><div class="k">Completed</div></div></div>
      <div class="card stat amber"><span class="chip-ic"><Icon name="play" /></span><div><div class="v">{{ d.pending }}</div><div class="k">Pending</div></div></div>
      <div class="card stat"><span class="chip-ic"><Icon name="gauge" /></span><div><div class="v">{{ d.avg }}%</div><div class="k">Average score</div></div></div>
    </div>
    <div class="card-title" style="margin:4px 0 14px">Your quizzes</div>
    <div class="grid grid-cards">
      <RouterLink v-for="a in mine" :key="a.id" :to="`/take/${a.quiz.id}`" class="card quiz-card">
        <div class="top-band" />
        <div class="body">
          <div class="spread"><span class="cat">{{ a.quiz.category }}</span>
            <span v-if="a.status === 'completed'" :class="['pill', a.passed ? 'pass' : 'fail']"><span class="dot" />{{ a.score }}%</span>
            <span v-else class="pill amber"><span class="dot" />Pending</span>
          </div>
          <h3>{{ a.quiz.title }}</h3>
          <div class="row faint" style="font-size:12px;gap:14px"><span>{{ a.quiz.questions }} questions</span><span>{{ a.quiz.pass_score }}% to pass</span></div>
          <div class="grow" />
          <span class="btn teal sm" style="width:100%"><Icon name="play" :size="13" />{{ a.status === 'completed' ? 'Retake' : 'Start quiz' }}</span>
        </div>
      </RouterLink>
      <div v-if="!mine.length" class="empty"><span class="i"><Icon name="clipboard" :size="20" /></span>No quizzes assigned yet.</div>
    </div>
  </template>
</template>
