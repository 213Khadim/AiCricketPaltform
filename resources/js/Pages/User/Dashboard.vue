<template>
  <UserLayout>
    <Head title="My Dashboard" />
    <div style="font-family:var(--font-display);font-size:1.4rem;font-weight:700;margin-bottom:1.5rem;color:var(--cream)">
      Welcome back, {{ user.name }}! 👋
    </div>

    <!-- Subscription status -->
    <div style="background:var(--card-bg);border:1px solid var(--border);border-radius:14px;padding:1.5rem;margin-bottom:1.5rem">
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem">
        <div>
          <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--text-muted);margin-bottom:0.3rem">Current Plan</div>
          <div style="font-family:var(--font-display);font-size:1.6rem;font-weight:900;color:var(--gold)">
            {{ subscription ? subscription.plan.name : 'Free' }}
          </div>
          <div v-if="subscription" style="font-size:0.75rem;color:var(--text-muted);margin-top:0.25rem">
            Expires: {{ formatDate(subscription.expires_at) }}
          </div>
        </div>
        <Link :href="route('user.subscription')" style="background:var(--gold);color:var(--green-deep);border:none;padding:0.65rem 1.25rem;border-radius:8px;font-weight:700;font-size:0.85rem;text-decoration:none;white-space:nowrap">
          {{ subscription ? 'Manage Plan' : '⚡ Upgrade' }}
        </Link>
      </div>
    </div>

    <!-- AI Usage Today -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem">
      <div style="background:var(--card-bg);border:1px solid var(--border);border-radius:12px;padding:1.1rem">
        <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin-bottom:0.4rem">AI Chat Today</div>
        <div style="font-family:var(--font-display);font-size:1.8rem;font-weight:900;color:var(--gold)">{{ aiUsageToday.chat }}</div>
        <div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.2rem">requests used</div>
      </div>
      <div style="background:var(--card-bg);border:1px solid var(--border);border-radius:12px;padding:1.1rem">
        <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:0.07em;color:var(--text-muted);margin-bottom:0.4rem">Stories Today</div>
        <div style="font-family:var(--font-display);font-size:1.8rem;font-weight:900;color:var(--gold)">{{ aiUsageToday.story }}</div>
        <div style="font-size:0.72rem;color:var(--text-muted);margin-top:0.2rem">generated</div>
      </div>
    </div>

    <!-- Quick Links -->
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:0.85rem">
      <Link :href="route('ai.chat')" class="quick-link">
        <span style="font-size:1.5rem">🤖</span>
        <span>AI Chat</span>
      </Link>
      <Link :href="route('ai.story')" class="quick-link">
        <span style="font-size:1.5rem">✍️</span>
        <span>Story Maker</span>
      </Link>
      <Link :href="route('blog.index')" class="quick-link">
        <span style="font-size:1.5rem">📰</span>
        <span>Read Blog</span>
      </Link>
      <Link :href="route('user.transactions')" class="quick-link">
        <span style="font-size:1.5rem">🧾</span>
        <span>Transactions</span>
      </Link>
    </div>
  </UserLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import UserLayout from '@/Layouts/UserLayout.vue';

defineProps({ user: Object, subscription: Object, aiUsageToday: Object });

function formatDate(d) {
  return new Date(d).toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' });
}
</script>

<style scoped>
.quick-link{background:var(--card-bg);border:1px solid var(--border);border-radius:12px;padding:1.1rem;display:flex;flex-direction:column;align-items:center;gap:0.5rem;cursor:pointer;text-decoration:none;color:var(--text-muted);font-size:0.83rem;font-weight:600;transition:all 0.2s;text-align:center}
.quick-link:hover{border-color:var(--gold);color:var(--gold);background:rgba(212,175,55,0.05)}
</style>
