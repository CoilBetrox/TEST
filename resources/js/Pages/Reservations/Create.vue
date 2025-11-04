<template>
  <div class="min-h-screen bg-gray-100 py-8">
    <div class="max-w-3xl mx-auto px-4">
      <h1 class="text-3xl font-bold text-gray-900 mb-6">
        Nueva Reservación
      </h1>

      <form @submit.prevent="submitReservation" class="bg-white rounded-lg shadow p-6 space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Espacio
          </label>
          <select 
            v-model="form.space_id" 
            class="w-full border border-gray-300 rounded-md px-3 py-2"
            :class="{ 'border-red-500': errors.space_id }"
          >
            <option value="">Selecciona un espacio</option>
            <option v-for="space in spaces" :key="space.id" :value="space.id">
              {{ space.name }} - ${{ space.price_per_hour }}/hora
            </option>
          </select>
          <p v-if="errors.space_id" class="text-red-500 text-sm mt-1">
            {{ errors.space_id }}
          </p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Fecha y Hora Inicio
          </label>
          <input 
            v-model="form.start_time" 
            type="datetime-local"
            class="w-full border border-gray-300 rounded-md px-3 py-2"
            :class="{ 'border-red-500': errors.start_time }"
          />
          <p v-if="errors.start_time" class="text-red-500 text-sm mt-1">
            {{ errors.start_time }}
          </p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Fecha y Hora Fin
          </label>
          <input 
            v-model="form.end_time" 
            type="datetime-local"
            class="w-full border border-gray-300 rounded-md px-3 py-2"
            :class="{ 'border-red-500': errors.end_time }"
          />
          <p v-if="errors.end_time" class="text-red-500 text-sm mt-1">
            {{ errors.end_time }}
          </p>
        </div>

        <button 
          type="submit"
          :disabled="loading"
          class="w-full bg-blue-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-blue-700 disabled:opacity-50"
        >
          {{ loading ? 'Guardando...' : 'Crear Reservación' }}
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps(['spaces']);

const form = reactive({
  space_id: '',
  start_time: '',
  end_time: '',
});

const errors = ref({});
const loading = ref(false);

function validateForm() {
  errors.value = {};
  
  if (!form.space_id) {
    errors.value.space_id = 'Selecciona un espacio';
  }
  
  if (!form.start_time) {
    errors.value.start_time = 'Ingresa fecha de inicio';
  }
  
  if (!form.end_time) {
    errors.value.end_time = 'Ingresa fecha de fin';
  }
  
  return Object.keys(errors.value).length === 0;
}

function submitReservation() {
  if (!validateForm()) {
    console.log('Errores de validación', errors.value);
  }
  
  loading.value = true;
  
  router.post('/reservations', {
    ...form,
    user_id: 'test-user-123', 
  }, {
    onSuccess: () => {
      loading.value = false;
      form.space_id = '';
      form.start_time = '';
      form.end_time = '';
    },
  });
}
</script>