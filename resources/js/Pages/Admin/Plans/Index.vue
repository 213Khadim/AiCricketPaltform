<template>
  <AdminLayout>
    <Head title="Subscription Plans" />
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;padding-bottom:0.85rem;border-bottom:1px solid var(--border)">
      <div class="admin-page-title" style="margin:0;padding:0;border:none">💳 Subscription Plans</div>
      <button class="btn-gold" @click="openModal()">+ New Plan</button>
    </div>

    <!-- Plans Grid -->
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1.25rem;margin-bottom:2rem">
      <div v-for="plan in plans" :key="plan.id" style="background:var(--card-bg);border:1px solid var(--border);border-radius:14px;padding:1.5rem;position:relative">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:0.75rem">
          <div>
            <div style="font-family:var(--font-display);font-size:1.2rem;font-weight:700">{{ plan.name }}</div>
            <div style="font-size:0.72rem;color:var(--text-muted)">{{ plan.subscriptions_count }} subscribers</div>
          </div>
          <span :class="plan.is_active ? 'status-active' : 'status-draft'" class="status-badge">{{ plan.is_active ? 'Active' : 'Inactive' }}</span>
        </div>
        <div style="font-family:var(--font-display);font-size:2rem;font-weight:900;color:var(--gold);margin-bottom:0.5rem">
          ${{ plan.price }}<span style="font-size:0.9rem;font-weight:400;color:var(--text-muted)">/{{ plan.interval }}</span>
        </div>
        <div style="font-size:0.8rem;color:var(--text-muted);margin-bottom:1rem">
          <div>🤖 {{ plan.ai_chat_limit }} chat/day</div>
          <div>✍️ {{ plan.ai_story_limit }} stories/day</div>
        </div>
        <div style="display:flex;gap:0.5rem">
          <button class="table-action" @click="openModal(plan)" style="flex:1;text-align:center">✏️ Edit</button>
          <button class="table-action danger" @click="deletePlan(plan)">🗑</button>
        </div>
      </div>
    </div>

    <!-- Modal -->
    <div v-if="showModal" style="position:fixed;inset:0;background:rgba(0,0,0,0.78);z-index:2000;display:flex;align-items:center;justify-content:center;padding:1rem" @click.self="showModal=false">
      <div style="background:var(--card-bg);border:1px solid var(--border);border-radius:16px;padding:1.5rem;width:100%;max-width:480px;position:relative">
        <button @click="showModal=false" style="position:absolute;top:1rem;right:1rem;background:none;border:none;color:var(--text-muted);font-size:1.25rem;cursor:pointer">✕</button>
        <h3 style="font-family:var(--font-display);font-size:1.2rem;font-weight:700;margin-bottom:1.1rem">{{ editingPlan ? 'Edit Plan' : 'New Plan' }}</h3>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem">
          <div class="form-group" style="grid-column:1/-1">
            <label class="form-label">Plan Name *</label>
            <input class="form-input" v-model="form.name" placeholder="e.g. Pro"/>
          </div>
          <div class="form-group" v-if="!editingPlan">
            <label class="form-label">Slug *</label>
            <input class="form-input" v-model="form.slug" placeholder="e.g. pro"/>
          </div>
          <div class="form-group">
            <label class="form-label">Price (USD) *</label>
            <input class="form-input" type="number" v-model="form.price" step="0.01" min="0" placeholder="9.99"/>
          </div>
          <div class="form-group">
            <label class="form-label">Interval</label>
            <select class="form-input" v-model="form.interval">
              <option value="month">Monthly</option>
              <option value="year">Yearly</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Chat Limit / Day</label>
            <input class="form-input" type="number" v-model="form.ai_chat_limit" min="0" placeholder="50"/>
          </div>
          <div class="form-group">
            <label class="form-label">Story Limit / Day</label>
            <input class="form-input" type="number" v-model="form.ai_story_limit" min="0" placeholder="10"/>
          </div>
          <div class="form-group" v-if="editingPlan">
            <label class="form-label">Status</label>
            <select class="form-input" v-model="form.is_active">
              <option :value="true">Active</option>
              <option :value="false">Inactive</option>
            </select>
          </div>
        </div>
        <div style="display:flex;gap:0.65rem;justify-content:flex-end;margin-top:1rem">
          <button @click="showModal=false" style="background:transparent;border:1px solid var(--border);color:var(--text-muted);padding:0.58rem 1.1rem;border-radius:8px;font-size:0.83rem;cursor:pointer">Cancel</button>
          <button class="btn-gold" @click="savePlan">{{ editingPlan ? 'Update' : 'Create Plan' }}</button>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({ plans: Array });

const showModal   = ref(false);
const editingPlan = ref(null);
const form = ref({ name: '', slug: '', price: '', interval: 'month', ai_chat_limit: 10, ai_story_limit: 3, is_active: true });

function openModal(plan = null) {
  editingPlan.value = plan;
  if (plan) {
    form.value = { name: plan.name, slug: plan.slug, price: plan.price, interval: plan.interval, ai_chat_limit: plan.ai_chat_limit, ai_story_limit: plan.ai_story_limit, is_active: plan.is_active };
  } else {
    form.value = { name: '', slug: '', price: '', interval: 'month', ai_chat_limit: 10, ai_story_limit: 3, is_active: true };
  }
  showModal.value = true;
}

function savePlan() {
  if (editingPlan.value) {
    router.patch(route('admin.plans.update', editingPlan.value.id), form.value, { onSuccess: () => showModal.value = false });
  } else {
    router.post(route('admin.plans.store'), form.value, { onSuccess: () => showModal.value = false });
  }
}

function deletePlan(plan) {
  if (confirm(`Delete plan "${plan.name}"?`)) {
    router.delete(route('admin.plans.destroy', plan.id));
  }
}
</script>
