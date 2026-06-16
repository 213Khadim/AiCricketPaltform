<template>
  <UserLayout>
    <Head title="Subscription" />
    <div style="font-family:var(--font-display);font-size:1.4rem;font-weight:700;margin-bottom:0.25rem;color:var(--cream)">💳 Subscription Plans</div>
    <p style="color:var(--text-muted);font-size:0.85rem;margin-bottom:1.75rem">Choose a plan that suits your cricket AI needs</p>

    <!-- Current Plan Banner -->
    <div v-if="subscription" style="background:rgba(212,175,55,0.1);border:1px solid rgba(212,175,55,0.3);border-radius:10px;padding:0.9rem 1.1rem;margin-bottom:1.5rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem">
      <div>
        <div style="font-size:0.72rem;text-transform:uppercase;color:var(--text-muted)">Active Plan</div>
        <div style="font-weight:700;color:var(--gold)">{{ subscription.plan.name }} — expires {{ formatDate(subscription.expires_at) }}</div>
      </div>
      <form @submit.prevent="cancel">
        <button type="submit" style="background:transparent;border:1px solid var(--red);color:var(--red);padding:0.4rem 0.85rem;border-radius:6px;font-size:0.78rem;cursor:pointer">Cancel Plan</button>
      </form>
    </div>

    <!-- Plans -->
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:1.25rem">
      <div v-for="plan in plans" :key="plan.id" class="plan-card" :class="{current: subscription?.plan?.name === plan.name}">
        <div class="plan-badge" v-if="subscription?.plan?.name === plan.name">Current Plan</div>
        <div class="plan-name">{{ plan.name }}</div>
        <div class="plan-price">
          <span v-if="plan.price > 0">${{ plan.price }}<span style="font-size:0.85rem;font-weight:400;color:var(--text-muted)">/{{ plan.interval }}</span></span>
          <span v-else style="color:var(--text-muted)">Free</span>
        </div>
        <ul class="plan-features">
          <li>🤖 {{ plan.ai_chat_limit }} AI chats/day</li>
          <li>✍️ {{ plan.ai_story_limit }} stories/day</li>
          <li v-for="f in (plan.features || [])" :key="f">✅ {{ f }}</li>
        </ul>

        <form v-if="plan.price > 0 && subscription?.plan?.name !== plan.name" @submit.prevent="subscribe(plan)">
          <input type="hidden" v-model="paymentMethod" value="card"/>
          <button type="submit" class="plan-btn" :disabled="subscribing">
            {{ subscribing === plan.id ? 'Processing...' : `Subscribe $${plan.price}` }}
          </button>
        </form>
        <div v-else-if="plan.price === 0 && !subscription" style="text-align:center;padding:0.6rem;font-size:0.8rem;color:var(--text-muted)">Your current plan</div>
      </div>
    </div>
  </UserLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import UserLayout from '@/Layouts/UserLayout.vue';

const props = defineProps({ plans: Array, subscription: Object });

const subscribing   = ref(false);
const paymentMethod = ref('card');

function subscribe(plan) {
  subscribing.value = plan.id;
  router.post(route('subscription.subscribe'), {
    plan_id:        plan.id,
    payment_method: paymentMethod.value,
  }, {
    onFinish: () => subscribing.value = false,
  });
}

function cancel() {
  if (confirm('Cancel your subscription?')) {
    router.post(route('subscription.cancel'));
  }
}

function formatDate(d) {
  return new Date(d).toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' });
}
</script>

<style scoped>
.plan-card{background:var(--card-bg);border:1px solid var(--border);border-radius:14px;padding:1.5rem;position:relative;transition:all 0.2s}
.plan-card.current{border-color:var(--gold);background:rgba(212,175,55,0.04)}
.plan-badge{position:absolute;top:-10px;left:50%;transform:translateX(-50%);background:var(--gold);color:var(--green-deep);font-size:0.65rem;font-weight:700;padding:0.18rem 0.65rem;border-radius:999px;white-space:nowrap}
.plan-name{font-family:var(--font-display);font-size:1.2rem;font-weight:700;margin-bottom:0.5rem;color:var(--cream)}
.plan-price{font-family:var(--font-display);font-size:2rem;font-weight:900;color:var(--gold);margin-bottom:1rem}
.plan-features{list-style:none;display:flex;flex-direction:column;gap:0.45rem;margin-bottom:1.25rem}
.plan-features li{font-size:0.82rem;color:var(--text-muted)}
.plan-btn{width:100%;background:var(--gold);color:var(--green-deep);border:none;padding:0.7rem;border-radius:8px;font-weight:700;font-size:0.88rem;cursor:pointer;transition:all 0.2s}
.plan-btn:hover{background:var(--gold-light)}
.plan-btn:disabled{opacity:0.6;cursor:not-allowed}
</style>
