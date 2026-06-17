import { reactive } from 'vue';
import axios from 'axios';

export const auth = reactive({ user: null });

export async function loadMe() {
  try {
    const { data } = await axios.get('/api/me');
    auth.user = data.user;
  } catch {
    auth.user = null;
  }
}

export const ui = reactive({ toasts: [], modal: null });
let seq = 0;
let resolver = null;

export function toast(kind, msg) {
  const id = ++seq;
  ui.toasts.push({ id, kind, msg });
  setTimeout(() => {
    const i = ui.toasts.findIndex((t) => t.id === id);
    if (i >= 0) ui.toasts.splice(i, 1);
  }, 3200);
}

export function confirmDialog(opts) {
  return new Promise((resolve) => {
    resolver = resolve;
    ui.modal = opts;
  });
}

export function resolveModal(value) {
  ui.modal = null;
  resolver?.(value);
  resolver = null;
}
