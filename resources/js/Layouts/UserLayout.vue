<template>
  <div style="min-height:100vh;background:var(--green-deep);color:var(--cream);font-family:var(--font-body)">
    <!-- Top bar -->
    <div style="position:fixed;top:0;left:0;right:0;z-index:900;background:rgba(10,42,26,0.98);border-bottom:1px solid var(--border);height:56px;display:flex;align-items:center;padding:0 1.25rem;gap:1rem">
      <Link :href="route('home')" style="font-family:var(--font-display);font-size:1.2rem;font-weight:900;color:var(--gold);text-decoration:none">🏏 CricketAI</Link>
      <div style="margin-left:auto;display:flex;align-items:center;gap:0.75rem">
        <span style="font-size:0.82rem;color:var(--text-muted)">{{ user?.name }}</span>
        <form @submit.prevent="logout"><button type="submit" class="btn-sm-ghost">Logout</button></form>
      </div>
    </div>

    <div style="display:flex;padding-top:56px;min-height:100vh">
      <!-- Sidebar -->
      <div class="user-sidebar">
        <div style="padding:1rem 0">
          <!-- Avatar -->
          <div style="padding:1rem 1.25rem 1.25rem;border-bottom:1px solid var(--border);margin-bottom:0.5rem">
            <div style="width:48px;height:48px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--green-bright));display:flex;align-items:center;justify-content:center;font-family:var(--font-display);font-size:1.3rem;font-weight:900;color:var(--green-deep);margin-bottom:0.5rem">{{ user?.name?.[0]?.toUpperCase() }}</div>
            <div style="font-weight:600;font-size:0.88rem">{{ user?.name }}</div>
            <div style="font-size:0.72rem;color:var(--text-muted)">{{ user?.email }}</div>
          </div>

          <div v-for="item in menu" :key="item.route" class="user-menu-item" :class="{active: $page.url === item.href}">
            <Link :href="item.href">
              <span>{{ item.icon }}</span>{{ item.label }}
            </Link>
          </div>
        </div>
      </div>

      <!-- Content -->
      <div style="flex:1;padding:1.5rem;overflow-x:hidden;max-width:100%">
        <div v-if="$page.props.flash?.success" class="flash-success">{{ $page.props.flash.success }}</div>
        <div v-if="$page.props.flash?.error" class="flash-error">{{ $page.props.flash.error }}</div>
        <slot />
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';

const page = usePage();
const user = page.props.auth?.user;

const menu = [
  { icon: '📊', label: 'Dashboard',    href: route('user.dashboard') },
  { icon: '💳', label: 'Subscription', href: route('user.subscription') },
  { icon: '🧾', label: 'Transactions', href: route('user.transactions') },
];

function logout() {
  router.post(route('logout'));
}
</script>

<style scoped>
.user-sidebar{width:220px;background:var(--card-bg);border-right:1px solid var(--border);min-height:calc(100vh - 56px);flex-shrink:0}
.user-menu-item a{display:flex;align-items:center;gap:0.7rem;padding:0.75rem 1.25rem;font-size:0.85rem;font-weight:500;color:var(--text-muted);text-decoration:none;transition:all 0.2s}
.user-menu-item.active a,.user-menu-item a:hover{color:var(--gold);background:rgba(212,175,55,0.08)}
</style>
