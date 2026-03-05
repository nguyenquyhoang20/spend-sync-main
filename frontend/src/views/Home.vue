<template>
  <Header/>
  <div class="row justify-content-center gap-0 mb-5">
    <div class="col-12 col-md-4">
      <div class="d-flex justify-content-center align-items-center gap-1">
        <TotalIncome :income="totalIncome"/>
        <TotalExpense :expense="totalExpense"/>
      </div>

      <TotalBalance :balance="totalBalance"/>
      <AddTransaction @transactionAdded="fetchTransactions()"/>  
    <div class="col-12 col-md-4">
      <TransactionList 
        :transactions="transactions" 
        :pagination="pagination"
        @transactionUpdateOrDelete="fetchTransactions"
        @pageChange="fetchTransactions"
      />
      <ExpenseChart :transactions="transactions" />
    </div>
  </div>
</template>

<script setup>
import TransactionList from '@/components/transactions/TransactionList.vue';
import TotalBalance from '@/components/transactions/TotalBalance.vue';
import TotalExpense from '@/components/transactions/TotalExpense.vue';
import TotalIncome from '@/components/transactions/TotalIncome.vue';
import AddTransaction from '@/components/transactions/AddTransaction.vue';
import Header from '@/components/transactions/Header.vue';
import ExpenseChart from '@/components/transactions/ExpenseChart.vue';

import { onMounted, ref } from 'vue';
import axios from "axios";

const transactions = ref([]);
const pagination = ref({ current_page: 1, last_page: 1 });
const totalIncome = ref(0);
const totalExpense = ref(0);
const totalBalance = ref(0);

const fetchTransactions = async (page = 1) => {
  try {
    const response = await axios.get(`/api/v1/transaction?page=${page}`);
    transactions.value = response.data.data;
    pagination.value = response.data.meta;
    totalIncome.value = response.data.totalIncome;
    totalExpense.value = response.data.totalExpense;
    totalBalance.value = response.data.totalBalance;
  } catch (error) {
    console.log(error);
  }
};

onMounted(() => {
  fetchTransactions();
});
</script>
