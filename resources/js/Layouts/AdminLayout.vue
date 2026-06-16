<template>
  <div style="min-height:100vh;background:var(--green-deep);color:var(--cream);font-family:var(--font-body)">
    <!-- Admin Top Bar -->
    <div style="position:fixed;top:0;left:0;right:0;z-index:900;background:rgba(10,42,26,0.98);border-bottom:1px solid var(--border);height:56px;display:flex;align-items:center;padding:0 1.25rem;gap:1rem">
      <span style="font-family:var(--font-display);font-size:1.2rem;font-weight:900;color:var(--gold)">🏏 CricketAI Admin</span>
      <div style="margin-left:auto;display:flex;align-items:center;gap:0.75rem">
        <span style="font-size:0.82rem;color:var(--text-muted)">{{ admin?.name }}</span>
        <form @submit.prevent="logout">
          <button type="submit" class="btn-sm-ghost">Logout</button>
        </form>
      </div>
    </div>

    <div style="display:flex;padding-top:56px;min-height:100vh">
      <!-- Sidebar -->
      <div class="admin-sidebar" :class="{open: sidebarOpen}">
        <div style="padding:1.1rem 0">
          <div v-for="item in menu" :key="item.route" class="admin-menu-item" :class="{active: $page.url.startsWith(item.prefix || item.href)}">
            <Link :href="item.href" @click="sidebarOpen=false">
              <span class="admin-menu-icon">{{ item.icon }}</span>{{ item.label }}
            </Link>
          </div>
          <div style="margin-top:1rem;padding:0.75rem 1.25rem;border-top:1px solid var(--border)">
            <Link :href="route('home')" style="font-size:0.78rem;color:var(--text-muted);text-decoration:none">← Back to Site</Link>
          </div>
        </div>
      </div>

      <!-- Mobile overlay -->
      <div v-if="sidebarOpen" style="position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:149" @click="sidebarOpen=false"></div>

      <!-- Content -->
      <div class="admin-content-wrap">
        <!-- Mobile menu button -->
        <button class="mobile-menu-btn" @click="sidebarOpen=true">☰ Menu</button>

        <!-- Flash messages -->
        <div v-if="$page.props.flash?.success" class="flash-success">{{ $page.props.flash.success }}</div>
        <div v-if="$page.props.flash?.error" class="flash-error">{{ $page.props.flash.error }}</div>

        <slot />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';

const page = usePage();
const admin = page.props.admin;
const sidebarOpen = ref(false);

const menu = [
  { icon: '📊', label: 'Dashboard',  href: route('admin.dashboard'),     prefix: '/admin' },
  { icon: '📝', label: 'Blog Posts', href: route('admin.posts.index'),   prefix: '/admin/posts' },
  { icon: '👥', label: 'Users',      href: route('admin.users.index'),   prefix: '/admin/users' },
  { icon: '💳', label: 'Plans',      href: route('admin.plans.index'),   prefix: '/admin/plans' },
];

function logout() {
  router.post(route('admin.logout'));
}
</script>

