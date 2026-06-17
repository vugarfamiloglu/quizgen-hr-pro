<script setup>
import { ui, resolveModal } from '../store';
</script>

<template>
  <div class="toasts" aria-live="polite">
    <div v-for="t in ui.toasts" :key="t.id" :class="['toast', t.kind]"><span class="b" /><span>{{ t.msg }}</span></div>
  </div>
  <div v-if="ui.modal" class="overlay" @click.self="resolveModal(false)">
    <div class="modal" role="dialog" aria-modal="true">
      <h3>{{ ui.modal.title }}</h3>
      <p v-if="ui.modal.body">{{ ui.modal.body }}</p>
      <div class="modal-actions">
        <button class="btn ghost" @click="resolveModal(false)">{{ ui.modal.cancel || 'Cancel' }}</button>
        <button :class="['btn', ui.modal.danger ? 'danger' : 'teal']" @click="resolveModal(true)">{{ ui.modal.ok || 'Confirm' }}</button>
      </div>
    </div>
  </div>
</template>
