
      <template>
  <AdminLayout :authUser="authUser" :notifications="notifications">
    <div class="max-w-xl mx-auto bg-white shadow-lg rounded-xl p-6">
      <h1 class="text-2xl font-bold mb-6 text-indigo-600">Modifier le projet</h1>
      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <label class="block text-gray-700 font-medium mb-1">Titre</label>
          <input v-model="form.titre" type="text" class="w-full border rounded-xl px-4 py-2"/>
          <p v-if="errors.titre" class="text-red-500 text-sm">{{ errors.titre }}</p>
        </div>

        <div>
          <label class="block text-gray-700 font-medium mb-1">Description</label>
          <textarea v-model="form.description" class="w-full border rounded-xl px-4 py-2"></textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-gray-700 font-medium mb-1">Date début</label>
            <input v-model="form.date_debut" type="date" class="w-full border rounded-xl px-4 py-2"/>
          </div>
          <div>
            <label class="block text-gray-700 font-medium mb-1">Date fin</label>
            <input v-model="form.date_fin" type="date" class="w-full border rounded-xl px-4 py-2"/>
          </div>
        </div>

        <div>
          <label class="block text-gray-700 font-medium mb-1">Priorité</label>
          <select v-model="form.priorite" class="w-full border rounded-xl px-4 py-2">
            <option value="faible">Faible</option>
            <option value="moyenne">Moyenne</option>
            <option value="elevee">Élevée</option>
          </select>
        </div>

        <div class="flex justify-end gap-3 mt-4">
          <Link href="/admin/projects" class="px-4 py-2 rounded-xl border">Annuler</Link>
          <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-xl">Enregistrer</button>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>




<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { reactive } from 'vue'
import { Inertia } from '@inertiajs/inertia'
import { Link } from '@inertiajs/inertia-vue3'

const props = defineProps({
  authUser: Object,
  notifications: Array,
  project: Object // le projet existant
})

const form = reactive({
  titre: props.project.titre,
  description: props.project.description,
  date_debut: props.project.date_debut,
  date_fin: props.project.date_fin,
  priorite: props.project.priorite
})

const errors = reactive({})


function submit() {
  Inertia.put(`/admin/projects/${props.project.id}`, form, {
    onError: (e) => Object.assign(errors, e),
    // NE PAS mettre preserveState: true ici, sinon Inertia reste sur la même page
  });
}



</script>

