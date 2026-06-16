<template>
  <UserLayout>
    <Head title="Transactions" />
    <div style="font-family:var(--font-display);font-size:1.4rem;font-weight:700;margin-bottom:1.5rem;color:var(--cream)">🧾 Transactions</div>

    <div v-if="transactions.data.length" class="table-scroll">
      <table style="width:100%;border-collapse:collapse;background:var(--card-bg);border:1px solid var(--border);border-radius:12px;overflow:hidden;min-width:500px">
        <thead>
          <tr style="background:var(--green-mid)">
            <th style="padding:0.65rem 1rem;text-align:left;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-muted)">Transaction ID</th>
            <th style="padding:0.65rem 1rem;text-align:left;font-size:0.7rem;font-weight:700;text-transform:uppercase;color:var(--text-muted)">Plan</th>
            <th style="padding:0.65rem 1rem;text-align:left;font-size:0.7rem;font-weight:700;text-transform:uppercase;color:var(--text-muted)">Amount</th>
            <th style="padding:0.65rem 1rem;text-align:left;font-size:0.7rem;font-weight:700;text-transform:uppercase;color:var(--text-muted)">Status</th>
            <th style="padding:0.65rem 1rem;text-align:left;font-size:0.7rem;font-weight:700;text-transform:uppercase;color:var(--text-muted)">Date</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="tx in transactions.data" :key="tx.id" style="border-bottom:1px solid rgba(30,74,50,0.5)">
            <td style="padding:0.75rem 1rem;font-size:0.78rem;color:var(--text-muted);font-family:monospace">{{ tx.transaction_id }}</td>
            <td style="padding:0.75rem 1rem;font-size:0.82rem">{{ tx.plan?.name }}</td>
            <td style="padding:0.75rem 1rem;font-size:0.82rem;font-weight:700;color:var(--gold)">${{ tx.amount }}</td>
            <td style="padding:0.75rem 1rem">
              <span style="padding:0.18rem 0.5rem;border-radius:4px;font-size:0.67rem;font-weight:700"
                :style="tx.status === 'completed' ? 'background:rgba(76,175,80,0.15);color:#4CAF50' : 'background:rgba(255,193,7,0.15);color:#FFC107'">
                {{ tx.status }}
              </span>
            </td>
            <td style="padding:0.75rem 1rem;font-size:0.78rem;color:var(--text-muted)">{{ formatDate(tx.created_at) }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-else style="text-align:center;padding:3rem;color:var(--text-muted)">
      <div style="font-size:2rem;margin-bottom:0.75rem">🧾</div>
      <div>No transactions yet.</div>
      <Link :href="route('user.subscription')" style="display:inline-block;margin-top:1rem;color:var(--gold);font-weight:600;text-decoration:none">View Plans →</Link>
    </div>
  </UserLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import UserLayout from '@/Layouts/UserLayout.vue';

defineProps({ transactions: Object });

function formatDate(d) {
  return new Date(d).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}
</script>

<style scoped>
.table-scroll{overflow-x:auto;-webkit-overflow-scrolling:touch;border-radius:12px}
</style>
