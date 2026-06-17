<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import Icon from './Icon.vue';
import { auth, confirmDialog } from '../store';
import { api } from '../api';

const route = useRoute();
const router = useRouter();
const collapsed = ref(false);
const navOpen = ref(false);
const theme = ref('light');

const adminNav = [
  { section: 'Overview' }, { to: '/', label: 'Dashboard', icon: 'gauge' },
  { section: 'Manage' }, { to: '/quizzes', label: 'Quizzes', icon: 'clipboard' },
  { to: '/results', label: 'Results', icon: 'list' }, { to: '/users', label: 'Employees', icon: 'users' },
];
const empNav = [
  { section: 'Assessment' }, { to: '/', label: 'Dashboard', icon: 'gauge' },
  { to: '/my-quizzes', label: 'My quizzes', icon: 'clipboard' },
];
const nav = computed(() => (auth.user?.role === 'admin' ? adminNav : empNav));

const titles = {
  '/': ['Overview', 'Dashboard'], '/quizzes': ['Manage', 'Quizzes'], '/results': ['Reports', 'Results'],
  '/users': ['Manage', 'Employees'], '/my-quizzes': ['Assessment', 'My quizzes'],
  '/take': ['Assessment', 'Take quiz'], '/quiz': ['Editor', 'Quiz editor'],
};
const tkey = computed(() => {
  const p = route.path;
  if (p.startsWith('/take/')) return '/take';
  if (p.startsWith('/quizzes/') && p !== '/quizzes') return '/quiz';
  return titles[p] ? p : '/';
});
const crumb = computed(() => (titles[tkey.value] || titles['/'])[0]);
const title = computed(() => (titles[tkey.value] || titles['/'])[1]);
const initials = computed(() => (auth.user?.name || '?').split(' ').slice(0, 2).map((p) => p[0]).join(''));

onMounted(() => {
  collapsed.value = localStorage.getItem('qg-collapsed') === '1';
  theme.value = document.documentElement.getAttribute('data-theme') || 'light';
});
watch(() => route.path, () => { navOpen.value = false; });

const active = (to) => (to === '/' ? route.path === '/' : route.path.startsWith(to));
function toggleTheme() { theme.value = theme.value === 'dark' ? 'light' : 'dark'; document.documentElement.setAttribute('data-theme', theme.value); localStorage.setItem('qg-theme', theme.value); }
function toggleCollapse() { collapsed.value = !collapsed.value; localStorage.setItem('qg-collapsed', collapsed.value ? '1' : '0'); }
async function signOut() {
  if (await confirmDialog({ title: 'Sign out of QuizGen?', body: 'You will need to sign in again to continue.', ok: 'Sign out', cancel: 'Stay' })) {
    await api.logout().catch(() => {});
    auth.user = null;
    router.push('/login');
  }
}
</script>

<template>
  <div :class="['shell', { collapsed, 'nav-open': navOpen }]">
    <aside class="rail scroll">
      <div class="brand"><div class="brand-mark"><Icon name="clipboard" :size="20" /></div><div class="brand-word"><b>QuizGen</b><small>HR Pro</small></div></div>
      <nav class="nav">
        <template v-for="(n, i) in nav" :key="i">
          <div v-if="n.section" class="rail-label">{{ n.section }}</div>
          <RouterLink v-else :to="n.to" :class="['nav-link', { on: active(n.to) }]"><Icon :name="n.icon" /><span>{{ n.label }}</span><span class="tip">{{ n.label }}</span></RouterLink>
        </template>
      </nav>
      <button class="clip" @click="toggleCollapse" :title="collapsed ? 'Expand' : 'Collapse'"><Icon name="chevronL" :size="14" /></button>
    </aside>
    <header class="top">
      <button class="iconbtn menu-btn" @click="navOpen = !navOpen"><Icon name="menu" /></button>
      <div class="top-titles"><span class="crumb">{{ crumb }}</span><h1>{{ title }}</h1></div>
      <div class="grow" />
      <span class="avatar" :title="`${auth.user?.name} · ${auth.user?.role}`">{{ initials }}</span>
      <button class="iconbtn" @click="toggleTheme" title="Toggle theme"><Icon :name="theme === 'dark' ? 'sun' : 'moon'" /></button>
      <button class="iconbtn" @click="signOut" title="Sign out"><Icon name="logout" /></button>
    </header>
    <main class="work scroll"><slot /></main>
  </div>
</template>
