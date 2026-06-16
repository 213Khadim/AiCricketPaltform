<template>
  <AdminLayout>
    <Head title="Admin Dashboard" />
    <div class="admin-page-title">📊 Dashboard</div>

    <!-- Stats -->
    <div class="stats-row">
      <div class="stat-card">
        <div class="stat-card-label">Total Users</div>
        <div class="stat-card-value">{{ stats.users.toLocaleString() }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card-label">Blog Posts</div>
        <div class="stat-card-value">{{ stats.posts }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card-label">AI Requests</div>
        <div class="stat-card-value">{{ stats.ai_requests.toLocaleString() }}</div>
      </div>
      <div class="stat-card">
        <div class="stat-card-label">Revenue</div>
        <div class="stat-card-value">${{ Number(stats.revenue).toFixed(0) }}</div>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.1rem;margin-bottom:1.5rem">
      <!-- Recent Posts -->
      <div style="background:var(--card-bg);border:1px solid var(--border);border-radius:12px;padding:1.1rem">
        <div style="font-family:var(--font-display);font-size:0.95rem;font-weight:700;margin-bottom:0.9rem">📝 Recent Posts</div>
        <div v-for="post in recentPosts" :key="post.id" style="display:flex;justify-content:space-between;align-items:center;padding:0.5rem 0;border-bottom:1px solid rgba(30,74,50,0.5)">
          <span style="font-size:0.8rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;flex:1">{{ post.emoji }} {{ post.title }}</span>
          <span class="status-badge" :class="post.status === 'published' ? 'status-active' : 'status-draft'" style="margin-left:0.5rem;flex-shrink:0">{{ post.status }}</span>
        </div>
        <Link :href="route('admin.posts.index')" style="display:block;text-align:center;margin-top:0.75rem;color:var(--gold);font-size:0.78rem;text-decoration:none">View all posts →</Link>
      </div>

      <!-- Recent Users -->
      <div style="background:var(--card-bg);border:1px solid var(--border);border-radius:12px;padding:1.1rem">
        <div style="font-family:var(--font-display);font-size:0.95rem;font-weight:700;margin-bottom:0.9rem">👥 Recent Users</div>
        <div v-for="user in recentUsers" :key="user.id" style="display:flex;align-items:center;gap:0.65rem;padding:0.5rem 0;border-bottom:1px solid rgba(30,74,50,0.5)">
          <div style="width:28px;height:28px;border-radius:50%;background:var(--gold);color:var(--green-deep);display:flex;align-items:center;justify-content:center;font-size:0.7rem;font-weight:700;flex-shrink:0">{{ user.name[0] }}</div>
          <div style="flex:1;min-width:0">
            <div style="font-size:0.82rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ user.name }}</div>
            <div style="font-size:0.7rem;color:var(--text-muted)">{{ user.email }}</div>
          </div>
        </div>
        <Link :href="route('admin.users.index')" style="display:block;text-align:center;margin-top:0.75rem;color:var(--gold);font-size:0.78rem;text-decoration:none">View all users →</Link>
      </div>
    </div>

    <!-- AI Logs -->
    <div style="background:var(--card-bg);border:1px solid var(--border);border-radius:12px;padding:1.1rem">
      <div style="font-family:var(--font-display);font-size:0.95rem;font-weight:700;margin-bottom:0.9rem">🤖 Recent AI Requests</div>
      <div class="table-scroll">
        <table class="admin-table" style="background:transparent">
          <thead><tr><th>User</th><th>Type</th><th>Query</th><th>Time</th></tr></thead>
          <tbody>
            <tr v-for="log in aiLogs" :key="log.id">
              <td>{{ log.user }}</td>
              <td><span style="font-size:0.67rem;padding:0.13rem 0.4rem;border-radius:3px;background:rgba(123,97,255,0.15);color:#A78BFA">{{ log.type }}</span></td>
              <td style="color:var(--text-muted);max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ log.query }}</td>
              <td style="color:var(--text-muted);white-space:nowrap">{{ log.time }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
  stats:       Object,
  recentPosts: Array,
  recentUsers: Array,
  aiLogs:      Array,
});
</script>
