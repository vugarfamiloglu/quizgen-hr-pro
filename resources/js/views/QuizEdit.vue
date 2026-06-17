<script setup>
import { onMounted, ref } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import Icon from '../components/Icon.vue';
import { api } from '../api';
import { toast, confirmDialog } from '../store';

const CATEGORIES = ['Security', 'Compliance', 'Sales', 'Leadership', 'Onboarding', 'General'];
const route = useRoute();
const id = route.params.id;
const data = ref(null);
const meta = ref(null);
const q = ref({ type: 'multiple', prompt: '', options: ['', '', '', ''], correctIndex: 0, correct_text: '', points: 1 });
const users = ref([]);
const assignOpen = ref(false);
const picked = ref([]);

async function load() {
  data.value = await api.quiz(id);
  meta.value = { ...data.value.quiz, status: data.value.quiz.status };
}
onMounted(async () => { await load(); users.value = (await api.users()).filter((u) => u.role === 'employee'); });

async function saveMeta() {
  await api.updateQuiz(id, { title: meta.value.title, description: meta.value.description, category: meta.value.category, time_limit: meta.value.time_limit, pass_score: meta.value.pass_score, status: meta.value.status });
  toast('success', 'Quiz updated');
}
async function addQ() {
  if (!q.value.prompt.trim()) return toast('error', 'Enter a question');
  if (q.value.type === 'multiple' && q.value.options.some((o) => !o.trim())) return toast('error', 'Fill all four options');
  if (q.value.type === 'text' && !q.value.correct_text.trim()) return toast('error', 'Enter the expected keyword');
  await api.addQuestion(id, {
    type: q.value.type, prompt: q.value.prompt,
    options: q.value.type === 'multiple' ? q.value.options : null,
    correctIndex: q.value.correctIndex, correct_text: q.value.correct_text, points: q.value.points,
  });
  toast('success', 'Question added');
  q.value = { type: 'multiple', prompt: '', options: ['', '', '', ''], correctIndex: 0, correct_text: '', points: 1 };
  load();
}
async function delQ(qq) { if (await confirmDialog({ title: 'Delete question?', ok: 'Delete', danger: true })) { await api.deleteQuestion(qq.id); load(); } }
function togglePick(uid) { const i = picked.value.indexOf(uid); i >= 0 ? picked.value.splice(i, 1) : picked.value.push(uid); }
async function assign() {
  if (!picked.value.length) return;
  await api.assign(id, picked.value);
  toast('success', `Assigned to ${picked.value.length} employee(s)`);
  assignOpen.value = false; picked.value = []; load();
}
</script>

<template>
  <div v-if="!data || !meta" class="empty"><span class="spin" /></div>
  <template v-else>
    <div class="page-head">
      <RouterLink class="btn ghost sm" to="/quizzes" style="margin-bottom:10px"><Icon name="chevronL" :size="14" />Quizzes</RouterLink>
      <div class="spread wrap">
        <div><h2 class="page-h">{{ data.quiz.title }}</h2><p class="page-sub">{{ data.questions.length }} questions · {{ data.quiz.pass_score }}% to pass</p></div>
        <button class="btn teal" @click="assignOpen = true"><Icon name="send" :size="15" />Assign to employees</button>
      </div>
    </div>

    <div class="split">
      <div class="card">
        <div class="card-head"><div class="card-title">Questions</div></div>
        <div class="card-body">
          <div class="q-block" v-for="(qq, qi) in data.questions" :key="qq.id" style="margin-bottom:10px">
            <div class="spread"><b>{{ qi + 1 }}. {{ qq.prompt }}</b><button class="btn ghost sm" @click="delQ(qq)"><Icon name="trash" :size="13" /></button></div>
            <div class="row wrap" style="gap:6px;margin-top:8px">
              <template v-if="qq.type === 'multiple'"><span v-for="(o, oi) in qq.options" :key="oi" :class="oi === qq.correct_index ? 'pill pass' : 'chip'">{{ o }}</span></template>
              <template v-else><span class="chip">Text answer</span><span class="pill teal">keyword: {{ qq.correct_text }}</span></template>
            </div>
          </div>

          <div class="rule" />
          <div class="card-title" style="margin-bottom:10px">Add a question</div>
          <div class="seg" style="margin-bottom:12px">
            <button :class="{ on: q.type === 'multiple' }" @click="q.type = 'multiple'">Multiple choice</button>
            <button :class="{ on: q.type === 'text' }" @click="q.type = 'text'">Text answer</button>
          </div>
          <div class="field"><label>Question</label><input class="input" v-model="q.prompt" placeholder="Question prompt" /></div>
          <div v-if="q.type === 'multiple'" class="grid2">
            <label class="field" v-for="(o, oi) in q.options" :key="oi" style="margin-bottom:8px">
              <span style="font-size:12px;color:var(--ink-2)"><input type="radio" :checked="q.correctIndex === oi" @change="q.correctIndex = oi" style="margin-right:6px" />Option {{ oi + 1 }}{{ q.correctIndex === oi ? ' (correct)' : '' }}</span>
              <input class="input" v-model="q.options[oi]" />
            </label>
          </div>
          <div v-else class="field"><label>Expected answer keyword</label><input class="input" v-model="q.correct_text" placeholder="e.g. phishing" /></div>
          <button class="btn teal" @click="addQ"><Icon name="plus" :size="14" />Add question</button>
        </div>
      </div>

      <div class="card">
        <div class="card-head"><div class="card-title">Quiz details</div></div>
        <div class="card-body">
          <div class="field"><label>Title</label><input class="input" v-model="meta.title" /></div>
          <div class="field"><label>Description</label><textarea class="input" rows="3" v-model="meta.description" /></div>
          <div class="grid2">
            <div class="field"><label>Category</label><select class="select" v-model="meta.category"><option v-for="c in CATEGORIES" :key="c">{{ c }}</option></select></div>
            <div class="field"><label>Time limit (min)</label><input class="input mono" type="number" min="0" v-model.number="meta.time_limit" /></div>
          </div>
          <div class="grid2">
            <div class="field"><label>Pass score (%)</label><input class="input mono" type="number" min="0" max="100" v-model.number="meta.pass_score" /></div>
            <div class="field"><label>Status</label><select class="select" v-model="meta.status"><option value="published">Published</option><option value="draft">Draft</option></select></div>
          </div>
          <button class="btn teal block" @click="saveMeta"><Icon name="check" :size="15" />Save changes</button>
        </div>
      </div>
    </div>

    <div v-if="assignOpen" class="overlay" @click.self="assignOpen = false">
      <div class="modal">
        <h3>Assign quiz</h3>
        <p>Select employees to assign <b>{{ data.quiz.title }}</b>.</p>
        <div style="max-height:300px;overflow:auto">
          <label class="kv" v-for="u in users" :key="u.id" style="cursor:pointer">
            <span class="row"><input type="checkbox" :checked="picked.includes(u.id)" @change="togglePick(u.id)" /><b>{{ u.name }}</b><span class="cat">{{ u.department }}</span></span>
          </label>
        </div>
        <div class="modal-actions"><button class="btn ghost" @click="assignOpen = false">Cancel</button><button class="btn teal" @click="assign" :disabled="!picked.length">Assign ({{ picked.length }})</button></div>
      </div>
    </div>
  </template>
</template>