<style>
:root{
  --green-deep:#0A2A1A;--green-mid:#1C3D2E;--green-bright:#2E7D52;
  --gold:#D4AF37;--gold-light:#F0D060;--cream:#F5F0E8;--red:#C0392B;
  --text-muted:#8BA898;--card-bg:#112B1C;--border:#1E4A32;
  --font-display:'Playfair Display',serif;--font-body:'Inter',sans-serif;
}
body{background:var(--green-deep);color:var(--cream);font-family:var(--font-body)}
.admin-sidebar{width:210px;background:var(--card-bg);border-right:1px solid var(--border);min-height:calc(100vh - 56px);flex-shrink:0}
.admin-menu-item a{display:flex;align-items:center;gap:0.7rem;padding:0.7rem 1.25rem;font-size:0.83rem;font-weight:500;color:var(--text-muted);transition:all 0.2s;text-decoration:none;position:relative}
.admin-menu-item.active a,.admin-menu-item a:hover{color:var(--gold);background:rgba(212,175,55,0.08)}
.admin-menu-item.active a::before{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;background:var(--gold);border-radius:0 2px 2px 0}
.admin-menu-icon{font-size:1rem;width:18px;text-align:center}
.admin-content-wrap{flex:1;padding:1.5rem;overflow-x:hidden;max-width:100%}
.admin-page-title{font-family:var(--font-display);font-size:1.4rem;font-weight:700;margin-bottom:1.25rem;padding-bottom:0.85rem;border-bottom:1px solid var(--border)}
.stats-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:0.85rem;margin-bottom:1.75rem}
.stat-card{background:var(--card-bg);border:1px solid var(--border);border-radius:12px;padding:1.1rem}
.stat-card-label{font-size:0.7rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.07em;margin-bottom:0.4rem}
.stat-card-value{font-family:var(--font-display);font-size:1.8rem;font-weight:900;color:var(--gold)}
.table-scroll{overflow-x:auto;-webkit-overflow-scrolling:touch;border-radius:12px}
.admin-table{width:100%;border-collapse:collapse;background:var(--card-bg);min-width:520px}
.admin-table th{background:var(--green-mid);padding:0.65rem 0.85rem;text-align:left;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-muted);border-bottom:1px solid var(--border);white-space:nowrap}
.admin-table td{padding:0.75rem 0.85rem;font-size:0.82rem;border-bottom:1px solid rgba(30,74,50,0.5)}
.admin-table tr:last-child td{border-bottom:none}
.admin-table tr:hover td{background:rgba(46,125,82,0.05)}
.status-badge{padding:0.18rem 0.5rem;border-radius:4px;font-size:0.67rem;font-weight:700;white-space:nowrap}
.status-active{background:rgba(76,175,80,0.15);color:#4CAF50}
.status-draft{background:rgba(255,193,7,0.15);color:#FFC107}
.table-action{background:none;border:1px solid var(--border);color:var(--text-muted);padding:0.18rem 0.45rem;border-radius:4px;font-size:0.7rem;cursor:pointer;transition:all 0.2s;margin-right:0.25rem}
.table-action:hover{border-color:var(--gold);color:var(--gold)}
.table-action.danger:hover{border-color:var(--red);color:var(--red)}
.btn-sm-ghost{background:transparent;color:var(--text-muted);border:1px solid var(--border);padding:0.3rem 0.75rem;border-radius:6px;font-size:0.78rem;cursor:pointer}
.btn-sm-ghost:hover{color:var(--cream);border-color:var(--cream)}
.form-input,.form-select,.form-textarea{width:100%;background:var(--green-mid);border:1px solid var(--border);border-radius:8px;padding:0.62rem 0.85rem;color:var(--cream);font-family:var(--font-body);font-size:0.86rem;outline:none;transition:border-color 0.2s}
.form-input:focus,.form-select:focus,.form-textarea:focus{border-color:var(--gold)}
.form-input::placeholder,.form-textarea::placeholder{color:var(--text-muted)}
.form-label{font-size:0.75rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:0.35rem;display:block}
.form-group{margin-bottom:0.9rem}
.btn-gold{background:var(--gold);color:var(--green-deep);border:none;padding:0.58rem 1.35rem;border-radius:8px;font-weight:700;font-size:0.83rem;cursor:pointer;transition:all 0.2s}
.btn-gold:hover{background:var(--gold-light)}
.flash-success{background:rgba(76,175,80,0.15);border:1px solid rgba(76,175,80,0.3);color:#4CAF50;padding:0.75rem 1rem;border-radius:8px;margin-bottom:1rem;font-size:0.85rem}
.flash-error{background:rgba(192,57,43,0.15);border:1px solid rgba(192,57,43,0.3);color:#EF5350;padding:0.75rem 1rem;border-radius:8px;margin-bottom:1rem;font-size:0.85rem}
.mobile-menu-btn{display:none;background:var(--card-bg);border:1px solid var(--border);color:var(--cream);padding:0.4rem 0.85rem;border-radius:8px;font-size:0.82rem;cursor:pointer;margin-bottom:1rem}
@media(max-width:768px){
  .admin-sidebar{position:fixed;top:56px;left:0;bottom:0;z-index:150;transform:translateX(-100%);transition:transform 0.3s}
  .admin-sidebar.open{transform:translateX(0)}
  .mobile-menu-btn{display:block}
  .admin-content-wrap{padding:1rem 0.75rem}
}
</style>
