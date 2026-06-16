<template>
  <AppLayout>
    <Head title="Home" />

    <!-- HERO -->
    <section class="hero">
      <div class="hero-glow"></div>
      <div class="hero-badge">⚡ AI-Powered Cricket Platform</div>
      <h1>Cricket Meets <span class="accent">Artificial Intelligence</span></h1>
      <p>Live updates, smart AI chat, creative stories — your complete cricket universe.</p>
      <div class="hero-btns">
        <Link :href="route('ai.chat')" class="btn-lg btn-gold">🤖 Ask AI</Link>
        <Link :href="route('blog.index')" class="btn-lg btn-outline">📰 Read News</Link>
      </div>
      <div class="hero-stats">
        <div class="stat"><div class="stat-num">2.4K+</div><div class="stat-label">Articles</div></div>
        <div class="stat"><div class="stat-num">50K+</div><div class="stat-label">AI Chats</div></div>
        <div class="stat"><div class="stat-num">8.2K+</div><div class="stat-label">Stories</div></div>
        <div class="stat"><div class="stat-num">120K+</div><div class="stat-label">Readers</div></div>
      </div>
    </section>

    <!-- TICKER -->
    <div class="ticker-wrap">
      <span class="ticker-label">LIVE</span>
      <div class="ticker-text">🏏 IND vs AUS: India 287/6 (48 ov) &nbsp;|&nbsp; 🔥 Virat Kohli 94* &nbsp;|&nbsp; 🏆 PSL Final: KK vs PZ Tomorrow &nbsp;|&nbsp; ⭐ Babar Azam #1 ODI &nbsp;|&nbsp; 🌍 WC 2027 squads out &nbsp;|&nbsp; 🏏 IND vs AUS: India 287/6 (48 ov) &nbsp;|&nbsp; 🔥 Virat Kohli 94* &nbsp;|&nbsp; 🏆 PSL Final: KK vs PZ Tomorrow &nbsp;|&nbsp; ⭐ Babar Azam #1 ODI &nbsp;|&nbsp; 🌍 WC 2027 squads out</div>
    </div>

    <div class="section">
      <!-- FEATURED -->
      <template v-if="featuredPost">
        <div class="section-header">
          <div><div class="section-title">Featured <span>Story</span></div></div>
        </div>
        <Link :href="route('blog.show', featuredPost.slug)" class="featured-card">
          <div class="featured-thumb">{{ featuredPost.emoji || '🏆' }}</div>
          <div class="featured-body">
            <div class="featured-tag">⭐ Editor's Pick · {{ featuredPost.category?.name }}</div>
            <div class="featured-title">{{ featuredPost.title }}</div>
            <div class="featured-excerpt">{{ featuredPost.excerpt }}</div>
            <div class="featured-footer">
              <span class="read-btn">Read →</span>
              <span style="font-size:0.75rem;color:var(--text-muted)">{{ formatDate(featuredPost.created_at) }} · {{ featuredPost.read_time }}</span>
            </div>
          </div>
        </Link>
      </template>

      <!-- LATEST ARTICLES -->
      <div class="section-header" style="margin-top:1.25rem">
        <div><div class="section-title">Latest <span>Articles</span></div><div style="font-size:0.82rem;color:var(--text-muted)">Freshest cricket coverage</div></div>
        <Link :href="route('blog.index')" style="color:var(--gold);font-size:0.82rem;font-weight:600;text-decoration:none">See all →</Link>
      </div>
      <div class="cards-grid">
        <Link class="blog-card" v-for="post in latestPosts" :key="post.id" :href="route('blog.show', post.slug)">
          <div class="card-thumb" :style="'background:linear-gradient(135deg,var(--green-mid),#0D3520)'">
            <div class="card-thumb-inner">{{ post.emoji }}</div>
            <span class="card-category" :class="'cat-' + (post.category?.name || '').toLowerCase()">{{ post.category?.name }}</span>
          </div>
          <div class="card-body">
            <div class="card-title">{{ post.title }}</div>
            <div class="card-excerpt">{{ post.excerpt }}</div>
            <div class="card-meta">
              <span>📅 {{ formatDate(post.created_at) }}</span>
              <span>👁 {{ post.views }}</span>
              <span>⏱ {{ post.read_time }}</span>
            </div>
          </div>
        </Link>
      </div>

      <!-- AI PROMO -->
      <Link :href="route('ai.story')" style="margin-top:1.5rem;background:linear-gradient(135deg,rgba(123,97,255,0.15),rgba(46,125,82,0.1));border:1px solid rgba(123,97,255,0.3);border-radius:14px;padding:1.5rem;display:flex;gap:1.1rem;align-items:center;flex-wrap:wrap;text-decoration:none">
        <div style="font-size:2.5rem">✍️</div>
        <div style="flex:1;min-width:160px">
          <div style="font-family:var(--font-display);font-size:1.1rem;font-weight:700;margin-bottom:0.3rem;color:var(--cream)">Try AI Story Maker</div>
          <div style="font-size:0.82rem;color:var(--text-muted)">Generate cricket fiction, motivation & fantasy stories with AI</div>
        </div>
        <span style="background:linear-gradient(135deg,#7B61FF,#5B41DF);color:white;padding:0.45rem 1rem;border-radius:6px;font-weight:700;font-size:0.82rem;white-space:nowrap">Generate →</span>
      </Link>
    </div>
  </AppLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  featuredPost: Object,
  latestPosts:  Array,
  categories:   Array,
});

