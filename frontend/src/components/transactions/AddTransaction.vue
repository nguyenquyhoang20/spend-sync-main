<template>
   <div class="mt-3">
      <h5>Add New Transaction</h5>
      <hr class="m-0 mb-2">

      <form @submit.prevent="handleSubmit">
         <div class="mb-3">
            <label for="category_id" class="form-label fw-medium mb-0">Category</label>
            <select 
               class="form-select" 
               id="category_id" 
               v-model="form.category_id"
               :class="{
                  'is-invalid': formErrors.category_id
               }"
            >
               <option value="">-- Select a Category --</option>
               <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                 {{ cat.name }} ({{ cat.type === 'expense' ? 'Expense' : 'Income' }})
               </option>
            </select>
            <div class="invalid-feedback">
               {{ formErrors.category_id ? formErrors.category_id[0] : '' }}
            </div>
         </div>

         <div class="mb-3">
            <label for="label" class="form-label fw-medium mb-0">Note (Optional)</label>
            <input 
               type="text" 
               class="form-control" 
               id="label" 
               placeholder="Enter note or description"
               v-model="form.label"
               :class="{
                  'is-invalid': formErrors.label
               }"
            >
            <div class="invalid-feedback">
               {{ formErrors.label ? formErrors.label[0] : '' }}
            </div>
         </div>

         <div class="mb-3">
            <label for="amount" class="form-label fw-medium mb-0">Amount</label>
            <br>
            <small class="text-primary"> <strong>Tip:</strong> You can add a negative sign to the amount to indicate an expense.</small>
            <input 
               type="number" 
               class="form-control" 
               id="amount" 
               placeholder="Enter amount"
               v-model="form.amount"
               :class="{
                  'is-invalid': formErrors.amount
               }"
            >
            <div class="invalid-feedback">
               {{ formErrors.amount ? formErrors.amount[0] : '' }}
            </div>
         </div>

         <div class="d-grid gap-2 mb-3">
            <button type="submit" class="btn btn-primary">
               <span v-if="isLoading" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
               Submit
            </button>

            <small class="text-success text-center" v-if="successMessage">
               <strong>New transaction added!</strong> 
            </small>
         </div>
      </form>
   </div>
</template>

<script setup>
import { ref, defineEmits, onMounted } from 'vue';
import axios from 'axios';

const emit = defineEmits(['transactionAdded']);

const categories = ref([]);

const form = ref({
   id: null,
   category_id: '',
   label: '',
   amount: ''
});

const formErrors = ref({});

const isLoading = ref(false);

const successMessage = ref(false);

const resetForm = () => {
   form.value = {
      id: null,
      category_id: '',
      label: '',
      amount: ''
   };

   formErrors.value = {};
};

const handleSubmit = async () => {
   try {
      isLoading.value = true;
      const response = await axios.post('/api/v1/transaction', form.value);
      resetForm();
      displaySuccessMessage();

      emit('transactionAdded');
   } catch (error) {
      if (error.response.status === 422) {
         formErrors.value = error.response.data.errors;
      }
   } finally {
      isLoading.value = false;
   }
};

const displaySuccessMessage = () => {
   successMessage.value = true;

   setTimeout(() => {
      successMessage.value = false;
   }, 3000);
};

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

</script>