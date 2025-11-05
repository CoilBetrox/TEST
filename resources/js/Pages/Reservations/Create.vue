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

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Fecha y Hora Inicio
            </label>
            <input 
              v-model="form.start_time" 
              type="datetime-local"
              class="w-full border border-gray-300 rounded-md px-3 py-2"
              :class="{ 'border-red-500': errors.start_time }"
              :min="minDateTime"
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
              :min="form.start_time || minDateTime"
            />
            <p v-if="errors.end_time" class="text-red-500 text-sm mt-1">
              {{ errors.end_time }}
            </p>
          </div>
        </div>

        <div class="bg-blue-50 p-4 rounded-md">
          <p class="text-sm text-blue-700">
            💡 <strong>Consejo:</strong> Las reservas deben ser para fechas futuras. 
            Se recomienda al menos 1 hora de duración.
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
import { ref, reactive, onMounted, computed } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps(['spaces']);

const form = reactive({
  space_id: '',
  start_time: '',
  end_time: '',
});

const errors = ref({});
const loading = ref(false);

// Fecha mínima (ahora + 1 hora)
const minDateTime = computed(() => {
  const now = new Date();
  now.setHours(now.getHours() + 1);
  return now.toISOString().slice(0, 16);
});

function validateForm() {
  errors.value = {};
  
  if (!form.space_id) {
    errors.value.space_id = 'Selecciona un espacio';
  }
  
  if (!form.start_time) {
    errors.value.start_time = 'Ingresa fecha de inicio';
  } else if (new Date(form.start_time) < new Date()) {
    errors.value.start_time = 'La fecha de inicio debe ser futura';
  }
  
  if (!form.end_time) {
    errors.value.end_time = 'Ingresa fecha de fin';
  } else if (new Date(form.end_time) <= new Date(form.start_time)) {
    errors.value.end_time = 'La fecha de fin debe ser después del inicio';
  }
  
  return Object.keys(errors.value).length === 0;
}

function submitReservation() {
  if (!validateForm()) {
    return;
  }
  
  loading.value = true;
  
  router.post('/reservations', form, {
    onSuccess: () => {
      loading.value = false;
      router.visit('/reservations');
    },
    onError: (errors) => {
      loading.value = false;
      console.log('Errores del servidor', errors);
    }
  });
}

// Establecer fechas por defecto al cargar el componente
onMounted(() => {
  const now = new Date();
  const startTime = new Date(now.getTime() + 2 * 60 * 60 * 1000); // +2 horas
  const endTime = new Date(startTime.getTime() + 1 * 60 * 60 * 1000); // +1 hora más
  
  form.start_time = startTime.toISOString().slice(0, 16);
  form.end_time = endTime.toISOString().slice(0, 16);
});
</script>