<script setup>
import { computed, onMounted, ref } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import Icon from '../components/Icon.vue';
import { api } from '../api';
import { toast } from '../store';

const route = useRoute();
const id = route.params.id;
const data = ref(null);
const answers = ref({}); // questionId -> {selected_index?, answer_text?}
const result = ref(null);
const busy = ref(false);

onMounted(async () => { data.value = await api.take(id); });

const answered = computed(() => Object.keys(answers.value).filter((k) => answers.value[k]?.selected_index != null || answers.value[k]?.answer_text?.trim()).length);

function pick(qid, idx) { answers.value[qid] = { selected_index: idx }; }
function setText(qid, val) { answers.value[qid] = { answer_text: val }; }

async function submit() {
  const payload = data.value.questions.map((q) => ({ question_id: q.id, ...(answers.value[q.id] || {}) }));
  busy.value = true;
  try {
    result.value = await api.submit(id, payload);
    if (result.value.passed) toast('success', `Passed with ${result.value.score}%`);
    else toast('error', `Scored ${result.value.score}% — ${result.value.pass_score}% needed`);
  } finally { busy.value = false; }
}
const ringColor = computed(() => (result.value?.passed ? 'var(--pass)' : 'var(--fail)'));
</script>

<template>
  <div v-if="!data" class="empty"><span class="spin" /></div>

  <!-- RESULT -->
  <template v-else-if="result">
    <div class="card pad" style="max-width:560px;margin:40px auto;text-align:center">
      <div class="ring lg" style="margin:0 auto 18px" :style="{ '--p': result.score, '--c': ringColor }"><span class="pc">{{ result.score }}%</span></div>
      <h2 class="display" style="font-size:26px">{{ result.passed ? 'Assessment passed' : 'Not passed yet' }}</h2>
      <p class="muted" style="margin:8px 0 18px">You answered {{ result.correct }} of {{ result.total }} correctly. {{ result.pass_score }}% was required to pass.</p>
      <div class="row" style="justify-content:center;gap:10px">
        <RouterLink class="btn" to="/my-quizzes"><Icon name="chevronL" :size="14" />My quizzes</RouterLink>
        <button class="btn teal" @click="result = null; answers = {}"><Icon name="refresh" :size="15" />Retake</button>
      </div>
    </div>
  </template>

  <!-- TAKING -->
  <template v-else>
    <div class="page-head">
      <RouterLink class="btn ghost sm" to="/my-quizzes" style="margin-bottom:10px"><Icon name="chevronL" :size="14" />My quizzes</RouterLink>
      <h2 class="page-h">{{ data.quiz.title }}</h2>
      <div class="row" style="gap:8px;margin-top:6px"><span class="cat">{{ data.quiz.category }}</span><span class="chip">{{ data.questions.length }} questions</span><span class="chip">{{ data.quiz.pass_score }}% to pass</span></div>
    </div>

    <div style="max-width:760px">
      <div class="q-block" v-for="(q, qi) in data.questions" :key="q.id">
        <b>{{ qi + 1 }}. {{ q.prompt }}</b>
        <template v-if="q.type === 'multiple'">
          <div v-for="(o, oi) in q.options" :key="oi" :class="['q-opt', { sel: answers[q.id]?.selected_index === oi }]" @click="pick(q.id, oi)">
            <span class="mk" />{{ o }}
          </div>
        </template>
        <div v-else class="field" style="margin:10px 0 0">
          <input class="input" :value="answers[q.id]?.answer_text || ''" @input="setText(q.id, $event.target.value)" placeholder="Type your answer" />
        </div>
      </div>

      <div class="card pad spread" style="position:sticky;bottom:16px">
        <span class="muted">{{ answered }} / {{ data.questions.length }} answered</span>
        <button class="btn teal" @click="submit" :disabled="busy || answered < data.questions.length"><span v-if="busy" class="spin" /><Icon v-else name="checkCircle" :size="15" />Submit quiz</button>
      </div>
    </div>
  </template>
</template>
