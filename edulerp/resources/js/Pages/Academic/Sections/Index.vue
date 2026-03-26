<script setup>
import { ref } from 'vue'
import { useForm, Head } from '@inertiajs/vue3'

const props = defineProps({
    sections: Array,
    grades: Array,
})

const isCreating = ref(false)
const editingSection = ref(null)

const form = useForm({
    grade_id: '',
    name: '',
    capacity: 30,
    room_number: '',
})

const submit = () => {
    if (editingSection.value) {
        form.put(route('academic.sections.update', editingSection.value.id), {
            onSuccess: () => { isCreating.value = false; form.reset() }
        })
    } else {
        form.post(route('academic.sections.store'), {
            onSuccess: () => { isCreating.value = false; form.reset() }
        })
    }
}
</script>

<template>
    <Head title="Class Sections" />

    <div class="min-h-screen bg-slate-50 p-8">
        <div class="max-w-6xl mx-auto">
            <div class="flex justify-between items-center mb-10">
                <div>
                   <h1 class="text-4xl font-black text-slate-900 tracking-tight tracking-tighter">Section Layout</h1>
                   <p class="text-slate-500 mt-1">Organize student groups and classroom assignments.</p>
                </div>
                <button @click="isCreating = !isCreating" class="bg-emerald-600 text-white px-8 py-4 rounded-2xl font-black shadow-xl shadow-emerald-100 hover:scale-105 transition-all">
                    {{ isCreating ? 'View Configuration' : 'Create New Section' }}
                </button>
            </div>

            <!-- Form Overlay -->
            <div v-if="isCreating" class="bg-white rounded-[2.5rem] shadow-2xl p-10 mb-10 border border-emerald-50">
                <h2 class="text-2xl font-black mb-8 text-emerald-800 tracking-tight tracking-tighter italic">Provisioning Sub-Unit</h2>
                <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-widest italic">Belongs to</label>
                        <select v-model="form.grade_id" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-emerald-50">
                            <option value="">Select Grade</option>
                            <option v-for="grade in grades" :key="grade.id" :value="grade.id">{{ grade.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-widest italic">Section Name</label>
                        <input v-model="form.name" placeholder="A, B, or Delta" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-emerald-50" />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-widest italic">Capacity</label>
                        <input v-model="form.capacity" type="number" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-emerald-50" />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-widest italic">Room Info</label>
                        <input v-model="form.room_number" placeholder="Building B, Rm 302" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-emerald-50" />
                    </div>
                    <div class="lg:col-span-4 flex justify-end gap-4 mt-4">
                        <button type="submit" class="bg-emerald-600 text-white px-12 py-4 rounded-2xl font-black shadow-xl shadow-emerald-100">
                           Initialize Classroom Section
                        </button>
                    </div>
                </form>
            </div>

            <!-- List Overlay -->
            <div class="bg-white rounded-[2.5rem] shadow-xl overflow-hidden border border-slate-100 p-8">
                <table class="w-full text-left">
                    <thead class="border-b-4 border-slate-50">
                        <tr>
                            <th class="p-6 text-xs font-black uppercase text-slate-400 tracking-widest">Section / Label</th>
                            <th class="p-6 text-xs font-black uppercase text-slate-400 tracking-widest">Grade Association</th>
                            <th class="p-6 text-xs font-black uppercase text-slate-400 tracking-widest">Occupancy Cap</th>
                            <th class="p-6 text-xs font-black uppercase text-slate-400 tracking-widest">Location</th>
                            <th class="p-6 text-xs font-black uppercase text-slate-400 tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <tr v-for="section in sections" :key="section.id" class="group hover:bg-emerald-50/10 transition-all font-bold">
                            <td class="p-6 text-2xl font-black text-slate-800 italic">{{ section.name }}</td>
                            <td class="p-6">
                                <span class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-xs font-black uppercase shadow-lg shadow-indigo-100">{{ section.grade?.name }}</span>
                            </td>
                            <td class="p-6 text-slate-700 text-xl font-black italic">{{ section.capacity }} Students</td>
                            <td class="p-6 text-sm text-slate-400 font-bold uppercase tracking-widest">{{ section.room_number || 'TBD' }}</td>
                            <td class="p-6 text-right opacity-0 group-hover:opacity-100 transition-all">
                                <button @click="editingSection = section; isCreating = true; form.grade_id = section.grade_id; form.name=section.name; form.capacity=section.capacity; form.room_number=section.room_number" class="text-indigo-600 font-black hover:underline px-4 py-2 text-sm uppercase italic">Adjust Structure</button>
                            </td>
                        </tr>
                        <tr v-if="sections.length === 0">
                            <td colspan="5" class="p-16 text-center text-slate-300 font-black text-2xl">No defined sections for current session.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
