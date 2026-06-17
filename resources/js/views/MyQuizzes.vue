<script setup>
import { onMounted, ref } from 'vue';
import { RouterLink } from 'vue-router';
import Icon from '../components/Icon.vue';
import { api } from '../api';

const attempts = ref([]);
onMounted(async () => { attempts.value = await api.myAttempts(); });
</script>

<template>
  <div class="page-head"><h2 class="page-h">My quizzes</h2><p class="page-sub">Assessments assigned to you. Complete them to record your score.</p></div>

  <div class="grid grid-cards">
    <RouterLink v-for="a in attempts" :key="a.id" :to="`/take/${a.quiz.id}`" class="card quiz-card">
      <div class="top-band" />
      <div class="body">
        <div class="spread">
          <span class="cat">{{ a.quiz.category }}</span>
          <span v-if="a.status === 'completed'" :class="['pill', a.passed ? 'pass' : 'fail']"><span class="dot" />{{ a.score }}%</span>
          <span v-else class="pill amber"><span class="dot" />Pending</span>
        </div>
        <h3>{{ a.quiz.title }}</h3>
        <div class="row faint" style="font-size:12px;gap:14px"><span>{{ a.quiz.questions }} questions</span><span>{{ a.quiz.pass_score }}% to pass</span><span v-if="a.quiz.time_limit">{{ a.quiz.time_limit }} min</span></div>
        <div class="grow" />
        <span class="btn teal sm" style="width:100%"><Icon name="play" :size="13" />{{ a.status === 'completed' ? 'Retake quiz' : 'Start quiz' }}</span>
      </div>
    </RouterLink>
    <div v-if="!attempts.length" class="empty"><span class="i"><Icon name="clipboard" :size="20" /></span>No quizzes assigned to you yet.</div>
  </div>
</template>
