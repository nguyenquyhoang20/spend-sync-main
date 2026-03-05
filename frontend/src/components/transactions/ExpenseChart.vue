<template>
  <div class="card p-3 mb-4 mt-3">
    <h5 class="card-title text-center mb-0">Biểu đồ Chi tiêu theo Danh mục</h5>
    
    <div v-if="!hasData" class="text-center text-muted my-4">
      Chưa có dữ liệu chi tiêu để vẽ biểu đồ
    </div>
    <div v-else style="height: 300px; display: flex; justify-content: center;">
      <Pie :data="chartData" :options="chartOptions" />
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { Chart as ChartJS, ArcElement, Tooltip, Legend } from 'chart.js';
import { Pie } from 'vue-chartjs';

ChartJS.register(ArcElement, Tooltip, Legend);

const props = defineProps({
  transactions: {
    type: Array,
    required: true
  }
});

const chartData = computed(() => {
  // Chỉ lấy các khoản "expense" và có category
  const expenses = props.transactions.filter(t => t.type === 'expense' && t.category);
  
  if (expenses.length === 0) return { labels: [], datasets: [] };

  // Gom gọn theo category_id
  const categoryTotals = {};
  const categoryColors = {};
  
  expenses.forEach(t => {
    const catName = t.category.name;
    const catColor = t.category.color_code || '#dc3545';
    
    // Amount mang vDấu âm, ta lấy trị tuyệt đối để vẽ chart
    const val = Math.abs(t.amount);
    
    if (!categoryTotals[catName]) {
      categoryTotals[catName] = 0;
      categoryColors[catName] = catColor;
    }
    categoryTotals[catName] += val;
  });

  const labels = Object.keys(categoryTotals);
  const data = Object.values(categoryTotals);
  const bgColors = labels.map(l => categoryColors[l]);

  return {
    labels,
    datasets: [
      {
        backgroundColor: bgColors,
        data: data
      }
    ]
  };
});

const hasData = computed(() => chartData.value.labels && chartData.value.labels.length > 0);

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: {
      position: 'right',
    },
    tooltip: {
      callbacks: {
        label: function(context) {
          let label = context.label || '';
          if (label) {
            label += ': ';
          }
          if (context.parsed !== null) {
            label += new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(context.parsed);
          }
          return label;
        }
      }
    }
  }
};
</script>
