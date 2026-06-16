<template>
  <div>
    <!-- TOP NAV -->
    <nav>
      <Link :href="route('home')" class="nav-logo">
        <span class="ball">🏏</span> CricketAI
      </Link>

      <div class="nav-desktop-links">
        <Link :href="route('home')" :class="{active: $page.url === '/'}">🏠 Home</Link>
        <Link :href="route('blog.index')" :class="{active: $page.url.startsWith('/blog')}">📰 Blog</Link>
        <Link :href="route('ai.chat')" :class="{active: $page.url === '/ai/chat'}">🤖 AI Chat</Link>
        <Link :href="route('ai.story')" :class="{active: $page.url === '/ai/story'}">✍️ Story Maker</Link>
      </div>

      <div class="nav-right-btns">
        <template v-if="$page.props.auth.user">
          <Link :href="route('user.dashboard')" class="btn-ghost">Dashboard</Link>
          <form @submit.prevent="logout" style="display:inline">
            <button type="submit" class="btn-primary">Logout</button>
          </form>
        </template>
        <template v-else>
          <Link :href="route('ai.chat')" class="btn-ghost">Ask AI</Link>
          <Link :href="route('login')" class="btn-primary">Sign In</Link>
        </template>
      </div>

      <button class="hamburger" @click="drawerOpen = true">☰</button>
    </nav>

    <!-- MOBILE DRAWER -->
    <div class="drawer-overlay" :class="{open: drawerOpen}" @click="drawerOpen = false"></div>
    <div class="drawer" :class="{open: drawerOpen}">
      <div class="drawer-header">
        <span class="drawer-logo">🏏 CricketAI</span>
        <button class="drawer-close" @click="drawerOpen = false">✕</button>
      </div>
      <Link class="drawer-item" :href="route('home')" @click="drawerOpen=false"><span class="di-icon">🏠</span>Home</Link>
      <Link class="drawer-item" :href="route('blog.index')" @click="drawerOpen=false"><span class="di-icon">📰</span>Blog</Link>
      <Link class="drawer-item" :href="route('ai.chat')" @click="drawerOpen=false"><span class="di-icon">🤖</span>AI Chat</Link>
      <Link class="drawer-item" :href="route('ai.story')" @click="drawerOpen=false"><span class="di-icon">✍️</span>Story Maker</Link>
      <div style="margin-top:auto;padding:1rem 1.25rem;border-top:1px solid var(--border)">
        <template v-if="$page.props.auth.user">
          <Link :href="route('user.dashboard')" class="btn-primary" style="width:100%;padding:0.7rem;display:block;text-align:center">My Dashboard</Link>
        </template>
        <template v-else>
          <Link :href="route('login')" class="btn-primary" style="width:100%;padding:0.7rem;display:block;text-align:center">Sign In / Register</Link>
        </template>
      </div>
    </div>

    <!-- BOTTOM NAV (mobile) -->
    <div class="bottom-nav">
      <Link class="bn-item" :class="{active: $page.url === '/'}" :href="route('home')"><span class="bn-icon">🏠</span><span class="bn-label">Home</span></Link>
      <Link class="bn-item" :class="{active: $page.url.startsWith('/blog')}" :href="route('blog.index')"><span class="bn-icon">📰</span><span class="bn-label">Blog</span></Link>
      <Link class="bn-item" :class="{active: $page.url === '/ai/chat'}" :href="route('ai.chat')"><span class="bn-icon">🤖</span><span class="bn-label">AI Chat</span></Link>
      <Link class="bn-item" :class="{active: $page.url === '/ai/story'}" :href="route('ai.story')"><span class="bn-icon">✍️</span><span class="bn-label">Stories</span></Link>
      <Link class="bn-item" :class="{active: $page.url.startsWith('/dashboard')}" :href="$page.props.auth.user ? route('user.dashboard') : route('login')"><span class="bn-icon">👤</span><span class="bn-label">Profile</span></Link>
    </div>

    <!-- TOAST -->
    <div class="toast" v-if="toast">{{ toast }}</div>

    <!-- MAIN -->
    <main>
      <slot />
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';

const drawerOpen = ref(false);
const toast = ref('');
const page = usePage();

// Show flash messages as toast
onMounted(() => {
  const flash = page.props.flash;
  if (flash?.success) showToast(flash.success);
  if (flash?.error) showToast(flash.error);
});

let toastTimer;
function showToast(msg) {
  toast.value = msg;
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toast.value = '', 2500);
}

function logout() {
  router.post(route('logout'));
}
</script>

