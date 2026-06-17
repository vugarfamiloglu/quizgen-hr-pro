<script setup>
import { onMounted, ref } from 'vue';
import { RouterLink } from 'vue-router';
import Icon from '../components/Icon.vue';
import { api } from '../api';
import { toast, confirmDialog } from '../store';

const CATEGORIES = ['Security', 'Compliance', 'Sales', 'Leadership', 'Onboarding', 'General'];
const quizzes = ref([]);
const open = ref(false);
const f = ref({ title: '', description: '', category: 'General', time_limit: 10, pass_score: 70 });

async function load() { quizzes.value = await api.quizzes(); }
onMounted(load);

async function create() {
  if (!f.value.title.trim()) return;
  const q = await api.createQuiz(f.value);
  toast('success', 'Quiz created');
  open.value = false;
  f.value = { title: '', description: '', category: 'General', time_limit: 10, pass_score: 70 };
  load();
}
async function del(q) {
  if (await confirmDialog({ title: 'Delete quiz?', body: `"${q.title}", its questions and all attempts will be permanently removed.`, ok: 'Delete', danger: true })) {
    await api.deleteQuiz(q.id);
    toast('success', 'Quiz deleted');
    load();
  }
}
</script>

<template>
  <div class="page-head spread wrap">
    <div><h2 class="page-h">Quizzes</h2><p class="page-sub">Create assessments, add questions and assign them to employees.</p></div>
    <button class="btn teal" @click="open = true"><Icon name="plus" :size="15" />New quiz</button>
  </div>

  <div class="card">
    <div class="tablewrap" v-resizable>
      <table class="rt">
        <thead><tr><th>Title</th><th style="width:140px">Category</th><th style="width:100px">Questions</th><th style="width:100px">Attempts</th><th style="width:90px">Avg</th><th style="width:80px">Pass</th><th style="width:170px">Actions</th></tr></thead>
        <tbody>
          <tr v-for="q in quizzes" :key="q.id">
            <td><b>{{ q.title }}</b></td>
            <td><span class="cat">{{ q.category }}</span></td>
            <td class="mono">{{ q.questions_count }}</td>
            <td class="mono">{{ q.attempts_count }}</td>
            <td class="mono">{{ q.avg }}%</td>
            <td class="mono">{{ q.pass_score }}%</td>
            <td>
              <div class="row" style="gap:6px">
                <RouterLink class="btn sm" :to="`/quizzes/${q.id}`"><Icon name="edit" :size="13" />Edit</RouterLink>
                <button class="btn ghost sm" @click="del(q)"><Icon name="trash" :size="13" /></button>
              </div>
            </td>
          </tr>
          <tr v-if="!quizzes.length"><td colspan="7"><div class="empty"><span class="i"><Icon name="clipboard" :size="20" /></span>No quizzes yet.</div></td></tr>
        </tbody>
      </table>
    </div>
  </div>

  <div v-if="open" class="overlay" @click.self="open = false">
    <form class="modal" @submit.prevent="create">
      <h3>New quiz</h3>
      <div class="field"><label>Title</label><input class="input" v-model="f.title" autofocus required /></div>
      <div class="field"><label>Description</label><textarea class="input" rows="2" v-model="f.description" /></div>
      <div class="grid2">
        <div class="field"><label>Category</label><select class="select" v-model="f.category"><option v-for="c in CATEGORIES" :key="c">{{ c }}</option></select></div>
        <div class="field"><label>Time limit (min)</label><input class="input mono" type="number" min="0" v-model.number="f.time_limit" /></div>
      </div>
      <div class="field"><label>Pass score (%)</label><input class="input mono" type="number" min="0" max="100" v-model.number="f.pass_score" /></div>
      <div class="modal-actions"><button type="button" class="btn ghost" @click="open = false">Cancel</button><button class="btn teal" type="submit">Create quiz</button></div>
    </form>
  </div>
</template>
