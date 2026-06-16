<template>
  <AdminLayout>
    <Head title="Users" />
    <div class="admin-page-title">👥 Users</div>

    <div class="table-scroll">
      <table class="admin-table">
        <thead><tr><th>User</th><th>Email</th><th>Subscriptions</th><th>AI Requests</th><th>Joined</th><th>Actions</th></tr></thead>
        <tbody>
          <tr v-for="user in users.data" :key="user.id">
            <td>
              <div style="display:flex;align-items:center;gap:0.5rem">
                <div style="width:28px;height:28px;border-radius:50%;background:var(--gold);color:var(--green-deep);display:flex;align-items:center;justify-content:center;font-size:0.7rem;font-weight:700;flex-shrink:0">{{ user.name[0] }}</div>
                <span>{{ user.name }}</span>
              </div>
            </td>
            <td style="color:var(--text-muted)">{{ user.email }}</td>
            <td>{{ user.subscriptions_count }}</td>
            <td>{{ user.ai_usage_logs_count }}</td>
            <td style="color:var(--text-muted);white-space:nowrap">{{ formatDate(user.created_at) }}</td>
            <td style="white-space:nowrap">
              <button class="table-action danger" @click="deleteUser(user)">🗑 Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({ users: Object });

function formatDate(d) {
  return new Date(d).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

function deleteUser(user) {
  if (confirm(`Delete user "${user.name}"? This cannot be undone.`)) {
    router.delete(route('admin.users.destroy', user.id));
  }
}
</script>