<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --green-deep:#0A2A1A;--green-mid:#1C3D2E;--green-bright:#2E7D52;
  --gold:#D4AF37;--gold-light:#F0D060;--cream:#F5F0E8;--red:#C0392B;
  --text-muted:#8BA898;--card-bg:#112B1C;--border:#1E4A32;
  --font-display:'Playfair Display',serif;--font-body:'Inter',sans-serif;
  --nav-h:60px;--bottom-nav-h:64px;
}
html{scroll-behavior:smooth}
body{background:var(--green-deep);color:var(--cream);font-family:var(--font-body);min-height:100vh;overflow-x:hidden}
::-webkit-scrollbar{width:4px}
::-webkit-scrollbar-track{background:var(--green-mid)}
::-webkit-scrollbar-thumb{background:var(--gold);border-radius:2px}

nav{position:fixed;top:0;left:0;right:0;z-index:900;background:rgba(10,42,26,0.97);backdrop-filter:blur(12px);border-bottom:1px solid var(--border);height:var(--nav-h);display:flex;align-items:center;padding:0 1rem;gap:1rem}
.nav-logo{font-family:var(--font-display);font-size:1.3rem;font-weight:900;color:var(--gold);cursor:pointer;display:flex;align-items:center;gap:0.4rem;white-space:nowrap;text-decoration:none}
.nav-logo .ball{width:20px;height:20px;background:var(--red);border-radius:50%;animation:spin 8s linear infinite;display:inline-block}
@keyframes spin{to{transform:rotate(360deg)}}
.nav-desktop-links{display:flex;gap:0.15rem;flex:1}
.nav-desktop-links a{background:none;border:none;color:var(--text-muted);font-family:var(--font-body);font-size:0.82rem;font-weight:500;padding:0.45rem 0.8rem;border-radius:6px;cursor:pointer;transition:all 0.2s;white-space:nowrap;text-decoration:none}
.nav-desktop-links a:hover,.nav-desktop-links a.active{color:var(--gold);background:rgba(212,175,55,0.1)}
.nav-right-btns{display:flex;gap:0.5rem;margin-left:auto;align-items:center}
.btn-primary{background:var(--gold);color:var(--green-deep);border:none;padding:0.45rem 1rem;border-radius:6px;font-weight:700;font-size:0.82rem;cursor:pointer;transition:all 0.2s;white-space:nowrap;text-decoration:none}
.btn-primary:hover{background:var(--gold-light)}
.btn-ghost{background:transparent;color:var(--cream);border:1px solid var(--border);padding:0.45rem 1rem;border-radius:6px;font-weight:500;font-size:0.82rem;cursor:pointer;transition:all 0.2s;white-space:nowrap;text-decoration:none}
.btn-ghost:hover{border-color:var(--gold);color:var(--gold)}
.hamburger{display:none;background:none;border:none;color:var(--cream);font-size:1.4rem;cursor:pointer;padding:0.3rem;margin-left:auto}
.drawer-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:1100}
.drawer-overlay.open{display:block}
.drawer{position:fixed;top:0;right:0;bottom:0;width:260px;background:var(--card-bg);border-left:1px solid var(--border);z-index:1200;transform:translateX(100%);transition:transform 0.3s ease;display:flex;flex-direction:column;padding:1.5rem 0}
.drawer.open{transform:translateX(0)}
.drawer-header{display:flex;align-items:center;justify-content:space-between;padding:0 1.25rem 1.25rem;border-bottom:1px solid var(--border);margin-bottom:0.75rem}
.drawer-logo{font-family:var(--font-display);font-size:1.2rem;font-weight:900;color:var(--gold)}
.drawer-close{background:none;border:none;color:var(--text-muted);font-size:1.4rem;cursor:pointer}
.drawer-item{display:flex;align-items:center;gap:0.85rem;padding:0.9rem 1.25rem;cursor:pointer;font-size:0.9rem;font-weight:500;color:var(--text-muted);transition:all 0.2s;text-decoration:none}
.drawer-item:hover,.drawer-item.active{color:var(--gold);background:rgba(212,175,55,0.08)}
.di-icon{font-size:1.1rem;width:22px;text-align:center}
.bottom-nav{display:none;position:fixed;bottom:0;left:0;right:0;height:var(--bottom-nav-h);background:rgba(10,42,26,0.97);backdrop-filter:blur(12px);border-top:1px solid var(--border);z-index:900;align-items:center;justify-content:space-around;padding:0 0.25rem}
.bn-item{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:0.2rem;cursor:pointer;padding:0.3rem;border-radius:8px;transition:all 0.2s;min-width:0;text-decoration:none}
.bn-icon{font-size:1.2rem;line-height:1}
.bn-label{font-size:0.58rem;font-weight:600;color:var(--text-muted);white-space:nowrap;text-overflow:ellipsis;overflow:hidden;width:100%;text-align:center;text-transform:uppercase;letter-spacing:0.04em}
.bn-item.active .bn-icon{filter:drop-shadow(0 0 4px var(--gold))}
.bn-item.active .bn-label{color:var(--gold)}
main{padding-top:var(--nav-h);min-height:100vh}

