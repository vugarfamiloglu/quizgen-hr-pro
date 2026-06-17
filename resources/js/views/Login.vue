<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import Icon from '../components/Icon.vue';
import { api } from '../api';
import { auth } from '../store';

const router = useRouter();
const email = ref('');
const password = ref('');
const show = ref(false);
const err = ref('');
const busy = ref(false);

async function submit() {
  busy.value = true;
  err.value = '';
  try {
    const { user } = await api.login(email.value, password.value);
    auth.user = user;
    router.push('/');
  } catch {
    err.value = 'Invalid email or password.';
    busy.value = false;
  }
}
</script>

<template>
  <div class="login">
    <form class="login-card" @submit.prevent="submit">
      <div class="brand-mark"><Icon name="clipboard" :size="26" /></div>
      <h1>QuizGen HR Pro</h1>
      <p class="sub">Employee assessment platform. Sign in to create quizzes, take assessments and review results.</p>
      <div class="field">
        <label>Work email</label>
        <input class="input" type="email" v-model="email" autofocus required placeholder="you@quizgen.test" />
      </div>
      <div class="field">
        <label>Password</label>
        <div class="pw-wrap">
          <input class="input" :type="show ? 'text' : 'password'" v-model="password" required />
          <button type="button" :class="['pw-toggle', { on: show }]" @click="show = !show" aria-label="Show password"><Icon :name="show ? 'eyeOff' : 'eye'" :size="16" /></button>
        </div>
        <div v-if="err" class="err">{{ err }}</div>
      </div>
      <button class="btn teal block" :disabled="busy"><span v-if="busy" class="spin" /><Icon v-else name="lock" :size="15" />Sign in</button>
      <p class="hint" style="margin-top:16px">Demo · admin <span class="mono">admin@quizgen.test</span> · employee <span class="mono">aysel@quizgen.test</span> — password <span class="mono">Quiz1234!</span></p>
    </form>
  </div>
</template>
