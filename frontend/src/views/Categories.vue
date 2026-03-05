<template>
  <div class="row justify-content-center mt-5">
    <div class="col-12 col-md-8">
      <div class="card p-4">
        <h4>Quản lý Danh mục</h4>
        <div class="mb-4 mt-3">
          <form @submit.prevent="addCategory" class="d-flex gap-2 align-items-center">
            <input type="text" class="form-control" v-model="newCategory.name" placeholder="Tên danh mục mới (vd: Ăn uống, Lương)" required>
            <select class="form-select" style="width: 150px" v-model="newCategory.type">
              <option value="expense">Khoản chi</option>
              <option value="income">Khoản thu</option>
            </select>
            <input type="color" class="form-control form-control-color" v-model="newCategory.color_code" title="Chọn một màu">
            <button type="submit" class="btn btn-primary" :disabled="loading">Thêm</button>
          </form>
          <div v-if="errorMsg" class="text-danger mt-2">{{ errorMsg }}</div>
        </div>

        <h5>Danh sách ({{ categories.length }})</h5>
        <div v-if="loadingList" class="text-center">Đang tải...</div>
        <ul v-else class="list-group">
          <li v-for="cat in categories" :key="cat.id" class="list-group-item d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
              <span class="badge rounded-pill" :class="cat.type === 'expense' ? 'bg-danger' : 'bg-success'">
                {{ cat.type === 'expense' ? 'Chi' : 'Thu' }}
              </span>
              <span :style="{ color: cat.color_code || '#000' } fw-bold">
                {{ cat.name }}
              </span>
            </div>
            <button @click="deleteCategory(cat.id)" class="btn btn-sm btn-outline-danger" :disabled="loadingDelete === cat.id">Xóa</button>
          </li>
          <li v-if="categories.length === 0" class="list-group-item text-muted text-center">Chưa có danh mục nào. Hãy tạo mới.</li>
        </ul>
        
        <div class="mt-4 text-center">
          <router-link to="/" class="btn btn-outline-secondary">Quay lại Trang chủ</router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { useFlashMessageStore } from '@/stores/flash-message';

const categories = ref([]);
const loadingList = ref(false);
const loading = ref(false);
const loadingDelete = ref(null);
const errorMsg = ref('');
const flashStore = useFlashMessageStore();

const newCategory = ref({
  name: '',
  type: 'expense',
  color_code: '#888888'
});

const fetchCategories = async () => {
  loadingList.value = true;
  try {
    const res = await axios.get('/api/v1/category');
    categories.value = res.data.data;
  } catch (err) {
    console.error(err);
    flashStore.setFlashMessage('danger', 'Lỗi khi tải danh mục');
  } finally {
    loadingList.value = false;
  }
};

const addCategory = async () => {
  if (!newCategory.value.name) return;
  loading.value = true;
  errorMsg.value = '';
  try {
    await axios.post('/api/v1/category', newCategory.value);
    newCategory.value.name = ''; // reset
    fetchCategories();
    flashStore.setFlashMessage('success', 'Thêm danh mục thành công');
  } catch (err) {
    console.error(err);
    errorMsg.value = err.response?.data?.message || 'Có lỗi xảy ra';
  } finally {
    loading.value = false;
  }
};

const deleteCategory = async (id) => {
  if (!confirm('Bạn có chắc muốn xóa danh mục này? Các giao dịch liên quan sẽ bị mồ côi.')) return;
  loadingDelete.value = id;
  try {
    await axios.delete(`/api/v1/category/${id}`);
    fetchCategories();
    flashStore.setFlashMessage('success', 'Xóa danh mục thành công');
  } catch (err) {
    console.error(err);
    flashStore.setFlashMessage('danger', 'Lỗi khi xóa danh mục');
  } finally {
    loadingDelete.value = null;
  }
};

onMounted(() => {
  fetchCategories();
});
</script>