/* Shared utility */
.section{padding:2.5rem 1rem;max-width:1200px;margin:0 auto}
.section-header{display:flex;align-items:baseline;justify-content:space-between;margin-bottom:1.5rem;gap:1rem;flex-wrap:wrap}
.section-title{font-family:var(--font-display);font-size:1.6rem;font-weight:700}
.section-title span{color:var(--gold)}
.card-bg{background:var(--card-bg)}
.cards-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.25rem}
.blog-card{background:var(--card-bg);border:1px solid var(--border);border-radius:12px;overflow:hidden;cursor:pointer;transition:all 0.25s;display:flex;flex-direction:column;text-decoration:none}
.blog-card:hover{transform:translateY(-3px);border-color:var(--gold);box-shadow:0 10px 32px rgba(0,0,0,0.4)}
.card-thumb{height:150px;position:relative;overflow:hidden}
.card-thumb-inner{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:3.2rem;transition:transform 0.4s}
.blog-card:hover .card-thumb-inner{transform:scale(1.08)}
.card-category{padding:0.2rem 0.55rem;border-radius:4px;font-size:0.62rem;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;position:absolute;top:0.65rem;left:0.65rem}
.cat-ipl{background:rgba(212,175,55,0.2);color:var(--gold);border:1px solid rgba(212,175,55,0.4)}
.cat-psl{background:rgba(0,130,200,0.2);color:#60CFFF;border:1px solid rgba(0,130,200,0.4)}
.cat-international{background:rgba(192,57,43,0.2);color:#FF6B6B;border:1px solid rgba(192,57,43,0.4)}
.cat-analysis{background:rgba(123,97,255,0.2);color:#A78BFA;border:1px solid rgba(123,97,255,0.4)}
.card-body{padding:1.1rem;flex:1;display:flex;flex-direction:column;gap:0.4rem}
.card-title{font-family:var(--font-display);font-size:0.95rem;font-weight:700;line-height:1.4;color:var(--cream)}
.card-excerpt{font-size:0.8rem;color:var(--text-muted);line-height:1.55;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.card-meta{display:flex;align-items:center;gap:0.6rem;font-size:0.72rem;color:var(--text-muted);margin-top:auto;padding-top:0.65rem;border-top:1px solid var(--border);flex-wrap:wrap}
.toast{position:fixed;bottom:5rem;left:50%;transform:translateX(-50%);background:var(--green-bright);color:white;padding:0.65rem 1.1rem;border-radius:8px;font-size:0.82rem;font-weight:600;z-index:9999;animation:toastIn 0.3s ease;box-shadow:0 6px 20px rgba(0,0,0,0.35);white-space:nowrap}
@keyframes toastIn{from{transform:translateX(-50%) translateY(16px);opacity:0}to{transform:translateX(-50%) translateY(0);opacity:1}}
.form-group{margin-bottom:0.9rem}
.form-label{font-size:0.75rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:0.35rem;display:block}
.form-input,.form-select{width:100%;background:var(--green-mid);border:1px solid var(--border);border-radius:8px;padding:0.62rem 0.85rem;color:var(--cream);font-family:var(--font-body);font-size:0.86rem;outline:none;transition:border-color 0.2s}
.form-input:focus,.form-select:focus{border-color:var(--gold)}
.form-input::placeholder{color:var(--text-muted)}
.ai-badge{display:inline-flex;align-items:center;gap:0.35rem;background:rgba(123,97,255,0.15);border:1px solid rgba(123,97,255,0.3);color:#A78BFA;border-radius:999px;padding:0.22rem 0.65rem;font-size:0.67rem;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0.6rem}
.ai-dot{width:5px;height:5px;background:#A78BFA;border-radius:50%;animation:pulse 1.5s ease-in-out infinite}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:0.5;transform:scale(0.8)}}
@keyframes typingBounce{0%,80%,100%{transform:translateY(0)}40%{transform:translateY(-7px)}}
@media(max-width:640px){
  :root{--nav-h:56px;--bottom-nav-h:60px}
  body{padding-bottom:var(--bottom-nav-h)}
  nav{padding:0 1rem}
  .nav-desktop-links,.nav-right-btns{display:none}
  .hamburger{display:block}
  .bottom-nav{display:flex}
  .section{padding:1.75rem 0.9rem}
  .cards-grid{grid-template-columns:1fr;gap:1rem}
  .toast{bottom:calc(var(--bottom-nav-h) + 0.75rem)}
}
</style>
