<template>
  <div class="min-h-screen bg-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">
          Reservaciones
        </h1>
        <a 
          href="/reservations/create"
          class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700"
        >
          Nueva Reservación
        </a>
      </div>

      <div class="grid gap-4">
        <div 
          v-for="(reservation, index) in reservations" 
          :key="index"
          class="bg-white rounded-lg shadow p-6"
        >
          <div class="flex justify-between items-start">
            <div>
              <h3 class="text-lg font-semibold text-gray-900">
                {{ reservation.space_name }}
              </h3>
              <p class="text-gray-600 mt-1">
                {{ formatDate(reservation.start_time) }} - {{ formatDate(reservation.end_time) }}
              </p>
              <p class="text-gray-500 text-sm mt-2">
                Estado: {{ reservation.status }}
              </p>
            </div>
            <div class="text-right">
              <p class="text-2xl font-bold text-gray-900">
                ${{ reservation.total_price }}
              </p>
            </div>
          </div>
        </div>
      </div>

      <div v-if="reservations.length === 0" class="text-center py-12">
        <p class="text-gray-500">No hay reservaciones</p>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps(['reservations']);

function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleString('es-ES');
}
</script>