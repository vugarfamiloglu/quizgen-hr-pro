<script setup>
import { onMounted, ref } from 'vue';
import Icon from '../components/Icon.vue';
import { api } from '../api';
import { toast, confirmDialog } from '../store';

const users = ref([]);
const open = ref(false);
const f = ref({ name: '', email: '', role: 'employee', department: '', password: 'Quiz1234!' });

async function load() { users.value = await api.users(); }
onMounted(load);

async function create() {
  if (!f.value.name.trim() || !f.value.email.trim()) return;
  try {
    await api.createUser(f.value);
    toast('success', 'Employee added');
    open.value = false;
    f.value = { name: '', email: '', role: 'employee', department: '', password: 'Quiz1234!' };
    load();
  } catch (e) { toast('error', e.response?.data?.message || 'Could not create user'); }
}
async function del(u) {
  if (await confirmDialog({ title: 'Delete user?', body: `Remove ${u.name} and all their attempts?`, ok: 'Delete', danger: true })) {
    try { await api.deleteUser(u.id); toast('success', 'User removed'); load(); }
    catch (e) { toast('error', e.response?.data?.message || 'Could not delete'); }
  }
}
</script>

<template>
  <div class="page-head spread wrap">
    <div><h2 class="page-h">Employees</h2><p class="page-sub">Manage staff accounts and review their assessment progress.</p></div>
    <button class="btn teal" @click="open = true"><Icon name="plus" :size="15" />New employee</button>
  </div>

  <div class="card">
    <div class="tablewrap" v-resizable>
      <table class="rt">
        <thead><tr><th>Name</th><th style="width:130px">Role</th><th style="width:150px">Department</th><th style="width:110px">Completed</th><th style="width:90px">Avg</th><th style="width:90px">Actions</th></tr></thead>
        <tbody>
          <tr v-for="u in users" :key="u.id">
            <td><b>{{ u.name }}</b><div class="faint mono" style="font-size:11px">{{ u.email }}</div></td>
            <td><span :class="u.role === 'admin' ? 'pill teal' : 'cat'">{{ u.role === 'admin' ? 'Admin' : 'Employee' }}</span></td>
            <td>{{ u.department || '—' }}</td>
            <td class="mono">{{ u.completed }}</td>
            <td class="mono">{{ u.avg }}%</td>
            <td><button class="btn ghost sm" @click="del(u)"><Icon name="trash" :size="13" /></button></td>
          </tr>
          <tr v-if="!users.length"><td colspan="6"><div class="empty"><span class="i"><Icon name="users" :size="20" /></span>No users.</div></td></tr>
        </tbody>
      </table>
    </div>
  </div>

  <div v-if="open" class="overlay" @click.self="open = false">
    <form class="modal" @submit.prevent="create">
      <h3>New employee</h3>
      <div class="field"><label>Full name</label><input class="input" v-model="f.name" autofocus required /></div>
      <div class="field"><label>Email</label><input class="input" type="email" v-model="f.email" required /></div>
      <div class="grid2">
        <div class="field"><label>Role</label><select class="select" v-model="f.role"><option value="employee">Employee</option><option value="admin">Admin</option></select></div>
        <div class="field"><label>Department</label><input class="input" v-model="f.department" /></div>
      </div>
      <div class="field"><label>Temporary password</label><input class="input mono" v-model="f.password" /></div>
      <div class="modal-actions"><button type="button" class="btn ghost" @click="open = false">Cancel</button><button class="btn teal" type="submit">Create</button></div>
    </form>
  </div>
</template>
