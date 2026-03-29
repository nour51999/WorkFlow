<template>
  <UserLayout :authUser="page.props.auth.user" :notifications="page.props.notifications">
    <div class="max-w-3xl mx-auto p-6">
      <h1 class="text-2xl font-bold mb-4 text-indigo-600">Boîte de réception</h1>

      <div v-if="inbox.length === 0" class="text-gray-500">
        Aucune notification trouvée.
      </div>

      <div v-for="n in inbox" :key="n.id"
           class="p-4 border-b flex justify-between items-center"
           :class="n.read_at ? 'bg-gray-100' : 'bg-white'">

        <div>
          <p>{{ n.message }}</p>
          <p class="text-xs text-gray-400">{{ formatDate(n.created_at) }}</p>
        </div>
<td class="px-4 py-3 text-sm flex gap-3">
     <div class="relative group" v-if="!n.read_at">
  <button @click="markAsRead(n)" class="text-indigo-600 hover:text-indigo-800">
    <BellOff class="w-6 h-6 transition-transform transform group-hover:scale-110" />
  </button>
  <div
    class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 rounded bg-gray-800 text-white text-xs opacity-0 group-hover:opacity-100 transition-opacity"
  >
    Marquer comme lue
  </div>
</div>

                 
                 
                     <div class="relative group">
    <button @click="deleteNotification(n.id)" class="text-red-500 hover:text-red-700">
      <Trash2 class="w-6 h-6 transition-transform transform group-hover:scale-110" />
    </button>
    <div class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 px-2 py-1 rounded bg-gray-800 text-white text-xs opacity-0 group-hover:opacity-100 transition-opacity">
      Supprimer
    </div>
    </div>
                </td>
      </div>
    </div>
  </UserLayout>
</template>

<script setup>
import { ref } from 'vue'
import { Inertia } from '@inertiajs/inertia'
import {BellOff,Trash2} from 'lucide-vue-next';
import { usePage } from '@inertiajs/vue3'
import UserLayout from '@/Layouts/UserLayout.vue'

const page = usePage()
const inbox = ref(page.props.inbox || [])

// helper date formatting
function formatDate(s) {
  if (!s) return ''
  return new Date(s).toLocaleString()
}

// --- Supprimer une notification ---
// function deleteNotification(notificationId) {
//   if (!confirm("Voulez-vous vraiment supprimer cette notification ?")) return

//   Inertia.delete(`/notifications/${notificationId}`, {
//     preserveScroll: true,
//     onSuccess: () => {
//       // Mise à jour locale pour retirer la notification supprimée
//       inbox.value = inbox.value.filter(n => n.id !== notificationId)
//     }
//   })
// }




import Swal from 'sweetalert2'

function deleteNotification(notificationId) {
  Swal.fire({
    title: 'Voulez-vous vraiment supprimer cette notification ?',
   
    showCancelButton: true,
    confirmButtonText: 'Oui, supprimer',
    cancelButtonText: 'Annuler',
    customClass: {
      popup: 'max-w-sm rounded-l shadow-lg border border-gray-200 p-3', // largeur réduite + padding
      title: 'text-indigo-700 text-lg font-semibold text-center',
      confirmButton: 'bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg',
      cancelButton: 'bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg',
      actions: 'flex justify-between mt-4 gap-4' // espace entre les boutons
    },
    buttonsStyling: false,
    reverseButtons: true
  }).then((result) => {
    if (result.isConfirmed) {
       Inertia.delete(`/notifications/${notificationId}`, {
        preserveScroll: true,
        onSuccess: () => {
          // Mise à jour locale pour retirer la notification supprimée
          inbox.value = inbox.value.filter(n => n.id !== notificationId)
        }
      })
    }
  })
}


function markAsRead(notification) {
  // POST to your route that marks notification read (must be POST in routes)
  Inertia.post(`/notifications/${notification.id}/read`, {}, {
    preserveScroll: true,
    onSuccess: () => {
      // update local state so it disappears from header and is marked in inbox
      notification.read_at = new Date().toISOString()
    }
  })
}
</script>
