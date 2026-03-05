<template>
   <div class="col-12 col-md-4">
      <div class="d-flex justify-content-between align-items-center mb-1">
         <h5 class="m-0 pb-1">Recent Transactions</h5>
         <button @click="handleExport" class="btn btn-sm btn-outline-success">
           <i class="fa-solid fa-file-csv"></i> Xuất CSV
         </button>
      </div>
      <div class="bg-primary p-1 mb-2">
      </div>

      <div class="d-flex flex-column gap-3" v-if="transactions.length != 0">
         <div class="card" v-for="transaction in transactions" :key="transaction.id">
            <div class="card-body p-2 d-flex justify-content-between align-items-center"
               v-if="!transaction.isEditFormVisible">
               <div class="d-flex justify-content-between align-items-center gap-2">
                  <div>
                     <span v-if="transaction.category" class="badge rounded-pill me-2" :style="{ backgroundColor: transaction.category.color_code || '#888' }">
                        {{ transaction.category.name }}
                     </span>
                     <h6 class="m-0 d-inline-block">{{ transaction.label || 'No Note' }}</h6>
                     <br>
                     <small class="text-muted">{{ formatDate(transaction.created_at) }}</small>
                  </div>
                  <div class="vr"></div>
                  <div>
                     <p class="m-0" :class="{
                        'text-success': transaction.amount > 0,
                        'text-danger': transaction.amount < 0
                     }">
                        <span class="fs-6 fw-bold">$ </span>
                        <span class="fs-4">{{ transaction.amount }}</span>
                     </p>
                  </div>
               </div>

               <div>
                  <button class="btn btn-primary btn-sm me-1" @click="toggleEditForm(transaction.id)">
                     <i class="fa-solid fa-pen-to-square"></i>
                  </button>
                  <button class="btn btn-danger btn-sm" @click="deleteTransaction(transaction.id)">
                     <span v-if="transaction.isLoading" class="spinner-border spinner-border-sm" role="status"
                        aria-hidden="true"></span>
                     <i class="fa-solid fa-trash" v-else></i>
                  </button>
               </div>
            </div>

            <form @submit.prevent="handleUpdate" v-else>
               <div class="card-body p-2 d-flex justify-content-between align-items-center gap-2">
                  <div class="row gx-2">
                     <div class="col">
                        <select class="form-select form-select-sm" v-model="form.category_id">
                          <option value="">-- No Category --</option>
                          <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                            {{ cat.name }}
                          </option>
                        </select>
                     </div>
                     <div class="col">
                        <input type="text" class="form-control form-control-sm" placeholder="Note" aria-label="Label"
                           v-model="form.label">
                     </div>
                     <div class="col">
                        <input type="number" class="form-control form-control-sm" placeholder="Amount" aria-label="Amount"
                           v-model="form.amount">
                     </div>
                  </div>

                  <button class="btn btn-primary btn-sm">
                     <span v-if="transaction.isLoading" class="spinner-border spinner-border-sm" role="status"
                        aria-hidden="true"></span>
                     <i class="fa-solid fa-check" v-else></i>
                  </button>
               </div>
            </form>

         </div>
      </div>

      <div class="d-flex justify-content-center align-items-center" v-else>
         <p class="text-muted m-0">No transactions yet</p>
      </div>

      <!-- Pagination Controls -->
      <nav v-if="pagination && pagination.last_page > 1" class="mt-3">
        <ul class="pagination pagination-sm justify-content-center">
          <li class="page-item" :class="{ disabled: pagination.current_page === 1 }">
            <button class="page-link" @click="$emit('pageChange', pagination.current_page - 1)">&laquo; Prev</button>
          </li>
          <li class="page-item disabled">
            <span class="page-link">Page {{ pagination.current_page }} / {{ pagination.last_page }}</span>
          </li>
          <li class="page-item" :class="{ disabled: pagination.current_page === pagination.last_page }">
            <button class="page-link" @click="$emit('pageChange', pagination.current_page + 1)">Next &raquo;</button>
          </li>
        </ul>
      </nav>
   </div>
</template>

<script setup>
import { defineProps, defineEmits, ref, onMounted } from 'vue';
import axios from 'axios';

const emit = defineEmits(['transactionUpdateOrDelete', 'pageChange']);
const categories = ref([]);

const fetchCategories = async () => {
  try {
    const response = await axios.get('/api/v1/category');
    categories.value = response.data.data;
  } catch (error) {
    console.error("Error fetching categories", error);
  }
};

onMounted(() => {
  fetchCategories();
});

const handleExport = async () => {
  try {
    const response = await axios.get('/api/v1/transaction/export/csv', { responseType: 'blob' });
    const url = window.URL.createObjectURL(new Blob([response.data]));
    const link = document.createElement('a');
    link.href = url;
    link.setAttribute('download', 'transactions_export.csv');
    document.body.appendChild(link);
    link.click();
    
    // Cleanup
    window.URL.revokeObjectURL(url);
    document.body.removeChild(link);
  } catch (error) {
    console.error("Error exporting data", error);
    alert("Có lỗi xảy ra khi xuất file!");
  }
};

const props = defineProps({
   transactions: {
      type: Array,
      required: true
   },
   pagination: {
      type: Object,
      required: false,
      default: () => ({ current_page: 1, last_page: 1 })
   }
});

const form = ref({
   id: null,
   category_id: '',
   label: '',
   amount: ''
});

const formErrors = ref({});

const resetForm = () => {
   form.value = {
      id: null,
      category_id: '',
      label: '',
      amount: ''
   };

   formErrors.value = {};
};

const toggleEditForm = (id) => {
   const transaction = props.transactions.find(t => t.id === id);
   transaction.isEditFormVisible = true;
   
   form.value = {
      id: transaction.id,
      category_id: transaction.category_id || '',
      label: transaction.label || '',
      amount: transaction.amount
   };
}

const toggleLoading = (id) => {
   const transaction = props.transactions.find(t => t.id === id);
   transaction.isLoading = !transaction.isLoading;
}

const deleteTransaction = async (id) => {
   toggleLoading(id);

   try {
      await axios.delete(`/api/v1/transaction/${id}`);
      emit('transactionUpdateOrDelete');
   } catch (error) {
      console.log(error);
   } finally {
      toggleLoading(id);
   }
}

const handleUpdate = async () => {
   toggleLoading(form.value.id);

   try {
      await axios.put(`/api/v1/transaction/${form.value.id}`, form.value);
      resetForm();
      emit('transactionUpdateOrDelete');
   } catch (error) {
      if (error.response.status === 422) {
         formErrors.value = error.response.data.errors;
      }
   } finally {
      toggleLoading(form.value.id);
   }
};


const formatDate = (date) => {
   const formattedDate = new Date(date).toLocaleDateString(
      'en-US',
      {
         month: 'short',
         day: 'numeric',
         year: 'numeric'
      }
   );

   return formattedDate;
}
</script>