import { createRouter, createWebHistory } from 'vue-router';
import { auth } from './store';
import Login from './views/Login.vue';
import Dashboard from './views/Dashboard.vue';
import Quizzes from './views/Quizzes.vue';
import QuizEdit from './views/QuizEdit.vue';
import Results from './views/Results.vue';
import Users from './views/Users.vue';
import MyQuizzes from './views/MyQuizzes.vue';
import TakeQuiz from './views/TakeQuiz.vue';

const routes = [
  { path: '/login', component: Login },
  { path: '/', component: Dashboard },
  { path: '/quizzes', component: Quizzes, meta: { admin: true } },
  { path: '/quizzes/:id', component: QuizEdit, meta: { admin: true } },
  { path: '/results', component: Results, meta: { admin: true } },
  { path: '/users', component: Users, meta: { admin: true } },
  { path: '/my-quizzes', component: MyQuizzes },
  { path: '/take/:id', component: TakeQuiz },
  { path: '/:any(.*)', redirect: '/' },
];

const router = createRouter({ history: createWebHistory(), routes });

router.beforeEach((to) => {
  if (to.path === '/login') return auth.user ? '/' : true;
  if (!auth.user) return '/login';
  if (to.meta.admin && auth.user.role !== 'admin') return '/';
  return true;
});

export default router;
