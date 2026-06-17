import './bootstrap';
import { createApp } from 'vue';
import axios from 'axios';
import App from './App.vue';
import router from './router';
import { loadMe } from './store';
import { resizable } from './resizable';

// Same-origin SPA auth: Laravel sets the XSRF-TOKEN cookie; axios echoes it as
// X-XSRF-TOKEN automatically, surviving the session regenerate on login.
axios.defaults.withCredentials = true;
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

loadMe().then(() => {
  createApp(App).use(router).directive('resizable', resizable).mount('#app');
});
