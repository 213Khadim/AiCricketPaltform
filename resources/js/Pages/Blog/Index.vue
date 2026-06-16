<template>
  <AppLayout>
    <Head title="Blog" />

    <div style="padding:1.25rem 1rem 0;max-width:1200px;margin:0 auto">
      <h2 style="font-family:var(--font-display);font-size:1.75rem;font-weight:900;margin-bottom:0.2rem">Cricket <span style="color:var(--gold)">Blog</span></h2>
      <p style="color:var(--text-muted);font-size:0.85rem">All the cricket news, analysis & updates</p>
    </div>

    <!-- Mobile search -->
    <div style="padding:0.75rem 1rem 0;max-width:1200px;margin:0 auto">
      <div class="search-box">
        <input class="search-input" v-model="searchQ" placeholder="Search articles..."/>
        <span class="search-icon">🔍</span>
      </div>
    </div>

    <div class="blog-layout">
      <div>
        <!-- Category Tabs -->
        <div class="cat-tabs">
          <button class="cat-tab" :class="{active: activeCategory === 'All'}" @click="activeCategory='All'">All</button>
          <button class="cat-tab" v-for="c in categories" :key="c.id" :class="{active: activeCategory === c.name}" @click="activeCategory=c.name">{{ c.name }}</button>
        </div>

        <!-- Posts Grid -->
        <div class="cards-grid" v-if="filteredPosts.length">
          <Link class="blog-card" v-for="post in filteredPosts" :key="post.id" :href="route('blog.show', post.slug)">
            <div class="card-thumb" style="background:linear-gradient(135deg,var(--green-mid),#0D3520)">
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
        <div v-else style="text-align:center;padding:3rem;color:var(--text-muted)">No articles found.</div>
      </div>

      <!-- Desktop sidebar -->
      <div class="sidebar">
        <div class="sidebar-widget">
          <div class="widget-title">🔍 Search</div>
          <div class="search-box"><input class="search-input" v-model="searchQ" placeholder="Search..."/><span class="search-icon">🔍</span></div>
        </div>
        <div class="sidebar-widget">
          <div class="widget-title">📂 Categories</div>
          <div class="cat-list">
            <div class="cat-item" :class="{active: activeCategory==='All'}" @click="activeCategory='All'">
              <span>All</span><span class="cat-count">{{ posts.data?.length }}</span>
            </div>
            <div class="cat-item" v-for="c in categories" :key="c.id" :class="{active: activeCategory===c.name}" @click="activeCategory=c.name">
              <span>{{ c.name }}</span><span class="cat-count">{{ c.posts_count }}</span>
            </div>
          </div>
        </div>
        <div class="sidebar-widget">
          <div class="widget-title">🔥 Trending</div>
          <div class="trending-list">
            <Link v-for="(p,i) in trending" :key="p.id" class="trending-item" :href="route('blog.show', p.slug)">
              <span class="trend-num">0{{ i+1 }}</span><span class="trend-title">{{ p.title }}</span>
            </Link>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  posts:      Object,
  categories: Array,
  trending:   Array,
});

const searchQ       = ref('');
const activeCategory = ref('All');

const filteredPosts = computed(() => {
  let list = props.posts?.data || [];
  if (activeCategory.value !== 'All') {
    list = list.filter(p => p.category?.name === activeCategory.value);
  }
  if (searchQ.value) {
    list = list.filter(p => p.title.toLowerCase().includes(searchQ.value.toLowerCase()));
  }
  return list;
});

function formatDate(d) {
  if (!d) return '';
  return new Date(d).toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
}
</script>

<style scoped>
.blog-layout{display:grid;grid-template-columns:1fr 260px;gap:1.75rem;max-width:1200px;margin:0 auto;padding:1.25rem 1rem 2rem}
.sidebar{display:flex;flex-direction:column;gap:1.25rem}
.sidebar-widget{background:var(--card-bg);border:1px solid var(--border);border-radius:12px;padding:1.1rem}
.widget-title{font-family:var(--font-display);font-size:0.95rem;font-weight:700;margin-bottom:0.9rem;padding-bottom:0.65rem;border-bottom:1px solid var(--border)}
.cat-list{display:flex;flex-direction:column;gap:0.35rem}
.cat-item{display:flex;align-items:center;justify-content:space-between;padding:0.45rem 0.65rem;border-radius:6px;cursor:pointer;font-size:0.83rem;transition:all 0.2s}
.cat-item:hover,.cat-item.active{background:rgba(212,175,55,0.1);color:var(--gold)}
.cat-count{background:var(--green-mid);color:var(--text-muted);font-size:0.66rem;padding:0.1rem 0.45rem;border-radius:10px}
.search-box{position:relative}
.search-input{width:100%;background:var(--green-mid);border:1px solid var(--border);border-radius:8px;padding:0.58rem 2.4rem 0.58rem 0.85rem;color:var(--cream);font-size:0.83rem;outline:none;transition:border-color 0.2s}
.search-input::placeholder{color:var(--text-muted)}
.search-input:focus{border-color:var(--gold)}
.search-icon{position:absolute;right:0.7rem;top:50%;transform:translateY(-50%);color:var(--text-muted)}
.trending-list{display:flex;flex-direction:column;gap:0.65rem}
.trending-item{display:flex;gap:0.65rem;align-items:flex-start;cursor:pointer;transition:opacity 0.2s;text-decoration:none}
.trending-item:hover{opacity:0.7}
.trend-num{font-family:var(--font-display);font-size:1.1rem;font-weight:900;color:var(--border);min-width:22px}
.trend-title{font-size:0.8rem;color:var(--cream);line-height:1.4}
.cat-tabs{display:flex;gap:0.4rem;overflow-x:auto;padding-bottom:0.5rem;margin-bottom:1.25rem}
.cat-tab{background:var(--card-bg);border:1px solid var(--border);color:var(--text-muted);padding:0.4rem 0.9rem;border-radius:20px;font-size:0.78rem;font-weight:600;cursor:pointer;transition:all 0.2s;white-space:nowrap}
.cat-tab:hover,.cat-tab.active{background:rgba(212,175,55,0.15);border-color:var(--gold);color:var(--gold)}
@media(max-width:900px){.blog-layout{grid-template-columns:1fr}.sidebar{display:none}}
</style>