function formatDate(dateStr) {
  if (!dateStr) return '';
  return new Date(dateStr).toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
}
</script>

<style scoped>
.hero{position:relative;overflow:hidden;background:linear-gradient(135deg,#061A0E 0%,#0A2A1A 40%,#0D3520 70%,#071509 100%);padding:4rem 1.5rem 3.5rem;text-align:center}
.hero-glow{position:absolute;bottom:0;left:50%;transform:translateX(-50%);width:140%;height:180px;background:radial-gradient(ellipse 70% 100% at 50% 100%,rgba(46,125,82,0.18) 0%,transparent 70%);pointer-events:none}
.hero-badge{display:inline-flex;align-items:center;gap:0.4rem;background:rgba(212,175,55,0.1);border:1px solid rgba(212,175,55,0.3);border-radius:999px;padding:0.3rem 0.85rem;font-size:0.7rem;font-weight:600;color:var(--gold);margin-bottom:1.25rem;letter-spacing:0.08em;text-transform:uppercase}
.hero h1{font-family:var(--font-display);font-size:clamp(2rem,7vw,4.5rem);font-weight:900;line-height:1.1;margin-bottom:0.9rem;max-width:820px;margin-left:auto;margin-right:auto;color:var(--cream)}
.accent{color:var(--gold)}
.hero p{font-size:clamp(0.9rem,3vw,1.1rem);color:var(--text-muted);max-width:540px;margin:0 auto 2rem;line-height:1.7}
.hero-btns{display:flex;gap:0.75rem;justify-content:center;flex-wrap:wrap;margin-bottom:2.5rem}
.btn-lg{padding:0.8rem 1.5rem;border-radius:8px;font-size:0.95rem;font-weight:700;cursor:pointer;transition:all 0.25s;border:none;flex:1;max-width:220px;min-width:140px;text-decoration:none;display:inline-flex;align-items:center;justify-content:center}
.btn-gold{background:var(--gold);color:var(--green-deep)}
.btn-gold:hover{background:var(--gold-light);transform:translateY(-2px);box-shadow:0 8px 24px rgba(212,175,55,0.3)}
.btn-outline{background:transparent;color:var(--cream);border:2px solid var(--border)}
.btn-outline:hover{border-color:var(--gold);color:var(--gold)}
.hero-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:0;text-align:center;background:rgba(28,61,46,0.5);border:1px solid var(--border);border-radius:12px;overflow:hidden;max-width:480px;margin:0 auto}
.stat{padding:1rem 0.5rem;border-right:1px solid var(--border)}
.stat:last-child{border-right:none}
.stat-num{font-family:var(--font-display);font-size:1.4rem;font-weight:900;color:var(--gold);line-height:1}
.stat-label{font-size:0.62rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.08em;margin-top:0.3rem}
.ticker-wrap{background:var(--green-mid);border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:0.55rem 1rem;display:flex;align-items:center;gap:0.75rem;overflow:hidden}
.ticker-label{background:var(--red);color:white;font-size:0.62rem;font-weight:800;padding:0.2rem 0.45rem;border-radius:3px;letter-spacing:0.08em;white-space:nowrap;text-transform:uppercase;flex-shrink:0}
.ticker-text{color:var(--cream);font-size:0.8rem;font-weight:500;white-space:nowrap;animation:tickerMove 28s linear infinite}
@keyframes tickerMove{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
.featured-card{background:var(--card-bg);border:1px solid var(--border);border-radius:14px;overflow:hidden;display:grid;grid-template-columns:1fr 1fr;cursor:pointer;transition:all 0.3s;margin-bottom:1.5rem;text-decoration:none}
.featured-card:hover{border-color:var(--gold);box-shadow:0 12px 40px rgba(0,0,0,0.5)}
.featured-thumb{min-height:200px;display:flex;align-items:center;justify-content:center;font-size:5rem;background:linear-gradient(135deg,var(--green-mid),#0D3520)}
.featured-body{padding:1.5rem;display:flex;flex-direction:column;justify-content:center;gap:0.65rem}
.featured-tag{font-size:0.67rem;font-weight:700;text-transform:uppercase;letter-spacing:0.12em;color:var(--gold)}
.featured-title{font-family:var(--font-display);font-size:clamp(1.1rem,3vw,1.5rem);font-weight:900;line-height:1.3;color:var(--cream)}
.featured-excerpt{font-size:0.83rem;color:var(--text-muted);line-height:1.65}
.featured-footer{display:flex;align-items:center;gap:0.75rem;margin-top:0.25rem;flex-wrap:wrap}
.read-btn{background:var(--gold);color:var(--green-deep);border:none;padding:0.55rem 1.2rem;border-radius:6px;font-weight:700;font-size:0.82rem;cursor:pointer}
@media(max-width:640px){
  .hero{padding:2.5rem 1rem}
  .hero-stats{grid-template-columns:repeat(2,1fr)}
  .stat:nth-child(1),.stat:nth-child(2){border-bottom:1px solid var(--border)}
  .stat:nth-child(2),.stat:nth-child(4){border-right:none}
  .featured-card{grid-template-columns:1fr}
  .featured-thumb{min-height:140px;font-size:4rem}
}
</style>
